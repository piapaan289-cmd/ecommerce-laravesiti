@extends('layouts.admin.main')

@section('title', 'Admin Tambah Distributor')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Tambah Distributor</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </div>
                <div class="breadcrumb-item active">
                    <a href="{{ route('admin.distributor') }}">Distributor</a>
                </div>
                <div class="breadcrumb-item">Tambah Distributor</div>
            </div>
        </div>

        <a href="{{ route('admin.distributor') }}" class="btn btn-warning mb-3">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>

        {{-- CARD FORM --}}
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.distributor.store') }}" method="POST">
                    @csrf

                    {{-- NAMA DISTRIBUTOR --}}
                    <div class="form-group">
                        <label for="name">Nama Distributor <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="name" 
                               id="name" 
                               class="form-control @error('name') is-invalid @enderror" 
                               placeholder="Masukkan nama distributor"
                               value="{{ old('name') }}"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- ALAMAT --}}
                    <div class="form-group">
                        <label for="address">Alamat <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="address" 
                               id="address" 
                               class="form-control @error('address') is-invalid @enderror" 
                               placeholder="Masukkan alamat distributor"
                               value="{{ old('address') }}"
                               required>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- TELEPON --}}
                    <div class="form-group">
                        <label for="phone">Telepon <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="phone" 
                               id="phone" 
                               class="form-control @error('phone') is-invalid @enderror" 
                               placeholder="Masukkan nomor telepon"
                               value="{{ old('phone') }}"
                               required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- EMAIL --}}
                    <div class="form-group">
                        <label for="email">Email <span class="text-danger">*</span></label>
                        <input type="email" 
                               name="email" 
                               id="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               placeholder="Masukkan email distributor"
                               value="{{ old('email') }}"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- TOMBOL --}}
                    <div class="form-group text-right">
                        <a href="{{ route('admin.distributor') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </section>
</div>
@endsection