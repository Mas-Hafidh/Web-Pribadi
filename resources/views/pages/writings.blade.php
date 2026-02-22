@extends('layouts.main')

@section('title', 'Writings - Antzhvfn')

@section('content')
<div class="container page-container">
    <h1 class="page-title">Writings</h1>
    
    @if($writings->isEmpty())
        <div class="empty-state">
            <p>Belum ada tulisan yang dipublikasikan.</p>
        </div>
    @else
        <div class="writings-list">
            @foreach($writings as $writing)
                <article class="writing-item">
                    <div class="writing-meta">
                        <time datetime="{{ $writing->created_at->format('Y-m-d') }}">
                            {{ $writing->created_at->format('d M Y') }}
                        </time>
                    </div>
                    <h2 class="writing-title">
                        <a href="{{ route('writings.show', $writing->id) }}">{{ $writing->title }}</a>
                    </h2>
                    @if($writing->summary)
                        <p class="writing-summary">{{ $writing->summary }}</p>
                    @endif
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
