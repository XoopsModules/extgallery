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
 * One picture in memory: turned upright, made smaller, marked with a text and saved.
 *
 * Every method that changes the size returns a new picture; the first one stays as it is.
 * A saved picture holds no camera data and no location, because GD writes the pixels only.
 *
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 */
final class ImageFile
{
    /** The types a visitor may upload, with the extension the module gives them */
    public const TYPES = [
        \IMAGETYPE_JPEG => 'jpg',
        \IMAGETYPE_PNG  => 'png',
        \IMAGETYPE_GIF  => 'gif',
        \IMAGETYPE_WEBP => 'webp',
    ];

    private function __construct(private \GdImage $image, private readonly int $type)
    {
    }

    /**
     * The extension that fits the contents of a file, or null when it is not a picture we accept.
     */
    public static function extensionOf(string $path): ?string
    {
        $info = @\getimagesize($path);

        return $info ? (self::TYPES[$info[2]] ?? null) : null;
    }

    /**
     * @throws \RuntimeException when the file is no picture or too large for the memory of PHP
     */
    public static function open(string $path): self
    {
        $info = @\getimagesize($path);
        if (!$info || !isset(self::TYPES[$info[2]])) {
            throw new \RuntimeException(\_MD_EXTGALLERY_ERR_TYPE);
        }
        self::reserveMemory($info[0], $info[1]);
        $image = match ($info[2]) {
            \IMAGETYPE_JPEG => @\imagecreatefromjpeg($path),
            \IMAGETYPE_PNG  => @\imagecreatefrompng($path),
            \IMAGETYPE_GIF  => @\imagecreatefromgif($path),
            \IMAGETYPE_WEBP => @\imagecreatefromwebp($path),
        };
        if (!$image instanceof \GdImage) {
            throw new \RuntimeException(\_MD_EXTGALLERY_ERR_TYPE);
        }
        if (!\imageistruecolor($image)) {
            \imagepalettetotruecolor($image);
        }
        $picture = new self($image, $info[2]);
        if (\IMAGETYPE_JPEG === $info[2]) {
            $picture->turnUpright($path);
        }

        return $picture;
    }

    public function width(): int
    {
        return \imagesx($this->image);
    }

    public function height(): int
    {
        return \imagesy($this->image);
    }

    /**
     * A copy that fits into the box. A small picture is never made larger.
     */
    public function fitted(int $maxWidth, int $maxHeight): self
    {
        $scale  = \min(\max(1, $maxWidth) / $this->width(), \max(1, $maxHeight) / $this->height(), 1);
        $width  = \max(1, (int)\round($this->width() * $scale));
        $height = \max(1, (int)\round($this->height() * $scale));
        $copy   = \imagecreatetruecolor($width, $height);
        \imagealphablending($copy, false);
        \imagesavealpha($copy, true);
        \imagefill($copy, 0, 0, (int)\imagecolorallocatealpha($copy, 255, 255, 255, 127));
        \imagecopyresampled($copy, $this->image, 0, 0, 0, 0, $width, $height, $this->width(), $this->height());

        return new self($copy, $this->type);
    }

    /**
     * Writes a text into the picture.
     *
     * @param string $position two letters: t, c or b for the height, then l, c or r for the side
     * @param string $color    like #FFFFFF
     */
    public function mark(string $text, string $font, int $size, string $color, string $position, int $padding): void
    {
        if ('' === $text || !\is_file($font) || !\function_exists('imagettftext')) {
            return;
        }
        $size     = \max(6, $size);
        $position = ['lc' => 'cl', 'rc' => 'cr'][$position] ?? $position; // the names of older versions
        $box  = \imagettfbbox($size, 0, $font, $text);
        if (!$box) {
            return;
        }
        $textWidth  = \abs($box[2] - $box[0]);
        $textHeight = \abs($box[7] - $box[1]);
        $x          = match (\substr($position, 1, 1)) {
            'l'     => $padding,
            'c'     => \intdiv($this->width() - $textWidth, 2),
            default => $this->width() - $textWidth - $padding,
        };
        $y          = match (\substr($position, 0, 1)) {
            't'     => $padding + $textHeight,
            'c'     => \intdiv($this->height() + $textHeight, 2),
            default => $this->height() - $padding,
        };
        $hex        = \preg_match('/^#?([0-9a-f]{6})$/i', $color, $match) ? $match[1] : 'FFFFFF';
        [$r, $g, $b] = \array_map('hexdec', \str_split($hex, 2));
        \imagealphablending($this->image, true);
        // a soft shadow keeps the text readable on a bright and on a dark photo
        \imagettftext($this->image, $size, 0, $x + 1, $y + 1, (int)\imagecolorallocatealpha($this->image, 0, 0, 0, 70), $font, $text);
        \imagettftext($this->image, $size, 0, $x, $y, (int)\imagecolorallocatealpha($this->image, $r, $g, $b, 20), $font, $text);
    }

    /**
     * @throws \RuntimeException
     */
    public function save(string $path, int $quality): void
    {
        $quality = \max(10, \min(100, $quality));
        \imagesavealpha($this->image, true);
        if (\IMAGETYPE_JPEG === $this->type) {
            \imageinterlace($this->image, true);
        }
        $saved = match ($this->type) {
            \IMAGETYPE_JPEG => @\imagejpeg($this->image, $path, $quality),
            \IMAGETYPE_PNG  => @\imagepng($this->image, $path, 6),
            \IMAGETYPE_GIF  => @\imagegif($this->image, $path),
            default         => @\imagewebp($this->image, $path, $quality),
        };
        if (!$saved) {
            throw new \RuntimeException(\_MD_EXTGALLERY_ERR_SAVE);
        }
    }

    /**
     * Many cameras store the photo as taken and only note how it was held.
     */
    private function turnUpright(string $path): void
    {
        if (!\function_exists('exif_read_data')) {
            return;
        }
        $exif        = @\exif_read_data($path);
        $orientation = \is_array($exif) ? (int)($exif['Orientation'] ?? 1) : 1;
        $angle       = [3 => 180, 4 => 180, 5 => 270, 6 => 270, 7 => 90, 8 => 90][$orientation] ?? 0;
        if ($angle) {
            $turned = \imagerotate($this->image, $angle, 0);
            if ($turned instanceof \GdImage) {
                $this->image = $turned;
            }
        }
        if (\in_array($orientation, [2, 4, 5, 7], true)) {
            \imageflip($this->image, \IMG_FLIP_HORIZONTAL);
        }
    }

    private static function reserveMemory(int $width, int $height): void
    {
        // four bytes for each pixel, twice while a photo is turned, and room for the smaller copies
        $needed = (int)($width * $height * 4 * 2.3) + \memory_get_usage();
        $limit  = \ini_parse_quantity((string)\ini_get('memory_limit'));
        if ($limit <= 0 || $needed < $limit) {
            return;
        }
        if ($needed > 1024 * 1024 * 1024 || false === @\ini_set('memory_limit', (string)$needed)) {
            throw new \RuntimeException(\sprintf(\_MD_EXTGALLERY_ERR_PIXELS, $width, $height));
        }
    }
}
