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

/**
 * Loaded right after the actor notification field markup (templates/destination/actor_notification_config_field.html.twig).
 * GLPI core renders the field label and offers no way to add a helper next to it: the helper icon is moved into it.
 */
(function () {
    const ready_attr = 'data-af-actor-notification-ready';

    document.querySelectorAll('[data-af-actor-notification-config]:not([' + ready_attr + '])').forEach((container) => {
        container.setAttribute(ready_attr, '');

        const helper = container.querySelector('[data-testid="actor-notification-helper"]');
        const label = container
            .closest('[data-glpi-itildestination-field]')
            ?.querySelector(':scope > div > label.form-label');
        if (label !== null && label !== undefined) {
            label.append(helper);
        }
        if (typeof initTooltips === 'function') {
            initTooltips(helper.parentElement);
        }
    });
})();
