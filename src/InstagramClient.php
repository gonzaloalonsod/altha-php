<?php

declare(strict_types=1);

namespace AlthoSalud\Altha;

use AlthoSalud\Altha\Contract\HttpTransportInterface;
use AlthoSalud\Altha\Contract\InstagramClientInterface;
use AlthoSalud\Altha\Dto\InstagramChannelStatus;
use AlthoSalud\Altha\Dto\InstagramConnectSession;
use AlthoSalud\Altha\Dto\InstagramConversationPage;
use AlthoSalud\Altha\Dto\InstagramMessagePage;
use AlthoSalud\Altha\Dto\InstagramSendResult;
use AlthoSalud\Altha\Exception\ApiException;
use AlthoSalud\Altha\Exception\ConfigurationException;
use AlthoSalud\Altha\Exception\InvalidResponseException;
use AlthoSalud\Altha\Http\CurlTransport;

final readonly class InstagramClient implements InstagramClientInterface
{
    public function __construct(
        private string $baseUrl,
        private ?string $apiKey = null,
        private HttpTransportInterface $transport = new CurlTransport(),
    ) {
    }

    public function withApiKey(string $apiKey): InstagramClientInterface
    {
        return new self($this->baseUrl, $apiKey, $this->transport);
    }

    public function getChannel(): InstagramChannelStatus
    {
        return InstagramChannelStatus::fromArray($this->request('GET', '/api/v1/instagram/channel'));
    }

    public function connect(array $payload): InstagramConnectSession
    {
        return InstagramConnectSession::fromArray($this->request('POST', '/api/v1/instagram/connect', $payload));
    }

    public function disconnect(): InstagramChannelStatus
    {
        return InstagramChannelStatus::fromArray($this->request('DELETE', '/api/v1/instagram/channel'));
    }

    public function listConversations(?string $cursor = null, int $limit = 20): InstagramConversationPage
    {
        $query = ['limit' => max(1, $limit)];
        if (null !== $cursor && '' !== $cursor) {
            $query['cursor'] = $cursor;
        }

        return InstagramConversationPage::fromArray(
            $this->request('GET', '/api/v1/instagram/conversations?'.http_build_query($query)),
        );
    }

    public function listMessages(string $conversationId, ?string $cursor = null, int $limit = 20): InstagramMessagePage
    {
        $conversationId = trim($conversationId);
        if ('' === $conversationId) {
            throw new \InvalidArgumentException('conversationId must not be empty.');
        }
        $query = ['limit' => max(1, $limit)];
        if (null !== $cursor && '' !== $cursor) {
            $query['cursor'] = $cursor;
        }

        return InstagramMessagePage::fromArray(
            $this->request(
                'GET',
                '/api/v1/instagram/conversations/'.rawurlencode($conversationId).'/messages?'.http_build_query($query),
            ),
        );
    }

    public function sendMessage(string $conversationId, string $text, string $idempotencyKey): InstagramSendResult
    {
        $conversationId = trim($conversationId);
        $text = trim($text);
        $idempotencyKey = trim($idempotencyKey);
        if ('' === $conversationId || '' === $text || '' === $idempotencyKey) {
            throw new \InvalidArgumentException('conversationId, text, and idempotencyKey are required.');
        }

        return InstagramSendResult::fromArray($this->request(
            'POST',
            '/api/v1/instagram/conversations/'.rawurlencode($conversationId).'/messages',
            ['text' => $text],
            extraHeaders: ['Idempotency-Key' => $idempotencyKey],
        ));
    }

    /**
     * @param array<string, mixed>|null $jsonBody
     * @param array<string, string>     $extraHeaders
     *
     * @return array<string, mixed>
     */
    private function request(
        string $method,
        string $path,
        ?array $jsonBody = null,
        array $extraHeaders = [],
    ): array {
        $baseUrl = rtrim(trim($this->baseUrl), '/');
        if ('' === $baseUrl) {
            throw ConfigurationException::missingBaseUrl();
        }

        $apiKey = null === $this->apiKey ? '' : trim($this->apiKey);
        if ('' === $apiKey) {
            throw ConfigurationException::missingApiKey();
        }

        $headers = array_merge([
            'Accept' => 'application/json',
            'Authorization' => 'Bearer '.$apiKey,
        ], $extraHeaders);

        $body = null;
        if (null !== $jsonBody) {
            $headers['Content-Type'] = 'application/json';
            try {
                $body = json_encode($jsonBody, \JSON_THROW_ON_ERROR);
            } catch (\JsonException $exception) {
                throw InvalidResponseException::message('request body is not valid JSON.', $exception);
            }
        }

        $response = $this->transport->request($method, $baseUrl.$path, $body, $headers);

        if ($response->statusCode < 200 || $response->statusCode >= 300) {
            $payload = $this->decodeError($response->body);
            $errorCode = \is_string($payload['error'] ?? null) ? $payload['error'] : null;
            $message = \is_string($payload['message'] ?? null)
                ? $payload['message']
                : 'Altha returned HTTP '.$response->statusCode.'.';

            throw new ApiException($response->statusCode, $errorCode, $message, $payload);
        }

        return $this->decode($response->body);
    }

    /**
     * @return array<string, mixed>
     */
    private function decodeError(string $content): array
    {
        if ('' === trim($content)) {
            return [];
        }

        try {
            $payload = json_decode($content, true, 512, \JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return [];
        }

        if (!\is_array($payload) || array_is_list($payload)) {
            return [];
        }

        /** @var array<string, mixed> $payload */
        return $payload;
    }

    /**
     * @return array<string, mixed>
     */
    private function decode(string $content): array
    {
        if ('' === $content) {
            throw InvalidResponseException::message('empty response body.');
        }

        try {
            $payload = json_decode($content, true, 512, \JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw InvalidResponseException::message('body is not valid JSON.', $exception);
        }

        if (!\is_array($payload)) {
            throw InvalidResponseException::message('JSON root must be an object.');
        }

        /** @var array<string, mixed> $payload */
        return $payload;
    }
}
