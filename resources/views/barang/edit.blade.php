@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-warning text-white">
                <h5 class="mb-0"><i class="bi bi-pencil"></i> Edit Barang</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="kode_barang" class="form-label">Kode Barang <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('kode_barang') is-invalid @enderror" 
                               id="kode_barang" 
                               name="kode_barang" 
                               value="{{ old('kode_barang', $barang->kode_barang) }}"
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
                               value="{{ old('nama_barang', $barang->nama_barang) }}"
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
                            <option value="Laptop" {{ old('kategori', $barang->kategori) == 'Laptop' ? 'selected' : '' }}>Laptop</option>
                            <option value="Smartphone" {{ old('kategori', $barang->kategori) == 'Smartphone' ? 'selected' : '' }}>Smartphone</option>
                            <option value="Tablet" {{ old('kategori', $barang->kategori) == 'Tablet' ? 'selected' : '' }}>Tablet</option>
                            <option value="Monitor" {{ old('kategori', $barang->kategori) == 'Monitor' ? 'selected' : '' }}>Monitor</option>
                            <option value="Keyboard" {{ old('kategori', $barang->kategori) == 'Keyboard' ? 'selected' : '' }}>Keyboard</option>
                            <option value="Mouse" {{ old('kategori', $barang->kategori) == 'Mouse' ? 'selected' : '' }}>Mouse</option>
                            <option value="Printer" {{ old('kategori', $barang->kategori) == 'Printer' ? 'selected' : '' }}>Printer</option>
                            <option value="Aksesoris" {{ old('kategori', $barang->kategori) == 'Aksesoris' ? 'selected' : '' }}>Aksesoris</option>
                            <option value="Lainnya" {{ old('kategori', $barang->kategori) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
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
                               value="{{ old('jumlah', $barang->jumlah) }}"
                               min="0"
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
                                  rows="4">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
