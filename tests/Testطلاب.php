<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class Testطلاب extends TestCase
{
    private $pdo;
    private $stmt;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->stmt = $this->createMock(PDOStatement::class);
    }

    public function testGetطلاب()
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM طلاب')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Student 1'],
                ['id' => 2, 'name' => 'Student 2'],
            ]);

        $طلاب = new طلاب($this->pdo);
        $result = $طلاب->getطلاب();

        $this->assertEquals([
            ['id' => 1, 'name' => 'Student 1'],
            ['id' => 2, 'name' => 'Student 2'],
        ], $result);
    }

    public function testPostطلاب()
    {
        $data = ['name' => 'New Student'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO طلاب (name) VALUES (:name)')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':name', $data['name']);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->pdo->expects($this->once())
            ->method('lastInsertId')
            ->willReturn(3);

        $طلاب = new طلاب($this->pdo);
        $result = $طلاب->postطلاب($data);

        $this->assertEquals(3, $result);
    }

    public function testPutطلاب()
    {
        $id = 1;
        $data = ['name' => 'Updated Student'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE طلاب SET name = :name WHERE id = :id')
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

        $طلاب = new طلاب($this->pdo);
        $result = $طلاب->putطلاب($id, $data);

        $this->assertEquals(true, $result);
    }

    public function testDeleteطلاب()
    {
        $id = 1;

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM طلاب WHERE id = :id')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', $id);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $طلاب = new طلاب($this->pdo);
        $result = $طلاب->deleteطلاب($id);

        $this->assertEquals(true, $result);
    }
}

class طلاب
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getطلاب()
    {
        $stmt = $this->pdo->query('SELECT * FROM طلاب');
        return $stmt->fetchAll();
    }

    public function postطلاب($data)
    {
        $stmt = $this->pdo->prepare('INSERT INTO طلاب (name) VALUES (:name)');
        $stmt->bindParam(':name', $data['name']);
        $stmt->execute();
        return $this->pdo->lastInsertId();
    }

    public function putطلاب($id, $data)
    {
        $stmt = $this->pdo->prepare('UPDATE طلاب SET name = :name WHERE id = :id');
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function deleteطلاب($id)
    {
        $stmt = $this->pdo->prepare('DELETE FROM طلاب WHERE id = :id');
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}