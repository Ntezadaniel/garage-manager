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
        // Delete the unwanted user "Madeline Wuckert PhD" and their team
        $user = DB::table('users')->where('email', 'danny@example.com')->first();

        if ($user) {
            // Delete team memberships
            DB::table('team_members')->where('user_id', $user->id)->delete();

            // Delete the user's personal team
            DB::table('teams')->where('name', 'Madeline Wuckert PhD\'s Team')->delete();

            // Delete the user
            DB::table('users')->where('id', $user->id)->delete();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No rollback needed for cleanup
    }
};