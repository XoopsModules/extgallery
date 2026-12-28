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
 * The albums inside a category
 *
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 */

use Xmf\Request;
use XoopsModules\Extgallery\{GalleryView, Helper};

require_once __DIR__ . '/header.php';
$helper   = Helper::getInstance();
$albums   = $helper->getHandler('PublicCategory');
$category = $albums->getCat(Request::getInt('id', 0, 'GET'));
if (!$category) {
    redirect_header('index.php', 3, _NOPERM);
}
$categoryId = (int)$category->getVar('cat_id');

$GLOBALS['xoopsOption']['template_main'] = 'extgallery_albums.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';
$view = new GalleryView($helper);
$view->begin($category->getVar('cat_name'), $view->path($categoryId), $categoryId);
$xoTheme->addMeta('meta', 'description', GalleryView::plain((string)$category->getVar('cat_desc')));

$xoopsTpl->assign('text', $category->getVar('cat_desc'));
$xoopsTpl->assign('albums', $view->albums($albums->getChildren($categoryId)));
$xoopsTpl->assign('photos', []);

require_once XOOPS_ROOT_PATH . '/footer.php';
