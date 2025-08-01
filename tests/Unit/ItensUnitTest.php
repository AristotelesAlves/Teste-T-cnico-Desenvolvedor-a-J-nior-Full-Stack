<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\Itens;
use App\Http\Requests\StoreItens;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use App\Models\Departments;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItensUnitTest extends TestCase
{
    /** @test */
    public function test_create_item_status_active(): void
    {
        $item = new Itens([
            'name' => 'Caneta',
            'description' => 'Feito para escrever',
            'quantity' => 20,
            'status' => 'active',
            'department_id' => 1
        ]);

        $this->assertSame('Caneta', $item->name);
        $this->assertSame('Feito para escrever', $item->description);
        $this->assertSame(20, $item->quantity);
        $this->assertSame('active', $item->status);
        $this->assertSame(1, $item->department_id);
    }
    /** @test */
    public function test_create_item_status_inactive(): void 
    {
        $item = new Itens([
            'name' => 'Caneta',
            'description' => 'Feito para escrever',
            'quantity' => 20,
            'status' => 'inactive',
            'department_id' => 1
        ]);

        $this->assertSame('inactive', $item->status);
    }
    /** @test */
    public function test_create_item_has_default_status(): void
    {
        $item = new Itens([
            'name' => 'Caneta',
            'description' => 'Feito para escrever',
            'quantity' => 20,
            'department_id' => 1
        ]);

        $this->assertSame('active', $item->status);
    }
    /** @test */
    public function test_create_item_sets_negative_quantity_to_zero(): void
    {
        $item = new Itens();
        $item->quantity = -10;
        $this->assertTrue($item->quantity === 0);
    }
    /** @test */
    public function test_create_item_with_description_empty_to_null(): void
    {
        $item = new Itens();
        $this->assertTrue($item->description === null);
    }
    
    /** @test */
    public function test_create_item_has_correct_fillable_attributes(): void
    {
        $item = new Itens();
        $expectedFillable = ['name', 'description', 'status', 'quantity', 'department_id'];

        $this->assertEquals($expectedFillable, $item->getFillable());
    }
    
}
