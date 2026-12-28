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

use Xoops\ModuleTools\Common\Configurator;
use XoopsModules\Extgallery\{
    Helper,
    Utility
};


if ((!defined('XOOPS_ROOT_PATH')) || !($GLOBALS['xoopsUser'] instanceof \XoopsUser)
    || !$GLOBALS['xoopsUser']->isAdmin()) {
    exit('Restricted access' . PHP_EOL);
}

/**
 * Prepares system prior to attempting to install module
 * @param \XoopsModule $module {@link XoopsModule}
 *
 * @return bool true if ready to install, false if not
 */
function xoops_module_pre_update_extgallery(\XoopsModule $module)
{
    /** @var Utility $utility */
    $utility = new Utility();

    $xoopsSuccess = $utility::checkVerXoops($module);
    $phpSuccess   = $utility::checkVerPhp($module);

    // the settings that change their form in version 2 keep their values (see the update below)
    $db     = $GLOBALS['xoopsDB'];
    $result = $db->query('SELECT conf_name, conf_value FROM ' . $db->prefix('config') . ' WHERE conf_modid = ' . (int)$module->getVar('mid'));
    while ($db->isResultSet($result) && ($row = $db->fetchArray($result))) {
        $GLOBALS['extgalleryOldSettings'][$row['conf_name']] = $row['conf_value'];
    }

    return $xoopsSuccess && $phpSuccess;
}

/**
 * Performs tasks required during update of the module
 * @param \XoopsModule $module {@link XoopsModule}
 * @param null         $previousVersion
 *
 * @return bool true if update successful, false if not
 */

/**
 * @param null $previousVersion
 * @return bool
 */
function xoops_module_update_extgallery(\XoopsModule $module, $previousVersion = null)
{
    global $xoopsDB;

    $moduleDirName      = \basename(\dirname(__DIR__));
    $moduleDirNameUpper = \mb_strtoupper($moduleDirName);

    /** @var Helper $helper */
    /** @var Utility $utility */
    /** @var Configurator $configurator */
    $helper       = Helper::getInstance();
    $utility      = new Utility();
    $configurator = new Configurator(\dirname(__DIR__));

    $migrator = new \Xmf\Database\Migrate($moduleDirName);
    $migrator->synchronizeSchema();

    if (\is_int($previousVersion) || (\is_string($previousVersion) && \ctype_digit($previousVersion))) {
        $legacyVersion = (int) $previousVersion;
    } elseif (\is_string($previousVersion)
              && 1 === \preg_match('/^(\d+)\.(\d+)/', $previousVersion, $versionParts)) {
        $legacyVersion = ((int) $versionParts[1] * 100) + (int) $versionParts[2];
    } else {
        $legacyVersion = 0;
    }

    $catHandler = Helper::getInstance()->getHandler('PublicCategory');
    $catHandler->rebuild();
    $catHandler->refreshCounters();

    // Structural changes are handled idempotently by XMF above. Keep only the
    // data migration that cannot be expressed by the schema definition.
    if ($legacyVersion < 104) {
        $db = \XoopsDatabaseFactory::getDatabaseConnection();

        // Set display permission for all XOOPS base groups.
        $sql      = 'SELECT cat_id FROM `' . $db->prefix($moduleDirName . '_publiccat') . '`;';
        $result   = $db->query($sql);
        $moduleId = $module->getVar('mid');
        /** @var \XoopsGroupPermHandler $grouppermHandler */
        $grouppermHandler = xoops_getHandler('groupperm');
        while (false !== ($cat = $db->fetchArray($result))) {
            $grouppermHandler->addRight('public_displayed', $cat['cat_id'], XOOPS_GROUP_ADMIN, $moduleId);
            $grouppermHandler->addRight('public_displayed', $cat['cat_id'], XOOPS_GROUP_USERS, $moduleId);
            $grouppermHandler->addRight('public_displayed', $cat['cat_id'], XOOPS_GROUP_ANONYMOUS, $moduleId);
        }
    }

    if ($legacyVersion < 106) {
        if (!is_file(XOOPS_ROOT_PATH . '/uploads/extgallery/index.html')) {
            $indexFile = XOOPS_ROOT_PATH . '/modules/extgallery/include/index.html';
            copy($indexFile, XOOPS_ROOT_PATH . '/uploads/extgallery/index.html');
        }

        if (!is_file(XOOPS_ROOT_PATH . '/uploads/extgallery/public-photo/index.html')) {
            $indexFile = XOOPS_ROOT_PATH . '/modules/extgallery/include/index.html';
            copy($indexFile, XOOPS_ROOT_PATH . '/uploads/extgallery/public-photo/index.html');
        }
    }

    if ($legacyVersion < 107) {
        // Fix extension Bug if it's installed
        if (file_exists(XOOPS_ROOT_PATH . '/class/textsanitizer/gallery/gallery.php')) {
            $conf                          = require XOOPS_ROOT_PATH . '/class/textsanitizer/config.php';
            $conf['extensions']['gallery'] = 1;
            file_put_contents(XOOPS_ROOT_PATH . '/class/textsanitizer/config.custom.php', "<?php\rreturn \$config = " . var_export($conf, true) . "\r?>", LOCK_EX);
        }
    }

    if ($legacyVersion < 114) {
        // delete old HTML template files ============================
        $templateDirectory = $GLOBALS['xoops']->path('modules/' . $moduleDirName . '/templates/');
        if (is_dir($templateDirectory)) {
            $templateList = array_diff(scandir($templateDirectory, SCANDIR_SORT_NONE), ['..', '.']);
            foreach ($templateList as $k => $v) {
                $fileInfo = new \SplFileInfo($templateDirectory . $v);
                if ('html' === $fileInfo->getExtension() && 'index.html' !== $fileInfo->getFilename()) {
                    if (\is_file($templateDirectory . $v)) {
                        unlink($templateDirectory . $v);
                    }
                }
            }
        }
        // delete old block html template files ============================
        $templateDirectory = $GLOBALS['xoops']->path('modules/' . $moduleDirName . '/templates/blocks/');
        if (is_dir($templateDirectory)) {
            $templateList = array_diff(scandir($templateDirectory, SCANDIR_SORT_NONE), ['..', '.']);
            foreach ($templateList as $k => $v) {
                $fileInfo = new \SplFileInfo($templateDirectory . $v);
                if ('html' === $fileInfo->getExtension() && 'index.html' !== $fileInfo->getFilename()) {
                    if (\is_file($templateDirectory . $v)) {
                        unlink($templateDirectory . $v);
                    }
                }
            }
        }

        // delete old admin html template files ============================
        $templateDirectory = $GLOBALS['xoops']->path('modules/' . $module->getVar('dirname', 'n') . '/templates/admin/');
        if (is_dir($templateDirectory)) {
            $templateList = array_diff(scandir($templateDirectory, SCANDIR_SORT_NONE), ['..', '.']);
            foreach ($templateList as $k => $v) {
                $fileInfo = new \SplFileInfo($templateDirectory . $v);
                if ('html' === $fileInfo->getExtension() && 'index.html' !== $fileInfo->getFilename()) {
                    if (\is_file($templateDirectory . $v)) {
                        unlink($templateDirectory . $v);
                    }
                }
            }
        }

        //        $configurator = require_once __DIR__   . '/config.php';
        /** @var Utility $utility */
        $utility = new Utility();

        //  ---  DELETE OLD FILES ---------------
        if (!empty($configurator->oldFiles) && \is_array($configurator->oldFiles)) {
            //    foreach (array_keys($GLOBALS['uploadFolders']) as $i) {
            foreach (array_keys($configurator->oldFiles) as $i) {
                $tempFile = $GLOBALS['xoops']->path('modules/' . $moduleDirName . $configurator->oldFiles[$i]);
                if (\is_file($tempFile)) {
                    unlink($tempFile);
                }
            }
        }

        //  ---  CREATE UPLOAD FOLDERS ---------------
        if (!empty($configurator->uploadFolders) && \is_array($configurator->uploadFolders)) {
            //    foreach (array_keys($GLOBALS['uploadFolders']) as $i) {
            foreach (array_keys($configurator->uploadFolders) as $i) {
                $utility::createFolder($configurator->uploadFolders[$i]);
            }
        }

        //  ---  COPY blank.png FILES ---------------
        if (!empty($configurator->copyBlankFiles) && \is_array($configurator->copyBlankFiles)) {
            $file = \dirname(__DIR__) . '/assets/images/blank.png';
            foreach (array_keys($configurator->copyBlankFiles) as $i) {
                $dest = $configurator->copyBlankFiles[$i] . '/blank.png';
                $utility::copyFile($file, $dest);
            }
        }

        //---------------------

        //delete .html entries from the tpl table
        $sql = 'DELETE FROM ' . $xoopsDB->prefix('tplfile') . " WHERE `tpl_module` = '" . $module->getVar('dirname', 'n') . '\' AND `tpl_file` LIKE \'%.html%\'';
        $xoopsDB->exec($sql);

        // Load class XoopsFile ====================
        xoops_load('XoopsFile');

        //delete /images directory ============
        $imagesDirectory = $GLOBALS['xoops']->path('modules/' . $module->getVar('dirname', 'n') . '/images/');
        $folderHandler   = XoopsFile::getHandler('folder', $imagesDirectory);
        $folderHandler->delete($imagesDirectory);
    }

    if ($legacyVersion < 200) {
        extgallery_update_to_200($module);
    }
    $helper->getHandler('PublicPhoto')->settleAll();

    /** @var \XoopsGroupPermHandler $grouppermHandler */
    $grouppermHandler = xoops_getHandler('groupperm');

    return $grouppermHandler->deleteByModule($module->getVar('mid'), 'item_read');
}

/**
 * Takes over the settings of version 1 and removes what version 2 no longer uses.
 * The table of the e-cards stays, with its contents.
 */
function extgallery_update_to_200(\XoopsModule $module): void
{
    $db    = $GLOBALS['xoopsDB'];
    $mid   = (int)$module->getVar('mid');
    $old   = $GLOBALS['extgalleryOldSettings'] ?? [];
    $keep  = array_filter($old, static fn(string $name): bool => str_starts_with($name, 'watermark_'), ARRAY_FILTER_USE_KEY);
    $count = (int)($old['nb_column'] ?? 0) * (int)($old['nb_line'] ?? 0);
    if ($count > 0) {
        $keep['photos_per_page'] = (string)$count;
    }
    foreach ($keep as $name => $value) {
        $db->exec('UPDATE ' . $db->prefix('config') . ' SET conf_value = ' . $db->quote((string)$value) . ' WHERE conf_modid = ' . $mid . ' AND conf_name = ' . $db->quote($name));
    }

    // the right to send e-cards, for the albums and in the preset for new albums
    $rights = $db->prefix('group_permission');
    $db->exec("DELETE FROM $rights WHERE gperm_modid = $mid AND (gperm_name = 'public_ecard' OR (gperm_name = 'extgallery_public_mask' AND gperm_itemid = 4))");

    // the templates of version 1 in the database; a copy that somebody changed goes too, because no page uses it
    $files  = $db->prefix('tplfile');
    $source = $db->prefix('tplsource');
    $used   = array_merge(array_column($module->getInfo('templates') ?: [], 'file'), array_column($module->getInfo('blocks') ?: [], 'template'));
    if ($used) {
        $names = implode(', ', array_map(static fn(string $name): string => $db->quote($name), $used));
        $where = "tpl_module = 'extgallery' AND tpl_file NOT IN ($names)";
        $db->exec("DELETE FROM $source WHERE tpl_id IN (SELECT tpl_id FROM $files WHERE $where)");
        $db->exec("DELETE FROM $files WHERE $where");
    }

    // files and folders of version 1
    $root = \dirname(__DIR__) . '/';
    foreach (require __DIR__ . '/removed-files.php' as $path) {
        if (is_file($root . $path)) {
            @unlink($root . $path);
        } elseif (is_dir($root . $path) && !is_link($root . $path)) {
            $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root . $path, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::CHILD_FIRST);
            foreach ($files as $file) {
                $file->isDir() && !$file->isLink() ? @rmdir($file->getPathname()) : @unlink($file->getPathname());
            }
            @rmdir($root . $path);
        }
    }
}
