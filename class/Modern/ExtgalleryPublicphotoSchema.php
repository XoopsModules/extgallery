<?php

declare(strict_types=1);

namespace XoopsModules\Extgallery\Modern;

use Xmf\Bridge\EntitySchema;

final class ExtgalleryPublicphotoSchema
{
    public static function create(): EntitySchema
    {
        return new EntitySchema(
            keyName: 'photo_id',
            fields: [
                'photo_id' => \XOBJ_DTYPE_INT,
                'photo_title' => \XOBJ_DTYPE_TXTBOX,
                'photo_desc' => \XOBJ_DTYPE_TXTAREA,
                'photo_serveur' => \XOBJ_DTYPE_TXTBOX,
                'photo_name' => \XOBJ_DTYPE_TXTBOX,
                'photo_orig_name' => \XOBJ_DTYPE_TXTBOX,
                'photo_size' => \XOBJ_DTYPE_OTHER,
                'photo_res_x' => \XOBJ_DTYPE_INT,
                'photo_res_y' => \XOBJ_DTYPE_INT,
                'photo_hits' => \XOBJ_DTYPE_INT,
                'photo_comment' => \XOBJ_DTYPE_INT,
                'photo_rating' => \XOBJ_DTYPE_INT,
                'photo_nbrating' => \XOBJ_DTYPE_INT,
                'photo_download' => \XOBJ_DTYPE_INT,
                'photo_ecard' => \XOBJ_DTYPE_INT,
                'photo_date' => \XOBJ_DTYPE_INT,
                'photo_havelarge' => \XOBJ_DTYPE_INT,
                'photo_approved' => \XOBJ_DTYPE_INT,
                'photo_extra' => \XOBJ_DTYPE_TXTAREA,
                'photo_weight' => \XOBJ_DTYPE_INT,
                'cat_id' => \XOBJ_DTYPE_INT,
                'uid' => \XOBJ_DTYPE_INT,
                'dohtml' => \XOBJ_DTYPE_INT,
            ],
            toEntity: ExtgalleryPublicphotoEntity::fromArray(...),
            toRow: static fn (ExtgalleryPublicphotoEntity $entity): array => $entity->toArray(),
        );
    }
}
