<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Daten pro Konto trennen: user_id an allen App-Tabellen.
 * Bestehende Datensätze werden dem ältesten Konto zugeordnet (falls vorhanden).
 * Geschäftsnamen sind nur noch pro Konto eindeutig.
 */
return new class extends Migration
{
    /** @var list<string> */
    private array $tables = ['todos', 'stores', 'shopping_items', 'transactions'];

    public function up(): void
    {
        foreach ($this->tables as $name) {
            Schema::table($name, function (Blueprint $table): void {
                $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            });
        }

        Schema::table('stores', function (Blueprint $table): void {
            $table->dropUnique(['name']);
            $table->unique(['user_id', 'name']);
        });

        $firstUser = DB::table('users')->orderBy('id')->value('id');

        if ($firstUser !== null) {
            foreach ($this->tables as $name) {
                DB::table($name)->whereNull('user_id')->update(['user_id' => $firstUser]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table): void {
            $table->dropUnique(['user_id', 'name']);
            $table->unique(['name']);
        });

        foreach ($this->tables as $name) {
            Schema::table($name, function (Blueprint $table): void {
                $table->dropConstrainedForeignId('user_id');
            });
        }
    }
};
