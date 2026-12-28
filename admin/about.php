<?php declare(strict_types=1);
/*
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 */

/**
 * @copyright    2000-2026 XOOPS Project (https://xoops.org)
 * @license      GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @since        1.12
 * @author       XOOPS Development Team
 */

use Xmf\Module\Admin;

/** @var Admin $adminObject */
require_once __DIR__ . '/admin_header.php';
$moduleWorkspace->header();

$moduleWorkspace->navigation($adminObject, basename(__FILE__));
Admin::setPaypal('xoopsfoundation@gmail.com');
echo \Xoops\ModuleTools\Admin\Workspace::moduleAbout($GLOBALS['xoopsModule'], 'xoopsfoundation@gmail.com');

require_once __DIR__ . '/admin_footer.php';
