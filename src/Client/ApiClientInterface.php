<?php

declare(strict_types=1);

namespace Parvathi\ReqresUserService\Client;

interface ApiClientInterface
{
    /**
     * @param string $url
     * @param array<string, mixed> $query
     * @return array<string, mixed> The decoded JSON response
     */
    public function get(string $url, array $query = []): array;

    /**
     * @param string $url
     * @param array<string, mixed> $body
     * @return array<string, mixed> The decoded JSON response
     */
    public function post(string $url, array $body = []): array;
}
