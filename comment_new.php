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
 * @author      Zoullou (https://www.zoullou.net)
 */

use Xmf\Request;
use XoopsModules\Extgallery;

require_once \dirname(__DIR__, 2) . '/mainfile.php';

$com_itemid = Request::getInt('com_itemid', 0, 'GET');
if ($com_itemid > 0) {
    /** @var Extgallery\PublicPhotoHandler $photoHandler */
    $photoHandler = Extgallery\Helper::getInstance()->getHandler('PublicPhoto');
    /** @var Extgallery\Photo $photo */
    $photo = $photoHandler->getPhoto($com_itemid);
    if (!$photo || !Extgallery\PublicPermHandler::getInstance()->isAllowed($GLOBALS['xoopsUser'], 'public_access', $photo->getVar('cat_id'))) {
        redirect_header('index.php', 3, _NOPERM);
    }
    if ($photo->getVar('photo_title')) {
        $title = $photo->getVar('photo_title');
    } else {
        $title = $photo->getVar('photo_desc');
    }
    $com_replytitle = $title;
    require XOOPS_ROOT_PATH . '/include/comment_new.php';
}
