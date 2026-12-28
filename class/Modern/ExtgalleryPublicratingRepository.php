<?php

declare(strict_types=1);

namespace XoopsModules\Extgallery\Modern;

final class ExtgalleryPublicratingRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'extgallery_publicrating',
            'rating_id',
            ['rating_id', 'photo_id', 'uid', 'rating_rate'],
            ExtgalleryPublicratingEntity::class,
            ExtgalleryPublicratingEntity::fromArray(...),
            static fn (ExtgalleryPublicratingEntity $entity): array => $entity->toArray(),
        );
    }
}
