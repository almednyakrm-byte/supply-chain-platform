<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\MaterialsController;
use App\Repository\MaterialsRepository;
use App\Service\MaterialsService;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class Testمواد extends TestCase
{
    private $materialsController;
    private $materialsRepository;
    private $materialsService;
    private $pdo;

    protected function setUp(): void
    {
        $this->materialsRepository = $this->createMock(MaterialsRepository::class);
        $this->materialsService = $this->createMock(MaterialsService::class);
        $this->pdo = $this->createMock(PDO::class);
        $this->materialsController = new MaterialsController($this->materialsRepository, $this->materialsService, $this->pdo);
    }

    public function testGetMaterials()
    {
        $expectedResponse = ['materials' => []];
        $this->materialsRepository->expects($this->once())
            ->method('getAllMaterials')
            ->willReturn($expectedResponse);
        $response = $this->materialsController->getMaterials();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreateMaterial()
    {
        $materialData = ['name' => 'Material 1', 'description' => 'This is a material'];
        $expectedResponse = ['message' => 'Material created successfully'];
        $this->materialsService->expects($this->once())
            ->method('createMaterial')
            ->with($materialData)
            ->willReturn($expectedResponse);
        $response = $this->materialsController->createMaterial($materialData);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateMaterial()
    {
        $materialId = 1;
        $materialData = ['name' => 'Material 1', 'description' => 'This is a material'];
        $expectedResponse = ['message' => 'Material updated successfully'];
        $this->materialsService->expects($this->once())
            ->method('updateMaterial')
            ->with($materialId, $materialData)
            ->willReturn($expectedResponse);
        $response = $this->materialsController->updateMaterial($materialId, $materialData);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteMaterial()
    {
        $materialId = 1;
        $expectedResponse = ['message' => 'Material deleted successfully'];
        $this->materialsService->expects($this->once())
            ->method('deleteMaterial')
            ->with($materialId)
            ->willReturn($expectedResponse);
        $response = $this->materialsController->deleteMaterial($materialId);
        $this->assertEquals($expectedResponse, $response);
    }
}



// App\Controller\MaterialsController.php

namespace App\Controller;

use App\Repository\MaterialsRepository;
use App\Service\MaterialsService;
use PDO;

class MaterialsController
{
    private $materialsRepository;
    private $materialsService;
    private $pdo;

    public function __construct(MaterialsRepository $materialsRepository, MaterialsService $materialsService, PDO $pdo)
    {
        $this->materialsRepository = $materialsRepository;
        $this->materialsService = $materialsService;
        $this->pdo = $pdo;
    }

    public function getMaterials()
    {
        return $this->materialsRepository->getAllMaterials();
    }

    public function createMaterial(array $materialData)
    {
        return $this->materialsService->createMaterial($materialData);
    }

    public function updateMaterial(int $materialId, array $materialData)
    {
        return $this->materialsService->updateMaterial($materialId, $materialData);
    }

    public function deleteMaterial(int $materialId)
    {
        return $this->materialsService->deleteMaterial($materialId);
    }
}



// App\Repository\MaterialsRepository.php

namespace App\Repository;

class MaterialsRepository
{
    public function getAllMaterials()
    {
        // Implement logic to retrieve all materials from database
        return [];
    }
}



// App\Service\MaterialsService.php

namespace App\Service;

class MaterialsService
{
    public function createMaterial(array $materialData)
    {
        // Implement logic to create a new material
        return ['message' => 'Material created successfully'];
    }

    public function updateMaterial(int $materialId, array $materialData)
    {
        // Implement logic to update an existing material
        return ['message' => 'Material updated successfully'];
    }

    public function deleteMaterial(int $materialId)
    {
        // Implement logic to delete a material
        return ['message' => 'Material deleted successfully'];
    }
}