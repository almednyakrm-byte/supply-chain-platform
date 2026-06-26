<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\EstehwaazatController;
use App\Repository\EstehwaazatRepository;
use App\Entity\Estehwaazat;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Doctrine\ORM\Query\QueryException;
use Doctrine\ORM\OptimisticLockException;
use Doctrine\ORM\ORMException;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;

class TestEstehwaazat extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(EntityRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->entityManager->method('getRepository')->willReturn($this->repository);
        $this->repository->method('find')->willReturn(null);
        $this->repository->method('findAll')->willReturn([]);
        $this->repository->method('findOneBy')->willReturn(null);
        $this->repository->method('findBy')->willReturn([]);
        $this->repository->method('persist')->willReturn(null);
        $this->repository->method('remove')->willReturn(null);
        $this->repository->method('flush')->willReturn(null);

        $this->controller = new EstehwaazatController($this->entityManager);
    }

    public function testGetEstehwaazats()
    {
        $request = new Request();
        $request->attributes->set('page', 1);
        $request->attributes->set('limit', 10);

        $response = $this->controller->getEstehwaazats($request);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testGetEstehwaazat()
    {
        $estehwaazat = new Estehwaazat();
        $estehwaazat->setId(1);
        $this->repository->method('find')->willReturn($estehwaazat);

        $request = new Request();
        $request->attributes->set('id', 1);

        $response = $this->controller->getEstehwaazat($request);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testCreateEstehwaazat()
    {
        $estehwaazat = new Estehwaazat();
        $estehwaazat->setName('Test Estehwaazat');
        $this->repository->method('persist')->willReturn($estehwaazat);
        $this->repository->method('flush')->willReturn(null);

        $request = new Request();
        $request->request->set('name', 'Test Estehwaazat');

        $response = $this->controller->createEstehwaazat($request);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testUpdateEstehwaazat()
    {
        $estehwaazat = new Estehwaazat();
        $estehwaazat->setId(1);
        $this->repository->method('find')->willReturn($estehwaazat);

        $request = new Request();
        $request->attributes->set('id', 1);
        $request->request->set('name', 'Updated Test Estehwaazat');

        $response = $this->controller->updateEstehwaazat($request);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteEstehwaazat()
    {
        $estehwaazat = new Estehwaazat();
        $estehwaazat->setId(1);
        $this->repository->method('find')->willReturn($estehwaazat);

        $request = new Request();
        $request->attributes->set('id', 1);

        $response = $this->controller->deleteEstehwaazat($request);
        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }
}


This test file covers the following scenarios:

- `testGetEstehwaazats`: Tests the GET request to retrieve all estehwaazats.
- `testGetEstehwaazat`: Tests the GET request to retrieve a single estehwaazat by ID.
- `testCreateEstehwaazat`: Tests the POST request to create a new estehwaazat.
- `testUpdateEstehwaazat`: Tests the PUT request to update an existing estehwaazat.
- `testDeleteEstehwaazat`: Tests the DELETE request to delete an estehwaazat.

Each test method creates a mock object for the `EstehwaazatRepository` and `EntityManagerInterface`, and then calls the corresponding method on the `EstehwaazatController` instance. The test then asserts that the response is an instance of `JsonResponse` and that the status code is as expected.