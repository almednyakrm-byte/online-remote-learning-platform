<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;
use PDO;
use PDOStatement;

class Testمدرسون extends TestCase
{
    private MockObject $pdo;
    private MockObject $pdoStatement;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->pdoStatement = $this->createMock(PDOStatement::class);
    }

    public function testGetمدرسون(): void
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);
        $stream = $this->createMock(StreamInterface::class);

        $this->pdo
            ->method('prepare')
            ->willReturn($this->pdoStatement);

        $this->pdoStatement
            ->method('execute')
            ->willReturn(true);

        $this->pdoStatement
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Teacher 1'],
                ['id' => 2, 'name' => 'Teacher 2'],
            ]);

        $response
            ->method('getBody')
            ->willReturn($stream);

        $stream
            ->method('write')
            ->with(json_encode([
                ['id' => 1, 'name' => 'Teacher 1'],
                ['id' => 2, 'name' => 'Teacher 2'],
            ]));

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testPostمدرسون(): void
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);
        $stream = $this->createMock(StreamInterface::class);

        $request
            ->method('getParsedBody')
            ->willReturn(['name' => 'New Teacher']);

        $this->pdo
            ->method('prepare')
            ->willReturn($this->pdoStatement);

        $this->pdoStatement
            ->method('execute')
            ->with(['name' => 'New Teacher'])
            ->willReturn(true);

        $this->pdo
            ->method('lastInsertId')
            ->willReturn(3);

        $response
            ->method('getBody')
            ->willReturn($stream);

        $stream
            ->method('write')
            ->with(json_encode(['id' => 3, 'name' => 'New Teacher']));

        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testPutمدرسون(): void
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);
        $stream = $this->createMock(StreamInterface::class);

        $request
            ->method('getParsedBody')
            ->willReturn(['name' => 'Updated Teacher']);

        $this->pdo
            ->method('prepare')
            ->willReturn($this->pdoStatement);

        $this->pdoStatement
            ->method('execute')
            ->with(['name' => 'Updated Teacher', 'id' => 1])
            ->willReturn(true);

        $response
            ->method('getBody')
            ->willReturn($stream);

        $stream
            ->method('write')
            ->with(json_encode(['id' => 1, 'name' => 'Updated Teacher']));

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteمدرسون(): void
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $this->pdo
            ->method('prepare')
            ->willReturn($this->pdoStatement);

        $this->pdoStatement
            ->method('execute')
            ->with([1])
            ->willReturn(true);

        $this->assertEquals(204, $response->getStatusCode());
    }
}