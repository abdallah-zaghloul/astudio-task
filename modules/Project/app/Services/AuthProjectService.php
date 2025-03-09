<?php

namespace Modules\Project\Services;

use App\Models\User;
use Modules\Project\Data\Project\ProjectCreateData;
use Modules\Project\Data\Project\ProjectShowData;
use Modules\Project\Data\Project\ProjectUpdateData;
use Modules\Project\Models\Project;

class AuthProjectService
{
    private User $user;

    public function __construct(
        protected Project $projectRepository
    ) {
        $this->user = request()->user();
    }

    public function list()
    {
        $projects = $this->projectRepository
            ->forUser($this->user->id)
            ->simplePaginate();

        return ProjectShowData::collect($projects);
    }


    public function create(ProjectCreateData $data): ProjectShowData
    {
        $project = $this->projectRepository->create([
            'name' => $data->name,
            'status' => $data->status,
            'user_id' => $this->user->id,
        ]);

        return ProjectShowData::from($project);
    }



    public function show(int $id): ProjectShowData
    {
        $project = $this->projectRepository
            ->forUserRelations()
            ->findOrFail($id);

        return ProjectShowData::from($project);
    }


    public function update(ProjectUpdateData $data): ProjectShowData
    {
        $project = $this->projectRepository
            ->forUserRelations()
            ->findOrFail($data->id);

        $project->update($data->onlyFilled());
        return ProjectShowData::from($project);
    }


    public function delete(int $id): bool
    {
        return $this->projectRepository->whereKey($id)->delete();
    }
}
