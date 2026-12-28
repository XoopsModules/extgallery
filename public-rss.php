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
 * @author      Voltan (djvoltan@gmail.com)
 */

use Xmf\Request;
use XoopsModules\Extgallery;

require_once __DIR__ . '/header.php';
require_once XOOPS_ROOT_PATH . '/header.php';

error_reporting(0);
$GLOBALS['xoopsLogger']->activated = false;

require_once XOOPS_ROOT_PATH . '/class/template.php';
if (function_exists('mb_http_output')) {
    mb_http_output('pass');
}

$catId = Request::getInt('id', 0, 'GET');
/** @var Extgallery\PublicCategoryHandler $catHandler */
$catHandler = Extgallery\Helper::getInstance()->getHandler('PublicCategory');
/** @var Extgallery\PublicPhotoHandler $photoHandler */
$photoHandler = Extgallery\Helper::getInstance()->getHandler('PublicPhoto');
$catObj       = $catHandler->getCat($catId);

$permHandler = Extgallery\PublicPermHandler::getInstance();
if (0 != $catId && (null === $catObj || !$permHandler->isAllowed($GLOBALS['xoopsUser'], 'public_access', $catId))) {
    http_response_code(404);
    exit;
}

header('Content-Type:text/xml; charset=' . _CHARSET);
$xoopsTpl          = new \XoopsTpl();
$xoopsTpl->caching = 2;
$xoopsTpl->xoops_setCacheTime($helper->getConfig('timecache_rss') * 60);
$myts = \MyTextSanitizer::getInstance();
// one copy for each category and each set of groups
$groups = $GLOBALS['xoopsUser'] instanceof \XoopsUser ? $GLOBALS['xoopsUser']->getGroups() : [XOOPS_GROUP_ANONYMOUS];
sort($groups);
$cacheId = 'extgallery_rss|' . $catId . '|' . implode('-', array_map('intval', $groups));
if (!$xoopsTpl->isCached('db:extgallery_public-rss.tpl', $cacheId)) {
    $channel_category = $xoopsModule->getVar('dirname');
    // Check if ML Hack is installed, and if yes, parse the $content in formatForML
    if (method_exists($myts, 'formatForML')) {
        $xoopsConfig['sitename'] = $myts->formatForML($xoopsConfig['sitename']);
        $xoopsConfig['slogan']   = $myts->formatForML($xoopsConfig['slogan']);
        $channel_category        = $myts->formatForML($channel_category);
    }

    $xoopsTpl->assign('channel_charset', _CHARSET);
    $xoopsTpl->assign('channel_title', htmlspecialchars($xoopsConfig['sitename'], ENT_QUOTES | ENT_HTML5));
    $xoopsTpl->assign('channel_link', EXTGALLERY_URL);
    $xoopsTpl->assign('channel_desc', htmlspecialchars($xoopsConfig['slogan'], ENT_QUOTES | ENT_HTML5));
    $xoopsTpl->assign('channel_lastbuild', formatTimestamp(time(), 'rss'));
    $xoopsTpl->assign('channel_webmaster', $xoopsConfig['adminmail']);
    $xoopsTpl->assign('channel_editor', $xoopsConfig['adminmail']);

    if (0 != $catId) {
        $channel_category .= ' > ' . $catObj->getVar('cat_name');
        $categories       = [$catId];
    } else {
        $categories = [];
    }

    $xoopsTpl->assign('channel_category', htmlspecialchars($channel_category, ENT_QUOTES | ENT_HTML5));
    $xoopsTpl->assign('channel_generator', $xoopsModule->getVar('dirname'));
    $xoopsTpl->assign('channel_language', _LANGCODE);
    $xoopsTpl->assign('image_url', XOOPS_URL . $helper->getConfig('logo_rss'));
    $dimention = getimagesize(XOOPS_ROOT_PATH . $helper->getConfig('logo_rss'));

    if (empty($dimention[0])) {
        $width  = 140;
        $height = 140;
    } else {
        $width        = ($dimention[0] > 140) ? 140 : $dimention[0];
        $dimention[1] = $dimention[1] * $width / $dimention[0];
        $height       = ($dimention[1] > 140) ? $dimention[1] * $dimention[0] / 140 : $dimention[1];
    }

    $xoopsTpl->assign('image_width', $width);
    $xoopsTpl->assign('image_height', $height);

    $param = [
        'limit' => $helper->getConfig('perpage_rss'),
        'cat'   => $categories,
    ];

    $last   = $photoHandler->getLastPhoto($param);
    $photos = $photoHandler->objectToArray($last);
    foreach ($last as $i => $photo) {
        $photos[$i]['picture'] = $photoHandler->pictureUrl($photo, 'medium');
    }
    $xoopsTpl->assign('photos', $photos);
}
$xoopsTpl->display('db:extgallery_public-rss.tpl', $cacheId);
