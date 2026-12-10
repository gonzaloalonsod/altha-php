<?php

declare(strict_types=1);

namespace AlthoSalud\Altha\Dto;

final readonly class InstagramConnectSession
{
    public function __construct(
        public string $authorizationUrl,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $url = $data['authorization_url'] ?? null;
        if (!\is_string($url) || '' === $url) {
            throw new \InvalidArgumentException('authorization_url missing.');
        }

        return new self($url);
    }
}
