@extends('layouts.app')

@section('content')

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow border-0">

                <div class="card-header bg-white py-3 text-center">
                    <h5 class="mb-0 fw-bold text-success">
                        Lengkapi Form Donasi
                    </h5>
                </div>

                <div class="card-body p-4">

                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($erros->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                    <form action="{{ route('donasi.store') }}" method="POST">

                        @csrf

                        <!-- Bagian Data Donatur -->
                        <h6 class="text-muted mb-3 fw-bold text-uppercase" style="font-size:0.8rem;">
                            Data Donatur
                        </h6>

                        <!-- Nama -->
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text"
                                   name="nama_donatur"
                                   class="form-control"
                                   placeholder="Budi Sudarsono"
                                   required>

                                   <input type="text" name="nama_donatur"
                                    class="form-control @error('nama_donatur') is-invalid @enderror"
                                    value="{{ old('nama_donatur') }}"required>

                                @error('nama_donatur')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">Alamat Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   placeholder="nama@email.com"
                                   required>
                        </div>

                        <!-- WhatsApp -->
                        <div class="mb-3">
                            <label class="form-label">Nomor WhatsApp</label>
                            <input type="text"
                                   name="no_hp"
                                   class="form-control"
                                   placeholder="0812xxxxxxx"
                                   required>
                        </div>


                        <hr class="my-4">


                        <!-- Bagian Data Donasi -->
                        <h6 class="text-muted mb-3 fw-bold text-uppercase" style="font-size:0.8rem;">
                            Data Donasi
                        </h6>

                        <!-- Kategori -->
                        <div class="mb-3">
                            <label class="form-label">Pilih Kategori</label>

                            <select name="kategori_id"
                                    class="form-select"
                                    required>

                                <option value="">-- Pilih Kategori --</option>

                                @foreach($categories as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->nama_kategori }}
                                    </option>
                                @endforeach

                            </select>
                        </div>


                        <!-- Nominal -->
                        <div class="mb-3">
                            <label class="form-label">Nominal Donasi (Rp)</label>

                            <input type="number"
                                   name="nominal"
                                   class="form-control"
                                   min="1"
                                   placeholder="Minimal 5000"
                                   required>
                        </div>


                        <!-- Pesan -->
                        <div class="mb-3">
                            <label class="form-label">Pesan / Doa (Opsional)</label>

                            <textarea name="pesan"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Tuliskan doa atau pesan singkat..."></textarea>
                        </div>


                        <!-- Tombol -->
                        <div class="d-grid gap-2 d-md-flex justify-content-end">

                            <a href="{{ route('home') }}"
                               class="btn btn-light">
                                Batal
                            </a>

                            <button type="submit"
                                    class="btn btn-success">
                                Kirim Donasi
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
