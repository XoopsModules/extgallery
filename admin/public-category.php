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
 * The albums: list, form, deleting
 *
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 */

use Xmf\Request;
use XoopsModules\Extgallery\{GalleryView, Helper};

require_once __DIR__ . '/admin_header.php';
$helper  = Helper::getInstance();
$view    = new GalleryView($helper);
$albums  = $helper->getHandler('PublicCategory');
$albumId = Request::getInt('cat_id', 0);
$op      = Request::getCmd('op', 'list');
$album   = $albumId > 0 ? $albums->get($albumId) : null;
if ($album && $album->isNew()) {
    $album = null;
}

if ('POST' === Request::getMethod()) {
    if (!$GLOBALS['xoopsSecurity']->check()) {
        redirect_header('public-category.php', 3, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()));
    }
    if ('delete' === $op && $album) {
        $albums->deleteCat($albumId);
        $albums->rebuild();
        $albums->refreshCounters();
        redirect_header('public-category.php', 3, _AM_EXTGALLERY_G_ALBUM_DELETED);
    }
    if ('save' === $op) {
        $back   = 'public-category.php' . ($album ? '?op=edit&cat_id=' . $albumId : '');
        $name   = mb_substr(Request::getString('cat_name', '', 'POST'), 0, 255);
        $inside = Request::getInt('cat_pid', 0, 'POST');
        $parent = $inside > 0 ? $albums->get($inside) : null;
        if ('' === $name) {
            redirect_header($back, 3, _AM_EXTGALLERY_G_NAME_MISSING);
        }
        // an album cannot be put into itself or into an album below it
        $loop = $album && $parent && $parent->getVar('nleft') >= $album->getVar('nleft') && $parent->getVar('nright') <= $album->getVar('nright');
        if ($loop || ($inside > 0 && (!$parent || $parent->isNew() || $albums->_isAlbum($parent)))) {
            redirect_header($back, 4, _AM_EXTGALLERY_G_ALBUM_WRONG);
        }
        $data = [
            'cat_pid'    => max(0, $inside),
            'cat_name'   => $name,
            'cat_desc'   => Request::getText('cat_desc', '', 'POST'),
            'cat_weight' => Request::getInt('cat_weight', 0, 'POST'),
            'cat_imgurl' => mb_substr(Request::getString('cat_imgurl', '', 'POST'), 0, 150),
        ];
        if ($album) {
            $albums->modifyCat($data + ['cat_id' => $albumId, 'photo_id' => Request::getInt('photo_id', 0, 'POST')]);
        } else {
            $albums->createCat($data + ['cat_date' => time()]);
        }
        $albums->refreshCounters();
        redirect_header('public-category.php', 2, _AM_EXTGALLERY_G_ALBUM_SAVED);
    }
    redirect_header('public-category.php', 3, _NOPERM);
}

$moduleWorkspace->header();
$moduleWorkspace->navigation($adminObject, basename(__FILE__));

if ('delete' === $op && $album) {
    xoops_confirm(
        ['op' => 'delete', 'cat_id' => $albumId],
        'public-category.php',
        sprintf(_AM_EXTGALLERY_G_ALBUM_DELETE_SURE, $album->getVar('cat_name'), $album->getVar('cat_nb_photo')),
        _DELETE
    );
    require_once __DIR__ . '/admin_footer.php';
    exit;
}

$tree = $albums->getTree();
$rows = [];
foreach ($tree as $item) {
    $rows[] = [
        'id'       => (int)$item->getVar('cat_id'),
        'name'     => $item->getVar('cat_name'),
        'level'    => max(0, (int)$item->getVar('nlevel') - 1),
        'photos'   => (int)$item->getVar('cat_nb_photo'),
        'position' => (int)$item->getVar('cat_weight'),
    ];
}

require_once XOOPS_ROOT_PATH . '/class/xoopsformloader.php';
$form   = new \XoopsThemeForm($album ? _AM_EXTGALLERY_G_EDIT_ALBUM : _AM_EXTGALLERY_G_ADD_ALBUM, 'album', 'public-category.php', 'post', true);
$inside = new \XoopsFormSelect(_AM_EXTGALLERY_G_INSIDE, 'cat_pid', $album ? $album->getVar('cat_pid') : 0);
$inside->addOption(0, _AM_EXTGALLERY_G_TOP);
foreach ($tree as $item) {
    $below = $album && $item->getVar('nleft') >= $album->getVar('nleft') && $item->getVar('nright') <= $album->getVar('nright');
    if (!$below && !$albums->_isAlbum($item)) {
        $inside->addOption($item->getVar('cat_id'), str_repeat('– ', max(0, (int)$item->getVar('nlevel') - 1)) . $item->getVar('cat_name'));
    }
}
$form->addElement(new \XoopsFormText(_AM_EXTGALLERY_G_ALBUM_NAME, 'cat_name', 50, 255, $album ? $album->getVar('cat_name', 'e') : ''), true);
$form->addElement($inside);
$form->addElement(new \XoopsFormDhtmlTextArea(_AM_EXTGALLERY_DESC, 'cat_desc', $album ? $album->getVar('cat_desc', 'e') : '', 6));
$form->addElement(new \XoopsFormText(_AM_EXTGALLERY_G_POSITION, 'cat_weight', 4, 4, $album ? $album->getVar('cat_weight') : 0));
if ($album) {
    $cover = new \XoopsFormSelect(_AM_EXTGALLERY_G_COVER, 'photo_id', $album->getVar('photo_id'));
    $cover->addOption(0, _AM_EXTGALLERY_G_COVER_AUTO);
    foreach ($helper->getHandler('PublicPhoto')->getCatPhoto($album) as $photo) {
        $cover->addOption($photo->getVar('photo_id'), $photo->getVar('photo_title') ?: $photo->getVar('photo_name'));
    }
    $form->addElement($cover);
    $form->addElement(new \XoopsFormHidden('cat_id', $albumId));
}
$form->addElement(new \XoopsFormText(_AM_EXTGALLERY_G_COVER_URL, 'cat_imgurl', 50, 150, $album ? $album->getVar('cat_imgurl', 'e') : ''));
$form->addElement(new \XoopsFormHidden('op', 'save'));
$form->addElement(new \XoopsFormButton('', 'submit', _MD_EXTGALLERY_SAVE, 'submit'));

$xoopsTpl->assign('css', $helper->url('assets/css/extgallery.css'));
$xoopsTpl->assign('albums', $album ? [] : $rows);
$xoopsTpl->assign('editing', (bool)$album);
$xoopsTpl->assign('form', $form->render());
$xoopsTpl->display($helper->path('templates/admin/extgallery_admin_albums.tpl'));

require_once __DIR__ . '/admin_footer.php';
