<?php

namespace App\Services;

use App\Models\Organization;
use App\Models\Activity;
use Illuminate\Pagination\LengthAwarePaginator;

class OrganizationService
{
    /**
     * Поиск организаций с фильтрами и пагинацией
     */
    public function search(array $params): LengthAwarePaginator
    {
        $perPage = $params['per_page'] ?? 15;
        
        $query = Organization::with(['building', 'phones', 'activities']);
        
        // Фильтр по названию
        if (isset($params['name'])) {
            $query->where('name', 'LIKE', "%{$params['name']}%");
        }
        
        // Фильтр по зданию
        if (isset($params['building_id'])) {
            $query->where('building_id', $params['building_id']);
        }
        
        // Фильтр по виду деятельности
        if (isset($params['activity_id'])) {
            $activityIds = $this->getDescendantActivityIds($params['activity_id']);
            $query->whereHas('activities', function ($q) use ($activityIds) {
                $q->whereIn('activities.id', $activityIds);
            });
        }
        
        // Геолокация по радиусу
        if (isset($params['latitude']) && isset($params['longitude']) && isset($params['radius'])) {
            $query->join('buildings', 'organizations.building_id', '=', 'buildings.id')
                ->select('organizations.*')
                ->selectRaw(
                    '(6371000 * acos(cos(radians(?)) * cos(radians(buildings.latitude)) * cos(radians(buildings.longitude) - radians(?)) + sin(radians(?)) * sin(radians(buildings.latitude)))) AS distance',
                    [$params['latitude'], $params['longitude'], $params['latitude']]
                )
                ->having('distance', '<=', $params['radius'])
                ->orderBy('distance');
        }
        
        // Геолокация по прямоугольной области
        if (isset($params['lat1']) && isset($params['lon1']) && isset($params['lat2']) && isset($params['lon2'])) {
            $minLat = min($params['lat1'], $params['lat2']);
            $maxLat = max($params['lat1'], $params['lat2']);
            $minLon = min($params['lon1'], $params['lon2']);
            $maxLon = max($params['lon1'], $params['lon2']);
            
            $query->whereHas('building', function ($q) use ($minLat, $maxLat, $minLon, $maxLon) {
                $q->whereBetween('latitude', [$minLat, $maxLat])
                  ->whereBetween('longitude', [$minLon, $maxLon]);
            });
        }
        
        return $query->paginate($perPage);
    }
    
    /**
     * Получить организацию по ID
     */
    public function findById(int $id): ?Organization
    {
        return Organization::with(['building', 'phones', 'activities'])->find($id);
    }
    
    /**
     * Получить все организации
     */
    public function getAll(array $params = []): LengthAwarePaginator
    {
        $perPage = $params['per_page'] ?? 15;
        
        return Organization::with(['building', 'phones', 'activities'])
            ->paginate($perPage);
    }
    
    /**
     * Рекурсивно получить все ID дочерних видов деятельности
     */
    private function getDescendantActivityIds(int $activityId): array
    {
        $ids = [];
        
        $activity = Activity::with('children')->find($activityId);
        
        if (!$activity) {
            return $ids;
        }
        
        // Загрузить дочерние элементы, если еще не загружены
        if (!$activity->relationLoaded('children')) {
            $activity->load('children');
        }
        
        foreach ($activity->children as $child) {
            $ids[] = $child->id;
            // Рекурсивно загрузить дочерние элементы для каждого ребенка
            $child->load('children');
            $ids = array_merge($ids, $this->getDescendantActivityIds($child->id));
        }
        
        return $ids;
    }
}

