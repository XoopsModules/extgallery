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
 * The photos of the albums: order, approval, moving, deleting, import
 *
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 */

use Xmf\Request;
use XoopsModules\Extgallery\{GalleryView, Helper};

require_once __DIR__ . '/admin_header.php';
$helper  = Helper::getInstance();
$view    = new GalleryView($helper);
$photos  = $helper->getHandler('PublicPhoto');
$albums  = $helper->getHandler('PublicCategory');
$albumId = Request::getInt('cat_id', 0);
$waiting = 'waiting' === Request::getCmd('show', '');
$here    = 'photo.php?' . ($waiting ? 'show=waiting' : 'cat_id=' . $albumId);
$batch   = \dirname(__DIR__) . '/batch/';
$inBatch = array_values(array_filter(glob($batch . '*') ?: [], static fn(string $f): bool => (bool)preg_match('/\.(jpe?g|png|gif|webp)$/i', $f)));

$isAlbum = static function (int $id) use ($albums): bool {
    $album = $id > 0 ? $albums->get($id) : null;

    return $album && !$album->isNew() && 1 === (int)$album->getVar('nright') - (int)$album->getVar('nleft');
};

if ('POST' === Request::getMethod()) {
    if (!$GLOBALS['xoopsSecurity']->check()) {
        redirect_header($here, 3, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()));
    }
    $op     = Request::getCmd('op', '', 'POST');
    $ids    = array_values(array_filter(array_map('intval', Request::getArray('photo', [], 'POST'))));
    $chosen = $ids ? $photos->getObjects(new \Criteria('photo_id', $ids, 'IN')) : [];
    $report = '';

    if ('order' === $op) {
        $position = 0;
        foreach (array_map('intval', Request::getArray('order', [], 'POST')) as $photoId) {
            $where = new \CriteriaCompo(new \Criteria('photo_id', $photoId));
            $where->add(new \Criteria('cat_id', $albumId));
            $photos->updateFieldValue('photo_weight', (string)++$position, $where);
        }
        redirect_header($here, 2, _AM_EXTGALLERY_G_ORDER_SAVED);
    }
    if ('thumbs' === $op) {
        redirect_header($here, 3, sprintf(_AM_EXTGALLERY_G_THUMBS_DONE, $photos->rebuildThumbnail($albumId)));
    }
    if ('import' === $op) {
        if (!$isAlbum($albumId)) {
            redirect_header($here, 3, _MD_EXTGALLERY_NOT_AN_ALBUM);
        }
        $done   = 0;
        $errors = [];
        foreach (array_slice($inBatch, 0, 20) as $file) {
            try {
                $photos->addPhoto($file, basename($file), $albumId);
                unlink($file);
                ++$done;
            } catch (\RuntimeException $e) {
                $errors[] = htmlspecialchars(basename($file), ENT_QUOTES) . ': ' . $e->getMessage();
            }
        }
        redirect_header($here, $errors ? 8 : 3, implode('<br>', [sprintf(_AM_EXTGALLERY_G_IMPORTED, $done), ...$errors]));
    }
    if (!$chosen) {
        redirect_header($here, 3, _AM_EXTGALLERY_G_NOTHING);
    }
    if ('delete' === $op && !Request::getInt('sure', 0, 'POST')) {
        $moduleWorkspace->header();
        $moduleWorkspace->navigation($adminObject, basename(__FILE__));
        $xoopsTpl->assign('photos', $view->photos($chosen));
        $xoopsTpl->assign('question', sprintf(_AM_EXTGALLERY_G_DELETE_SURE, count($chosen)));
        $xoopsTpl->assign('back', $here);
        $xoopsTpl->assign('token', $GLOBALS['xoopsSecurity']->getTokenHTML());
        $xoopsTpl->display($helper->path('templates/admin/extgallery_admin_delete.tpl'));
        require_once __DIR__ . '/admin_footer.php';
        exit;
    }
    $target = Request::getInt('target', 0, 'POST');
    if ('move' === $op && !$isAlbum($target)) {
        redirect_header($here, 3, _MD_EXTGALLERY_NOT_AN_ALBUM);
    }
    foreach ($chosen as $photo) {
        match ($op) {
            'approve' => $photos->approve($photo),
            'move'    => $photos->modifyPhoto($photo->getVar('photo_id'), ['cat_id' => $target, 'photo_weight' => 0]),
            'delete'  => $photos->deletePhoto($photo),
            default   => redirect_header($here, 3, _NOPERM),
        };
    }
    $albums->refreshCounters();
    redirect_header($here, 3, sprintf(_AM_EXTGALLERY_G_DONE, count($chosen)));
}

$moduleWorkspace->header();
$moduleWorkspace->navigation($adminObject, basename(__FILE__));

$where = new \CriteriaCompo($waiting ? new \Criteria('photo_approved', 0) : new \Criteria('cat_id', $albumId));
$where->setSort('photo_weight, photo_date');
$where->setOrder('DESC' === $helper->getConfig('display_set_order') ? 'DESC' : 'ASC');
$options = [];
foreach ($albums->getTree() as $album) {
    $options[] = [
        'id'     => (int)$album->getVar('cat_id'),
        'name'   => str_repeat('– ', max(0, (int)$album->getVar('nlevel') - 1)) . $album->getVar('cat_name'),
        'photos' => (int)$album->getVar('cat_nb_photo'),
        'group'  => 1 !== (int)$album->getVar('nright') - (int)$album->getVar('nleft'),
    ];
}
$xoopsTpl->assign('css', $helper->url('assets/css/extgallery.css'));
$xoopsTpl->assign('js', $helper->url('assets/js/extgallery.js'));
$xoopsTpl->assign('albums', $options);
$xoopsTpl->assign('albumId', $albumId);
$xoopsTpl->assign('waiting', $waiting);
$xoopsTpl->assign('number', $photos->getCount(new \Criteria('photo_approved', 0)));
$xoopsTpl->assign('photos', $waiting || $albumId ? $view->photos($photos->getObjects($where)) : []);
$xoopsTpl->assign('import', $albumId && $inBatch ? sprintf(_AM_EXTGALLERY_G_IMPORT_HELP, count($inBatch), 'modules/extgallery/batch') : '');
$xoopsTpl->assign('action', $here);
$xoopsTpl->assign('token', $GLOBALS['xoopsSecurity']->getTokenHTML());
$xoopsTpl->display($helper->path('templates/admin/extgallery_admin_photos.tpl'));

require_once __DIR__ . '/admin_footer.php';
