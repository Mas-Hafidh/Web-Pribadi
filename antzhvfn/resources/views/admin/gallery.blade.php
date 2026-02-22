@extends('layouts.admin')

@section('title', 'Gallery Management - Admin Antzhvfn')

@section('content')
<div class="admin-container">
    <h1 class="admin-title">Gallery Management</h1>
    
    <div class="upload-section">
        <h2>Upload Foto Baru</h2>
        <form action="{{ route('admin.gallery.upload') }}" method="POST" enctype="multipart/form-data" class="upload-form">
            @csrf
            <div class="form-group">
                <label for="photo">Pilih Foto *</label>
                <input type="file" id="photo" name="photo" accept="image/*" required>
                <small class="help-text">Format: JPG, PNG, GIF. Max: 5MB</small>
                @error('photo')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="album_name">Nama Album (Opsional)</label>
                <input type="text" id="album_name" name="album_name" list="existing-albums" placeholder="Misal: Liburan 2024, Acara Keluarga">
                <datalist id="existing-albums">
                    @foreach(\App\Models\Gallery::getAllAlbums() as $album)
                        @if($album->album_name)
                            <option value="{{ $album->album_name }}">
                        @endif
                    @endforeach
                </datalist>
                <small class="help-text">Ketik nama album baru atau pilih dari album yang sudah ada</small>
            </div>
            
            <div class="form-group">
                <label for="title">Judul (Opsional)</label>
                <input type="text" id="title" name="title">
            </div>
            
            <div class="form-group">
                <label for="description">Caption/Deskripsi (Opsional)</label>
                <textarea id="description" name="description" rows="3" placeholder="Caption yang akan ditampilkan saat foto diklik"></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Upload</button>
        </form>
    </div>
    
    <hr class="section-divider">
    
    <h2>Foto yang Sudah Diupload</h2>
    
    @if($photos->isEmpty())
        <div class="empty-state">
            <p>Belum ada foto yang diupload.</p>
        </div>
    @else
        <div class="admin-gallery-grid">
            @foreach($photos as $photo)
                <div class="admin-gallery-item">
                    <div class="gallery-image">
                        <img src="<?php echo asset('uploads/gallery/' . $photo->filename); ?>" alt="{{ $photo->title ?? 'Gallery image' }}">
                    </div>
                    <div class="gallery-info">
                        @if($photo->album_name)
                            <small class="album-badge">📁 {{ $photo->album_name }}</small>
                        @endif
                        @if($photo->title)
                            <strong>{{ $photo->title }}</strong>
                        @endif
                        <small class="text-muted">{{ $photo->created_at->format('d M Y') }}</small>
                    </div>
                    <form action="{{ route('admin.gallery.delete', $photo->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                        @csrf
                        <button type="submit" class="btn-small btn-danger btn-block">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
