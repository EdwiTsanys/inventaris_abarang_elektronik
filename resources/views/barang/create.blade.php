@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Tambah Barang Baru</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('barang.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="kode_barang" class="form-label">Kode Barang <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('kode_barang') is-invalid @enderror" 
                               id="kode_barang" 
                               name="kode_barang" 
                               value="{{ old('kode_barang') }}"
                               placeholder="Contoh: ELK001"
                               required>
                        @error('kode_barang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="nama_barang" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('nama_barang') is-invalid @enderror" 
                               id="nama_barang" 
                               name="nama_barang" 
                               value="{{ old('nama_barang') }}"
                               placeholder="Contoh: Laptop Dell XPS 13"
                               required>
                        @error('nama_barang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select class="form-select @error('kategori') is-invalid @enderror" 
                                id="kategori" 
                                name="kategori" 
                                required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Laptop" {{ old('kategori') == 'Laptop' ? 'selected' : '' }}>Laptop</option>
                            <option value="Smartphone" {{ old('kategori') == 'Smartphone' ? 'selected' : '' }}>Smartphone</option>
                            <option value="Tablet" {{ old('kategori') == 'Tablet' ? 'selected' : '' }}>Tablet</option>
                            <option value="Monitor" {{ old('kategori') == 'Monitor' ? 'selected' : '' }}>Monitor</option>
                            <option value="Keyboard" {{ old('kategori') == 'Keyboard' ? 'selected' : '' }}>Keyboard</option>
                            <option value="Mouse" {{ old('kategori') == 'Mouse' ? 'selected' : '' }}>Mouse</option>
                            <option value="Printer" {{ old('kategori') == 'Printer' ? 'selected' : '' }}>Printer</option>
                            <option value="Aksesoris" {{ old('kategori') == 'Aksesoris' ? 'selected' : '' }}>Aksesoris</option>
                            <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah <span class="text-danger">*</span></label>
                        <input type="number" 
                               class="form-control @error('jumlah') is-invalid @enderror" 
                               id="jumlah" 
                               name="jumlah" 
                               value="{{ old('jumlah', 0) }}"
                               min="0"
                               placeholder="Masukkan jumlah barang"
                               required>
                        @error('jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" 
                                  name="deskripsi" 
                                  rows="4"
                                  placeholder="Masukkan deskripsi barang (opsional)">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
