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
 * @version     $Id: hook-photo.php 8088 2011-11-06 09:38:12Z beckmi $
 */

use Xmf\Request;
use XoopsModules\Extgallery;

require_once __DIR__ . '/header.php';
$GLOBALS['xoopsLogger']->activated = false; // the answer is a picture

$photoId = Request::getInt('id', 0, 'GET');

/** @var Extgallery\PublicPhotoHandler $photoHandler */
/** @var Extgallery\Photo $photo */
$photoHandler = Extgallery\Helper::getInstance()->getHandler('PublicPhoto');
$photoHandler->updateHits($photoId);
$photo = $photoHandler->getPhoto($photoId);
if (!$photo) {
    http_response_code(404);
    exit;
}

$permHandler = Extgallery\PublicPermHandler::getInstance();

// If require_once image don't exist
if (0 == $photo->getVar('cat_id')) {
    header('Content-type: image/jpeg');
    readfile(XOOPS_ROOT_PATH . '/modules/extgallery/assets/images/dont-exist.jpg');
    // If user is allowed to view this picture
} elseif ($permHandler->isAllowed($xoopsUser, 'public_access', $photo->getVar('cat_id'))) {
    $file = $photoHandler->filePath($photo, 'medium');
    if ('' === $file) {
        http_response_code(404);
        exit;
    }
    $photoHandler->send($file);
    // If user isn't allowed to view this picture
} else {
    header('Content-type: image/jpeg');
    readfile(XOOPS_ROOT_PATH . '/modules/extgallery/assets/images/not-allowed.jpg');
}
