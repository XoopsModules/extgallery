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
 * All photos of one member
 *
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 */

use Xmf\Request;
use XoopsModules\Extgallery\{GalleryView, Helper};

require_once __DIR__ . '/header.php';
require_once XOOPS_ROOT_PATH . '/class/pagenav.php';
$helper = Helper::getInstance();
$view   = new GalleryView($helper);
$userId = Request::getInt('id', 0, 'GET');
if ($userId < 1) {
    redirect_header('index.php', 3, _NOPERM);
}

$sort    = Request::getString('sort', 'newest', 'GET');
$sort    = in_array($sort, GalleryView::SORTS, true) ? $sort : 'newest';
$perPage = max(1, (int)$helper->getConfig('photos_per_page'));
$start   = max(0, Request::getInt('start', 0, 'GET'));

$photos = $helper->getHandler('PublicPhoto');
$where  = new \CriteriaCompo($helper->getHandler('PublicCategory')->getCatRestrictCriteria());
$where->add(new \Criteria('uid', $userId));
$where->add(new \Criteria('photo_approved', 1));
$total = $photos->getCount($where);

$GLOBALS['xoopsOption']['template_main'] = 'extgallery_album.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';
$view->begin(sprintf(_MD_EXTGALLERY_PHOTOS_OF, \XoopsUser::getUnameFromId($userId)), $view->path(0));

$xoopsTpl->assign('text', '');
$xoopsTpl->assign('ownerId', $userId);
$xoopsTpl->assign('sort', $sort);
$xoopsTpl->assign('total', $total);
$xoopsTpl->assign('photos', $view->photos($photos->getSorted($where, $sort, $start, $perPage)));
$xoopsTpl->assign('pages', $total > $perPage ? (new \XoopsPageNav($total, $perPage, $start, 'start', 'id=' . $userId . '&sort=' . $sort))->renderNav() : '');
$xoopsTpl->assign('subscribe', false);

require_once XOOPS_ROOT_PATH . '/footer.php';
