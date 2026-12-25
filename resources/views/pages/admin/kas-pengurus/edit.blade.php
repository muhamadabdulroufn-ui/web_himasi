@extends('layouts.admin')
@section('title', 'Edit Kas Pengurus')

@section('content')
<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Edit Pembayaran Kas</h1>
    </div>
    <a href="{{ route('kas-pengurus.index') }}" class="btn btn-icon icon-left btn-primary mb-4">
      <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div class="card">
      <form action="{{ route('kas-pengurus.update', $payment->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
          <div class="form-group">
            <label for="user_id">Pengurus</label>
            <select id="user_id" name="user_id" class="form-control @error('user_id') is-invalid @enderror" required>
              <option value="">Pilih pengurus</option>
              @foreach ($members as $member)
                <option value="{{ $member->id }}" {{ old('user_id', $payment->user_id) == $member->id ? 'selected' : '' }}>
                  {{ $member->name }}
                </option>
              @endforeach
            </select>
            @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label for="amount">Nominal (Rp)</label>
              <input id="amount" type="number" name="amount" min="0.01" step="0.01"
                value="{{ old('amount', $payment->amount) }}"
                class="form-control @error('amount') is-invalid @enderror" required>
              @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group col-md-6">
              <label for="paid_at">Tanggal bayar</label>
              <input id="paid_at" type="date" name="paid_at"
                value="{{ old('paid_at', $payment->paid_at->format('Y-m-d')) }}"
                class="form-control @error('paid_at') is-invalid @enderror" required>
              @error('paid_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label for="period_month">Bulan kas</label>
              <select id="period_month" name="period_month" class="form-control @error('period_month') is-invalid @enderror" required>
                <option value="">Pilih bulan</option>
                @php
                  $months = [
                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
                  ];
                @endphp
                @foreach ($months as $month => $monthName)
                  <option value="{{ $month }}" {{ old('period_month', $payment->period_month) == $month ? 'selected' : '' }}>
                    {{ $monthName }}
                  </option>
                @endforeach
              </select>
              @error('period_month') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group col-md-6">
              <label for="period_year">Tahun kas</label>
              <input id="period_year" type="number" name="period_year" min="2000" max="2100"
                value="{{ old('period_year', $payment->period_year) }}"
                class="form-control @error('period_year') is-invalid @enderror" required>
              @error('period_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
          </div>
          <div class="form-group">
            <label for="note">Keterangan (opsional)</label>
            <textarea id="note" name="note" rows="3" maxlength="1000"
              class="form-control @error('note') is-invalid @enderror">{{ old('note', $payment->note) }}</textarea>
            @error('note') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </section>
</div>
@endsection
