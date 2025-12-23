<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('categories')->whereIn('name', ['Home', 'Garden'])->delete();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $now = now();
        $rows = [];
        if (! DB::table('categories')->where('name', 'Home')->exists()) {
            $rows[] = ['name' => 'Home', 'created_at' => $now, 'updated_at' => $now];
        }
        if (! DB::table('categories')->where('name', 'Garden')->exists()) {
            $rows[] = ['name' => 'Garden', 'created_at' => $now, 'updated_at' => $now];
        }

        if (! empty($rows)) {
            DB::table('categories')->insert($rows);
        }
    }
};
