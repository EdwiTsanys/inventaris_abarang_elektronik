@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-eye"></i> Detail Barang</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Kode Barang:</div>
                    <div class="col-md-8">
                        <span class="badge bg-secondary">{{ $barang->kode_barang }}</span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Nama Barang:</div>
                    <div class="col-md-8">{{ $barang->nama_barang }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Kategori:</div>
                    <div class="col-md-8">
                        <span class="badge bg-primary">{{ $barang->kategori }}</span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Jumlah:</div>
                    <div class="col-md-8">
                        <span class="badge bg-info">{{ $barang->jumlah }} unit</span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Deskripsi:</div>
                    <div class="col-md-8">{{ $barang->deskripsi ?? '-' }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Tanggal Dibuat:</div>
                    <div class="col-md-8">{{ $barang->created_at->format('d F Y, H:i') }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Terakhir Diupdate:</div>
                    <div class="col-md-8">{{ $barang->updated_at->format('d F Y, H:i') }}</div>
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <div>
                        <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="{{ route('barang.destroy', $barang->id) }}" 
                              method="POST" 
                              class="d-inline"
                              onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
