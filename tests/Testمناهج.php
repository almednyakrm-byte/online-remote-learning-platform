<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use PDO;
use PDOStatement;

class Testمناهج extends TestCase
{
    private $pdo;
    private $statement;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->statement = $this->createMock(PDOStatement::class);
    }

    public function testGetمناهج(): void
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM مناهج')
            ->willReturn($this->statement);

        $this->statement->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->statement->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'مناهج1'],
                ['id' => 2, 'name' => 'مناهج2'],
            ]);

        $مناهجController = new مناهجController($this->pdo);
        $result = $مناهجController->getمناهج($request, $response);

        $this->assertIsArray($result);
        $this->assertCount(2, $result);
    }

    public function testPostمناهج(): void
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['name' => 'مناهج3']);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO مناهج (name) VALUES (:name)')
            ->willReturn($this->statement);

        $this->statement->expects($this->once())
            ->method('bindParam')
            ->with(':name', 'مناهج3');

        $this->statement->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->pdo->expects($this->once())
            ->method('lastInsertId')
            ->willReturn(3);

        $مناهجController = new مناهجController($this->pdo);
        $result = $مناهجController->postمناهج($request, $response);

        $this->assertIsArray($result);
        $this->assertEquals(3, $result['id']);
    }

    public function testPutمناهج(): void
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['name' => 'مناهج1 updated']);

        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE مناهج SET name = :name WHERE id = :id')
            ->willReturn($this->statement);

        $this->statement->expects($this->once())
            ->method('bindParam')
            ->with(':name', 'مناهج1 updated');

        $this->statement->expects($this->once())
            ->method('bindParam')
            ->with(':id', 1);

        $this->statement->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $مناهجController = new مناهجController($this->pdo);
        $result = $مناهجController->putمناهج($request, $response);

        $this->assertIsArray($result);
        $this->assertEquals('مناهج1 updated', $result['name']);
    }

    public function testDeleteمناهج(): void
    {
        $request = $this->createMock(ServerRequestInterface::class);
        $response = $this->createMock(ResponseInterface::class);

        $request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM مناهج WHERE id = :id')
            ->willReturn($this->statement);

        $this->statement->expects($this->once())
            ->method('bindParam')
            ->with(':id', 1);

        $this->statement->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $مناهجController = new مناهجController($this->pdo);
        $result = $مناهجController->deleteمناهج($request, $response);

        $this->assertIsArray($result);
        $this->assertEquals(1, $result['id']);
    }
}