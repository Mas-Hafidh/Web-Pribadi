@extends('layouts.main')

@section('title', $writing->title . ' - Antzhvfn')

@section('content')
<div class="container page-container">
    <article class="writing-detail">
        <div class="writing-header">
            <div class="writing-meta">
                <time datetime="{{ $writing->created_at->format('Y-m-d') }}">
                    {{ $writing->created_at->format('d M Y') }}
                </time>
            </div>
            <h1 class="writing-title">{{ $writing->title }}</h1>
        </div>
        
        @if($writing->featured_image)
            <div class="writing-featured-image">
                <img src="<?php echo asset('uploads/writings/' . $writing->featured_image); ?>" alt="{{ $writing->title }}">
            </div>
        @endif
        
        <div class="writing-actions">
            <button id="focusModeBtn" class="btn-focus">Mode Fokus</button>
        </div>
        
        <div class="writing-content">
            {!! nl2br(e($writing->content)) !!}
        </div>
        
        <div class="writing-footer">
            <a href="{{ route('writings') }}" class="back-link">&larr; Kembali ke daftar tulisan</a>
        </div>
    </article>
</div>

<!-- Focus Mode Overlay with Aesthetic Design -->
<div id="focusModeOverlay" class="focus-mode-overlay">
    <!-- Decorative Elements -->
    <div class="focus-decoration focus-decoration-tl"></div>
    <div class="focus-decoration focus-decoration-tr"></div>
    <div class="focus-decoration focus-decoration-bl"></div>
    <div class="focus-decoration focus-decoration-br"></div>
    
    <div class="focus-mode-content">
        <button id="closeFocusBtn" class="close-focus">&times;</button>
        <article class="focus-article">
            @if($writing->featured_image)
                <div class="focus-featured-image">
                    <img src="<?php echo asset('uploads/writings/' . $writing->featured_image); ?>" alt="{{ $writing->title }}">
                </div>
            @endif
            <h1 class="focus-title">{{ $writing->title }}</h1>
            <div class="focus-text">
                {!! nl2br(e($writing->content)) !!}
            </div>
        </article>
    </div>
</div>
@endsection

@section('scripts')
<script src="<?php echo asset('js/focus-mode.js'); ?>"></script>
@endsection
