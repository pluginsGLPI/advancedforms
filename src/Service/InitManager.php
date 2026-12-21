<?php

/**
 * -------------------------------------------------------------------------
 * advancedforms plugin for GLPI
 * -------------------------------------------------------------------------
 *
 * MIT License
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in all
 * copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
 * SOFTWARE.
 * -------------------------------------------------------------------------
 * @copyright Copyright (C) 2025 by the advancedforms plugin team.
 * @license   MIT https://opensource.org/licenses/mit-license.php
 * @link      https://github.com/pluginsGLPI/advancedforms
 * -------------------------------------------------------------------------
 */

namespace GlpiPlugin\Advancedforms\Service;

use Config;
use Glpi\Form\AccessControl\FormAccessControlManager;
use Glpi\Form\Destination\FormDestination;
use Glpi\Form\Destination\FormDestinationChange;
use Glpi\Form\Destination\FormDestinationManager;
use Glpi\Form\Destination\FormDestinationProblem;
use Glpi\Form\Destination\FormDestinationTicket;
use Glpi\Form\Migration\TypesConversionMapper;
use Glpi\Form\QuestionType\QuestionTypesManager;
use Glpi\Plugin\Hooks;
use Glpi\Toolbox\SingletonTrait;
use GlpiPlugin\Advancedforms\Model\AccessControl\LanguageAccessControl;
use GlpiPlugin\Advancedforms\Model\Config\ConfigTab;
use GlpiPlugin\Advancedforms\Model\Destination\ActorNotificationField;
use GlpiPlugin\Advancedforms\Model\Destination\Email\EmailDestinationConfigNormalizer;
use GlpiPlugin\Advancedforms\Model\Destination\PreReservationField;
use GlpiPlugin\Advancedforms\Model\QuestionType\AdvancedCategory;
use GlpiPlugin\Advancedforms\Model\QuestionType\LegacyQuestionTypeInterface;
use GlpiPlugin\Advancedforms\Model\TicketReservationRequest;
use Plugin;
use Ticket;

final class InitManager
{
    use SingletonTrait;

    /** Manager instance our access policies were registered on (core has no getter to check). */
    private ?FormAccessControlManager $policies_registered_on = null;

    public function init(): void
    {
        // Read the configuration once per init, it may have changed since the last one.
        ConfigManager::getInstance()->clearCache();

        $this->registerConfiguration();
        $this->registerPluginTypes();
        $this->registerDestinationFields();
        $this->registerAccessControlPolicies();
        $this->registerDestinationTypes();
        $this->registerTimelineHooks();
        $this->registerNotifications();
        $this->registerPurgeHooks();
        $this->registerDestinationHooks();
    }

    private function registerNotifications(): void
    {
        global $CFG_GLPI;

        $itemtype = TicketReservationRequest::class;

        // init() may run multiple times per process; avoid duplicate registration.
        $registered = $CFG_GLPI['notificationtemplates_types'] ?? [];
        if (is_array($registered) && in_array($itemtype, $registered, true)) {
            return;
        }

        Plugin::registerClass($itemtype, ['notificationtemplates_types' => true]);
    }

    private function registerConfiguration(): void
    {
        global $PLUGIN_HOOKS;

        // Register config url
        $config_class = ConfigTab::class;
        $url = '../../front/config.form.php?forcetab=' . $config_class . '$1';

        // @phpstan-ignore offsetAccess.nonOffsetAccessible (we don't have type hint for this array at this time)
        $PLUGIN_HOOKS[Hooks::CONFIG_PAGE]['advancedforms'] = $url;

        // Saved configuration values must be seen by the rest of the request.
        foreach ([Hooks::ITEM_ADD, Hooks::ITEM_UPDATE, Hooks::ITEM_PURGE] as $hook) {
            // @phpstan-ignore offsetAccess.nonOffsetAccessible, offsetAccess.nonOffsetAccessible (we don't have type hint for this array at this time)
            $PLUGIN_HOOKS[$hook]['advancedforms'][Config::class] = ConfigManager::onConfigChange(...);
        }

        // Add configuration tab
        Plugin::registerClass(ConfigTab::class, [
            'addtabon' => Config::class,
        ]);
    }

    private function registerPluginTypes(): void
    {
        $config_manager = ConfigManager::getInstance();

        // Services used to register plugin data
        $types = QuestionTypesManager::getInstance();
        $type_mapper = TypesConversionMapper::getInstance();

        // Register advanced forms type category
        if ($config_manager->hasAtLeastOneQuestionTypeEnabled()) {
            $types->registerPluginCategory(new AdvancedCategory());
        }

        // Register enabled question types
        foreach ($config_manager->getEnabledQuestionsTypes() as $type) {
            $types->registerPluginQuestionType($type);

            // Register mapper for legacy questions types
            if ($type instanceof LegacyQuestionTypeInterface) {
                $type_mapper->registerPluginQuestionTypeConverter(
                    $type->getLegacyFormcreatorKey(),
                    $type->getMapperClass(),
                );
            }
        }
    }

    private function registerDestinationFields(): void
    {
        $fields = [
            [FormDestinationTicket::class, new PreReservationField()],
            [FormDestinationTicket::class, new ActorNotificationField()],
            [FormDestinationChange::class, new ActorNotificationField()],
            [FormDestinationProblem::class, new ActorNotificationField()],
        ];

        $destination_manager = FormDestinationManager::getInstance();
        foreach ($fields as [$destination_class, $field]) {
            // init() may run multiple times per process; avoid double-registering the field.
            $already_registered = array_filter(
                $destination_manager->getPluginCommonITILConfigFields($destination_class),
                fn($registered_field) => $registered_field instanceof $field,
            );
            if ($already_registered !== []) {
                continue;
            }

            $destination_manager->registerPluginCommonITILConfigField($destination_class, $field);
        }
    }

    private function registerAccessControlPolicies(): void
    {
        $manager = FormAccessControlManager::getInstance();

        // init() may run multiple times per process; a duplicate would create
        // duplicate policy rows on new forms.
        if ($this->policies_registered_on === $manager) {
            return;
        }

        $manager->registerPluginAccessControlPolicy(new LanguageAccessControl());
        $this->policies_registered_on = $manager;
    }

    private function registerDestinationTypes(): void
    {
        $destination_manager = FormDestinationManager::getInstance();

        // init() may run multiple times per process; avoid double-registering a type.
        $registered_classes = array_map(
            get_class(...),
            $destination_manager->getDestinationTypes(),
        );

        foreach (ConfigManager::getInstance()->getEnabledDestinations() as $destination) {
            if (in_array($destination::class, $registered_classes, true)) {
                continue;
            }

            $destination_manager->registerPluginDestinationType($destination);
        }
    }

    private function registerTimelineHooks(): void
    {
        global $PLUGIN_HOOKS;

        // @phpstan-ignore offsetAccess.nonOffsetAccessible (we don't have type hint for this array at this time)
        $PLUGIN_HOOKS[Hooks::TIMELINE_ITEMS]['advancedforms'] = TimelineManager::addTimelineItems(...);
    }

    /** Cleans up reservation requests (and the Reservation they created) when their Ticket is purged. */
    private function registerPurgeHooks(): void
    {
        global $PLUGIN_HOOKS;

        // @phpstan-ignore offsetAccess.nonOffsetAccessible, offsetAccess.nonOffsetAccessible (we don't have type hint for this array at this time)
        $PLUGIN_HOOKS[Hooks::ITEM_PURGE]['advancedforms'][Ticket::class] = TicketReservationRequest::purgeForTicket(...);
    }

    /**
     * Registered even when the email destination is disabled: existing email
     * destinations stay editable.
     */
    private function registerDestinationHooks(): void
    {
        global $PLUGIN_HOOKS;

        // @phpstan-ignore offsetAccess.nonOffsetAccessible (we don't have type hint for this array at this time)
        $PLUGIN_HOOKS[Hooks::PRE_ITEM_ADD]['advancedforms'] = [
            FormDestination::class => EmailDestinationConfigNormalizer::onPreSave(...),
        ];
        // @phpstan-ignore offsetAccess.nonOffsetAccessible (we don't have type hint for this array at this time)
        $PLUGIN_HOOKS[Hooks::PRE_ITEM_UPDATE]['advancedforms'] = [
            FormDestination::class => EmailDestinationConfigNormalizer::onPreSave(...),
        ];
    }
}
