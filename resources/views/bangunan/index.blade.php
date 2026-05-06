@extends('layouts.app')

@section('content')
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Data Bangunan') }}</div>
                    <div class="card-body">
                        <a href="{{ route('bangunan.create') }}" class="btn btn-success mb-3">Tambah Bangunan</a>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Alamat</th>
                                    <th>Luas Kamar</th>
                                    <th>Jenis Kamar</th>
                                    <th>Status</th>
                                    <th>Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bangunans as $bangunan)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $bangunan->alamat }}</td>
                                        <td>{{ $bangunan->luas_kamar }}</td>
                                        <td>{{ $bangunan->jenis_kamar }}</td>
                                        <td>{{ $bangunan->is_full ? 'Penuh' : 'Kosong' }}</td>
                                        <td>{{ $bangunan->harga }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-secondary dropdown-toggle" type="button"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    Aksi
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item text-bg-success"
                                                            href="{{ route('bangunan.edit', $bangunan->id) }}">Edit</a></li>
                                                    <li>
                                                        <form action="{{ route('bangunan.destroy', $bangunan->id) }}"
                                                            method="POST" style="display: inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-bg-danger"
                                                                onclick="return confirm('Yakin ingin menghapus?')">Delete</button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endsection
