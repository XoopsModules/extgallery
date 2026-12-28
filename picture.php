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
 * A picture from an album that is not open to everybody
 *
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 */

use Xmf\Request;
use XoopsModules\Extgallery\{GalleryView, Helper};

require_once \dirname(__DIR__, 2) . '/mainfile.php';
require_once __DIR__ . '/preloads/autoloader.php';
$GLOBALS['xoopsLogger']->activated = false;

$helper  = Helper::getInstance();
$photos  = $helper->getHandler('PublicPhoto');
$view    = new GalleryView($helper);
$photoId = Request::getInt('id', 0, 'GET');
$size    = Request::getCmd('size', 'medium', 'GET');
$photo   = $photoId > 0 && in_array($size, ['thumb', 'medium', 'large'], true) ? $photos->get($photoId) : null;
$allowed = $photo && !$photo->isNew() && ($view->isAdmin() || $photo->getVar('photo_approved') && $view->may('public_access', (int)$photo->getVar('cat_id')));
$file    = $allowed ? $photos->filePath($photo, $size) : '';
if ('' === $file) {
    http_response_code(404);
    exit;
}
session_write_close();
$photos->send($file);
