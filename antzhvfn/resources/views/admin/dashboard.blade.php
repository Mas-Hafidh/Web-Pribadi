@extends('layouts.admin')

@section('title', 'Dashboard - Admin Antzhvfn')

@section('content')
<div class="admin-container">
    <h1 class="admin-title">Dashboard</h1>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Tulisan</div>
            <div class="stat-value">{{ $totalWritings }}</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-label">Tulisan Terpublikasi</div>
            <div class="stat-value">{{ $publishedWritings }}</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-label">Total Foto</div>
            <div class="stat-value">{{ $totalPhotos }}</div>
        </div>
    </div>
    
    <div class="quick-actions">
        <h2>Quick Actions</h2>
        <div class="action-buttons">
            <a href="{{ route('admin.writings.create') }}" class="btn btn-primary">Tulis Baru</a>
            <a href="{{ route('admin.gallery') }}" class="btn btn-secondary">Upload Foto</a>
            <a href="/" target="_blank" class="btn btn-secondary">Lihat Website</a>
        </div>
    </div>
</div>
@endsection
