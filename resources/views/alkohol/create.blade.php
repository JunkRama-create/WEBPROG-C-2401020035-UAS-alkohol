@extends('layouts.app')

@section('content')
<h3>Tambah Data Alkohol</h3>

<form action="{{ route('alkohol.store') }}" method="POST">
@csrf
<input type="text" name="nama_minuman" placeholder="Nama Minuman" required>
<input type="number" name="kadar" placeholder="Kadar Alkohol (%)" required>
<input type="number" name="stok" placeholder="Stok" required>

<button class="btn">Simpan</button>
<a href="{{ route('alkohol.index') }}" class="btn-danger">Batal</a>
</form>
@endsection
