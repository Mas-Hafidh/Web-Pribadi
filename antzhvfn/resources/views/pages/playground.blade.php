@extends('layouts.main')

@section('title', 'Playground - Antzhvfn')

@section('content')
<div class="container page-container">
    <h1 class="page-title">Playground</h1>
    
    <div class="playground-content">
        <div class="content-block">
            <p>Ini adalah ruang eksperimen untuk hal-hal menyenangkan dan nyeleneh.</p>
            <p>Area ini masih dalam tahap pengembangan. Segera akan diisi dengan berbagai eksperimen interaktif, game sederhana, atau apapun yang terlintas di pikiran.</p>
        </div>
        
        <div class="playground-placeholder">
            <div class="placeholder-box">
                <p>🎮 Eksperimen 1</p>
                <p class="small-text">Coming soon...</p>
            </div>
            <div class="placeholder-box">
                <p>🎨 Eksperimen 2</p>
                <p class="small-text">Coming soon...</p>
            </div>
            <div class="placeholder-box">
                <p>🎲 Eksperimen 3</p>
                <p class="small-text">Coming soon...</p>
            </div>
        </div>
    </div>
</div>
@endsection
