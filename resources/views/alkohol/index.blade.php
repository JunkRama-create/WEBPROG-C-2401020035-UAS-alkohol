@extends('layouts.app')

@section('content')
<a href="{{ route('alkohol.create') }}" class="btn">+ Tambah Data</a>

@if(session('success'))
<p style="color:lightgreen">{{ session('success') }}</p>
@endif

<table>
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Kadar (%)</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

@foreach($alkohols as $a)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $a->nama_minuman }}</td>
    <td>{{ $a->kadar }}</td>
    <td>{{ $a->stok }}</td>
    <td>
        <a href="{{ route('alkohol.edit', $a->id) }}" class="btn-edit">Edit</a>

        <form action="{{ route('alkohol.destroy', $a->id) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button class="btn-danger" onclick="return confirm('Hapus?')">Hapus</button>
        </form>
    </td>
</tr>
@endforeach
</table>
@endsection
