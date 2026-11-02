<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgendaAttendance extends Model
{
    protected $fillable = [
        'agenda_id',
        'member_divisi_id',
        'status',
    ];

    public function memberDivisi()
    {
        return $this->belongsTo(MemberDivisi::class);
    }
}
