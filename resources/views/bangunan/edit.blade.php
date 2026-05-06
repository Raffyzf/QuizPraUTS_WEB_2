@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Bangunan</h1>
    <form action="{{ route('bangunan.update', $bangunan->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <input type="text" class="form-control" id="alamat" name="alamat" value="{{ $bangunan->alamat }}" required>
        </div>
        <div class="mb-3">
            <label for="luas_kamar" class="form-label">Luas Kamar</label>
            <input type="number" step="any" class="form-control" id="luas_kamar" name="luas_kamar" value="{{ $bangunan->luas_kamar }}" required>
        </div>
        <div class="mb-3">
            <label for="jenis_kamar" class="form-label">Jenis Kamar</label>
            <select class="form-control" id="jenis_kamar" name="jenis_kamar" required>
                <option value="putra" {{ $bangunan->jenis_kamar == 'putra' ? 'selected' : '' }}>putra</option>
                <option value="putri" {{ $bangunan->jenis_kamar == 'putri' ? 'selected' : '' }}>putri</option>
                <option value="campuran" {{ $bangunan->jenis_kamar == 'campuran' ? 'selected' : '' }}>campuran</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="is_full" class="form-label">Status</label>
            <select class="form-control" id="is_full" name="is_full" required>
                <option value="0" {{ !$bangunan->is_full ? 'selected' : '' }}>Kosong</option>
                <option value="1" {{ $bangunan->is_full ? 'selected' : '' }}>Penuh</option>
            </select>
        <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" class="form-control" id="harga" name="harga" value="{{ $bangunan->harga }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection