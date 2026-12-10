<?php

declare(strict_types=1);

namespace AlthoSalud\Altha\Dto;

final readonly class InstagramSendResult
{
    public function __construct(
        public ?string $id,
        public string $status,
        public ?string $providerMessageId,
        public ?string $errorCode,
        public ?string $conversationId,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: \is_string($data['id'] ?? null) ? $data['id'] : null,
            status: \is_string($data['status'] ?? null) ? $data['status'] : 'pending',
            providerMessageId: \is_string($data['provider_message_id'] ?? null) ? $data['provider_message_id'] : null,
            errorCode: \is_string($data['error_code'] ?? null) ? $data['error_code'] : null,
            conversationId: \is_string($data['conversation_id'] ?? null) ? $data['conversation_id'] : null,
        );
    }
}
