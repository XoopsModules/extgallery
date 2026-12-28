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
 * Changing or deleting one photo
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
$albums  = $helper->getHandler('PublicCategory');
$photoId = Request::getInt('id', 0, 'GET');
$photo   = $photoId > 0 ? $photos->get($photoId) : null;
if (!$photo || $photo->isNew() || !$view->mayEdit()) {
    redirect_header('index.php', 3, _NOPERM);
}
$albumId = (int)$photo->getVar('cat_id');
$delete  = 'delete' === Request::getCmd('op', 'edit', 'GET');
$withTag = $helper->getConfig('usetag') && xoops_isActiveModule('tag') && class_exists(\XoopsModules\Tag\FormTag::class);

if ('POST' === Request::getMethod()) {
    if (!$GLOBALS['xoopsSecurity']->check()) {
        redirect_header('public-photo.php?photoId=' . $photoId, 3, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()));
    }
    if ($delete) {
        $photos->deletePhoto($photo);
        $albums->refreshCounters();
        redirect_header('public-album.php?id=' . $albumId, 3, _MD_EXTGALLERY_DELETED);
    }
    $target = Request::getInt('cat_id', $albumId, 'POST');
    $album  = $albums->get($target);
    if (!$album || $album->isNew() || 1 !== (int)$album->getVar('nright') - (int)$album->getVar('nleft')) {
        redirect_header('public-modify.php?op=edit&id=' . $photoId, 3, _MD_EXTGALLERY_NOT_AN_ALBUM);
    }
    $data = [
        'cat_id'      => $target,
        'photo_title' => mb_substr(Request::getString('photo_title', '', 'POST'), 0, 150),
        'photo_desc'  => Request::getText('photo_desc', '', 'POST'),
    ];
    if ($helper->getConfig('display_extra_field')) {
        $data['photo_extra'] = Request::getText('photo_extra', '', 'POST');
    }
    $photos->modifyPhoto($photoId, $data);
    $albums->refreshCounters();
    if ($withTag) {
        \XoopsModules\Tag\Helper::getInstance()->getHandler('Tag')->updateByItem(Request::getString('tag', '', 'POST'), $photoId, 'extgallery', 0);
    }
    redirect_header($photo->getVar('photo_approved') ? 'public-photo.php?photoId=' . $photoId : 'admin/photo.php?show=waiting', 3, _MD_EXTGALLERY_PHOTO_UPDATED);
}

require_once XOOPS_ROOT_PATH . '/header.php';
GalleryView::assets($xoTheme);
$card = $view->photo($photo);
if ($delete) {
    xoops_confirm(['ok' => 1], 'public-modify.php?op=delete&id=' . $photoId, _DELETE . ': ' . $card['title'] . '?', _DELETE);
} else {
    require_once XOOPS_ROOT_PATH . '/class/xoopsformloader.php';
    echo '<p><img src="' . $card['medium'] . '" alt="" style="max-width:100%;max-height:18rem"></p>';
    $form = new \XoopsThemeForm(_MD_EXTGALLERY_MODIFY_PHOTO, 'edit_photo', 'public-modify.php?op=edit&id=' . $photoId, 'post', true);
    $form->addElement(new \XoopsFormText(_MD_EXTGALLERY_PHOTO_TITLE, 'photo_title', 50, 150, $photo->getVar('photo_title', 'e')));
    $form->addElement(new \XoopsFormLabel(_MD_EXTGALLERY_ALBUM, $albums->getLeafSelect('cat_id', false, $albumId)));
    $form->addElement(new \XoopsFormDhtmlTextArea(_MD_EXTGALLERY_DESC, 'photo_desc', $photo->getVar('photo_desc', 'e'), 8));
    if ($helper->getConfig('display_extra_field')) {
        $form->addElement(new \XoopsFormTextArea(_MD_EXTGALLERY_EXTRA_INFO, 'photo_extra', $photo->getVar('photo_extra', 'e')));
    }
    if ($withTag) {
        $form->addElement(new \XoopsModules\Tag\FormTag('tag', 60, 255, $photoId, 0));
    }
    $form->addElement(new \XoopsFormButton('', 'submit', _MD_EXTGALLERY_SAVE, 'submit'));
    $form->display();
}
require_once XOOPS_ROOT_PATH . '/footer.php';
