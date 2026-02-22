@extends('layouts.main')

@section('title', 'Gallery - Antzhvfn')

@section('content')
<div class="container page-container">
    <h1 class="page-title">Gallery</h1>
    
    <!-- Album Filter -->
    @if(!$albums->isEmpty())
        <div class="album-filter">
            <a href="{{ route('gallery') }}" class="album-link {{ !$selectedAlbum ? 'active' : '' }}">Semua Foto</a>
            @foreach($albums as $album)
                @if($album->album_name)
                    <a href="{{ route('gallery') }}?album={{ urlencode($album->album_name) }}" 
                       class="album-link {{ $selectedAlbum === $album->album_name ? 'active' : '' }}">
                        {{ $album->album_name }}
                    </a>
                @endif
            @endforeach
        </div>
    @endif
    
    @if($photos->isEmpty())
        <div class="empty-state">
            <p>{{ $selectedAlbum ? 'Album ini masih kosong.' : 'Galeri masih kosong.' }}</p>
        </div>
    @else
        <div class="gallery-grid-4col">
            @foreach($photos as $photo)
                <div class="gallery-item-4col" data-id="{{ $photo->id }}" data-description="{{ $photo->description ?? '' }}">
                    <img src="<?php echo asset('uploads/gallery/' . $photo->filename); ?>" 
                         alt="{{ $photo->title ?? 'Gallery image' }}" 
                         loading="lazy">
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Instagram-style Modal -->
<div id="imageModal" class="image-modal-instagram">
    <div class="modal-backdrop" id="modalBackdrop"></div>
    <div class="modal-container-instagram">
        <span class="modal-close-instagram" id="modalClose">&times;</span>
        <div class="modal-content-instagram">
            <div class="modal-image-section">
                <img class="modal-image-instagram" id="modalImage" src="" alt="">
            </div>
            <div class="modal-caption-section">
                <div class="modal-caption-content" id="modalCaption"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="<?php echo asset('js/gallery.js'); ?>"></script>
@endsection
