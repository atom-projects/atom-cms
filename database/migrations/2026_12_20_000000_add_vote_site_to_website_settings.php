<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('website_settings')->insertOrIgnore([
            'key' => 'vote_site',
            'value' => 'findretros',
            'comment' => 'The vote site players must vote on before they enter the hotel (findretros or habboretros)',
        ]);
    }

    public function down(): void
    {
        DB::table('website_settings')->where('key', 'vote_site')->delete();
    }
};
