@extends('layouts.app')

@section('content')

<div class="container py-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold">
            Riwayat Donasi Terbaru
        </h2>

        <a href="{{ route('donasi.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Donasi Sekarang
        </a>

    </div>


    <!-- Alert Sukses -->
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            {{ session('success') }}
        </div>
    @endif


    <!-- Table -->
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Donatur</th>
                            <th>Kategori</th>
                            <th>Nominal</th>
                            <th>Tanggal</th>
                            <th>Pesan</th>
                        </tr>
                    </thead>


                    <tbody>

                        @forelse($dataDonasi as $key => $item)

                        <tr>

                            <td class="ps-4">
                                {{ $key + 1 }}
                            </td>


                            <!-- Donatur -->
                            <td>
                                <div class="fw-bold">
                                    {{ $item->donatur->nama_donatur }}
                                </div>

                                <small class="text-muted">
                                    {{ $item->donatur->email }}
                                </small>
                            </td>


                            <!-- Kategori -->
                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ $item->kategori->nama_kategori }}
                                </span>
                            </td>


                            <!-- Nominal -->
                            <td class="fw-bold text-success">
                                Rp {{ number_format($item->nominal, 0, ',', '.') }}
                            </td>


                            <!-- Tanggal -->
                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_donasi)->translatedFormat('d F Y') }}
                            </td>


                            <!-- Pesan -->
                            <td>
                                <small class="text-secondary fst-italic">
                                    {{ $item->pesan ?? '-' }}
                                </small>
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                Belum ada data donasi yang masuk.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection
