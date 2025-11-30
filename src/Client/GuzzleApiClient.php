<?php

declare(strict_types=1);

namespace Parvathi\ReqresUserService\Client;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use JsonException;

final class GuzzleApiClient implements ApiClientInterface
{
    public function __construct(private ClientInterface $client) {}

    public function get(string $url, array $query = []): array
    {
        return $this->request('GET', $url, ['query' => $query]);
    }

    public function post(string $url, array $body = []): array
    {
        return $this->request('POST', $url, ['json' => $body]);
    }

    /**
     * @param array<string, mixed> $options
     * @return array<string, mixed>
     */
    private function request(string $method, string $url, array $options = []): array
    {
        try {
            $response = $this->client->request($method, $url, $options);

            return json_decode(
                $response->getBody()->getContents(),
                true,
                flags: JSON_THROW_ON_ERROR
            );
        } catch (GuzzleException|JsonException $e) {
            throw new ApiException("{$method} request failed: {$e->getMessage()}", 0, $e);
        }
    }
}
