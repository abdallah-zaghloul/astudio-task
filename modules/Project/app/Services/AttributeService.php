<?php

namespace Modules\Project\Services;

use App\Models\User;
use Modules\Project\Data\Attribute\AttributeCreateData;
use Modules\Project\Data\Attribute\AttributeShowData;
use Modules\Project\Data\Attribute\AttributeUpdateData;
use Modules\Project\Models\Attribute;

class AttributeService
{
    private User $user;

    public function __construct(
        protected Attribute $attributeRepository
    ) {
        $this->user = request()->user();
    }

    public function list()
    {
        $attributes = $this->attributeRepository
            ->forUserRelations()
            ->simplePaginate();

        return AttributeShowData::collect($attributes);
    }


    public function create(AttributeCreateData $data): AttributeShowData
    {
        $attribute = $this->attributeRepository->create($data->toArray());
        return AttributeShowData::from($attribute);
    }



    public function show(int $id): AttributeShowData
    {
        $attribute = $this->attributeRepository
            ->forUserRelations()
            ->findOrFail($id);

        return AttributeShowData::from($attribute);
    }


    public function update(AttributeUpdateData $data): AttributeShowData
    {
        $attribute = $this->attributeRepository
            ->forUserRelations()
            ->findOrFail($data->id);

        $attribute->update($data->onlyFilled());
        return AttributeShowData::from($attribute);
    }


    public function delete(int $id): bool
    {
        return $this->attributeRepository->whereKey($id)->delete();
    }
}
