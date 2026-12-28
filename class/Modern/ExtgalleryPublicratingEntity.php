<?php

declare(strict_types=1);

namespace XoopsModules\Extgallery\Modern;

/** Persistence-ignorant ExtgalleryPublicrating aggregate generated from the install schema. */
final class ExtgalleryPublicratingEntity
{
    public function __construct(
        public int $ratingId = 0,
        public int $photoId = 0,
        public int $uid = 0,
        public int $ratingRate = 0,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromArray(array $row): self
    {
        return new self(
            ratingId: (int) ($row['rating_id'] ?? 0),
            photoId: (int) ($row['photo_id'] ?? 0),
            uid: (int) ($row['uid'] ?? 0),
            ratingRate: (int) ($row['rating_rate'] ?? 0),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'rating_id' => $this->ratingId,
            'photo_id' => $this->photoId,
            'uid' => $this->uid,
            'rating_rate' => $this->ratingRate,
        ];
    }

    public function isNew(): bool
    {
        return 0 === $this->ratingId;
    }
}
