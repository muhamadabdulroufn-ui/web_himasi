<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddHumasRoleToUsersTable extends Migration
{
    public function up()
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'pembina', 'pengurus', 'bendahara', 'humas') NOT NULL DEFAULT 'pengurus'");
        }
    }

    public function down()
    {
        if (DB::getDriverName() === 'mysql') {
            if (DB::table('users')->where('role', 'humas')->exists()) {
                throw new RuntimeException('Hapus atau ubah akun humas sebelum rollback role humas.');
            }

            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'pembina', 'pengurus', 'bendahara') NOT NULL DEFAULT 'pengurus'");
        }
    }
}
