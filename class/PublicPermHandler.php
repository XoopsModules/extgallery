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

/**
 * Who may do what in which album. Administrators of the module may do everything everywhere.
 */
class PublicPermHandler
{
    /** right => its number in the preset for new albums (extgallery_public_mask); 4 was the right to send e-cards */
    public const RIGHTS = [
        'public_access'            => 1,
        'public_rate'              => 2,
        'public_download'          => 8,
        'public_download_original' => 16,
        'public_upload'            => 32,
        'public_autoapprove'       => 64,
        'public_displayed'         => 128,
    ];

    /** @var array<string, array<int, int[]>> */
    private array $allowed = [];

    public static function getInstance(): self
    {
        static $instance;

        return $instance ??= new self();
    }

    /**
     * @param \XoopsUser|string|null $user
     *
     * @return int[]|int
     */
    public function getUserGroup($user)
    {
        return $user instanceof \XoopsUser ? $user->getGroups() : (int)\XOOPS_GROUP_ANONYMOUS;
    }

    /**
     * The albums where the user has the right.
     *
     * @param \XoopsUser|string|null $user
     *
     * @return int[]
     */
    public function getAuthorizedPublicCat($user, string $perm): array
    {
        $userId = $user instanceof \XoopsUser ? (int)$user->getVar('uid') : 0;
        if (!isset($this->allowed[$perm][$userId])) {
            $module = \xoops_getHandler('module')->getByDirname('extgallery');
            if (!$module) {
                return [];
            }
            $mid = (int)$module->getVar('mid');
            $ids = $user instanceof \XoopsUser && $user->isAdmin($mid)
                ? $this->allAlbums()
                : \xoops_getHandler('groupperm')->getItemIds($perm, $this->getUserGroup($user), $mid);

            $this->allowed[$perm][$userId] = \array_values(\array_map('intval', $ids));
        }

        return $this->allowed[$perm][$userId];
    }

    /**
     * @param \XoopsUser|string|null $user
     */
    public function isAllowed($user, string $perm, $catId): bool
    {
        return \in_array((int)$catId, $this->getAuthorizedPublicCat($user, $perm), true);
    }

    /**
     * The groups whose members are administrators of the module. Their rights need no setting.
     *
     * @return int[]
     */
    public function adminGroups(int $moduleId): array
    {
        $groups = \array_map('intval', \xoops_getHandler('groupperm')->getGroupIds('module_admin', $moduleId, 1));

        return \array_values(\array_unique([(int)\XOOPS_GROUP_ADMIN, ...$groups]));
    }

    /**
     * @return int[]
     */
    private function allAlbums(): array
    {
        $db     = $GLOBALS['xoopsDB'];
        $result = $db->query('SELECT cat_id FROM ' . $db->prefix('extgallery_publiccat'));
        $ids    = [];
        while ($db->isResultSet($result) && ($row = $db->fetchRow($result))) {
            $ids[] = (int)$row[0];
        }

        return $ids;
    }
}
