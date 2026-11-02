<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\AgendaAttendance;
use App\Models\MemberDivisi;
use App\Models\Profiles;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class AgendaAttendanceController extends Controller
{
    public function index($agendaId)
    {
        $agenda = Agenda::with('panitia')->findOrFail($agendaId);
        $members = MemberDivisi::with('divisi')->orderBy('name')->get();

        foreach ($members as $member) {
            AgendaAttendance::firstOrCreate(
                [
                    'agenda_id' => $agenda->id,
                    'member_divisi_id' => $member->id,
                ],
                ['status' => 'belum']
            );
        }

        $panitiaIds = $agenda->panitia->pluck('id')->all();
        $attendances = AgendaAttendance::with('memberDivisi.divisi')
            ->where('agenda_id', $agenda->id)
            ->whereIn('member_divisi_id', $panitiaIds)
            ->orderBy('id')
            ->get();

        return view('pages.admin.agenda.attendance', compact('agenda', 'attendances', 'members', 'panitiaIds'));
    }

    public function updateCommittee(Request $request, $agendaId)
    {
        $agenda = Agenda::findOrFail($agendaId);
        $data = $request->validate([
            'member_divisi_ids' => 'sometimes|array',
            'member_divisi_ids.*' => 'integer|distinct|exists:member_divisies,id',
        ]);

        $agenda->panitia()->sync($data['member_divisi_ids'] ?? []);

        Alert::success('Berhasil', 'Panitia kegiatan berhasil diperbarui');
        return back();
    }

    public function update(Request $request, $agendaId, $attendanceId)
    {
        $agenda = Agenda::findOrFail($agendaId);
        $data = $request->validate([
            'status' => 'required|in:hadir,izin,alpa,belum',
        ]);

        AgendaAttendance::where('agenda_id', $agenda->id)
            ->findOrFail($attendanceId)
            ->update($data);

        Alert::success('Berhasil', 'Status kehadiran berhasil diperbarui');
        return back();
    }

    public function export($agendaId)
    {
        $agenda = Agenda::findOrFail($agendaId);
        $panitiaIds = $agenda->panitia()->pluck('member_divisies.id')->all();
        $attendances = AgendaAttendance::with('memberDivisi.divisi')
            ->where('agenda_id', $agenda->id)
            ->whereIn('member_divisi_id', $panitiaIds)
            ->orderBy('id')
            ->get();
        $profile = Profiles::find(1);

        $filename = Str::slug($agenda->title ?: 'kegiatan') . '-absensi-excel.csv';

        return response()->streamDownload(function () use ($agenda, $attendances, $profile, $panitiaIds) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, ['HIMPUNAN MAHASISWA SISTEM INFORMASI']);
            fputcsv($output, ['Universitas Nahdlatul Ulama Surabaya']);
            if ($profile && $profile->address) {
                fputcsv($output, ['Alamat', $profile->address]);
            }
            if ($profile && $profile->email) {
                fputcsv($output, ['Email', $profile->email]);
            }
            fputcsv($output, []);
            fputcsv($output, ['Agenda Kegiatan', $agenda->title]);
            fputcsv($output, ['Tanggal Kegiatan', \Carbon\Carbon::parse($agenda->date_start)->format('d/m/Y')]);
            fputcsv($output, []);
            fputcsv($output, ['No', 'Nama', 'Peran', 'Divisi', 'Jabatan', 'Jurusan', 'Status']);

            foreach ($attendances as $index => $attendance) {
                fputcsv($output, [
                    $index + 1,
                    $attendance->memberDivisi->name,
                    in_array($attendance->member_divisi_id, $panitiaIds) ? 'Panitia' : 'Pengurus',
                    optional($attendance->memberDivisi->divisi)->name,
                    $attendance->memberDivisi->position,
                    $attendance->memberDivisi->jurusan,
                    ucfirst($attendance->status),
                ]);
            }

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function print(Request $request, $agendaId)
    {
        $data = $request->validate([
            'orientation' => 'sometimes|in:portrait,landscape',
        ]);
        $agenda = Agenda::findOrFail($agendaId);
        $agenda->load('panitia');
        $panitiaIds = $agenda->panitia->pluck('id')->all();
        $attendances = AgendaAttendance::with('memberDivisi.divisi')
            ->where('agenda_id', $agenda->id)
            ->whereIn('member_divisi_id', $panitiaIds)
            ->orderBy('id')
            ->get();
        $orientation = $data['orientation'] ?? 'landscape';
        $profiles = Profiles::find(1);

        return view('pages.admin.agenda.attendance-print', compact(
            'agenda',
            'attendances',
            'orientation',
            'profiles'
        ));
    }
}
