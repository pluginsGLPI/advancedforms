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

<<<<<<< HEAD:src/Model/AccessControl/LanguageAccessControlConfig.php
namespace GlpiPlugin\Advancedforms\Model\AccessControl;

use Glpi\DBAL\JsonFieldInterface;
use Override;

final readonly class LanguageAccessControlConfig implements JsonFieldInterface
{
    public const KEY_LANGUAGES = 'languages';

    /** @param string[] $languages GLPI language codes (see LanguageRegistry) */
    public function __construct(
        private array $languages = [],
    ) {}

    /** @param array<string, mixed> $data */
    #[Override]
    public static function jsonDeserialize(array $data): self
    {
        $languages = $data[self::KEY_LANGUAGES] ?? [];
        return new self(is_array($languages) ? array_values(array_filter($languages, is_string(...))) : []);
    }

    /** @return array{languages: string[]} */
    #[Override]
    public function jsonSerialize(): array
    {
        return [self::KEY_LANGUAGES => $this->languages];
    }

    /** @return string[] */
    public function getLanguages(): array
    {
        return $this->languages;
    }
}
=======
/**
 * Loaded once per timeline, on full pages and on AJAX-reloaded timelines.
 * The buttons of every reservation request card are handled by a single delegated listener,
 * set up once: no need to wait for the cards to be in the DOM.
 */
(function () {
    import('/plugins/advancedforms/js/modules/ReservationRequestTimelineActions.js').then(({ ReservationRequestTimelineActions }) => {
        ReservationRequestTimelineActions.init();
    });
})();
>>>>>>> 9c64f3b (Reduce SQL queries of the timeline, reservable items and config reads (#90)):public/js/reservation_request_timeline.js
