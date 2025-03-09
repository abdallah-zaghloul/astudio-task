<?php

namespace Modules\Project\Services;

use App\Models\User;
use Modules\Project\Data\AttributeValue\AttributeValueCreateData;
use Modules\Project\Data\AttributeValue\AttributeValueShowData;
use Modules\Project\Data\AttributeValue\AttributeValueUpdateData;
use Modules\Project\Models\AttributeValue;

class AttributeValueService
{
    private User $user;

    public function __construct(
        protected AttributeValue $attributeValueRepository
    ) {
        $this->user = request()->user();
    }

    public function list()
    {
        $attributeValues = $this->attributeValueRepository
            ->forUserRelations()
            ->simplePaginate();

        return AttributeValueShowData::collect($attributeValues);
    }


    public function create(AttributeValueCreateData $data): AttributeValueShowData
    {
        $attributeValue = $this->attributeValueRepository->create($data->toArray());
        return AttributeValueShowData::from($attributeValue);
    }



    public function show(int $id): AttributeValueShowData
    {
        $attributeValue = $this->attributeValueRepository
            ->forUserRelations()
            ->findOrFail($id);

        return AttributeValueShowData::from($attributeValue);
    }


    public function update(AttributeValueUpdateData $data): AttributeValueShowData
    {
        $attributeValue = $this->attributeValueRepository
            ->forUserRelations()
            ->findOrFail($data->id);

        $attributeValue->update($data->onlyFilled());
        return AttributeValueShowData::from($attributeValue);
    }


    public function delete(int $id): bool
    {
        return $this->attributeValueRepository->whereKey($id)->delete();
    }
}
