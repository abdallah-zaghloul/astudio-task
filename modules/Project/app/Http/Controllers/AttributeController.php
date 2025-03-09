<?php

namespace Modules\Project\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\Response;
use Illuminate\Http\JsonResponse;
use Modules\Project\Data\Attribute\AttributeCreateData;
use Modules\Project\Data\Attribute\AttributeUpdateData;
use Modules\Project\Services\AttributeService;

class AttributeController extends Controller
{
    use Response;

    public function __construct(
        protected AttributeService $attributeService
    ) {
    }


    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $data = $this->attributeService->list();
        return $this->data(
            type: 'attributes',
            data: $data
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function store(AttributeCreateData $data)
    {
        $attributeShowData = $this->attributeService->create($data);
        return $this->data(
            type: 'attribute',
            data: $attributeShowData
        );
    }


    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $attributeShowData = $this->attributeService->show($id);
        return $this->data(
            type: 'attribute',
            data: $attributeShowData
        );
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(AttributeUpdateData $data)
    {
        $attributeShowData = $this->attributeService->update($data);
        return $this->data(
            type: 'attribute',
            data: $attributeShowData
        );
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $this->attributeService->delete($id);
        return $this->success();
    }
}
