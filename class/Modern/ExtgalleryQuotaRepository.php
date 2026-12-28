<?php

declare(strict_types=1);

namespace XoopsModules\Extgallery\Modern;

final class ExtgalleryQuotaRepository extends SqlBridgeRepository
{
    public function __construct(\XoopsMySQLDatabase $db)
    {
        parent::__construct(
            $db,
            'extgallery_quota',
            'quota_id',
            ['quota_id', 'groupid', 'quota_name', 'quota_value'],
            ExtgalleryQuotaEntity::class,
            ExtgalleryQuotaEntity::fromArray(...),
            static fn (ExtgalleryQuotaEntity $entity): array => $entity->toArray(),
        );
    }
}
