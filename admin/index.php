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
 * The start page of the administration
 *
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 */

use Xmf\Request;
use Xoops\ModuleTools\Common\{Configurator, TestdataButtons};
use XoopsModules\Extgallery\{Helper, Utility};

require_once __DIR__ . '/admin_header.php';
$moduleWorkspace->header();
$helper = Helper::getInstance();
$photos = $helper->getHandler('PublicPhoto');

foreach ((new Configurator(\dirname(__DIR__)))->uploadFolders as $folder) {
    Utility::createFolder($folder);
    if (!is_writable($folder)) {
        $adminObject->addConfigBoxLine(sprintf(_AM_EXTGALLERY_G_NOT_WRITABLE, htmlspecialchars($folder, ENT_QUOTES)));
    }
}
if (!function_exists('imagecreatetruecolor')) {
    $adminObject->addConfigBoxLine(_AM_EXTGALLERY_G_NO_GD);
}
$photos->settleAll();
$waiting = $photos->getCount(new \Criteria('photo_approved', 0));
$adminObject->addInfoBox($helper->getModule()->getVar('name'));
$adminObject->addInfoBoxLine('<a href="public-category.php">' . _AM_EXTGALLERY_G_ALBUMS . '</a>: ' . $helper->getHandler('PublicCategory')->getCount());
$adminObject->addInfoBoxLine('<a href="photo.php">' . _AM_EXTGALLERY_G_PHOTOS . '</a>: ' . $photos->getCount());
$adminObject->addInfoBoxLine('<a href="photo.php?show=waiting">' . _AM_EXTGALLERY_G_WAITING . '</a>: ' . ($waiting ? '<strong>' . $waiting . '</strong>' : 0));
$adminObject->addInfoBoxLine(sprintf(_AM_EXTGALLERY_G_SIZE, round((float)$photos->getAllSize() / 1024, 1)));
$adminObject->addInfoBoxLine(_AM_EXTGALLERY_UPLOAD_MAX_FILESIZE . ini_get('upload_max_filesize'));
$adminObject->addInfoBoxLine(_AM_EXTGALLERY_POST_MAX_SIZE . ini_get('post_max_size'));

$moduleWorkspace->navigation($adminObject, basename(__FILE__));

if ($helper->getConfig('displaySampleButton')) {
    TestdataButtons::loadButtonConfig($adminObject, $helper);
    $adminObject->displayButton('left', '');
}
match (Request::getString('op', '', 'GET')) {
    'hide_buttons' => TestdataButtons::hideButtons($helper),
    'show_buttons' => TestdataButtons::showButtons($helper),
    default        => null,
};

$adminObject->displayIndex();
require_once __DIR__ . '/admin_footer.php';
