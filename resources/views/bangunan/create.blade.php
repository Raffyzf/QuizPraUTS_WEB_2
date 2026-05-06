@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Buat Bangunan</h1>
    <form action="{{ route('bangunan.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="alamat">Alamat</label>
            <input type="text" class="form-control" id="alamat" name="alamat" required>
        </div>
        <div class="form-group">
            <label for="luas_kamar">Luas Kamar</label>
            <input type="number" class="form-control" id="luas_kamar" name="luas_kamar" required>
        </div>
        <div class="form-group">
            <label for="jenis_kamar">Jenis Kamar</label>
            <select class="form-control" id="jenis_kamar" name="jenis_kamar" required>
                <option value="putra">putra</option>
                <option value="putri">putri</option>
            </select>
        </div>
        <div class="form-group">
            <label for="is_full">Status</label>
            <select class="form-control" id="is_full" name="is_full" required>
                <option value="0">Kosong</option>
                <option value="1">Penuh</option>
            </select>
        </div>
        <div class="form-group">
            <label for="harga">Harga</label>
            <input type="number" class="form-control" id="harga" name="harga" required>
        </div>
        <button type="submit" class="btn btn-primary">Create</button>
    </form>
</div>
@endsection