<?php

namespace Modules\Project\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\Response;
use Illuminate\Http\JsonResponse;
use Modules\Project\Data\AttributeValue\AttributeValueCreateData;
use Modules\Project\Data\AttributeValue\AttributeValueUpdateData;
use Modules\Project\Services\AttributeValueService;

class AttributeValueController extends Controller
{
    use Response;

    public function __construct(
        protected AttributeValueService $attributeValueService
    ) {
    }


    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $data = $this->attributeValueService->list();
        return $this->data(
            type: 'attribute_values',
            data: $data
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function store(AttributeValueCreateData $data)
    {
        $AttributeValueShowData = $this->attributeValueService->create($data);
        return $this->data(
            type: 'attribute_value',
            data: $AttributeValueShowData
        );
    }


    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $AttributeValueShowData = $this->attributeValueService->show($id);
        return $this->data(
            type: 'attribute_value',
            data: $AttributeValueShowData
        );
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(AttributeValueUpdateData $data)
    {
        $AttributeValueShowData = $this->attributeValueService->update($data);
        return $this->data(
            type: 'attribute_value',
            data: $AttributeValueShowData
        );
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $this->attributeValueService->delete($id);
        return $this->success();
    }
}
