<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddBendaharaRoleToUsersTable extends Migration
{
    public function up()
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'pembina', 'pengurus', 'bendahara') NOT NULL DEFAULT 'pengurus'");
        }
    }

    public function down()
    {
        if (DB::getDriverName() === 'mysql') {
            if (DB::table('users')->where('role', 'bendahara')->exists()) {
                throw new RuntimeException('Hapus atau ubah akun bendahara sebelum rollback role bendahara.');
            }

            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'pembina', 'pengurus') NOT NULL DEFAULT 'pengurus'");
        }
    }
}
