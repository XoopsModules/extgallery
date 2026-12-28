<?php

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
 * Class Extgallery\PublicPermHandler
 */
class PublicPermHandler
{
    /**
     * @return Extgallery\PublicPermHandler
     */
    public static function getInstance()
    {
        static $instance;
        if (null === $instance) {
            $instance = new static();
        }

        return $instance;
    }

    /**
     * @param $user
     *
     * @return string
     */
    public function getUserGroup($user)
    {
        if ($user instanceof \XoopsUser) {
            return $user->getGroups();
        }

        return XOOPS_GROUP_ANONYMOUS;
    }

    /**
     * @param string|\XoopsUser $user
     * @param                   $perm
     *
     * @return mixed
     */
    public function getAuthorizedPublicCat($user, $perm)
    {
        static $authorizedCat;
        $userId = $user ? $user->getVar('uid') : 0;
        if (!isset($authorizedCat[$perm][$userId])) {
            /** @var \XoopsGroupPermHandler $groupPermHandler */
            $groupPermHandler = \xoops_getHandler('groupperm');
            /** @var \XoopsModuleHandler $moduleHandler */
            $moduleHandler                 = \xoops_getHandler('module');
            $module                        = $moduleHandler->getByDirname('extgallery');
            $authorizedCat[$perm][$userId] = \array_map('intval', $groupPermHandler->getItemIds($perm, $this->getUserGroup($user), $module->getVar('mid')));
        }

        return $authorizedCat[$perm][$userId];
    }

    /**
     * @param string|\XoopsUser $user
     * @param                   $perm
     * @param                   $catId
     *
     * @return bool
     */
    public function isAllowed($user, $perm, $catId)
    {
        $autorizedCat = $this->getAuthorizedPublicCat($user, $perm);

        return \in_array((int)$catId, $autorizedCat, true);
    }
}
