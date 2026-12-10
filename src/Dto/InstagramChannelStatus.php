<?php

declare(strict_types=1);

namespace AlthoSalud\Altha\Dto;

final readonly class InstagramChannelStatus
{
    /**
     * @param array{username?: string|null, account_type?: string|null, ig_user_id?: string|null}|null $account
     */
    public function __construct(
        public string $status,
        public bool $enabled,
        public ?array $account,
        public ?string $tokenExpiresAt,
        public ?string $lastError,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $account = null;
        if (isset($data['account']) && \is_array($data['account'])) {
            $account = $data['account'];
        }

        return new self(
            status: \is_string($data['status'] ?? null) ? $data['status'] : 'not_connected',
            enabled: (bool) ($data['enabled'] ?? false),
            account: $account,
            tokenExpiresAt: \is_string($data['token_expires_at'] ?? null) ? $data['token_expires_at'] : null,
            lastError: \is_string($data['last_error'] ?? null) ? $data['last_error'] : null,
        );
    }
}
