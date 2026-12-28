<?php

declare(strict_types=1);

namespace XoopsModules\Extgallery\Modern;

/** Persistence-ignorant ExtgalleryPubliccat aggregate generated from the install schema. */
final class ExtgalleryPubliccatEntity
{
    public function __construct(
        public int $catId = 0,
        public int $catPid = 0,
        public int $nleft = 0,
        public int $nright = 0,
        public int $nlevel = 0,
        public string $catName = '',
        public ?string $catDesc = null,
        public int $catDate = 0,
        public int $catIsalbum = 0,
        public int $catWeight = 0,
        public int $catNbAlbum = 0,
        public int $catNbPhoto = 0,
        public string $catImgurl = '',
        public int $photoId = 0,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromArray(array $row): self
    {
        return new self(
            catId: (int) ($row['cat_id'] ?? 0),
            catPid: (int) ($row['cat_pid'] ?? 0),
            nleft: (int) ($row['nleft'] ?? 0),
            nright: (int) ($row['nright'] ?? 0),
            nlevel: (int) ($row['nlevel'] ?? 0),
            catName: (string) ($row['cat_name'] ?? ''),
            catDesc: array_key_exists('cat_desc', $row) && $row['cat_desc'] !== null ? (string) $row['cat_desc'] : null,
            catDate: (int) ($row['cat_date'] ?? 0),
            catIsalbum: (int) ($row['cat_isalbum'] ?? 0),
            catWeight: (int) ($row['cat_weight'] ?? 0),
            catNbAlbum: (int) ($row['cat_nb_album'] ?? 0),
            catNbPhoto: (int) ($row['cat_nb_photo'] ?? 0),
            catImgurl: (string) ($row['cat_imgurl'] ?? ''),
            photoId: (int) ($row['photo_id'] ?? 0),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'cat_id' => $this->catId,
            'cat_pid' => $this->catPid,
            'nleft' => $this->nleft,
            'nright' => $this->nright,
            'nlevel' => $this->nlevel,
            'cat_name' => $this->catName,
            'cat_desc' => $this->catDesc,
            'cat_date' => $this->catDate,
            'cat_isalbum' => $this->catIsalbum,
            'cat_weight' => $this->catWeight,
            'cat_nb_album' => $this->catNbAlbum,
            'cat_nb_photo' => $this->catNbPhoto,
            'cat_imgurl' => $this->catImgurl,
            'photo_id' => $this->photoId,
        ];
    }

    public function isNew(): bool
    {
        return 0 === $this->catId;
    }
}
