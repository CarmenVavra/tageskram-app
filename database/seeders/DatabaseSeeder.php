<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\TransactionType;
use App\Models\ShoppingItem;
use App\Models\Store;
use App\Models\Todo;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demo-Daten nur lokal – in Produktion registriert man sich bzw. nutzt `php artisan tageskram:user`.
        if (app()->isProduction()) {
            return;
        }

        $previous = Auth::user();

        DB::transaction(function (): void {
            // Alle Demo-Datensätze gehören dem Demo-Konto (BelongsToUser übernimmt das angemeldete Konto).
            Auth::setUser($this->seedDemoUser());

            $stores = $this->seedStores();
            $this->seedTodos();
            $this->seedShoppingItems($stores);
            $this->seedTransactions($stores);
        });

        $previous !== null ? Auth::setUser($previous) : Auth::forgetUser();
    }

    /**
     * Lokales Demo-Konto. Anmeldung: demo@tageskram.test / tageskram
     */
    private function seedDemoUser(): User
    {
        return User::firstOrCreate(['email' => 'demo@tageskram.test'], ['name' => 'Demo', 'password' => 'tageskram']);
    }

    /**
     * @return array<string, Store>
     */
    private function seedStores(): array
    {
        $stores = [];

        foreach ([['Billa', 75], ['Bipa', 350], ['Hofer', 245], ['dm', 295], ['Spar', 165]] as $i => [$name, $hue]) {
            $stores[$name] = Store::create(['name' => $name, 'color' => (string) $hue, 'sort_order' => $i]);
        }

        return $stores;
    }

    private function seedTodos(): void
    {
        $today = today();
        $at = fn (Carbon $day, string $time): Carbon => $day->copy()->setTimeFromTimeString($time);

        $todos = [
            ['Zahnarzttermin vereinbaren', null, null, $today->copy()->subDays(2), null, false],
            ['Strom-Zählerstand melden', null, null, $today->copy(), null, false],
            ['Paket bei der Post abholen', null, null, $today->copy(), '17:30', false],
            ['Mama anrufen', null, null, $today->copy(), '18:30', false],
            ['Steuerunterlagen sortieren', $today->copy(), '19:30', $today->copy(), '21:00', false],
            ['Auto zum Pickerl-Check bringen', $today->copy()->addDays(3), '08:30', $today->copy()->addDays(3), '10:00', false],
            ['Geschenk für Lisa besorgen', null, null, $today->copy()->addDays(9), null, false],
            ['Balkonpflanzen umtopfen', null, null, null, null, false],
            ['Fahrradreifen aufpumpen', null, null, null, null, false],
            ['Miete überweisen', null, null, $today->copy()->subDays(3), null, true],
            ['Altpapier rausstellen', null, null, $today->copy(), null, true],
        ];

        foreach ($todos as [$title, $startDay, $startTime, $dueDay, $dueTime, $done]) {
            Todo::create([
                'title' => $title,
                'starts_at' => $startDay ? ($startTime ? $at($startDay, $startTime) : $startDay) : null,
                'start_has_time' => $startTime !== null,
                'due_at' => $dueDay ? ($dueTime ? $at($dueDay, $dueTime) : $dueDay) : null,
                'due_has_time' => $dueTime !== null,
                'completed_at' => $done ? now() : null,
            ]);
        }
    }

    /**
     * @param  array<string, Store>  $s
     */
    private function seedShoppingItems(array $s): void
    {
        $items = [
            ['Milch 1,5 %', 'Billa', '2x', null, false],
            ['Bio-Eier', 'Billa', '10 Stück', null, false],
            ['Bauernbrot', 'Billa', '1 Laib', null, false],
            ['Faschiertes', 'Billa', '500 g', null, false],
            ['Paradeiser', 'Billa', '500 g', null, false],
            ['Zahnpasta', 'Bipa', '1 Tube', null, false],
            ['Duschgel', 'Bipa', '2x', null, false],
            ['Nudeln', 'Hofer', '3 Packungen', null, false],
            ['Kaffee', 'Hofer', '500 g', null, false],
            ['Toastbrot', 'Hofer', null, null, false],
            ['Waschmittel', 'dm', '1 Packung', null, false],
            ['Spülmaschinentabs', 'dm', null, null, false],
            ['Topfen', 'Spar', '500 g', null, false],
            ['Batterien AA', null, '4x', null, false],
            ['Geschenkpapier', null, null, null, false],
            ['Butter', 'Billa', '250 g', 239, true],
            ['Bananen', 'Billa', '1 kg', 179, true],
            ['Klopapier', 'dm', '8 Rollen', 495, true],
        ];

        foreach ($items as [$title, $store, $qty, $price, $done]) {
            ShoppingItem::create([
                'title' => $title,
                'store_id' => $store ? $s[$store]->id : null,
                'quantity' => $qty,
                'price_cents' => $price,
                'completed_at' => $done ? now() : null,
            ]);
        }
    }

    /**
     * @param  array<string, Store>  $s
     */
    private function seedTransactions(array $s): void
    {
        $today = today();
        $cur = fn (int $day): string => $today->copy()->startOfMonth()->addDays(min($day, $today->day) - 1)->toDateString();
        $prev = fn (int $day): string => $today->copy()->startOfMonth()->subMonthNoOverflow()->addDays($day - 1)->toDateString();
        $in = TransactionType::Income;
        $out = TransactionType::Expense;

        $rows = [
            [$in, 'Gehalt', 248000, $cur(1), 'Gehalt', null],
            [$out, 'Miete', 78000, $cur(3), 'Wohnen', null],
            [$out, 'Wocheneinkauf', 6435, $cur(5), 'Lebensmittel', 'Billa'],
            [$out, 'Shampoo & Zahnbürsten', 1890, $cur(8), 'Drogerie', 'Bipa'],
            [$out, 'Großeinkauf', 3748, $cur(11), 'Lebensmittel', 'Hofer'],
            [$out, 'Strom & Gas', 9200, $cur(12), 'Wohnen', null],
            [$out, 'Kinokarten', 2400, $cur(14), 'Freizeit', null],
            [$in, 'Nachhilfe', 12000, $cur(15), 'Nebenverdienst', null],
            [$out, 'Wasch- & Putzmittel', 2295, $cur(17), 'Drogerie', 'dm'],
            [$in, 'Rückerstattung Versicherung', 4500, $cur(19), 'Sonstiges', null],
            [$out, 'Bäckerei & Aufstrich', 870, $cur(20), 'Lebensmittel', 'Spar'],
            [$out, 'Tanken', 5820, $cur(22), 'Mobilität', null],
            [$out, 'Einkauf unter der Woche', 4110, $cur(24), 'Lebensmittel', 'Billa'],
            [$out, 'Apotheke', 1460, $cur(25), 'Gesundheit', null],
            [$in, 'Gehalt', 248000, $prev(1), 'Gehalt', null],
            [$out, 'Miete', 78000, $prev(3), 'Wohnen', null],
            [$out, 'Öffi-Monatskarte', 4900, $prev(2), 'Mobilität', null],
            [$out, 'Wocheneinkauf', 7120, $prev(7), 'Lebensmittel', 'Billa'],
            [$out, 'Strom & Gas', 9200, $prev(12), 'Wohnen', null],
            [$out, 'Großeinkauf', 5230, $prev(14), 'Lebensmittel', 'Hofer'],
            [$out, 'Drogerie-Einkauf', 3140, $prev(18), 'Drogerie', 'dm'],
            [$out, 'Restaurant', 4650, $prev(21), 'Freizeit', null],
        ];

        foreach ($rows as [$type, $title, $cents, $date, $category, $store]) {
            Transaction::create([
                'type' => $type,
                'title' => $title,
                'amount_cents' => $cents,
                'booked_at' => $date,
                'category' => $category,
                'store_id' => $store ? $s[$store]->id : null,
            ]);
        }
    }
}
