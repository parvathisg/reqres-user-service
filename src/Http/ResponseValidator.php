<?php

declare(strict_types=1);

namespace Parvathi\ReqresUserService\Http;

use Parvathi\ReqresUserService\Exception\InvalidResponseException;

final class ResponseValidator
{
    /**
     * @param array<string, mixed> $data
     * @return mixed
     *
     * @throws InvalidResponseException
     */
    public static function requireField(array $data, string $field): mixed
    {
        if (!array_key_exists($field, $data)) {
            throw new InvalidResponseException("Missing required field '{$field}' in API response.");
        }

        return $data[$field];
    }
}
