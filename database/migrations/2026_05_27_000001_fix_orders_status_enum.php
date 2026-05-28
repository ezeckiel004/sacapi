<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('En attente', 'Confirmé', 'Expédié', 'Livré', 'Annulé') DEFAULT 'En attente'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('En attente', 'Confirmé', 'Expédié', 'Livré', 'Anulé') DEFAULT 'En attente'");
    }
};
