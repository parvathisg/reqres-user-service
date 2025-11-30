# ReqRes User Service
A framework-agnostic PHP client for interacting with the ReqRes User API.

This package provides a clean, typed, testable way to interact with the public API at https://reqres.in, including retrieving users, listing paginated users, and creating new users — all mapped into strict DTO objects.

---

## Features

- Retrieve a **single user by ID**
- Retrieve **paginated users**
- Create a **new user**

---

## Installation

```bash
composer require parvathi/reqres-user-service
```

---

## Usage

### 1. Instantiate the Service

```php
use Parvathi\ReqresUserService\Client\GuzzleApiClient;
use Parvathi\ReqresUserService\Service\UserService;

$client = new GuzzleApiClient();
$service = new UserService($client);
```

---

## Retrieve a User

```php
try {
    $user = $service->getUser(1);
    echo $user->firstName;
} catch (\Parvathi\ReqresUserService\Exception\UserNotFoundException $e) {
    echo "User not found!";
}
```

---

## List Paginated Users

```php
$paginated = $service->listUsers(2);

echo $paginated->page;        // 2
echo $paginated->totalPages;  // 2

foreach ($paginated->users as $user) {
    echo $user->email;
}
```

---

## Create a New User

```php
$id = $service->createUser('John Doe', 'Engineer');
echo "Created user with ID: {$id}";
```
---

## Exception Handling

The service can throw:

| Exception | Meaning                                           |
|----------|---------------------------------------------------|
| `UserNotFoundException` | ReqRes API returned 404                           |
| `InvalidResponseException` | Missing fields or invalid JSON in ReqRes response |
| `ApiException` | Network or unexpected error                       |

Example:

```php
try {
    $service->getUser(9999);
} catch (UserNotFoundException $e) {
    // handle not found
}
```

---

## Testing

All tests use **JSON data** from the `tests/Data` folder. No live API calls are made, so tests are fast, reliable, and safe to run offline.

Run tests using PHPUnit:

```bash
vendor/bin/phpunit
```

## Static Analysis

This package uses [PHPStan](https://phpstan.org/) for static analysis to ensure type safety and catch potential issues early.

Run static analysis:

```bash
vendor/bin/phpstan analyse
```
