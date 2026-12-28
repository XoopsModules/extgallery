<?php

declare(strict_types=1);

namespace XoopsModules\Extgallery\Modern;

use Xmf\Bridge\EntitySchema;

final class ExtgalleryPublicecardSchema
{
    public static function create(): EntitySchema
    {
        return new EntitySchema(
            keyName: 'ecard_id',
            fields: [
                'ecard_id' => \XOBJ_DTYPE_INT,
                'ecard_cardid' => \XOBJ_DTYPE_TXTBOX,
                'ecard_fromname' => \XOBJ_DTYPE_TXTBOX,
                'ecard_fromemail' => \XOBJ_DTYPE_TXTBOX,
                'ecard_toname' => \XOBJ_DTYPE_TXTBOX,
                'ecard_toemail' => \XOBJ_DTYPE_TXTBOX,
                'ecard_greetings' => \XOBJ_DTYPE_TXTBOX,
                'ecard_desc' => \XOBJ_DTYPE_TXTAREA,
                'ecard_date' => \XOBJ_DTYPE_INT,
                'ecard_ip' => \XOBJ_DTYPE_TXTBOX,
                'uid' => \XOBJ_DTYPE_INT,
                'photo_id' => \XOBJ_DTYPE_INT,
            ],
            toEntity: ExtgalleryPublicecardEntity::fromArray(...),
            toRow: static fn (ExtgalleryPublicecardEntity $entity): array => $entity->toArray(),
        );
    }
}
