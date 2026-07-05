@extends('layouts.admin.main')

@section('title', 'Admin Distributor')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Distributor</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </div>
                <div class="breadcrumb-item">Distributor</div>
            </div>
        </div>

        {{-- TOMBOL TAMBAH, EXPORT, & IMPORT --}}
        <div class="row mb-3">
            <div class="col-lg-6">
                <a href="{{ route('admin.distributor.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Distributor
                </a>
                <a href="{{ route('admin.distributor.export') }}" class="btn btn-info">
                    <i class="fas fa-print"></i> Export PDF
                </a>
            </div>
            <div class="col-lg-6">
                <form action="{{ route('admin.distributor.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="input-group">
                        <div class="custom-file">
                            <input type="file" name="file" class="custom-file-input" id="customFile" accept=".xlsx,.xls,.csv" required>
                            <label class="custom-file-label" for="customFile">Pilih File Excel</label>
                        </div>
                        <div class="input-group-append">
                            <button class="btn btn-success" type="submit">
                                <i class="fas fa-upload"></i> Import
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- TABEL DATA --}}
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 50px; text-align: center;">No</th>
                                <th>Nama Distributor</th>
                                <th>Alamat</th>
                                <th>Telepon</th>
                                <th>Email</th>
                                <th style="width: 180px; text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = 1; @endphp
                            @forelse ($distributors as $item)
                                <tr>
                                    <td style="text-align: center;">{{ $no++ }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->address }}</td>
                                    <td>{{ $item->phone }}</td>
                                    <td>{{ $item->email }}</td>
                                    <td style="text-align: center;">
                                        <a href="{{ route('admin.distributor.edit', $item->id) }}" 
                                           class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="{{ route('admin.distributor.delete', $item->id) }}" 
                                           class="btn btn-danger btn-sm" 
                                           onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Data distributor kosong</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection