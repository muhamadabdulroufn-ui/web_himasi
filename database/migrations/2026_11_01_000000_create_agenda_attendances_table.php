<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAgendaAttendancesTable extends Migration
{
    public function up()
    {
        Schema::create('agenda_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agenda_id')->constrained('agendas')->onDelete('cascade');
            $table->foreignId('member_divisi_id')->constrained('member_divisies')->onDelete('cascade');
            $table->string('status', 20)->default('hadir');
            $table->timestamps();

            $table->unique(['agenda_id', 'member_divisi_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('agenda_attendances');
    }
}
