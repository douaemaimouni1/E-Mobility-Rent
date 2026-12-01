<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(file_get_contents(database_path('schema.sql')));
    }

    public function down(): void
    {
        DB::unprepared('SET FOREIGN_KEY_CHECKS=0');
        foreach (['code_2fa','notification','avis','message','reservation',
                  'premium','annonce','photo','equipement','vehicule',
                  'objet','categorie','utilisateur'] as $table) {
            DB::unprepared("DROP TABLE IF EXISTS $table");
        }
        DB::unprepared('SET FOREIGN_KEY_CHECKS=1');
    }
};