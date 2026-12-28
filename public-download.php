<?php declare(strict_types=1);

/**
 * ExtGallery User area
 *
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @copyright   {@link https://xoops.org/ XOOPS Project}
 * @license     GNU GPL 2 (https://www.gnu.org/licenses/old-licenses/gpl-2.0.html)
 * @author      Zoullou (https://www.zoullou.net)
 */

use Xmf\Request;
use XoopsModules\Extgallery;

require_once __DIR__ . '/header.php';
$GLOBALS['xoopsLogger']->activated = false; // the answer is a picture

$photoId = Request::getInt('id', 0, 'GET');

/** @var Extgallery\PublicPhotoHandler $photoHandler */
$photoHandler = Extgallery\Helper::getInstance()->getHandler('PublicPhoto');
$photo        = $photoHandler->getPhoto($photoId);

$permHandler = Extgallery\PublicPermHandler::getInstance();
if (!$photo
    || !$permHandler->isAllowed($GLOBALS['xoopsUser'], 'public_access', $photo->getVar('cat_id'))
    || !$permHandler->isAllowed($GLOBALS['xoopsUser'], 'public_download', $photo->getVar('cat_id'))) {
    redirect_header('index.php', 3, _NOPERM);
}

switch (mb_strtolower(mb_strrchr($photo->getVar('photo_name'), '.'))) {
    case '.png':
        $type = 'image/png';
        break;
    case '.webp':
        $type = 'image/webp';
        break;
    case '.gif':
        $type = 'image/gif';
        break;
    case '.jpg':
        $type = 'image/jpeg';
        break;
    case '.jpeg':
        $type = 'image/jpeg';
        break;
    default:
        $type = 'application/octet-stream';
        break;
}

header('Content-Type: ' . $type);
header('Content-Disposition: attachment; filename="' . $photo->getVar('photo_name') . '"');

//if ($photo->getVar('photo_havelarge')) {
//    if ($permHandler->isAllowed($GLOBALS['xoopsUser'], 'public_download_original', $photo->getVar('cat_id')) && $photo->getVar('photo_orig_name') != "") {
//        $photoName = "original/".$photo->getVar('photo_orig_name');
//    } else {
//        $photoName = "large/large_".$photo->getVar('photo_name');
//    }
//} else {
//    $photoName = "medium/".$photo->getVar('photo_name');
//}

if ($permHandler->isAllowed($GLOBALS['xoopsUser'], 'public_download_original', $photo->getVar('cat_id'))
    && '' != $photo->getVar('photo_orig_name')) {
    $photoName = 'original/' . $photo->getVar('photo_orig_name');
    $photoSize = 'original';
} else {
    if ($photo->getVar('photo_havelarge')) {
        $photoName = 'large/large_' . $photo->getVar('photo_name');
        $photoSize = 'large';
    } else {
        $photoName = 'medium/' . $photo->getVar('photo_name');
        $photoSize = 'medium';
    }
}

$photoHandler->updateDownload($photoId);

if ('' == $photo->getVar('photo_serveur')) {
    readfile($photoHandler->filePath($photo, $photoSize) ?: $photoHandler->filePath($photo, 'medium'));
} else {
    readfile($photo->getVar('photo_serveur') . $photoName);
}
