<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class Testدورات extends TestCase
{
    private $pdo;
    private $stmt;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->stmt = $this->createMock(PDOStatement::class);
    }

    public function testGetدورات()
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM دورات')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'دورة 1'],
                ['id' => 2, 'name' => 'دورة 2'],
            ]);

        $دورات = new دورات($this->pdo);
        $result = $دورات->getدورات();

        $this->assertEquals([
            ['id' => 1, 'name' => 'دورة 1'],
            ['id' => 2, 'name' => 'دورة 2'],
        ], $result);
    }

    public function testPostدورات()
    {
        $data = ['name' => 'دورة جديدة'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO دورات (name) VALUES (:name)')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':name', $data['name']);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $دورات = new دورات($this->pdo);
        $result = $دورات->postدورات($data);

        $this->assertTrue($result);
    }

    public function testPutدورات()
    {
        $id = 1;
        $data = ['name' => 'دورة محدثة'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE دورات SET name = :name WHERE id = :id')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':name', $data['name']);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', $id);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $دورات = new دورات($this->pdo);
        $result = $دورات->putدورات($id, $data);

        $this->assertTrue($result);
    }

    public function testDeleteدورات()
    {
        $id = 1;

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM دورات WHERE id = :id')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', $id);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $دورات = new دورات($this->pdo);
        $result = $دورات->deleteدورات($id);

        $this->assertTrue($result);
    }
}

class دورات
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getدورات()
    {
        $stmt = $this->pdo->query('SELECT * FROM دورات');
        return $stmt->fetchAll();
    }

    public function postدورات($data)
    {
        $stmt = $this->pdo->prepare('INSERT INTO دورات (name) VALUES (:name)');
        $stmt->bindParam(':name', $data['name']);
        return $stmt->execute();
    }

    public function putدورات($id, $data)
    {
        $stmt = $this->pdo->prepare('UPDATE دورات SET name = :name WHERE id = :id');
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function deleteدورات($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM دورات WHERE id = :id');
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}