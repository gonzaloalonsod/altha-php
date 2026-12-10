<?php

declare(strict_types=1);

namespace AlthoSalud\Altha\Contract;

use AlthoSalud\Altha\Dto\InstagramChannelStatus;
use AlthoSalud\Altha\Dto\InstagramConnectSession;
use AlthoSalud\Altha\Dto\InstagramConversationPage;
use AlthoSalud\Altha\Dto\InstagramMessagePage;
use AlthoSalud\Altha\Dto\InstagramSendResult;

/**
 * Additive Instagram Platform API surface. Not part of AlthaClientInterface.
 */
interface InstagramClientInterface
{
    public function withApiKey(string $apiKey): self;

    public function getChannel(): InstagramChannelStatus;

    /**
     * @param array{return_id: string, correlation: string} $payload
     */
    public function connect(array $payload): InstagramConnectSession;

    public function disconnect(): InstagramChannelStatus;

    public function listConversations(?string $cursor = null, int $limit = 20): InstagramConversationPage;

    public function listMessages(string $conversationId, ?string $cursor = null, int $limit = 20): InstagramMessagePage;

    public function sendMessage(string $conversationId, string $text, string $idempotencyKey): InstagramSendResult;
}
