<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Divisi;
use App\Models\MemberDivisi;
use App\Models\News;
use App\Models\Proker;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {


        $prokerPending  = Proker::whereIn('status', ['belum_terlaksana', 'Plan'])->count();
        $prokerProcess  = Proker::whereIn('status', ['proses', 'On Progress'])->count();
        $prokerSuccess  = Proker::whereIn('status', ['terlaksana', 'Done'])->count();

        $totalKegiatan  = Agenda::count();
        $divisi         = Divisi::count();
        $anggotaDivisi  = MemberDivisi::count();
        $user           = User::count();
        $news           = News::count();

        return view('pages.admin.dashboard', [
            'news'          => $news,
            'prokerPending' => $prokerPending,
            'prokerProcess' => $prokerProcess,
            'prokerSuccess' => $prokerSuccess,
            'totalKegiatan' => $totalKegiatan,
            'divisi'        => $divisi,
            'anggotaDivisi' => $anggotaDivisi,
            'user'          => $user,
        ]);
    }
}
