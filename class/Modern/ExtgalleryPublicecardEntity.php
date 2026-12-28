<?php

declare(strict_types=1);

namespace XoopsModules\Extgallery\Modern;

/** Persistence-ignorant ExtgalleryPublicecard aggregate generated from the install schema. */
final class ExtgalleryPublicecardEntity
{
    public function __construct(
        public int $ecardId = 0,
        public string $ecardCardid = '',
        public string $ecardFromname = '',
        public string $ecardFromemail = '',
        public string $ecardToname = '',
        public string $ecardToemail = '',
        public string $ecardGreetings = '',
        public ?string $ecardDesc = null,
        public int $ecardDate = 0,
        public string $ecardIp = '',
        public int $uid = 0,
        public int $photoId = 0,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromArray(array $row): self
    {
        return new self(
            ecardId: (int) ($row['ecard_id'] ?? 0),
            ecardCardid: (string) ($row['ecard_cardid'] ?? ''),
            ecardFromname: (string) ($row['ecard_fromname'] ?? ''),
            ecardFromemail: (string) ($row['ecard_fromemail'] ?? ''),
            ecardToname: (string) ($row['ecard_toname'] ?? ''),
            ecardToemail: (string) ($row['ecard_toemail'] ?? ''),
            ecardGreetings: (string) ($row['ecard_greetings'] ?? ''),
            ecardDesc: array_key_exists('ecard_desc', $row) && $row['ecard_desc'] !== null ? (string) $row['ecard_desc'] : null,
            ecardDate: (int) ($row['ecard_date'] ?? 0),
            ecardIp: (string) ($row['ecard_ip'] ?? ''),
            uid: (int) ($row['uid'] ?? 0),
            photoId: (int) ($row['photo_id'] ?? 0),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'ecard_id' => $this->ecardId,
            'ecard_cardid' => $this->ecardCardid,
            'ecard_fromname' => $this->ecardFromname,
            'ecard_fromemail' => $this->ecardFromemail,
            'ecard_toname' => $this->ecardToname,
            'ecard_toemail' => $this->ecardToemail,
            'ecard_greetings' => $this->ecardGreetings,
            'ecard_desc' => $this->ecardDesc,
            'ecard_date' => $this->ecardDate,
            'ecard_ip' => $this->ecardIp,
            'uid' => $this->uid,
            'photo_id' => $this->photoId,
        ];
    }

    public function isNew(): bool
    {
        return 0 === $this->ecardId;
    }
}
