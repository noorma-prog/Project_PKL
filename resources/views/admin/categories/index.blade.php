@extends('layouts.app')

@section('title', 'Kategori Gangguan IT')
@section('page_title', 'Kategori Gangguan IT')
@section('page_subtitle', 'Daftar kategori yang terbentuk otomatis dari laporan Pengguna')

@section('content')
<div class="card shadow-sm border-0 rounded-3 bg-white">
    <div class="card-header bg-white py-3 border-bottom">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h6 class="mb-1 fw-bold text-dark">
                    <i class="bi bi-tags-fill text-primary me-2"></i>
                    Daftar Kategori Gangguan IT
                </h6>
                <small class="text-muted">
                    Kategori tercatat otomatis ketika Pengguna mengirim laporan gangguan IT.
                </small>
            </div>
            <span class="badge bg-primary rounded-pill px-3 py-2">
                {{ $categories->count() }} Kategori
            </span>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-secondary">
                    <tr>
                        <th class="ps-3">Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Laporan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td class="ps-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-2 d-flex align-items-center justify-content-center"
                                         style="width: 38px; height: 38px;">
                                        <i class="bi {{ $category->icon ?: 'bi-tag' }}"></i>
                                    </div>
                                    <span class="fw-bold text-dark">
                                        {{ $category->name }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $category->description ?: '-' }}
                                </small>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border fw-normal">
                                    {{ $category->tickets_count }} Laporan
                                </span>
                            </td>
                            <td>
                                @if($category->is_active)
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="bi bi-tags opacity-50 display-6 d-block mb-2"></i>
                                <p class="mb-1">Belum ada kategori gangguan IT.</p>
                                <small>
                                    Kategori akan muncul otomatis setelah Pengguna mengirim laporan.
                                </small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
