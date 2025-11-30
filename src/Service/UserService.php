<?php

declare(strict_types=1);

namespace Parvathi\ReqresUserService\Service;

use Parvathi\ReqresUserService\Client\ApiClientInterface;
use Parvathi\ReqresUserService\Dto\PaginatedUserDto;
use Parvathi\ReqresUserService\Dto\UserDto;
use Parvathi\ReqresUserService\Exception\UserNotFoundException;
use Parvathi\ReqresUserService\Http\ResponseValidator;
use Throwable;

final class UserService
{
    private const BASE_URL = 'https://reqres.in/api/users';

    public function __construct(private ApiClientInterface $apiClient) {}

    public function getUser(int $id): UserDto
    {
        try {
            $response = $this->apiClient->get(self::BASE_URL . "/{$id}");
            $userData = ResponseValidator::requireField($response, 'data');
        } catch (Throwable $e) {
            throw new UserNotFoundException("User {$id} not found", 0, $e);
        }

        return new UserDto(
            id: (int)$userData['id'],
            email: $userData['email'],
            firstName: $userData['first_name'],
            lastName: $userData['last_name'],
            avatar: $userData['avatar']
        );
    }

    public function listUsers(int $page = 1): PaginatedUserDto
    {
        $response = $this->apiClient->get(self::BASE_URL . "?page={$page}");
        $userList = ResponseValidator::requireField($response, 'data');

        $users = array_map(
            fn(array $user) => new UserDto(
                id: (int)$user['id'],
                email: $user['email'],
                firstName: $user['first_name'],
                lastName: $user['last_name'],
                avatar: $user['avatar']
            ),
            $userList
        );

        return new PaginatedUserDto(
            page: (int)$response['page'],
            perPage: (int)$response['per_page'],
            total: (int)$response['total'],
            totalPages: (int)$response['total_pages'],
            users: $users
        );
    }

    public function createUser(string $name, string $job): int
    {
        $response = $this->apiClient->post(self::BASE_URL, compact('name', 'job'));

        return (int) ResponseValidator::requireField($response, 'id');
    }
}
