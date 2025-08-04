<?php
namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Departments;
use App\Models\Items;

class DepartmentFeatureTest extends TestCase
{
    use RefreshDatabase;


    // create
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

    public function test_it_create_department_empty(): void
    {
        $response = $this->postJson('/api/departments');
        $response->assertStatus(422)
                 ->assertJson(
                    [
                        "message" => "The name field is required.",
                        "errors" => [
                            "name" => [
                                 "The name field is required."
                            ]
                        ]
                    ]
                );
    }

    // list
    public function test_it_list_departments(): void
    {
        Departments::factory()->count(3)->create();
        $response = $this->getJson('/api/departments');
        $response->assertOk()
                 ->assertJsonCount(3, 'data');
    }

    public function test_it_list_departments_filter_name(): void
    {
        Departments::factory()->create(['name' => 'Department Testing filter name']);
        $response = $this->getJson('/api/departments?name=Department Testing filter name');
        $response->assertOk()
                 ->assertJsonCount(1, 'data')
                 ->assertJsonFragment(["name" => "Department Testing filter name"]);
    }


    // update
    public function test_it_update_department(): void
    {
        $department = Departments::factory()->create(['name' => 'Old department']);
        $data = ['name' => 'Department Happy'];
        $response = $this->putJson("/api/departments/{$department->id}", $data);
        $response->assertOk();
    }
    
    public function test_it_update_department_not_found(): void 
    {
        $data = ['name' => 'Department Happy'];
        $response = $this->putJson("/api/departments/10", $data);
        $response->assertStatus(404);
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
    
    public function test_it__not_found_update_status_departements_with_item_associated(): void 
    {
        $response = $this->patchJson("/api/departments/99/status", [
            "status" => "inactive"
        ]);
        $response->assertStatus(404)
                 ->assertJson([
                      "message" => "Department not found."
                 ]);
    }

    // delete
    public function test_it_delete_department(): void
    {
        $department = Departments::factory()->create(['name' => "Department teste delete"]);
        $response = $this->deleteJson("/api/departments/{$department->id}");
        $response->assertOK();
        $response->assertJson(["Message" => "Department deleted success"]);
    }

    public function test_it_not_found_department_delete(): void
    {
        $response = $this->deleteJson("/api/departments/31");
        $response->assertStatus(404)->assertJson(
         [
            "Error" => "Department delete",
            "Message" => "Department not found"
         ]   
         );
    }

    public function test_it_delete_department_with_items_associated(): void
    {
        $department = Departments::factory()->create();
        Items::factory()->create(["department_id" => $department->id]);
        $response = $this->deleteJson("/api/departments/{$department->id}");
        $response->assertStatus(409);
        $response->assertJson(["message" => "Not delete, department with item associated"]);
    }

    public function test_it_department_by_id(): void 
    {
        $department = Departments::factory()->create();
        $response = $this->getJson("/api/departments/{$department->id}");
        $response->assertOk()
                 ->assertJsonFragment([
                    "id" => $department->id,
                 ]);
    }

        public function test_it_not_found_department_by_id(): void 
    {
        $response = $this->getJson("/api/departments/23214");
        $response->assertStatus(404);
    }

    public function test_department_relationship_returns_belongs_to(): void
    {
        $item = new Items();
        $relation = $item->department();

        $this->assertInstanceOf(BelongsTo::class, $relation);
        $this->assertEquals('department_id', $relation->getForeignKeyName());
        $this->assertEquals((new Departments())->getTable(), $relation->getRelated()->getTable());
    }


    


}
