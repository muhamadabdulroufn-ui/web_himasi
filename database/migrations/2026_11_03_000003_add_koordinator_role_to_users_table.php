<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddKoordinatorRoleToUsersTable extends Migration
{
    public function up()
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'pembina', 'pengurus', 'bendahara', 'humas', 'koordinator') NOT NULL DEFAULT 'pengurus'");
        }
    }

    public function down()
    {
        if (DB::getDriverName() === 'mysql') {
            if (DB::table('users')->where('role', 'koordinator')->exists()) {
                throw new RuntimeException('Hapus atau ubah akun koordinator sebelum rollback role koordinator.');
            }

            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'pembina', 'pengurus', 'bendahara', 'humas') NOT NULL DEFAULT 'pengurus'");
        }
    }
}
