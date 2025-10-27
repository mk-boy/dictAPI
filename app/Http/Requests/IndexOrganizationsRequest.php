<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IndexOrganizationsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'activity_id' => 'sometimes|integer|exists:activities,id',
            'building_id' => 'sometimes|integer|exists:buildings,id',
            'latitude' => 'sometimes|required_with:longitude,radius|numeric|between:-90,90',
            'longitude' => 'sometimes|required_with:latitude,radius|numeric|between:-180,180',
            'radius' => 'sometimes|required_with:latitude,longitude|integer|min:1',
            'lat1' => 'sometimes|required_with:lon1,lat2,lon2|numeric|between:-90,90',
            'lon1' => 'sometimes|required_with:lat1,lat2,lon2|numeric|between:-180,180',
            'lat2' => 'sometimes|required_with:lat1,lon1,lon2|numeric|between:-90,90',
            'lon2' => 'sometimes|required_with:lat1,lon1,lat2|numeric|between:-180,180',
            'page' => 'sometimes|integer|min:1',
            'per_page' => 'sometimes|integer|min:1|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'latitude.between' => 'Широта должна быть в диапазоне от -90 до 90',
            'longitude.between' => 'Долгота должна быть в диапазоне от -180 до 180',
            'radius.min' => 'Радиус должен быть больше 0',
        ];
    }
}

