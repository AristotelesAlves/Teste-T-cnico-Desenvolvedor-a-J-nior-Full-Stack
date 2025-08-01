<?php
namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Departments;
use App\Models\Items;

class DepartmentFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_department(): void
    {
        $data = ['name' => 'Departamento Teste'];
        $response = $this->postJson('/api/departments', $data);
        $response->assertStatus(201);
        $this->assertDatabaseHas('departments', $data);
    }

    public function test_it_create_department_duplicate(): void
    {
        $departmentOne = Departments::factory()->create(['name' => 'Department One']);
        $departmentTwo = ['name' => 'Department One'];

        $response = $this->postJson('/api/departments', $departmentTwo);
        $response->assertStatus(422)
                 ->assertJson(
                    [
                        "message" => "The name has already been taken.",
                        "errors" => [
                            "name" => [
                                "The name has already been taken."
                            ]
                        ]
                    ]
                    );
    }

    public function test_it_list_departments(): void
    {
        Departments::factory()->count(3)->create();
        $response = $this->getJson('/api/departments');
        $response->assertOk();
        $response->assertJsonCount(3, 'data');
    }
    public function test_it_update_department(): void
    {
        $department = Departments::factory()->create(['name' => 'Old department']);
        $data = ['name' => 'Department Happy'];
        $response = $this->putJson("/api/departments/{$department->id}", $data);
        $response->assertOk();
    }

    public function test_it_delete_department(): void
    {
        $department = Departments::factory()->create(['name' => "Department teste delete"]);
        $response = $this->deleteJson("/api/departments/{$department->id}");
        $response->assertOK();
        $response->assertJson(["Message" => "Department deleted success"]);
    }

    public function test_it_delete_department_with_items_associated(): void
    {
        $department = Departments::factory()->create();
        Items::factory()->create(["department_id" => $department->id]);
        $response = $this->deleteJson("/api/departments/{$department->id}");
        $response->assertStatus(409);
        $response->assertJson(["message" => "Not delete, department with item associated"]);
    }

    public function test_it_update_status_departements_with_item_associated(): void 
    {
        $department = Departments::factory()->create();
        $itemOne = Items::factory()->create(["department_id" => $department->id]);
        $itemTwo = Items::factory()->create(["department_id" => $department->id]);
        $itemThree = Items::factory()->create(["department_id" => $department->id]);
        $response = $this->patchJson("/api/departments/{$department->id}/status", [
            "status" => "inactive"
        ]);
        $response->assertOk()
                 ->assertJson([
                    "message" => "Departmens inactive and other associated items"
                 ]);
    }
}
