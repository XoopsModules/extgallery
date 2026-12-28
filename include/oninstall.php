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
 * @author       XOOPS Development Team
 */

use XoopsModules\Extgallery;
use XoopsModules\Extgallery\Utility;

/**
 * Prepares system prior to attempting to install module
 * @param \XoopsModule $module {@link XoopsModule}
 *
 * @return bool true if ready to install, false if not
 */
function xoops_module_pre_install_extgallery(\XoopsModule $module)
{
    require_once __DIR__ . '/common.php';
    /** @var Extgallery\Utility $utility */
    $utility = new Utility();
    //check for minimum XOOPS version
    $xoopsSuccess = $utility::checkVerXoops($module);

    // check for minimum PHP version
    $phpSuccess = $utility::checkVerPhp($module);

    if (false !== $xoopsSuccess && false !== $phpSuccess) {
        $moduleTables = $module->getInfo('tables');
        foreach ($moduleTables as $table) {
            $GLOBALS['xoopsDB']->queryF('DROP TABLE IF EXISTS ' . $GLOBALS['xoopsDB']->prefix($table) . ';');
        }
    }

    return $xoopsSuccess && $phpSuccess;
}

/**
 * Performs tasks required during installation of the module
 * @internal param XoopsModule $module <a href='psi_element://XoopsModule'>XoopsModule</a>
 */
function xoops_module_install_extgallery(\XoopsModule $module): void
{
    require_once \dirname(__DIR__) . '/preloads/autoloader.php';

    /** @var \XoopsGroupPermHandler $rights */
    $rights = xoops_getHandler('groupperm');
    $mid    = (int)$module->getVar('mid');

    // The preset for new albums; the numbers are in PublicPermHandler::RIGHTS
    $preset = [
        XOOPS_GROUP_ADMIN     => [1, 2, 8, 16, 32, 64, 128],
        XOOPS_GROUP_USERS     => [1, 2, 8, 128],
        XOOPS_GROUP_ANONYMOUS => [1, 128],
    ];
    foreach ($preset as $group => $masks) {
        foreach ($masks as $mask) {
            $rights->addRight('extgallery_public_mask', $mask, $group, $mid);
        }
    }
}
