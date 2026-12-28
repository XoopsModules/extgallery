<?php

declare(strict_types=1);

namespace XoopsModules\Extgallery\Modern;

/** Persistence-ignorant ExtgalleryPublicphoto aggregate generated from the install schema. */
final class ExtgalleryPublicphotoEntity
{
    public function __construct(
        public int $photoId = 0,
        public string $photoTitle = '',
        public ?string $photoDesc = null,
        public string $photoServeur = '',
        public string $photoName = '',
        public string $photoOrigName = '',
        public float $photoSize = 0.0,
        public int $photoResX = 0,
        public int $photoResY = 0,
        public int $photoHits = 0,
        public int $photoComment = 0,
        public int $photoRating = 0,
        public int $photoNbrating = 0,
        public int $photoDownload = 0,
        public int $photoEcard = 0,
        public int $photoDate = 0,
        public int $photoHavelarge = 0,
        public int $photoApproved = 0,
        public ?string $photoExtra = null,
        public int $photoWeight = 0,
        public int $catId = 0,
        public int $uid = 0,
        public int $dohtml = 0,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromArray(array $row): self
    {
        return new self(
            photoId: (int) ($row['photo_id'] ?? 0),
            photoTitle: (string) ($row['photo_title'] ?? ''),
            photoDesc: array_key_exists('photo_desc', $row) && $row['photo_desc'] !== null ? (string) $row['photo_desc'] : null,
            photoServeur: (string) ($row['photo_serveur'] ?? ''),
            photoName: (string) ($row['photo_name'] ?? ''),
            photoOrigName: (string) ($row['photo_orig_name'] ?? ''),
            photoSize: (float) ($row['photo_size'] ?? 0.0),
            photoResX: (int) ($row['photo_res_x'] ?? 0),
            photoResY: (int) ($row['photo_res_y'] ?? 0),
            photoHits: (int) ($row['photo_hits'] ?? 0),
            photoComment: (int) ($row['photo_comment'] ?? 0),
            photoRating: (int) ($row['photo_rating'] ?? 0),
            photoNbrating: (int) ($row['photo_nbrating'] ?? 0),
            photoDownload: (int) ($row['photo_download'] ?? 0),
            photoEcard: (int) ($row['photo_ecard'] ?? 0),
            photoDate: (int) ($row['photo_date'] ?? 0),
            photoHavelarge: (int) ($row['photo_havelarge'] ?? 0),
            photoApproved: (int) ($row['photo_approved'] ?? 0),
            photoExtra: array_key_exists('photo_extra', $row) && $row['photo_extra'] !== null ? (string) $row['photo_extra'] : null,
            photoWeight: (int) ($row['photo_weight'] ?? 0),
            catId: (int) ($row['cat_id'] ?? 0),
            uid: (int) ($row['uid'] ?? 0),
            dohtml: (int) ($row['dohtml'] ?? 0),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'photo_id' => $this->photoId,
            'photo_title' => $this->photoTitle,
            'photo_desc' => $this->photoDesc,
            'photo_serveur' => $this->photoServeur,
            'photo_name' => $this->photoName,
            'photo_orig_name' => $this->photoOrigName,
            'photo_size' => $this->photoSize,
            'photo_res_x' => $this->photoResX,
            'photo_res_y' => $this->photoResY,
            'photo_hits' => $this->photoHits,
            'photo_comment' => $this->photoComment,
            'photo_rating' => $this->photoRating,
            'photo_nbrating' => $this->photoNbrating,
            'photo_download' => $this->photoDownload,
            'photo_ecard' => $this->photoEcard,
            'photo_date' => $this->photoDate,
            'photo_havelarge' => $this->photoHavelarge,
            'photo_approved' => $this->photoApproved,
            'photo_extra' => $this->photoExtra,
            'photo_weight' => $this->photoWeight,
            'cat_id' => $this->catId,
            'uid' => $this->uid,
            'dohtml' => $this->dohtml,
        ];
    }

    public function isNew(): bool
    {
        return 0 === $this->photoId;
    }
}
