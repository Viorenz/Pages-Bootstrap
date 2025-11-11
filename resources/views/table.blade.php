@extends('layouts.main')

@section('content')

<h1 class="text-primary">Tabel Data Mahasiswa</h1>
<table class="table table-bordered border-danger">
  <thead class="table-danger">
    <tr>
      <th scope="col">No</th>
      <th scope="col">Nama</th>
      <th scope="col">NIM</th>
      <th scope="col">Jurusan</th>
      <th scope="col">Kelas</th>
      <th scope="col">Alamat</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">1</th>
      <td>Viorenza</td>
      <td>039</td>
      <td>Informatika</td>
      <td>A</td>
      <td>Serang</td>
    </tr>
    <tr>
      <th scope="row">2</th>
      <td>Sueparni</td>
      <td>201</td>
      <td>Informatika</td>
      <td>D</td>
      <td>Cilegon</td>
    </tr>
    <tr>
      <th scope="row">3</th>
      <td>Kasim</td>
      <td>221</td>
      <td>Informatika</td>
      <td>E</td>
      <td>Palembang</td>
    </tr>
    <tr>
      <th scope="row">4</th>
      <td>Lusi</td>
      <td>234</td>
      <td>Informatika</td>
      <td>E</td>
      <td>Bekasi</td>
    </tr>
    <tr>
      <th scope="row">5</th>
      <td>Pyira</td>
      <td>321</td>
      <td>Informatika</td>
      <td>F</td>
      <td>Sukabumi</td>
    </tr>
  </tbody>
</table>

@endsection