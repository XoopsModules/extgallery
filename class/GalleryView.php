<?php declare(strict_types=1);

namespace XoopsModules\Extgallery;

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
 * Prepares albums and photos for the templates, so that all pages show them in the same way.
 *
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 */
final class GalleryView
{
    public const SORTS = ['position', 'newest', 'oldest', 'title', 'views', 'rating'];

    private PublicPhotoHandler $photos;
    private PublicCategoryHandler $albums;
    private PublicPermHandler $rights;

    public function __construct(private readonly Helper $helper)
    {
        $this->photos = $helper->getHandler('PublicPhoto');
        $this->albums = $helper->getHandler('PublicCategory');
        $this->rights = PublicPermHandler::getInstance();
    }

    public function user(): \XoopsUser|string
    {
        return ($GLOBALS['xoopsUser'] ?? null) instanceof \XoopsUser ? $GLOBALS['xoopsUser'] : '';
    }

    public function isAdmin(): bool
    {
        $user = $this->user();

        return $user instanceof \XoopsUser && $user->isAdmin($this->helper->getModule()->getVar('mid'));
    }

    public function may(string $right, int $albumId): bool
    {
        return $this->rights->isAllowed($this->user(), $right, $albumId);
    }

    /**
     * Photos are changed by the administrators.
     */
    public function mayEdit(): bool
    {
        return $this->isAdmin();
    }

    /**
     * The text without its markup, safe inside an attribute too.
     */
    public static function plain(string $html): string
    {
        return \htmlspecialchars(\trim(\html_entity_decode(\strip_tags($html), \ENT_QUOTES | \ENT_HTML5, 'UTF-8')), \ENT_QUOTES);
    }

    /**
     * The first album the visitor may add photos to, 0 when there is none.
     */
    public function uploadAlbum(int $preferred = 0): int
    {
        if ('' === $this->user()) {
            return 0;
        }
        $allowed = [];
        foreach ($this->albums->getDescendants(0, false, false, true, 'public_upload') as $album) {
            // an album with albums below it holds no photos
            if (1 === (int)$album->getVar('nright') - (int)$album->getVar('nleft')) {
                $allowed[] = (int)$album->getVar('cat_id');
            }
        }

        return \in_array($preferred, $allowed, true) ? $preferred : (int)(\reset($allowed) ?: 0);
    }

    /**
     * @param Photo[] $photos
     *
     * @return array<int, array<string, mixed>>
     */
    public function photos(array $photos): array
    {
        return \array_values(\array_map($this->photo(...), $photos));
    }

    /**
     * @return array<string, mixed>
     */
    public function photo(Photo $photo): array
    {
        $id     = (int)$photo->getVar('photo_id');
        $uid    = (int)$photo->getVar('uid');
        $width  = \max(1, (int)$photo->getVar('photo_res_x'));
        $height = \max(1, (int)$photo->getVar('photo_res_y'));

        return [
            'id'       => $id,
            'title'    => $photo->getVar('photo_title'),
            'text'     => self::plain((string)$photo->getVar('photo_desc')),
            'desc'     => $photo->getVar('photo_desc'),
            'extra'    => $photo->getVar('photo_extra'),
            // a small preview of an older installation would look blurred in the grid
            'thumb'    => $this->photos->pictureUrl($photo, (int)$this->helper->getConfig('thumb_width') >= 240 ? 'thumb' : 'medium'),
            'medium'   => $this->photos->pictureUrl($photo, 'medium'),
            'large'    => $this->photos->pictureUrl($photo, $photo->getVar('photo_havelarge') ? 'large' : 'medium'),
            'width'    => $width,
            'height'   => $height,
            'ratio'    => \number_format(\max(0.4, \min(3, $width / $height)), 3, '.', ''),
            'size'     => (float)$photo->getVar('photo_size', 'n'),
            'views'    => (int)$photo->getVar('photo_hits'),
            'comments' => (int)$photo->getVar('photo_comment'),
            'rating'   => (int)$photo->getVar('photo_rating'),
            'votes'    => (int)$photo->getVar('photo_nbrating'),
            'loads'    => (int)$photo->getVar('photo_download'),
            'date'     => \formatTimestamp((int)$photo->getVar('photo_date'), 's'),
            'uid'      => $uid,
            'user'     => \XoopsUser::getUnameFromId($uid),
            'album'    => (int)$photo->getVar('cat_id'),
            'waiting'  => !$photo->getVar('photo_approved'),
            'position' => (int)$photo->getVar('photo_weight'),
            'url'      => \XOOPS_URL . '/modules/extgallery/public-photo.php?photoId=' . $id,
            'edit'     => $this->mayEdit(),
        ];
    }

    /**
     * @param Category[] $albums
     *
     * @return array<int, array<string, mixed>>
     */
    public function albums(array $albums): array
    {
        $cards = [];
        foreach ($albums as $album) {
            $id      = (int)$album->getVar('cat_id');
            $isGroup = (int)$album->getVar('nright') - (int)$album->getVar('nleft') > 1;
            $cards[] = [
                'id'     => $id,
                'name'   => $album->getVar('cat_name'),
                'text'   => self::plain((string)$album->getVar('cat_desc')),
                'cover'  => $this->cover($album),
                'photos' => (int)$album->getVar('cat_nb_photo'),
                'albums' => (int)$album->getVar('cat_nb_album'),
                'group'  => $isGroup,
                'url'    => \XOOPS_URL . '/modules/extgallery/' . ($isGroup ? 'public-categories.php' : 'public-album.php') . '?id=' . $id,
            ];
        }

        return $cards;
    }

    /**
     * The way from the start page of the gallery to an album.
     *
     * @return array<int, array{name: string, url: string}>
     */
    public function path(int $albumId, bool $withAlbum = false): array
    {
        $path = [['name' => $this->helper->getModule()->getVar('name'), 'url' => \XOOPS_URL . '/modules/extgallery/index.php']];
        foreach ($albumId ? $this->albums->getPath($albumId, $withAlbum) : [] as $album) {
            $last   = (int)$album->getVar('nright') - (int)$album->getVar('nleft') === 1;
            $path[] = [
                'name' => $album->getVar('cat_name'),
                'url'  => \XOOPS_URL . '/modules/extgallery/' . ($last ? 'public-album.php' : 'public-categories.php') . '?id=' . $album->getVar('cat_id'),
            ];
        }

        return $path;
    }

    /**
     * Everything the head of each page needs.
     */
    public function begin(string $title, array $path, int $albumId = 0): void
    {
        global $xoopsTpl, $xoTheme;
        $upload = $this->uploadAlbum($albumId);
        $user   = $this->user();
        $xoopsTpl->assign('eg', [
            'title'    => $title,
            'path'     => $path,
            'upload'   => $upload ? \XOOPS_URL . '/modules/extgallery/public-upload.php?id=' . $upload : '',
            'mine'     => $user instanceof \XoopsUser ? \XOOPS_URL . '/modules/extgallery/public-useralbum.php?id=' . $user->getVar('uid') : '',
            'rss'      => $this->helper->getConfig('show_rss') ? \XOOPS_URL . '/modules/extgallery/public-rss.php' . ($albumId ? '?id=' . $albumId : '') : '',
            'admin'    => $this->isAdmin() ? \XOOPS_URL . '/modules/extgallery/admin/photo.php' . ($albumId ? '?cat_id=' . $albumId : '') : '',
            'titles'   => (bool)$this->helper->getConfig('disp_ph_title'),
            'views'    => (bool)$this->helper->getConfig('enable_photo_hits'),
            'rating'   => (bool)$this->helper->getConfig('enable_rating'),
            'comments' => (bool)$this->helper->getConfig('enable_show_comments'),
            'date'     => (bool)$this->helper->getConfig('enable_date'),
            'user'     => (bool)$this->helper->getConfig('enable_submitter_lnk'),
            'size'     => (bool)$this->helper->getConfig('enable_resolution'),
            'extra'    => (bool)$this->helper->getConfig('display_extra_field'),
        ]);
        $gallery = $this->helper->getModule()->getVar('name');
        $xoopsTpl->assign('xoops_pagetitle', $title === $gallery ? $title : $title . ' - ' . $gallery);
        self::assets($xoTheme);
        if ($this->helper->getConfig('show_rss')) {
            $xoTheme->addMeta('link', 'alternate', [
                'rel'   => 'alternate',
                'type'  => 'application/rss+xml',
                'title' => \_MD_EXTGALLERY_RSS,
                'href'  => \XOOPS_URL . '/modules/extgallery/public-rss.php',
            ]);
        }
    }

    public static function assets(?\xos_opal_Theme $theme): void
    {
        if ($theme) {
            $theme->addStylesheet('modules/extgallery/assets/css/extgallery.css');
            $theme->addScript('modules/extgallery/assets/js/extgallery.js', ['defer' => 'defer']);
        }
    }

    private function cover(Category $album): string
    {
        $url = (string)$album->getVar('cat_imgurl', 'n');
        if (\preg_match('#^https?://#i', $url)) {
            return \htmlspecialchars($url, \ENT_QUOTES);
        }
        $photo = (int)$album->getVar('photo_id') ? $this->photos->getPhoto((int)$album->getVar('photo_id')) : null;
        if (!$photo || !$this->may('public_access', (int)$photo->getVar('cat_id'))) {
            $photo = $this->photos->firstPhotoBelow($album);
        }

        return $photo ? $this->photos->pictureUrl($photo, 'medium') : '';
    }
}
