<?php

namespace Tests\Feature;

use App\Livewire\StandardInvoices\Create;
use App\Livewire\StandardInvoices\Edit;
use App\Models\Client;
use App\Models\StandardInvoice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class StandardInvoiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_index_renders_standard_invoice_content(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('standard-invoices.index'))
            ->assertOk()
            ->assertSee('Standard Invoices')
            ->assertSee('Create Standard Invoice');
    }

    public function test_standard_invoice_numbers_and_totals_are_generated_server_side(): void
    {
        $this->withoutVite();
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);
        $this->actingAs($user);

        $component = Livewire::test(Create::class)
            ->set('client_id', $client->id)
            ->set('tax_rate', 10)
            ->set('items', [[
                'description' => 'Website development',
                'quantity' => 2,
                'rate' => 50,
                'amount' => 999999,
            ]])
            ->call('save');

        $component->assertRedirect(route('standard-invoices.show', 1));
        $invoice = StandardInvoice::with('items')->firstOrFail();

        $this->assertSame('INV-200', $invoice->invoice_no);
        $this->assertSame('100.00', $invoice->sub_total);
        $this->assertSame('10.00', $invoice->tax_amount);
        $this->assertSame('110.00', $invoice->total);
        $this->assertSame('100.00', $invoice->items->first()->amount);

        Livewire::test(Create::class)
            ->set('client_id', $client->id)
            ->set('items', [[
                'description' => 'Hosting',
                'quantity' => 1,
                'rate' => 50,
                'amount' => 0,
            ]])
            ->call('save');

        $this->assertDatabaseHas('standard_invoices', [
            'invoice_no' => 'INV-201',
            'invoice_sequence' => 201,
        ]);
    }

    public function test_editing_does_not_change_the_invoice_number(): void
    {
        $this->withoutVite();
        $user = User::factory()->create();
        $client = Client::factory()->create(['user_id' => $user->id]);
        $invoice = StandardInvoice::create([
            'invoice_sequence' => 200,
            'invoice_no' => 'INV-200',
            'invoice_date' => now()->toDateString(),
            'client_id' => $client->id,
            'user_id' => $user->id,
            'sub_total' => 100,
            'tax_rate' => 0,
            'tax_amount' => 0,
            'total' => 100,
            'status' => 'due',
        ]);
        $invoice->items()->create([
            'description' => 'Original item',
            'quantity' => 1,
            'rate' => 100,
            'amount' => 100,
        ]);

        $this->actingAs($user);
        Livewire::test(Edit::class, ['standardInvoice' => $invoice])
            ->set('items.0.quantity', 2)
            ->call('save');

        $this->assertDatabaseHas('standard_invoices', [
            'id' => $invoice->id,
            'invoice_sequence' => 200,
            'invoice_no' => 'INV-200',
            'total' => 200,
        ]);
    }

    public function test_user_cannot_use_another_users_client_or_access_their_invoice(): void
    {
        $this->withoutVite();
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownerClient = Client::factory()->create(['user_id' => $owner->id]);
        $otherClient = Client::factory()->create(['user_id' => $otherUser->id]);

        $this->actingAs($owner);
        Livewire::test(Create::class)
            ->set('client_id', $otherClient->id)
            ->set('items', [[
                'description' => 'Invalid client',
                'quantity' => 1,
                'rate' => 10,
                'amount' => 10,
            ]])
            ->call('save')
            ->assertHasErrors(['client_id']);

        $invoice = StandardInvoice::create([
            'invoice_sequence' => 200,
            'invoice_no' => 'INV-200',
            'invoice_date' => now()->toDateString(),
            'client_id' => $ownerClient->id,
            'user_id' => $owner->id,
            'sub_total' => 10,
            'tax_rate' => 0,
            'tax_amount' => 0,
            'total' => 10,
            'status' => 'due',
        ]);

        $this->actingAs($otherUser);
        $this->get(route('standard-invoices.show', $invoice))->assertNotFound();
        $this->get(route('standard-invoices.edit', $invoice))->assertNotFound();
        $this->get(route('standard-invoices.pdf', $invoice))->assertNotFound();
    }
}
