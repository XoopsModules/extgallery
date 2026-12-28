<?php

declare(strict_types=1);

namespace XoopsModules\Extgallery\Modern;

final class ExtgalleryPubliccatRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'extgallery_publiccat',
            'cat_id',
            ['cat_id', 'cat_pid', 'nleft', 'nright', 'nlevel', 'cat_name', 'cat_desc', 'cat_date', 'cat_isalbum', 'cat_weight', 'cat_nb_album', 'cat_nb_photo', 'cat_imgurl', 'photo_id'],
            ExtgalleryPubliccatEntity::class,
            ExtgalleryPubliccatEntity::fromArray(...),
            static fn (ExtgalleryPubliccatEntity $entity): array => $entity->toArray(),
        );
    }
}
