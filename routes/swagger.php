<?php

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
 * @OA\Tag(name="Организации", description="Операции с организациями")
 * @OA\Tag(name="Здания", description="Операции со зданиями")
 *
 * @OA\SecurityScheme(
 *     securityScheme="apiKey",
 *     type="apiKey",
 *     in="header",
 *     name="X-API-Key",
 *     description="API ключ: your-static-api-key-here"
 * )
 *
 * @OA\Schema(
 *     schema="Organization",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="ООО Рога и Копыта"),
 *     @OA\Property(property="building", ref="#/components/schemas/Building"),
 *     @OA\Property(property="phones", type="array", @OA\Items(type="string")),
 *     @OA\Property(property="activities", type="array", @OA\Items(ref="#/components/schemas/Activity"))
 * )
 *
 * @OA\Schema(
 *     schema="Building",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="address", type="string", example="г. Москва, ул. Ленина, д. 1"),
 *     @OA\Property(property="latitude", type="number", format="float", example=55.7558),
 *     @OA\Property(property="longitude", type="number", format="float", example=37.6173)
 * )
 *
 * @OA\Schema(
 *     schema="Activity",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Мясная продукция"),
 *     @OA\Property(property="parent_id", type="integer", nullable=true),
 *     @OA\Property(property="level", type="integer", example=2)
 * )
 */
