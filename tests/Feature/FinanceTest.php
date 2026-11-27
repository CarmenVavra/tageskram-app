<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\TransactionType;
use App\Models\Store;
use App\Models\Transaction;
use App\Services\FinanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class FinanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse('2026-11-26 12:00:00'));
    }

    public function test_index_shows_monthly_totals(): void
    {
        Transaction::factory()->income()->create(['amount_cents' => 248000, 'booked_at' => '2026-11-01']);
        Transaction::factory()->expense()->create(['amount_cents' => 78000, 'booked_at' => '2026-11-03', 'category' => 'Wohnen']);
        Transaction::factory()->expense()->create(['amount_cents' => 1460, 'booked_at' => '2026-11-25', 'category' => 'Gesundheit', 'title' => 'Apotheke']);
        // anderer Monat – darf nicht mitzählen
        Transaction::factory()->expense()->create(['amount_cents' => 99999, 'booked_at' => '2026-10-31', 'title' => 'Oktober-Ausgabe']);

        $this->get(route('finances.index'))
            ->assertOk()
            ->assertSee('November 2026')
            ->assertSee('€ 2.480,00')
            ->assertSee('€ 794,60')
            ->assertSee('€ 1.685,40')
            ->assertSee('Apotheke')
            ->assertSee('− € 14,60')
            ->assertSee('Gestern')
            ->assertDontSee('Oktober-Ausgabe');
    }

    public function test_month_navigation_via_query_parameter(): void
    {
        Transaction::factory()->expense()->create(['amount_cents' => 4650, 'booked_at' => '2026-10-21', 'title' => 'Restaurant']);

        $this->get(route('finances.index', ['month' => '2026-10']))
            ->assertOk()
            ->assertSee('Oktober 2026')
            ->assertSee('Restaurant')
            ->assertSee('month=2026-09', false)
            ->assertSee('month=2026-11', false);
    }

    public function test_invalid_month_falls_back_to_current(): void
    {
        $this->get(route('finances.index', ['month' => '2026-13']))
            ->assertOk()
            ->assertSee('November 2026')
            ->assertSee('Keine Buchungen in diesem Monat.');
    }

    public function test_type_filter(): void
    {
        Transaction::factory()->income()->create(['title' => 'Gehalt November']);
        Transaction::factory()->expense()->create(['title' => 'Tanken']);

        $this->get(route('finances.index', ['type' => 'income']))
            ->assertSee('Gehalt November')
            ->assertDontSee('Tanken');
    }

    public function test_totals_and_breakdown_service(): void
    {
        $billa = Store::factory()->create(['name' => 'Billa']);
        Transaction::factory()->income()->create(['amount_cents' => 10000]);
        Transaction::factory()->expense()->create(['amount_cents' => 3000, 'category' => 'Lebensmittel', 'store_id' => $billa->id]);
        Transaction::factory()->expense()->create(['amount_cents' => 1000, 'category' => 'Lebensmittel']);
        Transaction::factory()->expense()->create(['amount_cents' => 3500, 'category' => 'Wohnen']);

        $service = app(FinanceService::class);
        $month = $service->resolveMonth('2026-11');

        $this->assertSame(['income' => 10000, 'expense' => 7500, 'balance' => 2500], $service->totals($month));

        $byCategory = $service->breakdown($service->transactions($month), 'category');
        $this->assertSame(['Lebensmittel', 'Wohnen'], array_column($byCategory, 'label'));
        $this->assertSame([53, 47], array_column($byCategory, 'share'));

        $byStore = $service->breakdown($service->transactions($month), 'store');
        $this->assertSame(['Ohne Geschäft', 'Billa'], array_column($byStore, 'label'));
        $this->assertSame([4500, 3000], array_column($byStore, 'cents'));
    }

    public function test_transaction_can_be_created_with_german_amount(): void
    {
        $store = Store::factory()->create();

        $this->from(route('finances.index'))
            ->post(route('finances.store'), [
                'type' => 'expense',
                'title' => 'Wocheneinkauf',
                'amount' => '1.234,56',
                'booked_at' => '2026-10-15',
                'category' => 'Lebensmittel',
                'store_id' => (string) $store->id,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('finances.index', ['month' => '2026-10']))
            ->assertSessionHas('toast.message', 'Buchung hinzugefügt');

        $tx = Transaction::sole();
        $this->assertSame(TransactionType::Expense, $tx->type);
        $this->assertSame(123456, $tx->amount_cents);
        $this->assertSame('2026-10-15', $tx->booked_at->toDateString());
        $this->assertSame($store->id, $tx->store_id);
    }

    public function test_booked_at_defaults_to_today_and_income_has_no_store(): void
    {
        $store = Store::factory()->create();

        $this->post(route('finances.store'), [
            'type' => 'income',
            'title' => 'Nachhilfe',
            'amount' => '120',
            'category' => 'Nebenverdienst',
            'store_id' => (string) $store->id,
        ])->assertSessionHasNoErrors();

        $tx = Transaction::sole();
        $this->assertSame('2026-11-26', $tx->booked_at->toDateString());
        $this->assertNull($tx->store_id);
        $this->assertSame(12000, $tx->amount_cents);
    }

    public function test_transaction_validation(): void
    {
        $this->post(route('finances.store'), ['type' => 'gift', 'title' => '', 'amount' => '0', 'category' => 'Unsinn'])
            ->assertSessionHasErrors([
                'type',
                'title' => 'Bitte eine Bezeichnung eingeben.',
                'amount' => 'Bitte einen gültigen Betrag größer 0 eingeben.',
                'category',
            ]);

        $this->post(route('finances.store'), ['type' => 'expense', 'title' => 'x'])
            ->assertSessionHasErrors(['amount' => 'Bitte einen Betrag eingeben.']);

        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_transaction_can_be_updated_and_deleted(): void
    {
        $tx = Transaction::factory()->expense()->create(['title' => 'Tanken', 'amount_cents' => 5820]);

        $this->put(route('finances.update', $tx), [
            'type' => 'expense',
            'title' => 'Tanken Shell',
            'amount' => '60,10',
            'booked_at' => '2026-11-22',
            'category' => 'Mobilität',
        ])->assertSessionHasNoErrors()->assertSessionHas('toast.message', 'Buchung gespeichert');

        $tx->refresh();
        $this->assertSame('Tanken Shell', $tx->title);
        $this->assertSame(6010, $tx->amount_cents);
        $this->assertSame('Mobilität', $tx->category);

        $this->delete(route('finances.destroy', $tx))->assertSessionHas('toast.message', 'Gelöscht');
        $this->assertModelMissing($tx);
    }
}
