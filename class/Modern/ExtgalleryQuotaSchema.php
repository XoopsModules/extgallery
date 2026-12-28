<?php

declare(strict_types=1);

namespace XoopsModules\Extgallery\Modern;

use Xmf\Bridge\EntitySchema;

final class ExtgalleryQuotaSchema
{
    public static function create(): EntitySchema
    {
        return new EntitySchema(
            keyName: 'quota_id',
            fields: [
                'quota_id' => \XOBJ_DTYPE_INT,
                'groupid' => \XOBJ_DTYPE_INT,
                'quota_name' => \XOBJ_DTYPE_TXTBOX,
                'quota_value' => \XOBJ_DTYPE_INT,
            ],
            toEntity: ExtgalleryQuotaEntity::fromArray(...),
            toRow: static fn (ExtgalleryQuotaEntity $entity): array => $entity->toArray(),
        );
    }
}
