@extends('layouts.main')

@section('content')

<h1 class="text-primary">Form Input Data Mahasiswa</h1>
<form>
  <div class="mb-3">
    <label for="name" class="form-label">Nama</label>
    <input type="text" class="form-control" id="name" placeholder="Masukkan Nama Anda">
  </div>
  <div class="mb-3">
    <label for="nim" class="form-label">NIM</label>
    <input type="number" class="form-control" id="nim" placeholder="Masukkan NIM Anda">
  </div>
  <div class="mb-3">
    <label for="jurusan" class="form-label">Jurusan</label>
    <input type="text" class="form-control" id="jurusan" placeholder="Masukkan Jurusan Anda">
  </div>
  <div class="mb-3">
    <label for="kelas" class="form-label">Kelas</label>
    <input type="text" class="form-control" id="kelas" placeholder="Masukkan Kelas Anda">
  </div>
  <button type="submit" class="btn btn-primary">Submit</button>
</form>

@endsection