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
use XoopsObject;

//require_once __DIR__ . '/photoHandler.php';
//require_once __DIR__ . '/publicPerm.php';

/**
 * Class Extgallery\PublicPhotoHandler
 */
class PublicPhotoHandler extends Extgallery\PhotoHandler
{
    /**
     * Extgallery\PublicPhotoHandler constructor.
     */
    public function __construct(?XoopsDatabase $db = null)
    {
        parent::__construct($db, 'public');
    }

    /**
     * The files of a photo: size => name below the folder of the pictures.
     *
     * @return array<string, string>
     */
    private function names(XoopsObject $photo): array
    {
        $name  = \basename((string)$photo->getVar('photo_name', 'n'));
        $names = ['thumb' => 'thumb/thumb_' . $name, 'medium' => 'medium/' . $name, 'large' => 'large/large_' . $name];
        if ('' !== (string)$photo->getVar('photo_orig_name', 'n')) {
            $names['original'] = 'original/' . \basename((string)$photo->getVar('photo_orig_name', 'n'));
        }

        return '' === $name ? [] : $names;
    }

    /**
     * @param string $size thumb, medium, large or original
     *
     * @return string the path, or nothing when there is no such file
     */
    public function filePath(XoopsObject $photo, string $size): string
    {
        $name = $this->names($photo)[$size] ?? '';
        foreach ('' === $name ? [] : [$this->getPrivatePhotoPath(), $this->getUploadPhotoPath()] as $folder) {
            if (\is_file($folder . $name)) {
                return $folder . $name;
            }
        }

        return '';
    }

    /**
     * May everybody see this photo, without signing in?
     */
    public function isOpen(XoopsObject $photo): bool
    {
        static $albums = null;
        if (null === $albums) {
            $module = Extgallery\Helper::getInstance()->getModule();
            $rights = \xoops_getHandler('groupperm');
            $albums = $rights->checkRight('module_read', $module->getVar('mid'), \XOOPS_GROUP_ANONYMOUS)
                ? \array_map('intval', $rights->getItemIds('public_access', \XOOPS_GROUP_ANONYMOUS, $module->getVar('mid')))
                : [];
        }

        return $photo->getVar('photo_approved') && \in_array((int)$photo->getVar('cat_id'), $albums, true);
    }

    /**
     * Puts the files where they belong: pictures everybody may see into the uploads folder, where the web server
     * gives them out itself; all others, and every original, into xoops_data, where only picture.php reads them.
     */
    public function settle(XoopsObject $photo): void
    {
        if ('' !== (string)$photo->getVar('photo_serveur', 'n')) {
            return;
        }
        $open = $this->isOpen($photo);
        foreach ($this->names($photo) as $size => $name) {
            [$from, $to] = $open && 'original' !== $size
                ? [$this->getPrivatePhotoPath() . $name, $this->getUploadPhotoPath() . $name]
                : [$this->getUploadPhotoPath() . $name, $this->getPrivatePhotoPath() . $name];
            if (!\is_file($from)) {
                continue;
            }
            if (!\is_dir(\dirname($to))) {
                \mkdir(\dirname($to), 0755, true);
            }
            // the two folders can be on different disks
            if (!@\rename($from, $to) && @\copy($from, $to)) {
                \unlink($from);
            }
        }
    }

    /**
     * After a change of rights, and after an update.
     */
    public function settleAll(): void
    {
        foreach ($this->getObjects() as $photo) {
            $this->settle($photo);
        }
    }

    public function pictureUrl(Extgallery\Photo $photo, string $size): string
    {
        if ('' !== (string)$photo->getVar('photo_serveur', 'n')) {
            return parent::pictureUrl($photo, $size);
        }
        $name = $this->names($photo)[$size] ?? '';
        if (\is_file($this->getUploadPhotoPath() . $name) !== $this->isOpen($photo)) {
            $this->settle($photo); // the rights were changed on another page
        }
        if (\is_file($this->getUploadPhotoPath() . $name)) {
            return parent::pictureUrl($photo, $size);
        }

        return \XOOPS_URL . '/modules/extgallery/picture.php?id=' . $photo->getVar('photo_id') . '&amp;size=' . $size;
    }

    /**
     * Sends a picture that the web server must not give out itself.
     */
    public function send(string $file): void
    {
        $changed = \gmdate('D, d M Y H:i:s', (int)\filemtime($file)) . ' GMT';
        \header('Cache-Control: private, max-age=3600');
        \header('Last-Modified: ' . $changed);
        \header('X-Content-Type-Options: nosniff');
        if ($changed === ($_SERVER['HTTP_IF_MODIFIED_SINCE'] ?? '')) {
            \http_response_code(304);

            return;
        }
        $types = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp'];
        \header('Content-Type: ' . ($types[\strtolower(\pathinfo($file, \PATHINFO_EXTENSION))] ?? 'application/octet-stream'));
        \header('Content-Length: ' . \filesize($file));
        while (\ob_get_level()) {
            \ob_end_clean();
        }
        \readfile($file);
    }

    public function deleteFile(?XoopsObject $photo = null): void
    {
        foreach ($photo ? $this->names($photo) : [] as $name) {
            foreach ([$this->getUploadPhotoPath(), $this->getPrivatePhotoPath()] as $folder) {
                if (\is_file($folder . $name)) {
                    \unlink($folder . $name);
                }
            }
        }
    }

    /**
     * The folder outside of the reach of the web server; it is made when it is missing.
     */
    public function getPrivatePhotoPath(): string
    {
        static $ready = false;
        $path = \XOOPS_VAR_PATH . '/extgallery/public-photo/';
        if (!$ready) {
            foreach (['thumb', 'medium', 'large', 'original'] as $folder) {
                if (!\is_dir($path . $folder)) {
                    \mkdir($path . $folder, 0755, true);
                }
            }
            if (!\is_file(\XOOPS_VAR_PATH . '/extgallery/.htaccess')) {
                \file_put_contents(\XOOPS_VAR_PATH . '/extgallery/.htaccess', "<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n    Deny from all\n</IfModule>\n");
                \file_put_contents(\XOOPS_VAR_PATH . '/extgallery/index.html', '');
            }
            $ready = true;
        }

        return $path;
    }

    /**
     * @return array|int|string
     */
    public function getAllSize()
    {
        return $this->getSum(null, 'photo_size');
    }

    /**
     * @return string
     */
    public function getUploadPhotoPath()
    {
        return XOOPS_ROOT_PATH . '/uploads/extgallery/public-photo/';
    }
}
