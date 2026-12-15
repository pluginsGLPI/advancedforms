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

chdir(__DIR__ . '/../../..'); // Needed because of some exec() call in the core's boostrap file
require __DIR__ . '/../../../tests/bootstrap.php';
chdir(__DIR__); // Return to normal directory

if (!Plugin::isPluginActive("advancedforms")) {
    throw new RuntimeException("Plugin advancedforms is not active in the test database");
}

require __DIR__ . "/ConfigurableItemsTrait.php";
require __DIR__ . "/AdvancedFormsTestCase.php";
require __DIR__ . "/SystemInfoSamples.php";
require __DIR__ . "/Front/FrontTestCase.php";
require __DIR__ . "/Model/Destination/ActorNotificationConfigAssertionsTrait.php";
require __DIR__ . "/Model/Mapper/MapperTestCase.php";
require __DIR__ . "/Model/QuestionType/QuestionTypeTestCase.php";
require __DIR__ . "/Model/Destination/Email/EmailDestinationTestTrait.php";
