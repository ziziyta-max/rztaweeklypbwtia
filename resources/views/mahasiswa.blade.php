@extends('layouts.backend')

@section('content')
<div> class = "container mt-4"
  <h3>Halaman Home</h3>
<button type="button" class="btn btn-success mt-4s">Tambah +</button>
  <table class="table">
  <thead>
    <tr>
      <th scope="col">No/th>
      <th scope="col">Nama</th>
      <th scope="col">NIM</th>
      <th scope="col">Prodi</th>
      <th scope="col">Email</th>
      <th scope="col">No HP</th>
      <th scope="col">Foto</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php $no = 1 ?>
    @foreach ($datas as $data)
    <tr>
      <th scope="row">{{ $no }}</th>
      <td>{{ $data->nama }}</td>
      <td>{{ $data->nim }}</td>
      <td>{{ $data->prodi }}y</td>
      <td>{{ $data->email }}</td>
      <td>{{ $data->nohp }}</td>
      <td>{{ $data->data }}</td>
      <td>
      <button type="button" class="btn btn-primary">Enter</button>Ed
       <button type="button" class="btn btn-danger">Hapus</button>Hap
</td>

    </tr>
    <tr>
      <th scope="row">2</th>
      <td>Jacob</td>
      <td>Thornton</td>
      <td>@fat</td>
    </tr>
    <tr>
      <th scope="row">3</th>
      <td colspan="2">Larry the Bird</td>
      <td>@twitter</td>
    </tr>
  </tbody>
</table>
</div>

@endsection
