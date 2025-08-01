<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use App\Models\Itens;
use App\Models\Departments;
use Tests\TestCase;

class ItensFeatureTest extends TestCase
{
    use RefreshDatabase, WithFaker;
    
    public function test_create_item(): void
    {
        $department = Departments::factory()->create();

        $itemData = [
            "name" => $this->faker->words(3, true),
            "description" => $this->faker->paragraph,
            'quantity' => $this->faker->numberBetween(0, 24),
            "department_id" => $department->id
        ];

        $response = $this->postJson('/api/itens', $itemData);
        $response->assertStatus(201);
        $this->assertDatabaseHas('itens', $itemData);
    }

    public function test_create_item_no_description(): void
    {
        $department = Departments::factory()->create();

        $itemData = [
            "name" => $this->faker->words(3, true),
            'quantity' => $this->faker->numberBetween(0, 24),
            "department_id" => $department->id
        ];

        $response = $this->postJson('/api/itens', $itemData);
        $response->assertStatus(201);
        $this->assertDatabaseHas('itens', $itemData);
    }

    public function test_create_unnamed_item(): void
    {
        $department = Departments::factory()->create();

        $itemData = [
            'quantity' => $this->faker->numberBetween(0, 24),
            "department_id" => $department->id
        ];

        $response = $this->postJson('/api/itens', $itemData);
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }

    public function test_create_item_status_invalid(): void
    {
        $department = Departments::factory()->create();

        $itemData = [
            "name" => $this->faker->words(3, true),
            "description" => $this->faker->paragraph,
            "quantity" => $this->faker->numberBetween(0, 24),
            "status" => "invalid_status",
            "department_id" => $department->id
        ];

        $response = $this->postJson('/api/itens', $itemData);
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['status']);
    }

    public function test_create_item_negative_quantity(): void
    {
        $department = Departments::factory()->create();
        $itemData = [
            "name" => $this->faker->words(3, true),
            "description" => $this->faker->paragraph,
            "quantity" => -20,
            "department_id" => $department->id
        ];

        $response = $this->postJson('/api/itens', $itemData);
        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['quantity']);

    }

    public function test_create_item_duplicate(): void
    {
        $department = Departments::factory()->create();
        Itens::factory()->create(["name" => "Caneta Azul", "department_id" => $department->id]);

        $itemData = [
            "name" => "Caneta Azul",
            "description" => $this->faker->paragraph,
            'quantity' => $this->faker->numberBetween(0, 24),
            "department_id" => $department->id
        ];

        $response = $this->postJson('/api/itens', $itemData);
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }

    public function test_list_items(): void
    {
        Itens::factory()->count(5)->create();

        $response = $this->getJson('/api/itens');
        $response->assertOk()
            ->assertJsonCount(5, 'data');
    }

    public function test_list_items_with_pagination(): void
    {
        Itens::factory()->count(20)->create();

        $response = $this->getJson('/api/itens?limit=5');
        $response->assertOk()
            ->assertJsonCount(5, 'data');
    }

    public function test_list_items_filter_name_dev(): void
    {
        Itens::factory()->create(["name" => "developer departmens"]);
        Itens::factory()->create(["name" => "other item"]);

        $response = $this->getJson('/api/itens?name=dev');
        $response->assertOk()->assertJsonCount(1, 'data')
                             ->assertJsonFragment([
                                 "name" => "developer departmens"
                            ]);
    }

    public function test_list_items_filter_by_status(): void
    {
        Itens::factory()->create(["status" => "active"]);
        Itens::factory()->create(["status" => "inactive"]);

        $response = $this->getJson('/api/itens?status=inactive');
        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment([
                "status" => "inactive"
            ]);
    }

    public function test_list_items_filter_department_id(): void
    {
        $departmentA = Departments::factory()->create();
        $departmentB = Departments::factory()->create();
        Itens::factory()->count(3)->create(["department_id" => $departmentA->id]);
        Itens::factory()->count(2)->create(["department_id" => $departmentB->id]);

        $response = $this->getJson('/api/itens?department_id=' . $departmentA->id);
        $response->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonFragment([
                "department_id" => $departmentA->id
            ]);
    }


    public function test_show_a_single_item(): void
    {
        $item = Itens::factory()->create();

        $response = $this->getJson('/api/itens/' . $item->id);
        $response->assertOk()->assertJsonFragment([
                                'name' => $item->name,
                                'description' => $item->description,
                                'quantity' => $item->quantity
                            ]);
    }

    public function test_it_returns_not_found_for_invalid_show_id(): void
    {
        $response = $this->getJson('/api/itens/999');
        $response->assertStatus(404);
    }
    
    public function test_update_an_item(): void
    {
        $item = Itens::factory()->create(['name' => 'Old Name']);
        $updatedData = ['name' => 'New Name'];

        $response = $this->putJson("/api/itens/{$item->id}", $updatedData);
        $response->assertStatus(200);
        $this->assertDatabaseHas('itens', [
            'id' => $item->id,
            'name' => 'New Name'
        ]);
    }

    public function test_it_returns_not_found_for_invalid_update_id(): void
    {
        $updatedData = ['name' => 'New Name'];
        $response = $this->putJson('/api/itens/999', $updatedData);
        $response->assertStatus(404);
    }

    public function test_delete_an_item(): void
    {
        $item = Itens::factory()->create();

        $response = $this->deleteJson('/api/itens/' . $item->id);
        $response->assertOk();
        $this->assertSoftDeleted('itens', ['id' => $item->id]);
    }

    public function test_it_returns_not_found_for_invalid_delete_id(): void
    {
        $response = $this->deleteJson('/api/itens/999');
        $response->assertStatus(404);
    }
}