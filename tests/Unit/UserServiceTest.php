<?php

use Parvathi\ReqresUserService\Dto\PaginatedUserDto;
use Parvathi\ReqresUserService\Exception\InvalidResponseException;
use Parvathi\ReqresUserService\Exception\UserNotFoundException;
use PHPUnit\Framework\TestCase;
use Parvathi\ReqresUserService\Client\ApiClientInterface;
use Parvathi\ReqresUserService\Dto\UserDto;
use Parvathi\ReqresUserService\Service\UserService;

final class UserServiceTest extends TestCase
{
    /**
     * @param array<string,mixed>|Throwable $returnOrException
     */
    private function createServiceWithMock(array|Throwable $returnOrException): UserService
    {
        $mock = $this->createMock(ApiClientInterface::class);

        if ($returnOrException instanceof Throwable) {
            $mock->method('get')->willThrowException($returnOrException);
            $mock->method('post')->willThrowException($returnOrException);
        } else {
            $mock->method('get')->willReturn($returnOrException);
            $mock->method('post')->willReturn($returnOrException);
        }

        return new UserService($mock);
    }

    public function testGetUser(): void
    {
        $service = $this->createServiceWithMock($this->loadData('user.json'));
        $user = $service->getUser(1);

        $this->assertInstanceOf(UserDto::class, $user);
        $this->assertSame(1, $user->id);
        $this->assertSame('Janet', $user->firstName);
    }

    public function testGetUserReturns404ForNonExistingUser(): void
    {
        $service = $this->createServiceWithMock(new UserNotFoundException());
        $this->expectException(UserNotFoundException::class);
        $service->getUser(999999);
    }

    public function testListUsersReturnsPaginatedUsersDto(): void
    {
        $service = $this->createServiceWithMock($this->loadData('users.json'));
        $paginated = $service->listUsers(2);

        $this->assertInstanceOf(PaginatedUserDto::class, $paginated);
        $this->assertSame(2, $paginated->page);
        $this->assertSame(6, $paginated->perPage);
        $this->assertSame(12, $paginated->total);
        $this->assertSame(2, $paginated->totalPages);
        $this->assertCount(6, $paginated->users);

        $firstUser = $paginated->users[0];
        $this->assertInstanceOf(UserDto::class, $firstUser);
        $this->assertSame(7, $firstUser->id);
        $this->assertSame('michael.lawson@reqres.in', $firstUser->email);
        $this->assertSame('Michael', $firstUser->firstName);
        $this->assertSame('Lawson', $firstUser->lastName);
    }

    public function testCreateUser(): void
    {
        $service = $this->createServiceWithMock(['id' => 123, 'createdAt' => '2024-01-01T00:00:00Z']);
        $id = $service->createUser('George Clooney', 'Actor');
        $this->assertSame(123, $id);
    }

    public function testCreateUserReturnsExceptionWhenRequiredFieldsAreMissing(): void
    {
        $service = $this->createServiceWithMock(new InvalidResponseException());
        $this->expectException(InvalidResponseException::class);
        $service->createUser('', '');
    }

    /**
     * @return array<string, mixed>
     */
    private function loadData(string $filename): array
    {
        $json = file_get_contents(__DIR__ . '/Data/' . $filename);
        if ($json === false) {
            $this->fail("Failed to read : {$filename}");
        }

        $data = json_decode($json, true);
        if (!is_array($data)) {
            $this->fail("Invalid JSON in : {$filename}");
        }

        return $data;
    }
}
