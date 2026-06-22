<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Log\LoggerInterface;
use Psr\Log\LogLevel;

class TestAuth extends TestCase
{
    private $auth;
    private $dbMock;

    protected function setUp(): void
    {
        $this->dbMock = $this->createMock(\PDO::class);
        $this->auth = new Auth($this->dbMock);
    }

    public function testLoginSuccess()
    {
        $username = 'testUser';
        $password = 'testPassword';

        $this->dbMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE username = :username')
            ->willReturn($this->dbMock);

        $this->dbMock->expects($this->once())
            ->method('execute')
            ->with([':username' => $username]);

        $this->dbMock->expects($this->once())
            ->method('fetch')
            ->willReturn(['username' => $username, 'password' => $password]);

        $result = $this->auth->login($username, $password);

        $this->assertTrue($result);
    }

    public function testLoginFailure()
    {
        $username = 'testUser';
        $password = 'wrongPassword';

        $this->dbMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE username = :username')
            ->willReturn($this->dbMock);

        $this->dbMock->expects($this->once())
            ->method('execute')
            ->with([':username' => $username]);

        $this->dbMock->expects($this->once())
            ->method('fetch')
            ->willReturn(['username' => $username, 'password' => 'testPassword']);

        $result = $this->auth->login($username, $password);

        $this->assertFalse($result);
    }

    public function testRegisterSuccess()
    {
        $username = 'newUser';
        $password = 'newPassword';

        $this->dbMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO users (username, password) VALUES (:username, :password)')
            ->willReturn($this->dbMock);

        $this->dbMock->expects($this->once())
            ->method('execute')
            ->with([':username' => $username, ':password' => $password]);

        $result = $this->auth->register($username, $password);

        $this->assertTrue($result);
    }

    public function testRegisterFailure()
    {
        $username = 'existingUser';
        $password = 'newPassword';

        $this->dbMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE username = :username')
            ->willReturn($this->dbMock);

        $this->dbMock->expects($this->once())
            ->method('execute')
            ->with([':username' => $username]);

        $this->dbMock->expects($this->once())
            ->method('fetch')
            ->willReturn(['username' => $username]);

        $result = $this->auth->register($username, $password);

        $this->assertFalse($result);
    }
}