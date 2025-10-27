<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexBuildingsRequest;
use App\Http\Requests\IndexOrganizationsRequest;
use App\Http\Resources\BuildingResource;
use App\Http\Resources\OrganizationResource;
use App\Services\BuildingService;
use Illuminate\Http\JsonResponse;

/**
 * @OA\Tag(name="Здания", description="API для работы со зданиями")
 */
class BuildingController extends Controller
{
    public function __construct(
        private BuildingService $buildingService
    ) {}

    /**
     * @OA\Get(
     *     path="/api/buildings",
     *     summary="Получить все здания",
     *     tags={"Здания"},
     *     security={{"apiKey": {}}},
     *     @OA\Response(response=200, description="Список зданий")
     * )
     * Получить все здания
     */
    public function index(IndexBuildingsRequest $request): JsonResponse
    {
        $buildings = $this->buildingService->getAll($request->validated());
        
        return response()->json([
            'success' => true,
            'data' => BuildingResource::collection($buildings),
            'meta' => [
                'current_page' => $buildings->currentPage(),
                'last_page' => $buildings->lastPage(),
                'per_page' => $buildings->perPage(),
                'total' => $buildings->total(),
            ]
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/buildings/{id}",
     *     summary="Получить здание по ID",
     *     tags={"Здания"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Здание"),
     *     @OA\Response(response=404, description="Не найдено")
     * )
     * Получить здание по ID
     */
    public function show(int $id): JsonResponse
    {
        $building = $this->buildingService->findById($id);
        
        if (!$building) {
            return response()->json([
                'success' => false,
                'message' => 'Здание не найдено',
                'data' => null
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new BuildingResource($building)
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/buildings/{id}/organizations",
     *     summary="Получить организации в здании",
     *     tags={"Здания"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Организации в здании")
     * )
     * Получить организации в здании
     */
    public function organizations(IndexOrganizationsRequest $request, int $id): JsonResponse
    {
        $organizations = $this->buildingService->getOrganizations($id, $request->validated());
        
        return response()->json([
            'success' => true,
            'data' => OrganizationResource::collection($organizations),
            'meta' => [
                'current_page' => $organizations->currentPage(),
                'last_page' => $organizations->lastPage(),
                'per_page' => $organizations->perPage(),
                'total' => $organizations->total(),
            ]
        ]);
    }
}
