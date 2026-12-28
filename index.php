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
 * The start page: all albums and the newest photos
 *
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 */

use XoopsModules\Extgallery\{GalleryView, Helper};

require_once __DIR__ . '/header.php';
$GLOBALS['xoopsOption']['template_main'] = 'extgallery_albums.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';

$helper = Helper::getInstance();
$view   = new GalleryView($helper);
$view->begin($helper->getModule()->getVar('name'), []);

$xoopsTpl->assign('text', '');
$xoopsTpl->assign('albums', $view->albums($helper->getHandler('PublicCategory')->getChildren(0)));
$xoopsTpl->assign('photos', $view->photos($helper->getHandler('PublicPhoto')->getLastPhoto(['limit' => 12, 'cat' => []])));

require_once XOOPS_ROOT_PATH . '/footer.php';
