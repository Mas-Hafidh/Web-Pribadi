@extends('layouts.admin')

@section('title', (isset($writing) ? 'Edit' : 'Buat') . ' Tulisan - Admin Antzhvfn')

@section('content')
<div class="admin-container">
    <div class="admin-header">
        <h1 class="admin-title">{{ isset($writing) ? 'Edit Tulisan' : 'Tulis Baru' }}</h1>
        <a href="{{ route('admin.writings') }}" class="btn btn-secondary">Kembali</a>
    </div>
    
    <form action="{{ isset($writing) ? route('admin.writings.update', $writing->id) : route('admin.writings.store') }}" method="POST" enctype="multipart/form-data" class="admin-form">
        @csrf
        
        <div class="form-group">
            <label for="title">Judul *</label>
            <input type="text" id="title" name="title" value="{{ old('title', $writing->title ?? '') }}" required>
            @error('title')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="summary">Ringkasan Singkat</label>
            <textarea id="summary" name="summary" rows="3">{{ old('summary', $writing->summary ?? '') }}</textarea>
            <small class="help-text">Ditampilkan di halaman daftar tulisan</small>
        </div>
        
        <div class="form-group">
            <label for="featured_image">Gambar Unggulan</label>
            @if(isset($writing) && $writing->featured_image)
                <div class="current-image-preview">
                    <img src="<?php echo asset('uploads/writings/' . $writing->featured_image); ?>" alt="Current featured image" style="max-width: 300px; max-height: 200px; margin-bottom: 10px; display: block;">
                    <small class="help-text">Gambar saat ini</small>
                </div>
            @endif
            <input type="file" id="featured_image" name="featured_image" accept="image/*">
            <small class="help-text">Upload gambar untuk ditampilkan di bagian atas tulisan (JPG, PNG, GIF - Max 5MB)</small>
        </div>
        
        <div class="form-group">
            <label for="content">Konten *</label>
            <textarea id="content" name="content" rows="20" required>{{ old('content', $writing->content ?? '') }}</textarea>
            @error('content')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-group">
            <label class="checkbox-label">
                <input type="checkbox" name="is_draft" {{ old('is_draft', $writing->is_draft ?? false) ? 'checked' : '' }}>
                <span>Simpan sebagai Draft</span>
            </label>
            <small class="help-text">Draft tidak akan ditampilkan di website publik</small>
        </div>
        
        <div class="form-group">
            <label class="checkbox-label">
                <input type="checkbox" name="is_private" {{ old('is_private', $writing->is_private ?? false) ? 'checked' : '' }}>
                <span>Tandai sebagai Private</span>
            </label>
            <small class="help-text">Tulisan private hanya untuk arsip pribadi</small>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ isset($writing) ? 'Update' : 'Simpan' }}</button>
            <a href="{{ route('admin.writings') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
