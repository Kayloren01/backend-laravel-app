<?php

use App\Models\Role;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $readerRoleId = Role::where('slug', 'reader')->value('id');

        if ($readerRoleId !== null) {
            DB::table('users')
                ->whereNull('role_id')
                ->update(['role_id' => $readerRoleId]);
        }
    }

    public function down(): void
    {
        //
    }
};
