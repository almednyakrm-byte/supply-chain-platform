<?php

namespace App\Tests\Unit\Auth;

use App\Auth\AuthService;
use App\Auth\LoginService;
use App\Auth\RegisterService;
use App\Auth\UserRepository;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class TestAuth extends TestCase
{
    private $authService;
    private $userRepositoryMock;
    private $loginServiceMock;
    private $registerServiceMock;
    private $sessionMock;

    protected function setUp(): void
    {
        $this->userRepositoryMock = $this->createMock(UserRepository::class);
        $this->loginServiceMock = $this->createMock(LoginService::class);
        $this->registerServiceMock = $this->createMock(RegisterService::class);
        $this->sessionMock = $this->createMock(SessionInterface::class);

        $this->authService = new AuthService(
            $this->userRepositoryMock,
            $this->loginServiceMock,
            $this->registerServiceMock,
            $this->sessionMock
        );
    }

    public function testLoginSuccess()
    {
        // Arrange
        $username = 'testuser';
        $password = 'testpassword';
        $this->userRepositoryMock->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(['username' => $username, 'password' => $password]);

        $this->loginServiceMock->expects($this->once())
            ->method('login')
            ->with(['username' => $username, 'password' => $password])
            ->willReturn(true);

        // Act
        $result = $this->authService->login($username, $password);

        // Assert
        $this->assertTrue($result);
    }

    public function testLoginFailure()
    {
        // Arrange
        $username = 'testuser';
        $password = 'testpassword';
        $this->userRepositoryMock->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        // Act
        $result = $this->authService->login($username, $password);

        // Assert
        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        // Arrange
        $username = 'testuser';
        $password = 'testpassword';
        $this->userRepositoryMock->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $this->registerServiceMock->expects($this->once())
            ->method('register')
            ->with(['username' => $username, 'password' => $password])
            ->willReturn(true);

        // Act
        $result = $this->authService->register($username, $password);

        // Assert
        $this->assertTrue($result);
    }

    public function testRegisterFailure()
    {
        // Arrange
        $username = 'testuser';
        $password = 'testpassword';
        $this->userRepositoryMock->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(['username' => $username, 'password' => $password]);

        // Act
        $result = $this->authService->register($username, $password);

        // Assert
        $this->assertFalse($result);
    }

    public function testSessionLoginSuccess()
    {
        // Arrange
        $username = 'testuser';
        $password = 'testpassword';
        $this->sessionMock->expects($this->once())
            ->method('has')
            ->with('username')
            ->willReturn(true);
        $this->sessionMock->expects($this->once())
            ->method('get')
            ->with('username')
            ->willReturn($username);
        $this->sessionMock->expects($this->once())
            ->method('has')
            ->with('password')
            ->willReturn(true);
        $this->sessionMock->expects($this->once())
            ->method('get')
            ->with('password')
            ->willReturn($password);

        $this->userRepositoryMock->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(['username' => $username, 'password' => $password]);

        $this->loginServiceMock->expects($this->once())
            ->method('login')
            ->with(['username' => $username, 'password' => $password])
            ->willReturn(true);

        // Act
        $result = $this->authService->sessionLogin();

        // Assert
        $this->assertTrue($result);
    }

    public function testSessionLoginFailure()
    {
        // Arrange
        $this->sessionMock->expects($this->once())
            ->method('has')
            ->with('username')
            ->willReturn(false);

        // Act
        $result = $this->authService->sessionLogin();

        // Assert
        $this->assertFalse($result);
    }
}


This test class covers the following scenarios:

1.  Successful login with correct credentials.
2.  Failed login with incorrect credentials.
3.  Successful registration with new credentials.
4.  Failed registration with existing credentials.
5.  Successful session login with stored credentials.
6.  Failed session login without stored credentials.

Each test method follows the Arrange-Act-Assert pattern:

*   **Arrange**: Set up the mock objects and their expectations.
*   **Act**: Call the method being tested.
*   **Assert**: Verify the expected result using assertions like `assertTrue` and `assertFalse`.