<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;
use GuzzleHttp\Psr7\Stream;
use GuzzleHttp\Psr7\Response;

class Testتوريدات extends TestCase
{
    private $pdo;
    private $request;
    private $response;
    private $stream;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(\PDO::class);
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
        $this->stream = $this->createMock(StreamInterface::class);
    }

    public function testGetتوريدات()
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM توريدات')
            ->willReturn($this->createMock(\PDOStatement::class));

        $controller = new توريداتController($this->pdo);
        $response = $controller->getتوريدات($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testPostتوريدات()
    {
        $data = ['name' => 'Test توريدات', 'description' => 'Test description'];
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO توريدات (name, description) VALUES (:name, :description)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $controller = new توريداتController($this->pdo);
        $response = $controller->postتوريدات($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testPutتوريدات()
    {
        $id = 1;
        $data = ['name' => 'Test توريدات', 'description' => 'Test description'];
        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn($data);
        $this->request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn($id);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE توريدات SET name = :name, description = :description WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $controller = new توريداتController($this->pdo);
        $response = $controller->putتوريدات($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteتوريدات()
    {
        $id = 1;
        $this->request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn($id);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM توريدات WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $controller = new توريداتController($this->pdo);
        $response = $controller->deleteتوريدات($this->request, $this->response);

        $this->assertInstanceOf(ResponseInterface::class, $response);
        $this->assertEquals(204, $response->getStatusCode());
    }
}