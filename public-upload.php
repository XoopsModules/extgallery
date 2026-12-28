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
 * Adding photos: many at once with scripts, or with a plain form
 *
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 */

use Xmf\Request;
use XoopsModules\Extgallery\{GalleryView, Helper};

require_once __DIR__ . '/header.php';
$helper  = Helper::getInstance();
$view    = new GalleryView($helper);
$albumId = $view->uploadAlbum(Request::getInt('id', 0, 'GET'));
if (!$albumId) {
    redirect_header('index.php', 3, _MD_EXTGALLERY_NOPERM);
}

if ('POST' === Request::getMethod()) {
    $byScript = 1 === Request::getInt('script', 0, 'POST');
    $target   = Request::getInt('cat_id', 0, 'POST');
    $results  = [];
    $error    = '';
    $files    = $_FILES['photos'] ?? null;
    $album    = $view->may('public_upload', $target) ? $helper->getHandler('PublicCategory')->getCat($target) : null;
    // the script sends one photo after another with the same token
    if (!$GLOBALS['xoopsSecurity']->check(!$byScript)) {
        $error = implode(' ', $GLOBALS['xoopsSecurity']->getErrors()) ?: _NOPERM;
    } elseif (!$album) {
        $error = _MD_EXTGALLERY_NOPERM;
    } elseif (1 !== (int)$album->getVar('nright') - (int)$album->getVar('nleft')) {
        $error = _MD_EXTGALLERY_NOT_AN_ALBUM;
    } elseif (!is_array($files['name'] ?? null)) {
        $error = _MD_EXTGALLERY_ERR_NOFILE;
    } else {
        foreach ($files['name'] as $i => $name) {
            if (UPLOAD_ERR_NO_FILE === $files['error'][$i]) {
                continue;
            }
            try {
                if (UPLOAD_ERR_OK !== $files['error'][$i] || !is_uploaded_file($files['tmp_name'][$i])) {
                    throw new \RuntimeException(_MD_EXTGALLERY_ERR_SERVER);
                }
                $photo     = $helper->getHandler('PublicPhoto')->addPhoto($files['tmp_name'][$i], (string)$name, $target, [
                    'photo_title' => $byScript ? Request::getString('photo_title', '', 'POST') : '',
                    'photo_desc'  => Request::getText('photo_desc', '', 'POST'),
                    'photo_extra' => $helper->getConfig('display_extra_field') ? Request::getText('photo_extra', '', 'POST') : '',
                ]);
                $waiting   = !$photo->getVar('photo_approved');
                $results[] = ['ok' => true, 'text' => $waiting ? _MD_EXTGALLERY_WAITING : _MD_EXTGALLERY_ADDED_OK];
            } catch (\RuntimeException $e) {
                $results[] = ['ok' => false, 'text' => $e->getMessage(), 'name' => (string)$name];
            }
        }
        $error = $results ? '' : _MD_EXTGALLERY_ERR_NOFILE;
    }

    if ($byScript) {
        $GLOBALS['xoopsLogger']->activated = false;
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($error ? ['ok' => false, 'text' => $error] : $results[0], JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE);
        exit;
    }
    $lines = $error ? [$error] : array_map(
        static fn(array $r): string => (isset($r['name']) ? htmlspecialchars($r['name'], ENT_QUOTES) . ': ' : '') . $r['text'],
        $results
    );
    redirect_header($error ? 'public-upload.php' : 'public-album.php?id=' . $target, 4, implode('<br>', array_unique($lines)));
}

$GLOBALS['xoopsOption']['template_main'] = 'extgallery_upload.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';
$view->begin(_MD_EXTGALLERY_ADD_PHOTOS, $view->path(0), $albumId);

$xoopsTpl->assign('eg', ['upload' => ''] + $xoopsTpl->getTemplateVars('eg'));

$server = min(array_filter([
    ini_parse_quantity((string)ini_get('upload_max_filesize')),
    ini_parse_quantity((string)ini_get('post_max_size')),
    (int)$helper->getConfig('max_photosize'),
]) ?: [2097152]);
$xoopsTpl->assign('albumSelect', $helper->getHandler('PublicCategory')->getLeafSelect('cat_id', false, $albumId, ' class="form-select form-control"', 'public_upload'));
$xoopsTpl->assign('maxBytes', $server);
$xoopsTpl->assign('maxText', sprintf(_MD_EXTGALLERY_LIMITS, round($server / 1048576, 1)));
$xoopsTpl->assign('token', $GLOBALS['xoopsSecurity']->getTokenHTML());

require_once XOOPS_ROOT_PATH . '/footer.php';
