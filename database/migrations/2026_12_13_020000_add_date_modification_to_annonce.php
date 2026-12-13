<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Ajoute la date de dernière modification d'une annonce (maquette 7)
    public function up(): void
    {
        if (!Schema::hasColumn('annonce', 'date_modification')) {
            Schema::table('annonce', function (Blueprint $table) {
                $table->dateTime('date_modification')->nullable()->after('date_publication');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('annonce', 'date_modification')) {
            Schema::table('annonce', function (Blueprint $table) {
                $table->dropColumn('date_modification');
            });
        }
    }
};
