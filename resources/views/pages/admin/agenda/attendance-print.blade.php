<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Absensi {{ $agenda->title }}</title>
  <style>
    body {
      color: #222;
      font: 14px Arial, sans-serif;
      margin: 32px auto;
      padding: 0 24px;
    }

    .report-header {
      align-items: center;
      border-bottom: 3px double #222;
      display: grid;
      gap: 16px;
      grid-template-columns: 76px 1fr 76px;
      margin-bottom: 20px;
      padding: 0 0 12px;
      text-align: center;
    }

    .report-header img {
      height: 72px;
      object-fit: contain;
      width: 72px;
    }

    .report-header h1,
    .report-header h2,
    .report-header p {
      margin: 0;
    }

    .report-header h1 {
      font-size: 17px;
      font-weight: 700;
      margin-bottom: 4px;
    }

    .report-header h2 {
      font-size: 15px;
      margin-bottom: 6px;
    }

    .report-header p {
      font-size: 11px;
      line-height: 1.4;
    }

    /* Styling untuk judul laporan agar rata tengah */
    .report-title {
      text-align: center;
      font-size: 18px;
      font-weight: bold;
      margin: 20px 0 15px 0;
    }

    .report-info {
      margin: 18px 0;
    }

    .report-info p {
      margin: 0 0 5px;
    }

    .actions {
      display: flex;
      gap: 10px;
      margin: 16px 0;
    }

    button {
      background: #218838;
      border: 0;
      border-radius: 4px;
      color: #fff;
      cursor: pointer;
      font-size: 14px;
      padding: 10px 16px;
    }

    table {
      border-collapse: collapse;
      margin-top: 20px;
      width: 100%;
    }

    th, td {
      border: 1px solid #777;
      padding: 9px;
      text-align: left;
    }

    th {
      background: #f0f0f0;
    }

    @if ($orientation === 'portrait')
    body {
      font-size: 11px;
      padding: 0;
    }

    .report-header {
      gap: 8px;
      grid-template-columns: 56px 1fr 56px;
    }

    .report-header img {
      height: 52px;
      width: 52px;
    }

    .report-header h1 {
      font-size: 14px;
    }

    .report-header h2 {
      font-size: 12px;
    }

    .report-header p {
      font-size: 9px;
    }

    th, td {
      padding: 5px 4px;
      overflow-wrap: anywhere;
    }
    @endif

    @media print {
      body {
        margin: 0;
        padding: 0;
      }

      .actions {
        display: none;
      }
    }

    @page {
      size: {{ $orientation }};
      margin: 12mm;
    }
  </style>
</head>
<body>
  <header class="report-header">
    @if ($profiles && $profiles->logo)
      <img src="{{ asset('storage/' . $profiles->logo) }}" alt="Logo {{ $profiles->name }}">
    @else
      <span></span>
    @endif
    <div>
      <h1>HIMPUNAN MAHASISWA SISTEM INFORMASI</h1>
      <h2>Universitas Nahdlatul Ulama Surabaya</h2>
      <p>Kampus A : Jalan SMEA 57 Surabaya (031) 8291920, Fax. 031 - 8298582</p>
      <p>Kampus B : RS. Islam Jemursari , jalan Jemursari 51-57 Surabaya</p>
      <p>Kampus C :  Jl. Tenggilis Utara No.14, Tenggilis Mejoyo, Kec. Tenggilis Mejoyo, Surabaya, Jawa Timur 60292</p>
      @if ($profiles && $profiles->email)
        <p>Email: {{ $profiles->email }}</p>
      @endif
    </div>
    <span></span>
  </header>

  <h2 class="report-title">Laporan Absensi Kegiatan</h2>

  <div class="report-info">
    <p><strong>Agenda Kegiatan:</strong> {{ $agenda->title }}</p>
    <p><strong>Lokasi:</strong> {{ $agenda->location }}</p>
    <p><strong>Tanggal Kegiatan:</strong> {{ \Carbon\Carbon::parse($agenda->date_start)->format('d/m/Y') }}</p>
  </div>

  <div class="actions">
    <button type="button" onclick="window.print()">Cetak / Simpan PDF ({{ $orientation === 'portrait' ? 'Potret' : 'Lanskap' }})</button>
    <button type="button" onclick="window.close()">Tutup</button>
  </div>

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Peran</th>
        <th>Divisi</th>
        <th>Jabatan</th>
        <th>Jurusan</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($attendances as $attendance)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $attendance->memberDivisi->name }}</td>
          <td>{{ $agenda->panitia->contains('id', $attendance->member_divisi_id) ? 'Panitia' : 'Pengurus' }}</td>
          <td>{{ optional($attendance->memberDivisi->divisi)->name }}</td>
          <td>{{ $attendance->memberDivisi->position }}</td>
          <td>{{ $attendance->memberDivisi->jurusan }}</td>
          <td>
            @if ($attendance->status === 'belum')
              Belum diabsen
            @else
              {{ ucfirst($attendance->status) }}
            @endif
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7">Belum ada data absensi.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <script>
    window.addEventListener('load', function () {
      window.print();
    });
  </script>
</body>
</html>
