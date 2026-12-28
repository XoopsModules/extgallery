<?php

declare(strict_types=1);

namespace XoopsModules\Extgallery\Modern;

use Xmf\Bridge\EntitySchema;

final class ExtgalleryPublicratingSchema
{
    public static function create(): EntitySchema
    {
        return new EntitySchema(
            keyName: 'rating_id',
            fields: [
                'rating_id' => \XOBJ_DTYPE_INT,
                'photo_id' => \XOBJ_DTYPE_INT,
                'uid' => \XOBJ_DTYPE_INT,
                'rating_rate' => \XOBJ_DTYPE_INT,
            ],
            toEntity: ExtgalleryPublicratingEntity::fromArray(...),
            toRow: static fn (ExtgalleryPublicratingEntity $entity): array => $entity->toArray(),
        );
    }
}
