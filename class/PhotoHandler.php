<?php declare(strict_types=1);

namespace XoopsModules\Extgallery;

/**
 * ExtGallery Class Manager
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

use Criteria;
use CriteriaCompo;
use XoopsDatabase;
use XoopsModules\Extgallery;
use XoopsModules\Extgallery\Helper;

/**
 * Class PhotoHandler
 */
class PhotoHandler extends Extgallery\PersistableObjectHandler
{

    /**
     * @param \XoopsDatabase|null $db
     * @param                     $type
     */
    public function __construct(XoopsDatabase $db, $type)
    {
        parent::__construct($db, 'extgallery_' . $type . 'photo', \ucfirst($type) . 'Photo', 'photo_id');
    }

    /**
     * @param $data
     *
     * @return bool
     */
    public function createPhoto($data)
    {
        $photo = $this->create();
        $photo->setVars($data);

        return $this->insert($photo, true);
    }

    /**
     * @param $photoId
     * @param $data
     *
     * @return bool
     */
    public function modifyPhoto($photoId, $data)
    {
        $photo = $this->get($photoId);
        $photo->setVars($data);

        $saved = $this->insert($photo, true);
        $this->settle($photo);

        return $saved;
    }

    /**
     * @param $photo
     */
    public function deletePhoto($photo)
    {
        if ('' == $photo->getVar('photo_serveur')) {
            $this->deleteFile($photo);
        }
        $this->deleteById($photo->getVar('photo_id'), true);
        $module = Extgallery\Helper::getInstance()->getModule();
        \xoops_comment_delete($module->getVar('mid'), $photo->getVar('photo_id'));
    }

    /**
     * Shows a photo that was waiting, and tells the subscribers.
     */
    public function approve($photo): void
    {
        if ($photo->getVar('photo_approved')) {
            return;
        }
        $photo->setVar('photo_approved', 1);
        $this->insert($photo, true);
        $this->settle($photo);
        $this->announce($photo);
    }

    /**
     * @param $catId
     */
    public function deletePhotoByCat($catId)
    {
        $criteria = new Criteria('cat_id', $catId);
        $photos   = $this->getObjects($criteria);
        foreach ($photos as $photo) {
            $this->deletePhoto($photo);
        }
    }

    public function deleteFile()
    {
        exit('deleteFile() method must be defined on sub classes');
    }

    /**
     * @param $photoId
     *
     * @return bool
     */
    public function getPhoto($photoId)
    {
        $criteria = new CriteriaCompo();
        $criteria->add(new Criteria('photo_id', $photoId));
        $criteria->add(new Criteria('photo_approved', 1));

        $photo = $this->getObjects($criteria);
        if (1 != \count($photo)) {
            return false;
        }

        return $photo[0];
    }

    /**
     * @param $cat
     *
     * @return int
     */
    public function nbPhoto($cat)
    {
        $criteria = new Criteria('cat_id', $cat->getVar('cat_id'));

        return $this->getCount($criteria);
    }

    /**
     * @param $catId
     *
     * @return array
     */
    public function getAlbumPhoto($catId)
    {
        $criteria = new Criteria('cat_id', $catId);
        $criteria->setSort('photo_weight, photo_id');
        $criteria->setOrder('ASC');

        return $this->getObjects($criteria);
    }

    /**
     * @param $category
     *
     * @return array
     */
    public function getCatPhoto($category)
    {
        $catHandler = Extgallery\Helper::getInstance()->getHandler('PublicCategory');

        $criteria = new CriteriaCompo();
        $criteria->add(new Criteria('nleft', $category->getVar('nleft'), '>='));
        $criteria->add(new Criteria('nright', $category->getVar('nright'), '<='));

        $cats = $catHandler->getObjects($criteria);

        $count = \count($cats);
        if ($count > 0) {
            $categoryIds = array_map(static fn ($cat): int => (int) $cat->getVar('cat_id'), $cats);
            $criteria = new Criteria('cat_id', $categoryIds, 'IN');
        } else {
            $criteria = new Criteria('cat_id', [0], 'IN');
        }

        return $this->getObjects($criteria);
    }

    /**
     * @param $photoId
     *
     * @return bool
     */
    public function updateHits($photoId)
    {
        $criteria = new Criteria('photo_id', $photoId);

        return $this->updateCounter('photo_hits', $criteria);
    }

    /**
     * @param $photoId
     *
     * @return bool
     */
    public function updateNbRating($photoId)
    {
        $criteria = new Criteria('photo_id', $photoId);

        return $this->updateCounter('photo_nbrating', $criteria);
    }

    /**
     * @param $photoId
     *
     * @return bool
     */
    public function updateDownload($photoId)
    {
        $criteria = new Criteria('photo_id', $photoId);

        return $this->updateCounter('photo_download', $criteria);
    }

    public function getAllSize()
    {
        exit('getAllSize() method must be defined on sub classes');
    }

    /**
     * @return string the folder of the pictures, with a slash at the end
     */
    public function getUploadPhotoPath()
    {
        exit('getUploadPhotoPath() method must be defined on sub classes');
    }

    /**
     * Adds one photo to an album: checks it, makes the sizes and stores it.
     *
     * @param string               $source     the file on the server; it is not removed
     * @param string               $clientName the name the file had on the computer of the visitor
     * @param array<string, mixed> $data       photo_title, photo_desc, photo_extra
     *
     * @throws \RuntimeException with a text for the visitor
     */
    public function addPhoto(string $source, string $clientName, int $catId, array $data = []): Extgallery\PublicPhoto
    {
        $helper = Helper::getInstance();
        $limit  = (int)$helper->getConfig('max_photosize');
        if ($limit > 0 && \filesize($source) > $limit) {
            throw new \RuntimeException(\sprintf(\_MD_EXTGALLERY_ERR_SIZE, \round($limit / 1048576, 1)));
        }
        $extension = Extgallery\ImageFile::extensionOf($source) ?? throw new \RuntimeException(\_MD_EXTGALLERY_ERR_TYPE);
        $plain     = (string)\pathinfo($clientName, \PATHINFO_FILENAME);
        $base      = \substr(\trim((string)\preg_replace('/[^a-zA-Z0-9]+/', '-', $plain), '-'), 0, 60) ?: 'photo';
        // nobody can guess the address of a photo from its name
        $name = $base . '_' . \bin2hex(\random_bytes(8)) . '.' . $extension;
        $vars = $this->makePictures($source, $name);

        $original = '';
        if ($helper->getConfig('save_original')) {
            $original = \bin2hex(\random_bytes(16)) . '.' . $extension;
            if (!\copy($source, $this->getPrivatePhotoPath() . 'original/' . $original)) {
                $original = '';
            }
        }

        $user  = ($GLOBALS['xoopsUser'] ?? null) instanceof \XoopsUser ? $GLOBALS['xoopsUser'] : '';
        $title = \trim((string)($data['photo_title'] ?? ''));
        /** @var Extgallery\PublicPhoto $photo */
        $photo = $this->create();
        $photo->setVars($vars + [
            'cat_id'          => $catId,
            'photo_title'     => \mb_substr('' !== $title ? $title : \trim((string)\preg_replace('/[_\-\s]+/', ' ', $plain)), 0, 150),
            'photo_desc'      => (string)($data['photo_desc'] ?? ''),
            'photo_extra'     => (string)($data['photo_extra'] ?? ''),
            'photo_name'      => $name,
            'photo_orig_name' => $original,
            'uid'             => $user instanceof \XoopsUser ? (int)$user->getVar('uid') : 0,
            'photo_date'      => \time(),
            'photo_approved'  => (int)Extgallery\PublicPermHandler::getInstance()->isAllowed($user, 'public_autoapprove', $catId),
            'photo_weight'    => $this->nextPosition($catId),
            'dohtml'          => (int)$helper->getConfig('allow_html'),
        ]);
        if (!$this->insert($photo, true)) {
            $this->deleteFile($photo);
            throw new \RuntimeException(\_MD_EXTGALLERY_ERR_SAVE);
        }
        if (!$photo->getVar('photo_id')) {
            $photo->assignVar('photo_id', (int)$this->db->getInsertId());
        }
        $photo->unsetNew();
        $this->settle($photo);
        $helper->getHandler('PublicCategory')->refreshCounters();
        $this->announce($photo);

        return $photo;
    }

    /**
     * Makes the large, the medium and the small picture of a photo.
     *
     * @return array{photo_havelarge: int, photo_res_x: int, photo_res_y: int, photo_size: float}
     */
    public function makePictures(string $source, string $name): array
    {
        $helper    = Helper::getInstance();
        $path      = $this->getPrivatePhotoPath(); // settle() puts them into the open folder when everybody may see them
        $image     = Extgallery\ImageFile::open($source);
        $width     = \max(100, (int)$helper->getConfig('medium_width'));
        $height    = \max(100, (int)$helper->getConfig('medium_heigth'));
        $medium    = $image->fitted($width, $height);
        $file      = $path . 'medium/' . $name;
        $best      = $medium;
        $haveLarge = $helper->getConfig('save_large') && ($image->width() > $width || $image->height() > $height);

        $medium->fitted((int)$helper->getConfig('thumb_width'), (int)$helper->getConfig('thumb_heigth'))
               ->save($path . 'thumb/thumb_' . $name, (int)$helper->getConfig('thumb_quality'));
        if ($helper->getConfig('enable_medium_watermark')) {
            $this->mark($medium);
        }
        $medium->save($file, (int)$helper->getConfig('medium_quality'));
        if ($haveLarge) {
            $best = $image->fitted(4096, 4096);
            if ($helper->getConfig('enable_large_watermark')) {
                $this->mark($best);
            }
            $file = $path . 'large/large_' . $name;
            $best->save($file, 90);
        }

        return [
            'photo_havelarge' => (int)$haveLarge,
            'photo_res_x'     => $best->width(),
            'photo_res_y'     => $best->height(),
            'photo_size'      => \round((int)\filesize($file) / 1024, 2),
        ];
    }

    /**
     * Makes the small pictures of an album again, for example after the size was changed.
     *
     * @return int number of photos
     */
    public function rebuildThumbnail(int $catId): int
    {
        $helper = Helper::getInstance();
        $done   = 0;
        foreach ($this->getAlbumPhoto($catId) as $photo) {
            $name = (string)$photo->getVar('photo_name', 'n');
            $file = $this->filePath($photo, 'medium');
            if ('' !== (string)$photo->getVar('photo_serveur') || '' === $file) {
                continue;
            }
            Extgallery\ImageFile::open($file)
                ->fitted((int)$helper->getConfig('thumb_width'), (int)$helper->getConfig('thumb_heigth'))
                ->save(\dirname($file, 2) . '/thumb/thumb_' . $name, (int)$helper->getConfig('thumb_quality'));
            ++$done;
        }

        return $done;
    }

    /**
     * @param string $size thumb, medium or large
     */
    public function pictureUrl(Extgallery\Photo $photo, string $size): string
    {
        $prefix = ['thumb' => 'thumb_', 'large' => 'large_'][$size] ?? '';
        $server = (string)$photo->getVar('photo_serveur', 'n');
        $folder = '' !== $server ? $server : \XOOPS_UPLOAD_URL . '/extgallery/public-photo/' . $size . '/';

        return \htmlspecialchars($folder . $prefix . $photo->getVar('photo_name', 'n'), \ENT_QUOTES);
    }

    /**
     * The first photo of an album or of the albums below it that the visitor may see.
     */
    public function firstPhotoBelow(Extgallery\Category $album): ?Extgallery\Photo
    {
        /** @var Extgallery\PublicCategoryHandler $catHandler */
        $catHandler = Helper::getInstance()->getHandler('PublicCategory');
        $criteria   = new CriteriaCompo($catHandler->getCatRestrictCriteria());
        $ids        = \array_map(static fn($cat): int => (int)$cat->getVar('cat_id'), $catHandler->getDescendants($album->getVar('cat_id'), true));
        $criteria->add(new Criteria('cat_id', $ids ?: [0], 'IN'));
        $criteria->add(new Criteria('photo_approved', 1));
        $criteria->setSort('photo_weight, photo_id');
        $criteria->setLimit(1);
        $photos = $this->getObjects($criteria);

        return $photos[0] ?? null;
    }

    /**
     * The photos of an album in the order a visitor chose.
     *
     * @param Criteria|CriteriaCompo $where
     *
     * @return Extgallery\Photo[]
     */
    public function getSorted(\CriteriaElement $where, string $sort, int $start, int $limit): array
    {
        [$field, $order] = $this->sorting($sort);
        $criteria = new CriteriaCompo($where);
        $criteria->add(new Criteria('photo_approved', 1));
        $criteria->setSort($field);
        $criteria->setOrder($order);
        $criteria->setStart($start);
        $criteria->setLimit($limit);

        return $this->getObjects($criteria);
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function sorting(string $sort): array
    {
        return match ($sort) {
            'newest' => ['photo_date', 'DESC'],
            'oldest' => ['photo_date', 'ASC'],
            'title'  => ['photo_title', 'ASC'],
            'views'  => ['photo_hits', 'DESC'],
            'rating' => ['photo_rating', 'DESC'],
            default  => ['photo_weight, photo_date', 'DESC' === Helper::getInstance()->getConfig('display_set_order') ? 'DESC' : 'ASC'],
        };
    }

    private function nextPosition(int $catId): int
    {
        // an album that was never put in order stays without positions
        $last = (int)$this->getMax(new Criteria('cat_id', $catId), 'photo_weight');

        return $last > 0 ? $last + 1 : 0;
    }

    private function mark(Extgallery\ImageFile $image): void
    {
        $helper = Helper::getInstance();
        $user   = $GLOBALS['xoopsUser'] ?? null;
        $text   = 0 === (int)$helper->getConfig('watermark_type') && $user instanceof \XoopsUser
            ? (string)$user->getVar('uname', 'n')
            : (string)$helper->getConfig('watermark_text');
        $image->mark(
            $text,
            \XOOPS_ROOT_PATH . '/modules/extgallery/assets/fonts/' . \basename((string)$helper->getConfig('watermark_font')),
            (int)$helper->getConfig('watermark_fontsize'),
            (string)$helper->getConfig('watermark_color'),
            (string)$helper->getConfig('watermark_position'),
            (int)$helper->getConfig('watermark_padding')
        );
    }

    /**
     * Tells the subscribers. Photos that the same person adds one after another count as one message.
     */
    public function announce(Extgallery\Photo $photo): void
    {
        $criteria = new CriteriaCompo(new Criteria('cat_id', $photo->getVar('cat_id')));
        $criteria->add(new Criteria('uid', $photo->getVar('uid')));
        $criteria->add(new Criteria('photo_date', \time() - 900, '>'));
        $criteria->add(new Criteria('photo_approved', $photo->getVar('photo_approved')));
        $criteria->add(new Criteria('photo_id', $photo->getVar('photo_id'), '<'));
        if ($this->getCount($criteria) > 0) {
            return;
        }
        $album = Helper::getInstance()->getHandler('PublicCategory')->get($photo->getVar('cat_id'));
        $tags  = ['X_ITEM_CAT' => $album->getVar('cat_name'), 'X_ITEM_NBPHOTO' => 1];
        /** @var \XoopsNotificationHandler $notificationHandler */
        $notificationHandler = \xoops_getHandler('notification');
        if ($photo->getVar('photo_approved')) {
            $tags['X_ITEM_URL'] = \XOOPS_URL . '/modules/extgallery/public-album.php?id=' . $photo->getVar('cat_id');
            $notificationHandler->triggerEvent('global', 0, 'new_photo', $tags);
            $notificationHandler->triggerEvent('album', $photo->getVar('cat_id'), 'new_photo_album', $tags);
        } else {
            $tags['X_ITEM_URL'] = \XOOPS_URL . '/modules/extgallery/admin/photo.php?show=waiting';
            $notificationHandler->triggerEvent('global', 0, 'new_photo_pending', $tags);
        }
    }

    /**
     * The photos of an album in its own order, for the way to the previous and the next one.
     *
     * @return int[]
     */
    public function idsInOrder(int $catId): array
    {
        [$field, $order] = $this->sorting('position');
        $result = $this->db->query(\sprintf('SELECT photo_id FROM `%s` WHERE cat_id = %d AND photo_approved = 1 ORDER BY %s %s', $this->table, $catId, $field, $order));
        $ids    = [];
        while ($this->db->isResultSet($result) && ($row = $this->db->fetchRow($result))) {
            $ids[] = (int)$row[0];
        }

        return $ids;
    }

    /**
     * @param $queryArray
     * @param $condition
     * @param $limit
     * @param $start
     * @param $userId
     *
     * @return array
     */
    public function getSearchedPhoto($queryArray, $condition, $limit, $start, $userId)
    {
        $criteria = new CriteriaCompo();
        if ($userId > 0) {
            $criteria->add(new Criteria('uid', $userId));
        }
        $criteria->add(new Criteria('photo_approved', 1));
        $criteria->add(Extgallery\Helper::getInstance()->getHandler('PublicCategory')->getCatRestrictCriteria());
        if ($queryArray && \is_array($queryArray)) {
            $subCriteria = new CriteriaCompo();
            foreach ($queryArray as $keyWord) {
                $keyWordCriteria = new CriteriaCompo();
                $keyWordCriteria->add(new Criteria('photo_title', '%' . $keyWord . '%', 'LIKE'));
                $keyWordCriteria->add(new Criteria('photo_desc', '%' . $keyWord . '%', 'LIKE'), 'OR');
                $keyWordCriteria->add(new Criteria('photo_name', '%' . $keyWord . '%', 'LIKE'), 'OR');
                $subCriteria->add($keyWordCriteria, $condition);
                unset($keyWordCriteria);
            }
            $criteria->add($subCriteria);
        }
        $criteria->setStart($start);
        $criteria->setLimit($limit);
        $criteria->setSort('photo_date');

        $photos = $this->getObjects($criteria);

        $ret = [];
        foreach ($photos as $photo) {
            if ($photo->getVar('photo_title')) {
                $title = $photo->getVar('photo_title');
            } else {
                $title = $photo->getVar('photo_desc');
            }
            $data  = [
                'image' => 'assets/images/extgallery-posticon.gif',
                'link'  => 'public-photo.php?photoId=' . $photo->getVar('photo_id'),
                'title' => $title,
                'time'  => $photo->getVar('photo_date'),
                'uid'   => $photo->getVar('uid'),
            ];
            $ret[] = $data;
        }

        return $ret;
    }

    /**
     * @param $criteria
     * @param $data
     */
    public function addInCriteria($criteria, $data)
    {
        $count = \count($data);
        if ($count > 0) {
            $criteria->add(new Criteria('cat_id', array_map('intval', $data), 'IN'));
        }
    }

    /**
     * @param $param
     *
     * @return array
     */
    public function getRandomPhoto($param)
    {
        $catHandler = Extgallery\Helper::getInstance()->getHandler('PublicCategory');
        $criteria   = new CriteriaCompo();
        if (false !== $catHandler->getCatRestrictCriteria()) {
            $criteria->add($catHandler->getCatRestrictCriteria());
        }
        $criteria->add(new Criteria('photo_approved', 1));
        $this->addInCriteria($criteria, $param['cat']);
        $criteria->setSort('RAND()');
        $criteria->setLimit($param['limit']);

        return $this->getObjects($criteria);
    }

    /**
     * @param $param
     *
     * @return array
     */
    public function getLastPhoto($param)
    {
        $catHandler = Extgallery\Helper::getInstance()->getHandler('PublicCategory');

        $criteria = new CriteriaCompo();
        $criteria->add($catHandler->getCatRestrictCriteria());
        $criteria->add(new Criteria('photo_approved', 1));
        $this->addInCriteria($criteria, $param['cat']);
        $criteria->setSort('photo_date');
        $criteria->setOrder('DESC');
        $criteria->setLimit($param['limit']);

        return $this->getObjects($criteria);
    }

    /**
     * @param $param
     *
     * @return array
     */
    public function getTopViewPhoto($param)
    {
        $catHandler = Extgallery\Helper::getInstance()->getHandler('PublicCategory');

        $criteria = new CriteriaCompo();
        $criteria->add($catHandler->getCatRestrictCriteria());
        $criteria->add(new Criteria('photo_approved', 1));
        $this->addInCriteria($criteria, $param['cat']);
        $criteria->setSort('photo_hits');
        $criteria->setOrder('DESC');
        $criteria->setLimit($param['limit']);

        return $this->getObjects($criteria);
    }

    /**
     * @param $param
     *
     * @return array
     */
    public function getTopRatedPhoto($param)
    {
        $catHandler = Extgallery\Helper::getInstance()->getHandler('PublicCategory');

        $criteria = new CriteriaCompo();
        $criteria->add($catHandler->getCatRestrictCriteria());
        $criteria->add(new Criteria('photo_approved', 1));
        $this->addInCriteria($criteria, $param['cat']);
        $criteria->setSort('photo_rating');
        $criteria->setOrder('DESC');
        $criteria->setLimit($param['limit']);

        return $this->getObjects($criteria);
    }

    /**
     * @return mixed
     */
    public function getInsertId()
    {
        return $this->db->getInsertId();
    }
}
