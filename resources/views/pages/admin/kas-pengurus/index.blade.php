@extends('layouts.admin')
@section('title', 'Kas Pengurus')

@section('content')
<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Pembayaran Kas Pengurus</h1>
    </div>
    @if (in_array(Auth::user()->role, ['admin', 'bendahara']))
      <a href="{{ route('kas-pengurus.create') }}" class="btn btn-icon icon-left btn-primary mb-4">
        <i class="fas fa-plus"></i> Catat Pembayaran
      </a>
    @endif
    <div class="card">
      <div class="card-body table-responsive">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Pengurus</th>
              <th>Periode Kas</th>
              <th>Nominal</th>
              <th>Tanggal Bayar</th>
              <th>Dicatat Oleh</th>
              <th>Keterangan</th>
              @if (in_array(Auth::user()->role, ['admin', 'bendahara']))
                <th>Aksi</th>
              @endif
            </tr>
          </thead>
          <tbody>
            @forelse ($payments as $payment)
              <tr>
                <td>{{ $payments->firstItem() + $loop->index }}</td>
                <td>{{ $payment->member_name }}</td>
                <td>{{ sprintf('%02d/%d', $payment->period_month, $payment->period_year) }}</td>
                <td>Rp {{ number_format((float) $payment->amount, 2, ',', '.') }}</td>
                <td>{{ $payment->paid_at->format('d/m/Y') }}</td>
                <td>{{ optional($payment->recordedBy)->name ?: '-' }}</td>
                <td>{{ $payment->note ?: '-' }}</td>
                @if (in_array(Auth::user()->role, ['admin', 'bendahara']))
                  <td class="text-nowrap">
                    <a href="{{ route('kas-pengurus.edit', $payment->id) }}" class="btn btn-sm btn-warning" title="Edit">
                      <i class="fas fa-pencil-alt"></i>
                    </a>
                    <form action="{{ route('kas-pengurus.destroy', $payment->id) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus catatan pembayaran kas ini?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                        <i class="fas fa-trash"></i>
                      </button>
                    </form>
                  </td>
                @endif
              </tr>
            @empty
              <tr>
                <td colspan="{{ in_array(Auth::user()->role, ['admin', 'bendahara']) ? 8 : 7 }}" class="text-center">
                  Belum ada pembayaran kas yang dicatat.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
        {{ $payments->links('pagination::bootstrap-4') }}
      </div>
    </div>
  </section>
</div>
@endsection
