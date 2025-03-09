<?php

namespace Modules\Project\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\Response;
use Illuminate\Http\JsonResponse;
use Modules\Project\Data\Project\ProjectCreateData;
use Modules\Project\Data\Project\ProjectUpdateData;
use Modules\Project\Services\AuthProjectService;

class AuthProjectController extends Controller
{
    use Response;

    public function __construct(
        protected AuthProjectService $authProjectService
    ) {
    }


    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $data = $this->authProjectService->list();
        return $this->data(
            type: 'projects',
            data: $data
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function store(ProjectCreateData $data)
    {
        $projectShowData = $this->authProjectService->create($data);
        return $this->data(
            type: 'project',
            data: $projectShowData
        );
    }


    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $projectShowData = $this->authProjectService->show($id);
        return $this->data(
            type: 'project',
            data: $projectShowData
        );
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(ProjectUpdateData $data)
    {
        $projectShowData = $this->authProjectService->update($data);
        return $this->data(
            type: 'project',
            data: $projectShowData
        );
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $this->authProjectService->delete($id);
        return $this->success();
    }
}
