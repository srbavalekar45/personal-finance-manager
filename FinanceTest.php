<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinanceTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_pages_load(): void
    {
        $this->get('/')->assertOk()->assertSee('Budget vs actual');
        $this->get('/transactions')->assertOk()->assertSee('Add transaction');
    }

    public function test_api_can_create_update_and_delete_a_transaction(): void
    {
        $id = $this->postJson('/api/transactions', [
            'category_id' => Category::where('name', 'Groceries')->value('id'),
            'date' => '2026-12-20', 'description' => 'Test', 'amount' => 250,
        ])->assertCreated()->json('id');

        $this->patchJson("/api/transactions/$id", ['amount' => 300])->assertOk()->assertJsonPath('amount', 300);
        $this->deleteJson("/api/transactions/$id")->assertNoContent();
    }

    public function test_api_rejects_negative_amounts(): void
    {
        $this->postJson('/api/transactions', ['amount' => -5])
            ->assertStatus(422)->assertJsonValidationErrors(['amount', 'category_id', 'date']);
    }

    public function test_report_totals_reconcile(): void
    {
        $t = $this->getJson('/api/reports/monthly?month=2026-09')->assertOk()->json('totals');

        $this->assertEquals($t['income'], $t['spending'] + $t['invested_or_saved'] + $t['unallocated']);
        $this->assertEquals(51000, $t['income']);
    }

    public function test_budget_can_be_updated(): void
    {
        $id = Category::where('name', 'Rent')->value('id');
        $this->post('/budgets', ['category_id' => $id, 'month' => '2026-12', 'amount' => 13000])->assertRedirect();
        $this->assertDatabaseHas('budgets', ['category_id' => $id, 'month' => '2026-12', 'amount' => 13000]);
    }
}
