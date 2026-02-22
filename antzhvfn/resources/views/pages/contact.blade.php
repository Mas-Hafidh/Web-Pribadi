@extends('layouts.main')

@section('title', 'Contact - Antzhvfn')

@section('content')
<div class="container page-container">
    <h1 class="page-title">Contact</h1>
    
    <div class="contact-content">
        <div class="content-block">
            <p>Jika Anda ingin menghubungi saya, berikut beberapa cara yang bisa digunakan:</p>
        </div>
        
        <div class="contact-info">
            <div class="contact-item">
                <h3>Email</h3>
                <p><a href="mailto:hello@antzhvfn.com">hello@antzhvfn.com</a></p>
            </div>
            
            <div class="contact-item">
                <h3>Twitter</h3>
                <p><a href="https://twitter.com/antzhvfn" target="_blank">@antzhvfn</a></p>
            </div>
            
            <div class="contact-item">
                <h3>Instagram</h3>
                <p><a href="https://instagram.com/antzhvfn" target="_blank">@antzhvfn</a></p>
            </div>
        </div>
        
        <div class="content-block">
            <p class="note">Catatan: Saya tidak selalu cepat merespons, tapi saya akan berusaha membalas setiap pesan yang masuk.</p>
        </div>
    </div>
</div>
@endsection
