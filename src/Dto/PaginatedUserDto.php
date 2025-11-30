<?php

declare(strict_types=1);

namespace Parvathi\ReqresUserService\Dto;

use JsonSerializable;

final class PaginatedUserDto implements JsonSerializable
{
    /**
     * @param UserDto[] $users
     */
    public function __construct(
        public readonly int $page,
        public readonly int $perPage,
        public readonly int $total,
        public readonly int $totalPages,
        public readonly array $users
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'page' => $this->page,
            'per_page' => $this->perPage,
            'total' => $this->total,
            'total_pages' => $this->totalPages,
            'users' => array_map(
                fn(UserDto $u): array => $u->toArray(),
                $this->users
            ),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
