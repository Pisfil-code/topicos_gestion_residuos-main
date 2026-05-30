<?php

use App\Models\Modelo;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('modelos', 'marca_id')) {
            Schema::table('modelos', function (Blueprint $table) {
                $table->foreignId('marca_id')->constrained('marcas')->cascadeOnDelete();
            });
        }

        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('modelos', 'marca_id')) {
            Schema::table('modelos', function (Blueprint $table) {
                $table->dropForeign(['marca_id']);
                $table->dropColumn('marca_id');
            });
        }
    }
};
