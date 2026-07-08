@extends('layouts.admin.main')
@section('title', 'Admin Dashboard')
@section('content')
<style>
    :root {
        --ink: #1c1c1c;
        --paper: #fafaf8;
        --line: #e7e5e0;
        --muted: #8a8a8a;
        --accent: #3d5a80;
        --accent-soft: #eef2f6;
    }

    .main-content { background: var(--paper); }

    .section-header h1 {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--ink);
        letter-spacing: -0.01em;
    }

    .section-header-breadcrumb .breadcrumb-item a {
        color: var(--muted);
        font-size: 0.82rem;
        text-decoration: none;
    }

    /* ----- STAT CARDS ----- */
    .card-statistic-1 {
        display: flex;
        align-items: center;
        gap: 16px;
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 8px;
        box-shadow: none;
        padding: 20px;
    }

    .card-statistic-1 .card-icon {
        width: 44px;
        height: 44px;
        min-width: 44px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--accent-soft) !important;
        color: var(--accent);
        font-size: 1.1rem;
    }

    .card-statistic-1 .card-wrap {
        flex: 1;
    }

    .card-statistic-1 .card-header {
        background: transparent;
        border: none;
        padding: 0;
        margin: 0;
    }

    .card-statistic-1 .card-header h4 {
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--muted);
        margin: 0;
    }

    .card-statistic-1 .card-body {
        padding: 4px 0 0;
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--ink);
    }

    /* ----- DATA TABLE CARD ----- */
    .card {
        border: 1px solid var(--line);
        border-radius: 8px;
        box-shadow: none;
    }

    .card > .card-header {
        background: transparent;
        border-bottom: 1px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
    }

    .card > .card-header h4 {
        font-size: 1rem;
        font-weight: 700;
        color: var(--ink);
        margin: 0;
    }

    .card-header-action .btn-primary {
        background: var(--ink);
        border: 1px solid var(--ink);
        color: #fff;
        font-size: 0.8rem;
        font-weight: 600;
        padding: 7px 16px;
        border-radius: 5px;
        transition: opacity 0.2s ease;
    }

    .card-header-action .btn-primary:hover {
        opacity: 0.85;
        color: #fff;
    }

    .card > .card-body {
        padding: 16px 20px;
    }

    .table {
        margin: 0;
        font-size: 0.88rem;
    }

    .table thead th {
        background: var(--paper);
        color: var(--muted);
        font-size: 0.72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid var(--line);
        border-top: none;
        padding: 10px 14px;
    }

    .table td {
        padding: 12px 14px;
        color: var(--ink);
        border-color: var(--line);
        vertical-align: middle;
    }

    .table-bordered {
        border: 1px solid var(--line);
    }

    .table-bordered td,
    .table-bordered th {
        border: 1px solid var(--line);
    }

    .table-striped tbody tr:nth-of-type(odd) {
        background-color: var(--paper);
    }
</style>

<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Dashboard</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
            </div>
        </div>

        <!-- Statistik Cards -->
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="far fa-user"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Pengguna</h4>
                        </div>
                        <div class="card-body">
                            {{ $users }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-danger">
                        <i class="far fa-newspaper"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Produk</h4>
                        </div>
                        <div class="card-body">
                            {{ $products }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Distributor -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Data Distributor</h4>
                        <div class="card-header-action">
                            <a href="#" class="btn btn-primary btn-sm">Tambah Distributor</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Alamat</th>
                                        <th>Telepon</th>
                                        <th>Email</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($distributors as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->name }}</td>
                                            <td>{{ $item->address ?? '-' }}</td>
                                            <td>{{ $item->phone ?? '-' }}</td>
                                            <td>{{ $item->email ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">Data Distributor Kosong</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection