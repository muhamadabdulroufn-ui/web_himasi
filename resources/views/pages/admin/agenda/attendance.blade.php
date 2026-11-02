@extends('layouts.admin')
@section('title', 'Absensi Kegiatan')

@section('content')
<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Absensi Kegiatan</h1>
    </div>
    <div class="card mb-4">
      <div class="card-body">
        <h5 class="mb-2">{{ $agenda->title }}</h5>
        <p class="text-muted mb-0">
          <i class="fas fa-map-marker-alt mr-1"></i>{{ $agenda->location }}
          <span class="mx-2">&middot;</span>
          <i class="far fa-calendar-alt mr-1"></i>{{ \Carbon\Carbon::parse($agenda->date_start)->format('d/m/Y') }}
        </p>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h4>Panitia Kegiatan</h4>
      </div>
      <div class="card-body">
        <form method="POST" action="{{ route('agenda.attendance.committee.update', $agenda->id) }}">
          @csrf
          @method('PUT')
          <p class="text-muted">Pilih anggota yang bertugas sebagai panitia pada kegiatan ini. Anggota yang dipilih akan tampil pada tabel di bawah. Semua pengurus tetap tampil di daftar absensi.</p>
          @php($selectedCommitteeIds = old('member_divisi_ids', $panitiaIds))
          @php($selectedCommitteeIds = is_array($selectedCommitteeIds) ? $selectedCommitteeIds : $panitiaIds)
          <div class="form-row align-items-end">
            <div class="form-group col-md-8">
              <label for="committee-member-select">Pilih Anggota</label>
              <select id="committee-member-select" class="form-control" {{ $members->isEmpty() ? 'disabled' : '' }}>
                <option value="">Pilih anggota panitia</option>
                @foreach ($members as $member)
                  <option
                    value="{{ $member->id }}"
                    data-name="{{ $member->name }}"
                    data-division="{{ optional($member->divisi)->name }}"
                    data-position="{{ $member->position }}"
                    data-major="{{ $member->jurusan }}"
                    {{ in_array($member->id, $selectedCommitteeIds) ? 'disabled' : '' }}
                  >
                    {{ $member->name }} ({{ optional($member->divisi)->name }})
                  </option>
                @endforeach
              </select>
            </div>
            <div class="form-group col-md-4">
              <button type="button" class="btn btn-info mb-0" id="add-committee-member" {{ $members->isEmpty() ? 'disabled' : '' }}>
                <i class="fas fa-plus"></i> Tambah Anggota
              </button>
            </div>
          </div>
          @if ($members->isEmpty())
            <p class="text-muted">Belum ada anggota. Tambahkan anggota melalui menu Anggota Divisi.</p>
          @endif
          <div class="table-responsive">
            <table class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama</th>
                  <th>Divisi</th>
                  <th>Jabatan</th>
                  <th>Jurusan</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody id="committee-members-table">
                @forelse ($members->whereIn('id', $selectedCommitteeIds) as $member)
                  <tr data-member-id="{{ $member->id }}">
                    <td>
                      <input type="hidden" name="member_divisi_ids[]" value="{{ $member->id }}" data-member-input>
                      <span class="committee-number">{{ $loop->iteration }}</span>
                    </td>
                    <td>{{ $member->name }}</td>
                    <td>{{ optional($member->divisi)->name }}</td>
                    <td>{{ $member->position }}</td>
                    <td>{{ $member->jurusan }}</td>
                    <td>
                      <button type="button" class="btn btn-sm btn-outline-danger remove-committee-member">
                        <i class="fas fa-trash"></i> Hapus
                      </button>
                    </td>
                  </tr>
                @empty
                  <tr id="empty-committee-row">
                    <td colspan="6" class="text-center text-muted">Belum ada anggota panitia yang dipilih.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <button type="submit" class="btn btn-primary mt-3" {{ $members->isEmpty() ? 'disabled' : '' }}>
            <i class="fas fa-save"></i> Simpan Panitia
          </button>
        </form>
      </div>
    </div>

    <div class="row">
      <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-statistic-1">
          <div class="card-icon bg-success"><i class="fas fa-user-check"></i></div>
          <div class="card-wrap">
            <div class="card-header"><h4>Hadir</h4></div>
            <div class="card-body">{{ $attendances->where('status', 'hadir')->count() }}</div>
          </div>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-statistic-1">
          <div class="card-icon bg-warning"><i class="fas fa-user-clock"></i></div>
          <div class="card-wrap">
            <div class="card-header"><h4>Izin</h4></div>
            <div class="card-body">{{ $attendances->where('status', 'izin')->count() }}</div>
          </div>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-statistic-1">
          <div class="card-icon bg-danger"><i class="fas fa-user-times"></i></div>
          <div class="card-wrap">
            <div class="card-header"><h4>Alpa</h4></div>
            <div class="card-body">{{ $attendances->where('status', 'alpa')->count() }}</div>
          </div>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-statistic-1">
          <div class="card-icon bg-secondary"><i class="fas fa-user-edit"></i></div>
          <div class="card-wrap">
            <div class="card-header"><h4>Belum Diabsen</h4></div>
            <div class="card-body">{{ $attendances->where('status', 'belum')->count() }}</div>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Daftar Panitia</h4>
        <div class="card-header-action">
          <div class="dropdown">
            <button class="btn btn-success btn-sm dropdown-toggle" type="button" id="attendance-export-menu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="fas fa-download"></i> Ekspor
            </button>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="attendance-export-menu">
              <a class="dropdown-item" href="{{ route('agenda.attendance.export', $agenda->id) }}">
                <i class="fas fa-file-excel text-success mr-2"></i> Excel (CSV)
              </a>
              <a class="dropdown-item" href="{{ route('agenda.attendance.print', ['agenda' => $agenda->id, 'orientation' => 'portrait']) }}" target="_blank" rel="noopener">
                <i class="fas fa-file-pdf text-danger mr-2"></i> PDF - Potret
              </a>
              <a class="dropdown-item" href="{{ route('agenda.attendance.print', ['agenda' => $agenda->id, 'orientation' => 'landscape']) }}" target="_blank" rel="noopener">
                <i class="fas fa-file-pdf text-danger mr-2"></i> PDF - Lanskap
              </a>
            </div>
          </div>
        </div>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Peran</th>
                <th>Divisi</th>
                <th>Jabatan</th>
                <th>Jurusan</th>
                <th>Status</th>
                <th>Aksi Absensi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($attendances as $attendance)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $attendance->memberDivisi->name }}</td>
                  <td>
                    @if (in_array($attendance->member_divisi_id, $panitiaIds))
                      <span class="badge badge-info">Panitia</span>
                    @else
                      <span class="badge badge-secondary">Pengurus</span>
                    @endif
                  </td>
                  <td>{{ optional($attendance->memberDivisi->divisi)->name }}</td>
                  <td>{{ $attendance->memberDivisi->position }}</td>
                  <td>{{ $attendance->memberDivisi->jurusan }}</td>
                  <td>
                    @if ($attendance->status === 'belum')
                      <span class="badge badge-secondary">Belum diabsen</span>
                    @elseif ($attendance->status === 'hadir')
                      <span class="badge badge-success">Hadir</span>
                    @elseif ($attendance->status === 'izin')
                      <span class="badge badge-warning">Izin</span>
                    @else
                      <span class="badge badge-danger">Alpa</span>
                    @endif
                  </td>
                  <td>
                    <form method="POST" action="{{ route('agenda.attendance.update', [$agenda->id, $attendance->id]) }}" class="d-flex align-items-center">
                      @csrf
                      @method('PATCH')
                      <select name="status" class="form-control form-control-sm mr-2" aria-label="Catat status absensi {{ $attendance->memberDivisi->name }}">
                        <option value="belum" {{ $attendance->status === 'belum' ? 'selected' : '' }}>Belum diabsen</option>
                        <option value="hadir" {{ $attendance->status === 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="izin" {{ $attendance->status === 'izin' ? 'selected' : '' }}>Izin</option>
                        <option value="alpa" {{ $attendance->status === 'alpa' ? 'selected' : '' }}>Alpa</option>
                      </select>
                      <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="text-center">Belum ada panitia yang dipilih. Pilih anggota melalui bagian Panitia Kegiatan di atas.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <a href="{{ route('agenda.index') }}" class="btn btn-light"><i class="fas fa-arrow-left"></i> Kembali ke kegiatan</a>
      </div>
    </div>
  </section>
</div>
@endsection

@push('addon-script')
<script>
  (function () {
    var memberSelect = document.getElementById('committee-member-select');
    var addMemberButton = document.getElementById('add-committee-member');
    var membersTable = document.getElementById('committee-members-table');

    if (!memberSelect || !addMemberButton || !membersTable) {
      return;
    }

    function updateCommitteeTable() {
      var rows = membersTable.querySelectorAll('tr[data-member-id]');
      var emptyRow = document.getElementById('empty-committee-row');

      if (rows.length === 0 && !emptyRow) {
        emptyRow = document.createElement('tr');
        emptyRow.id = 'empty-committee-row';
        emptyRow.innerHTML = '<td colspan="6" class="text-center text-muted">Belum ada anggota panitia yang dipilih.</td>';
        membersTable.appendChild(emptyRow);
      } else if (rows.length > 0 && emptyRow) {
        emptyRow.remove();
      }

      rows.forEach(function (row, index) {
        row.querySelector('.committee-number').textContent = index + 1;
      });
    }

    addMemberButton.addEventListener('click', function () {
      var option = memberSelect.options[memberSelect.selectedIndex];

      if (!option || !option.value || option.disabled || membersTable.querySelector('[data-member-id="' + option.value + '"]')) {
        return;
      }

      var row = document.createElement('tr');
      row.dataset.memberId = option.value;

      var input = document.createElement('input');
      input.type = 'hidden';
      input.name = 'member_divisi_ids[]';
      input.value = option.value;
      input.dataset.memberInput = '';

      var values = [
        String(membersTable.querySelectorAll('tr[data-member-id]').length + 1),
        option.dataset.name || '',
        option.dataset.division || '',
        option.dataset.position || '',
        option.dataset.major || ''
      ];

      values.forEach(function (value, index) {
        var cell = document.createElement('td');
        if (index === 0) {
          var number = document.createElement('span');
          number.className = 'committee-number';
          number.textContent = value;
          cell.appendChild(input);
          cell.appendChild(number);
        } else {
          cell.textContent = value;
        }
        row.appendChild(cell);
      });

      var actionCell = document.createElement('td');
      var removeButton = document.createElement('button');
      removeButton.type = 'button';
      removeButton.className = 'btn btn-sm btn-outline-danger remove-committee-member';
      removeButton.textContent = 'Hapus';
      actionCell.appendChild(removeButton);
      row.appendChild(actionCell);

      var emptyRow = document.getElementById('empty-committee-row');
      if (emptyRow) {
        emptyRow.remove();
      }
      membersTable.appendChild(row);
      option.disabled = true;
      memberSelect.value = '';
      updateCommitteeTable();
    });

    membersTable.addEventListener('click', function (event) {
      var removeButton = event.target.closest('.remove-committee-member');
      if (!removeButton) {
        return;
      }

      var row = removeButton.closest('tr[data-member-id]');
      if (!row) {
        return;
      }

      var option = memberSelect.querySelector('option[value="' + row.dataset.memberId + '"]');
      if (option) {
        option.disabled = false;
      }
      row.remove();
      updateCommitteeTable();
    });

    updateCommitteeTable();
  })();
</script>
@endpush
