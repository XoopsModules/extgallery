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
 * One photo with its details, votes and comments
 *
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 */

use Xmf\Request;
use XoopsModules\Extgallery\{GalleryView, Helper};

require_once __DIR__ . '/header.php';
$helper  = Helper::getInstance();
$view    = new GalleryView($helper);
$photos  = $helper->getHandler('PublicPhoto');
$photoId = Request::getInt('photoId', 0, 'GET');
$photo   = $photos->getPhoto($photoId);
$albumId = $photo ? (int)$photo->getVar('cat_id') : 0;
$album   = $photo && $view->may('public_access', $albumId) ? $helper->getHandler('PublicCategory')->getCat($albumId) : null;
if (!$album) {
    redirect_header('index.php', 3, _NOPERM);
}
$photos->updateHits($photoId);

$GLOBALS['xoopsOption']['template_main'] = 'extgallery_photo.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';
$card = $view->photo($photo);
$view->begin($card['title'] ?: $album->getVar('cat_name'), $view->path($albumId, true), $albumId);
$xoTheme->addMeta('meta', 'description', $card['text'] ?: $card['title']);

$order = $photos->idsInOrder($albumId);
$place = (int)array_search($photoId, $order, true);
$link  = ['catId' => $albumId, 'photoId' => $photoId, 'link' => []];
$helper->getHandler('Plugin')->triggerEvent('photoAlbumLink', $link);

$xoopsTpl->assign('photo', $card);
$xoopsTpl->assign('place', $place + 1);
$xoopsTpl->assign('total', count($order));
$xoopsTpl->assign('previousId', $order[$place - 1] ?? 0);
$xoopsTpl->assign('nextId', $order[$place + 1] ?? 0);
$xoopsTpl->assign('links', $link['link']);
$xoopsTpl->assign('mayRate', $helper->getConfig('enable_rating') && $view->may('public_rate', $albumId));
$xoopsTpl->assign('rateToken', $GLOBALS['xoopsSecurity']->getTokenHTML());
$xoopsTpl->assign('mayLoad', $helper->getConfig('enable_download') && $view->may('public_download', $albumId));

$tagbar = null;
if ($helper->getConfig('usetag') && xoops_isActiveModule('tag') && class_exists(\XoopsModules\Tag\Tagbar::class)) {
    $tagbar = (new \XoopsModules\Tag\Tagbar())->getTagbar($photoId, 0);
}
$xoopsTpl->assign('tagbar', $tagbar);

require XOOPS_ROOT_PATH . '/include/comment_view.php';
require_once XOOPS_ROOT_PATH . '/footer.php';
