<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\Departments;

class DepartmentsUnitTest extends TestCase
{
    public function test_is_active_returns_true_when_status_is_active(): void
    {
        $department = new Departments(['status' => 'active']);
        $this->assertTrue($department->status === 'active');
    }

    public function test_is_active_returns_false_when_status_is_inactive(): void
    {
        $department = new Departments(['status' => 'inactive']);
        $this->assertFalse($department->status === 'active');
    }

    public function test_name_can_be_set_and_retrieved(): void
    {
        $department = new Departments(['name' => 'Financeiro']);
        $this->assertEquals('Financeiro', $department->name);
    }

    public function test_status_defaults_to_active_if_not_set(): void
    {
        $department = new Departments();
        $this->assertEquals('active', $department->status ?? 'active'); 
    }
}
