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

            {{-- CARD FORM --}}
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.distributor.store') }}" method="POST">
                        @csrf

                        <div class="col-6">
                            <div class="form-group">
                                <div class="form-group">
                                    <label for="id_distributor">Nama Distributor</label>
                                    <select name="id_distributor" class="form-control">
                                        <option value="">-- Pilih Distributor --</option>
                                        @foreach ($distributors as $item)
                                            <option value="{{ $item->id }}" {{ old('id_distributor') == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- ALAMAT --}}
                        <div class="form-group">
                            <label for="address">Alamat <span class="text-danger">*</span></label>
                            <input type="text" name="address" id="address"
                                class="form-control @error('address') is-invalid @enderror"
                                placeholder="Masukkan alamat distributor" value="{{ old('address') }}" required>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- TELEPON --}}
                        <div class="form-group">
                            <label for="phone">Telepon <span class="text-danger">*</span></label>
                            <input type="text" name="phone" id="phone"
                                class="form-control @error('phone') is-invalid @enderror"
                                placeholder="Masukkan nomor telepon" value="{{ old('phone') }}" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- EMAIL --}}
                        <div class="form-group">
                            <label for="email">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="Masukkan email distributor" value="{{ old('email') }}" required>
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