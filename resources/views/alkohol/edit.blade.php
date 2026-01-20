@extends('layouts.app')

@section('content')
<h3>Edit Data Alkohol</h3>

<form action="{{ route('alkohol.update', $alkohol->id) }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="nama_minuman" value="{{ $alkohol->nama_minuman }}" required>
<input type="number" name="kadar" value="{{ $alkohol->kadar }}" required>
<input type="number" name="stok" value="{{ $alkohol->stok }}" required>

<button class="btn">Update</button>
<a href="{{ route('alkohol.index') }}" class="btn-danger">Batal</a>
</form>
@endsection
