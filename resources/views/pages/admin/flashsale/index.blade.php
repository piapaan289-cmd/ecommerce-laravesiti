@extends('layouts.admin.main')

@section('title', 'Admin Flash Sale')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Flash Sale</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item">Flash Sale</div>
            </div>
        </div>

        <a href="{{ route('admin.flashsale.create') }}" class="btn btn-icon icon-left btn-primary">
            <i class="fas fa-plus"></i> Tambah Flash Sale
        </a>

        <div class="card mt-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-md">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Produk</th>
                                <th>Harga Normal</th>
                                <th>Harga Diskon</th>
                                <th>Diskon</th>
                                <th>Mulai</th>
                                <th>Selesai</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $no = 0 @endphp
                            @forelse($flashSales as $item)
                            <tr>
                                <td>{{ ++$no }}</td>
                                <td>{{ $item->product->name }}</td>
                                <td>Rp {{ number_format($item->product->price, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item->discount_price, 0, ',', '.') }}</td>
                                <td><span class="badge badge-danger">{{ $item->discount_percentage }}%</span></td>
                               <td>{{ \Carbon\Carbon::parse($item->start_time)->format('d/m/Y H:i') }}</td>
<td>{{ \Carbon\Carbon::parse($item->end_time)->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($item->is_active && $item->start_time <= now() && $item->end_time >= now())
                                        <span class="badge badge-success">Aktif</span>
                                    @elseif($item->is_active && $item->start_time > now())
                                        <span class="badge badge-warning">Akan Datang</span>
                                    @elseif($item->is_active && $item->end_time < now())
                                        <span class="badge badge-secondary">Kadaluarsa</span>
                                    @else
                                        <span class="badge badge-danger">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.flashsale.edit', $item->id) }}" class="badge badge-warning">Edit</a>
                                    <a href="{{ route('admin.flashsale.toggle', $item->id) }}" class="badge badge-info">
                                        {{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </a>
                                    <a href="{{ route('admin.flashsale.delete', $item->id) }}" class="badge badge-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center">Belum ada flash sale</td>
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