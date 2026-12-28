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

/** @var Extgallery\Helper $helper */
$helper = Extgallery\Helper::getInstance();

$photoId = Request::getInt('id', 0, 'GET');

$rate = Request::getInt('rate', 0);

/** @var Extgallery\PublicPhotoHandler $photoHandler */
$photoHandler = Extgallery\Helper::getInstance()->getHandler('PublicPhoto');
$photo        = $photoHandler->getPhoto($photoId);

$permHandler = Extgallery\PublicPermHandler::getInstance();
if (!$photo
    || !$helper->getConfig('enable_rating')
    || !$permHandler->isAllowed($GLOBALS['xoopsUser'], 'public_access', $photo->getVar('cat_id'))
    || !$permHandler->isAllowed($GLOBALS['xoopsUser'], 'public_rate', $photo->getVar('cat_id'))) {
    redirect_header('index.php', 3, _MD_EXTGALLERY_NOPERM);
}

// a link in an older theme only asks; the vote itself is sent by a form
if ('POST' !== Request::getMethod() && $rate >= 1 && $rate <= 5) {
    require_once XOOPS_ROOT_PATH . '/header.php';
    xoops_confirm(['rate' => $rate], 'public-rating.php?id=' . $photoId, _MD_EXTGALLERY_VOTE_FOR_THIS_PHOTO . ': ' . $rate . ' / 5', _SUBMIT);
    require_once XOOPS_ROOT_PATH . '/footer.php';
    exit;
}

if ($rate < 1 || $rate > 5 || !$GLOBALS['xoopsSecurity']->check()) {
    redirect_header('public-photo.php?photoId=' . $photoId, 3, _NOPERM);
}

$ratingHandler = Extgallery\Helper::getInstance()->getHandler('PublicRating');

if ($ratingHandler->rate($photoId, $rate)) {
    $rating = $ratingHandler->getRate($photoId);
    $photoHandler->modifyPhoto($photoId, ['photo_rating' => $rating]);

    redirect_header('public-photo.php?photoId=' . $photoId . '#photoNav', 3, _MD_EXTGALLERY_VOTE_THANKS);
} else {
    redirect_header('public-photo.php?photoId=' . $photoId . '#photoNav', 3, _MD_EXTGALLERY_ALREADY_VOTED);
}
