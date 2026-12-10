<?php

declare(strict_types=1);

namespace AlthoSalud\Altha\Dto;

final readonly class InstagramConversationPage
{
    /**
     * @param list<array<string, mixed>> $items
     */
    public function __construct(
        public array $items,
        public ?string $nextCursor,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $items = [];
        if (isset($data['items']) && \is_array($data['items'])) {
            foreach ($data['items'] as $item) {
                if (\is_array($item)) {
                    $items[] = $item;
                }
            }
        }

        return new self(
            items: $items,
            nextCursor: \is_string($data['next_cursor'] ?? null) ? $data['next_cursor'] : null,
        );
    }
}
