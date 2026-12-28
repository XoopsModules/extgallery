<?php

declare(strict_types=1);

namespace XoopsModules\Extgallery\Modern;

use Xmf\Bridge\HandlerToRepositoryBridge;

/** WRAP-stage adapter; opt in explicitly until legacy side effects are extracted. */
final class BridgedExtgalleryPublicratingHandler extends HandlerToRepositoryBridge
{
    public function __construct(?\XoopsDatabase $db = null)
    {
        $db ??= \XoopsDatabaseFactory::getDatabaseConnection();
        if (!$db instanceof \XoopsMySQLDatabase) {
            throw new \RuntimeException('extgallery requires XoopsMySQLDatabase.');
        }
        parent::__construct(new ExtgalleryPublicratingRepository($db), ExtgalleryPublicratingSchema::create(), $db, 'extgallery_publicrating', 'rating_id');
    }
}
