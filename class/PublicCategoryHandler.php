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

use XoopsModules\Extgallery;

/**
 * Class Extgallery\PublicCategoryHandler
 */
class PublicCategoryHandler extends Extgallery\CategoryHandler
{
    /**
     * Extgallery\PublicCategoryHandler constructor.
     */
    public function __construct(?\XoopsDatabase $db = null)
    {
        parent::__construct($db, 'public');
    }

    /**
     * @param $data
     *
     * @return bool
     */
    public function createCat($data)
    {
        /** @var Extgallery\PublicCategory $cat */
        $cat = $this->create();
        $cat->setVars($data);

        if (!$this->hasValidParent($cat)) {
            return false;
        }

        $this->insert($cat, true);
        $this->rebuild();

        $criteria = new \CriteriaCompo();
        $criteria->setSort('cat_id');
        $criteria->setOrder('DESC');
        $criteria->setLimit(1);

        $cat = $this->getObjects($criteria);
        $cat = $cat[0];

        // the new album starts with the rights of the preset
        $rights   = \xoops_getHandler('groupperm');
        $moduleId = (int)$GLOBALS['xoopsModule']->getVar('mid');
        foreach (PublicPermHandler::RIGHTS as $right => $number) {
            foreach ($rights->getGroupIds('extgallery_public_mask', $number, $moduleId) as $group) {
                $rights->addRight($right, (int)$cat->getVar('cat_id'), (int)$group, $moduleId);
            }
        }

        return true;
    }

    /**
     * Deletes the album with its photos, the albums below it, and their rights.
     *
     * @param int $catId
     */
    public function deleteCat($catId): void
    {
        parent::deleteCat($catId);
        $rights   = \xoops_getHandler('groupperm');
        $moduleId = (int)Extgallery\Helper::getInstance()->getModule()->getVar('mid');
        foreach (\array_keys(PublicPermHandler::RIGHTS) as $right) {
            $rights->deleteByModule($moduleId, $right, (int)$catId);
        }
    }

    /**
     * @param \XoopsObject $cat
     *
     * @return bool
     */
    public function hasValidParent(?\XoopsObject $cat = null)
    {
        // Check if haven't photo in parent category (parent category isn't an album)
        $parentCat = $this->get($cat->getVar('cat_pid'));

        return !$this->_isAlbum($parentCat);
    }

    /**
     * @return Extgallery\PublicPermHandler
     */
    public function getPermHandler()
    {
        return Extgallery\PublicPermHandler::getInstance();
    }
}
