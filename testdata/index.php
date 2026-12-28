<?php

declare(strict_types=1);

/**
 * Sample data: import, export, clear and generate.
 *
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 */

use Xmf\Module\Helper;
use Xoops\ModuleTools\Common\SampleDataAdmin;

require dirname(__DIR__, 3) . '/include/cp_header.php';

SampleDataAdmin::serve(Helper::getHelper(basename(dirname(__DIR__))));
