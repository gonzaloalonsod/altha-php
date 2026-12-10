<?php

declare(strict_types=1);

namespace AlthoSalud\Altha\Tests;

use AlthoSalud\Altha\AlthaClient;
use AlthoSalud\Altha\Exception\ApiException;
use AlthoSalud\Altha\Http\HttpResponse;
use AlthoSalud\Altha\InstagramClient;
use PHPUnit\Framework\TestCase;

final class InstagramClientTest extends TestCase
{
    public function test_list_conversations_preserves_cursor_and_auth(): void
    {
        $transport = new MockHttpTransport([
            new HttpResponse(200, json_encode([
                'items' => [
                    ['id' => 'c1', 'can_reply' => true],
                ],
                'next_cursor' => 'opaque-cursor',
            ], \JSON_THROW_ON_ERROR)),
            new HttpResponse(200, json_encode([
                'items' => [],
                'next_cursor' => null,
            ], \JSON_THROW_ON_ERROR)),
        ]);
        $client = new InstagramClient('https://altha.example', 'al_ig', $transport);

        $page = $client->listConversations(limit: 10);
        self::assertCount(1, $page->items);
        self::assertSame('opaque-cursor', $page->nextCursor);
        self::assertStringContainsString('/api/v1/instagram/conversations?', $transport->requests[0]['url']);
        self::assertSame('Bearer al_ig', $transport->requests[0]['headers']['Authorization']);

        $next = $client->listConversations(cursor: $page->nextCursor, limit: 10);
        self::assertNull($next->nextCursor);
        self::assertStringContainsString('cursor=opaque-cursor', $transport->requests[1]['url']);
    }

    public function test_send_message_sends_idempotency_key_and_preserves_status(): void
    {
        $transport = new MockHttpTransport([
            new HttpResponse(201, json_encode([
                'id' => 'm1',
                'status' => 'sent',
                'provider_message_id' => 'mid-1',
                'conversation_id' => 'c1',
            ], \JSON_THROW_ON_ERROR)),
            new HttpResponse(201, json_encode([
                'id' => 'm1',
                'status' => 'unconfirmed',
                'conversation_id' => 'c1',
                'error_code' => 'unconfirmed',
            ], \JSON_THROW_ON_ERROR)),
            new HttpResponse(409, json_encode([
                'error' => 'window_closed',
                'message' => 'Reply window is closed.',
            ], \JSON_THROW_ON_ERROR)),
        ]);
        $client = new InstagramClient('https://altha.example', 'al_ig', $transport);

        $sent = $client->sendMessage('c1', 'Hola', 'key-1');
        self::assertSame('sent', $sent->status);
        self::assertSame('Idempotency-Key', array_key_first(array_filter(
            $transport->requests[0]['headers'],
            static fn (string $k): bool => 'Idempotency-Key' === $k,
            \ARRAY_FILTER_USE_KEY,
        )) ?: 'Idempotency-Key');
        self::assertSame('key-1', $transport->requests[0]['headers']['Idempotency-Key']);
        self::assertSame('{"text":"Hola"}', $transport->requests[0]['body']);

        $unconfirmed = $client->sendMessage('c1', 'Hola', 'key-2');
        self::assertSame('unconfirmed', $unconfirmed->status);

        try {
            $client->sendMessage('c1', 'Hola', 'key-3');
            self::fail('Expected ApiException');
        } catch (ApiException $e) {
            self::assertSame(409, $e->statusCode);
            self::assertSame('window_closed', $e->apiErrorCode);
        }
    }

    public function test_altha_client_instagram_is_additive_and_keeps_whatsapp_api(): void
    {
        $transport = new MockHttpTransport([
            new HttpResponse(200, json_encode([
                'status' => 'active',
                'enabled' => true,
                'account' => ['username' => 'althos'],
            ], \JSON_THROW_ON_ERROR)),
            new HttpResponse(200, json_encode([
                'channel_configured' => true,
                'connection_status' => 'connected',
            ], \JSON_THROW_ON_ERROR)),
        ]);
        $client = new AlthaClient('https://altha.example', 'al_key', $transport);

        $ig = $client->instagram()->getChannel();
        self::assertSame('active', $ig->status);
        self::assertSame('althos', $ig->account['username'] ?? null);

        $wa = $client->getSecretaryChannel();
        self::assertTrue($wa->channelConfigured);
    }
}
