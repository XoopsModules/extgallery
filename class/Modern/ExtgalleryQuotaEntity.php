<?php

declare(strict_types=1);

namespace XoopsModules\Extgallery\Modern;

/** Persistence-ignorant ExtgalleryQuota aggregate generated from the install schema. */
final class ExtgalleryQuotaEntity
{
    public function __construct(
        public int $quotaId = 0,
        public int $groupid = 0,
        public string $quotaName = '',
        public int $quotaValue = 0,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromArray(array $row): self
    {
        return new self(
            quotaId: (int) ($row['quota_id'] ?? 0),
            groupid: (int) ($row['groupid'] ?? 0),
            quotaName: (string) ($row['quota_name'] ?? ''),
            quotaValue: (int) ($row['quota_value'] ?? 0),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'quota_id' => $this->quotaId,
            'groupid' => $this->groupid,
            'quota_name' => $this->quotaName,
            'quota_value' => $this->quotaValue,
        ];
    }

    public function isNew(): bool
    {
        return 0 === $this->quotaId;
    }
}
