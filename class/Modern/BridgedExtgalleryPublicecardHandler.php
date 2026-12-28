<?php

declare(strict_types=1);

namespace XoopsModules\Extgallery\Modern;

use Xmf\Bridge\HandlerToRepositoryBridge;

/** WRAP-stage adapter; opt in explicitly until legacy side effects are extracted. */
final class BridgedExtgalleryPublicecardHandler extends HandlerToRepositoryBridge
{
    public function __construct(?\XoopsDatabase $db = null)
    {
        $db ??= \XoopsDatabaseFactory::getDatabaseConnection();
        if (!$db instanceof \XoopsMySQLDatabase) {
            throw new \RuntimeException('extgallery requires XoopsMySQLDatabase.');
        }
        parent::__construct(new ExtgalleryPublicecardRepository($db), ExtgalleryPublicecardSchema::create(), $db, 'extgallery_publicecard', 'ecard_id');
    }
}
