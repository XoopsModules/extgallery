<?php

declare(strict_types=1);

namespace XoopsModules\Extgallery\Modern;

use Xmf\Bridge\EntitySchema;

final class ExtgalleryPubliccatSchema
{
    public static function create(): EntitySchema
    {
        return new EntitySchema(
            keyName: 'cat_id',
            fields: [
                'cat_id' => \XOBJ_DTYPE_INT,
                'cat_pid' => \XOBJ_DTYPE_INT,
                'nleft' => \XOBJ_DTYPE_INT,
                'nright' => \XOBJ_DTYPE_INT,
                'nlevel' => \XOBJ_DTYPE_INT,
                'cat_name' => \XOBJ_DTYPE_TXTBOX,
                'cat_desc' => \XOBJ_DTYPE_TXTAREA,
                'cat_date' => \XOBJ_DTYPE_INT,
                'cat_isalbum' => \XOBJ_DTYPE_INT,
                'cat_weight' => \XOBJ_DTYPE_INT,
                'cat_nb_album' => \XOBJ_DTYPE_INT,
                'cat_nb_photo' => \XOBJ_DTYPE_INT,
                'cat_imgurl' => \XOBJ_DTYPE_TXTBOX,
                'photo_id' => \XOBJ_DTYPE_INT,
            ],
            toEntity: ExtgalleryPubliccatEntity::fromArray(...),
            toRow: static fn (ExtgalleryPubliccatEntity $entity): array => $entity->toArray(),
        );
    }
}
