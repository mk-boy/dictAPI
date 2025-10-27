<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexOrganizationsRequest;
use App\Http\Requests\ShowOrganizationRequest;
use App\Http\Resources\OrganizationResource;
use App\Services\OrganizationService;
use App\Services\BuildingService;
use Illuminate\Http\JsonResponse;

/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="API Справочника Организаций",
 *     description="REST API для управления организациями, зданиями и видами деятельности"
 * )
 *
 * @OA\Server(
 *     url="http://localhost:8000",
 *     description="API Сервер"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="apiKey",
 *     type="apiKey",
 *     in="header",
 *     name="X-API-Key",
 *     description="API ключ: your-static-api-key-here"
 * )
 *
 * @OA\Tag(name="Организации", description="API для работы с организациями")
 */
class OrganizationController extends Controller
{
    public function __construct(
        private OrganizationService $organizationService,
        private BuildingService $buildingService
    ) {}

    /**
     * @OA\Get(
     *     path="/api/organizations",
     *     summary="Получить все организации",
     *     tags={"Организации"},
     *     security={{"apiKey": {}}},
     *     @OA\Response(response=200, description="Список организаций")
     * )
     * Получить все организации с фильтрами и пагинацией
     */
    public function index(IndexOrganizationsRequest $request): JsonResponse
    {
        $organizations = $this->organizationService->search($request->validated());
        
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

    /**
     * @OA\Get(
     *     path="/api/organizations/{id}",
     *     summary="Получить организацию по ID",
     *     tags={"Организации"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Организация"),
     *     @OA\Response(response=404, description="Не найдено")
     * )
     * Получить организацию по ID
     */
    public function show(int $id): JsonResponse
    {
        $organization = $this->organizationService->findById($id);
        
        if (!$organization) {
            return response()->json([
                'success' => false,
                'message' => 'Организация не найдена',
                'data' => null
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new OrganizationResource($organization)
        ]);
    }
}
