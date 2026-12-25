@extends('layouts.admin')
@section('title', 'Users')

@section('content')
<!-- Main Content -->
<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Tambah User</h1>
    </div>
    <a href="{{ route('users.index')}}" class="btn btn-icon icon-left btn-primary mb-4"><i class="fas fa-arrow-left"></i>Kembali</a>
      <div class="row">
      <div class="col-12 col-md-12 col-lg-12">
        <div class="card">
          <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
          <div class="card-body">          
            <div class="row">
              <div class="form-group col-md-6">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
              </div>
              <div class="form-group col-md-6">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
              </div>
            </div>
            <div class="row">
              <div class="form-group col-md-6">
                <label>Password</label>
                <input type="password" name="password" class="form-control" value="{{ old('password') }}" required>
              </div>
              <div class="form-group col-md-6">
                <label>Role</label>
                <select class="form-control" name="role" id="exampleFormControlSelect1">
                  <option value="admin">Admin</option>
                  <option value="pembina">Pembina</option>
                  <option value="pengurus">Pengurus</option>
                  <option value="bendahara">Bendahara</option>
                  <option value="humas">Humas</option>
                  <option value="koordinator">Koordinator</option>
                </select>
              </div>
            </div>
            <button type="submit" class="btn btn-icon icon-left btn-primary">
              Simpan
          </button>
          </div>
        </form>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection