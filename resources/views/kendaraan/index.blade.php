@extends('layouts.app')

@section('title', 'Data Kendaraan')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Data Kendaraan</h3>
        <a href="{{ route('kendaraan.create') }}" class="btn btn-primary">Tambah Kendaraan</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr><th>No Polisi</th><th>Jenis</th><th>Merk</th><th>Warna</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($kendaraans as $kendaraan)
                <tr><td>{{ $kendaraan->nopol }}</td><td>{{ $kendaraan->jenis_kendaraan }}</td>
                <td>{{ $kendaraan->merk }}</td><td>{{ $kendaraan->warna }}</td>
                <td>
                    <a href="{{ route('kendaraan.show', $kendaraan->id) }}" class="btn btn-sm btn-info">Detail</a>
                    <a href="{{ route('kendaraan.edit', $kendaraan->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('kendaraan.destroy', $kendaraan->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                    </form>
                </td></tr>
                @empty <tr><td colspan="5" class="text-center">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection