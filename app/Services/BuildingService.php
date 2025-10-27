<?php

namespace App\Services;

use App\Models\Building;
use Illuminate\Pagination\LengthAwarePaginator;

class BuildingService
{
    /**
     * Получить все здания
     */
    public function getAll(array $params = []): LengthAwarePaginator
    {
        $perPage = $params['per_page'] ?? 15;
        
        return Building::withCount('organizations')
            ->paginate($perPage);
    }
    
    /**
     * Получить здание по ID
     */
    public function findById(int $id): ?Building
    {
        return Building::with(['organizations.phones', 'organizations.activities'])
            ->find($id);
    }
    
    /**
     * Получить организации в здании
     */
    public function getOrganizations(int $buildingId, array $params = []): LengthAwarePaginator
    {
        $perPage = $params['per_page'] ?? 15;
        
        $building = Building::findOrFail($buildingId);
        
        return $building->organizations()
            ->with(['phones', 'activities'])
            ->paginate($perPage);
    }
}

