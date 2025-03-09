<?php

namespace Modules\Project\Database\Seeders;

use App\Models\User;
use Illuminate\Container\Attributes\Database;
use Database\Seeders\DatabaseSeeder as AppSeeder;
use Illuminate\Database\Seeder;
use Modules\Project\Enums\AttributeTypeEnum;
use Modules\Project\Enums\ProjectStatusEnum;
use Modules\Project\Models\Attribute;
use Modules\Project\Models\AttributeValue;
use Modules\Project\Models\Project;
use Modules\Project\Models\TimeSheet;

class ProjectDatabaseSeeder extends Seeder
{
    /**
     * Relational Module Seeder
     * Run the database seeds.
     */
    public function run(): void
    {
        // TODO: we use static data here for task but we can use relational factories

        // Create Users
        $testUser = AppSeeder::generateTestUser();
        $randUser = User::factory()->create();

        // Create Projects
        $project_1 = Project::create([
            'name' => 'Project Alpha',
            'status' => ProjectStatusEnum::Active
        ]);
        $project_2 = Project::create([
            'name' => 'Project Beta',
            'status' => ProjectStatusEnum::Inactive
        ]);

        // Assign Users to Projects
        $project_1->users()->attach([$testUser->id, $randUser->id]);
        $project_2->users()->attach([$randUser->id]);


        // Create Attributes
        $departmentAttr = Attribute::create([
            'name' => 'department',
            'type' => AttributeTypeEnum::Text
        ]);

        $startDateAttr = Attribute::create([
            'name' => 'start_date',
            'type' => AttributeTypeEnum::Date
        ]);

        // Assign Attribute Values to Projects
        AttributeValue::create([
            'attribute_id' => $departmentAttr->id,
            'entity_id' => $project_1->id,
            'value' => 'IT'
        ]);

        AttributeValue::create([
            'attribute_id' => $startDateAttr->id,
            'entity_id' => $project_1->id,
            'value' => '2024-03-10'
        ]);

        // Create TimeSheets
        TimeSheet::create([
            'user_id' => $testUser->id,
            'project_id' => $project_1->id,
            'task_name' => 'Develop API',
            'date' => now()->subMonth(),
            'hours' => 5
        ]);

        TimeSheet::create([
            'user_id' => $randUser->id,
            'project_id' => $project_2->id,
            'task_name' => 'UI Design',
            'date' => now(),
            'hours' => 3
        ]);

    }
}
