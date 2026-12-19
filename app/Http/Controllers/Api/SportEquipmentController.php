<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSportEquipmentRequest;
use App\Http\Requests\UpdateSportEquipmentRequest;
use App\Http\Resources\SportEquipmentResource;
use App\Models\SportEquipment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SportEquipmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        $equipments = SportEquipment::query()->latest()->get();

        return SportEquipmentResource::collection($equipments);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSportEquipmentRequest $request): JsonResponse
    {
        $equipment = SportEquipment::create($request->validated());

        return (new SportEquipmentResource($equipment))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(SportEquipment $sport_equipment): SportEquipmentResource
    {
        return new SportEquipmentResource($sport_equipment);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSportEquipmentRequest $request, SportEquipment $sport_equipment): SportEquipmentResource
    {
        $sport_equipment->update($request->validated());

        return new SportEquipmentResource($sport_equipment);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SportEquipment $sport_equipment): JsonResponse
    {
        $sport_equipment->delete();

        return response()->json(null, 204);
    }
}
