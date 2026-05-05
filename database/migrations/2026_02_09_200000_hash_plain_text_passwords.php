<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Get all users
        $users = User::all();

        foreach ($users as $user) {
            // Check if password is already hashed (bcrypt hash starts with $2y$)
            if (!password_get_info($user->password)['algo']) {
                // If not hashed, hash it
                $user->password = Hash::make($user->password);
                $user->save();
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Not reversible
    }
};
