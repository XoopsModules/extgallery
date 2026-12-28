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
 * One album
 *
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 */

use Xmf\Request;
use XoopsModules\Extgallery\{GalleryView, Helper};

require_once __DIR__ . '/header.php';
require_once XOOPS_ROOT_PATH . '/class/pagenav.php';
$helper  = Helper::getInstance();
$view    = new GalleryView($helper);
$albumId = Request::getInt('id', 0, 'GET');
$album   = $view->may('public_access', $albumId) ? $helper->getHandler('PublicCategory')->getCat($albumId) : null;
if (!$album) {
    redirect_header('index.php', 3, _NOPERM);
}

$sort    = Request::getString('sort', 'position', 'GET');
$sort    = in_array($sort, GalleryView::SORTS, true) ? $sort : 'position';
$perPage = max(1, (int)$helper->getConfig('photos_per_page'));
$start   = max(0, Request::getInt('start', 0, 'GET'));

$photos = $helper->getHandler('PublicPhoto');
$where  = new \CriteriaCompo(new \Criteria('cat_id', $albumId));
$where->add(new \Criteria('photo_approved', 1));
$total = $photos->getCount($where);

$GLOBALS['xoopsOption']['template_main'] = 'extgallery_album.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';
$view->begin($album->getVar('cat_name'), $view->path($albumId), $albumId);
$xoTheme->addMeta('meta', 'description', GalleryView::plain((string)$album->getVar('cat_desc')));

$xoopsTpl->assign('text', $album->getVar('cat_desc'));
$xoopsTpl->assign('ownerId', $albumId);
$xoopsTpl->assign('sort', $sort);
$xoopsTpl->assign('total', $total);
$xoopsTpl->assign('photos', $view->photos($photos->getSorted($where, $sort, $start, $perPage)));
$xoopsTpl->assign('pages', $total > $perPage ? (new \XoopsPageNav($total, $perPage, $start, 'start', 'id=' . $albumId . '&sort=' . $sort))->renderNav() : '');
$xoopsTpl->assign('subscribe', true);

require_once XOOPS_ROOT_PATH . '/footer.php';
