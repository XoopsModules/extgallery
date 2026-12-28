<?php

declare(strict_types=1);

namespace XoopsModules\Extgallery\Modern;

final class ExtgalleryPublicecardRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'extgallery_publicecard',
            'ecard_id',
            ['ecard_id', 'ecard_cardid', 'ecard_fromname', 'ecard_fromemail', 'ecard_toname', 'ecard_toemail', 'ecard_greetings', 'ecard_desc', 'ecard_date', 'ecard_ip', 'uid', 'photo_id'],
            ExtgalleryPublicecardEntity::class,
            ExtgalleryPublicecardEntity::fromArray(...),
            static fn (ExtgalleryPublicecardEntity $entity): array => $entity->toArray(),
        );
    }
}
