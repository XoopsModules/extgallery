<?php

declare(strict_types=1);

namespace XoopsModules\Extgallery\Modern;

final class ExtgalleryPublicphotoRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'extgallery_publicphoto',
            'photo_id',
            ['photo_id', 'photo_title', 'photo_desc', 'photo_serveur', 'photo_name', 'photo_orig_name', 'photo_size', 'photo_res_x', 'photo_res_y', 'photo_hits', 'photo_comment', 'photo_rating', 'photo_nbrating', 'photo_download', 'photo_ecard', 'photo_date', 'photo_havelarge', 'photo_approved', 'photo_extra', 'photo_weight', 'cat_id', 'uid', 'dohtml'],
            ExtgalleryPublicphotoEntity::class,
            ExtgalleryPublicphotoEntity::fromArray(...),
            static fn (ExtgalleryPublicphotoEntity $entity): array => $entity->toArray(),
        );
    }
}
