@extends('layout.app')
@section('title', 'UI/UX Designer')
@section('content')
<div id="uiux" class="section active">
    <div class="container">
        <div class="card"><h2>Divisi UI/UX Designer</h2><p>UI/UX Designer berfokus pada perancangan tampilan dan pengalaman pengguna dalam menggunakan aplikasi atau website.</p></div>
        <div class="card"><h2>Anggota Divisi</h2><div class="member"><div class="avatar"><img src="{{ asset('sources/pp/raden.png') }}" alt="Raden Ajeng Aurora S"></div><b>Raden Ajeng Aurora S</b><p class="role">UI/UX Designer</p></div></div>
        <div class="card"><h2>Tugas dan Tanggung Jawab</h2><ul><li>Membuat desain tampilan website.</li><li>Menentukan kombinasi warna.</li><li>Menyusun tata letak halaman.</li><li>Membuat wireframe dan prototype.</li><li>Memperhatikan kenyamanan pengguna.</li></ul></div>
        <div class="card"><h2>Dokumentasi Kegiatan</h2>
            <div class="photo-slider" data-slider>
                <div class="slider-track">
                    <div class="slide active"><img src="{{ asset('sources/raden/r2.jpeg') }}" alt="Dokumentasi UI/UX 1"></div>
                    <div class="slide"><img src="{{ asset('sources/raden/r3.jpeg') }}" alt="Dokumentasi UI/UX 2"></div>
                    <div class="slide"><img src="{{ asset('sources/raden/WhatsApp Image 2026-12-04 at 17.58.06.jpeg') }}" alt="Dokumentasi UI/UX 3"></div>
                </div>
                <button class="slider-button prev" type="button" data-prev aria-label="Foto sebelumnya">&#10094;</button>
                <button class="slider-button next" type="button" data-next aria-label="Foto berikutnya">&#10095;</button>
                <div class="slider-dots" aria-label="Pilihan foto">
                    <button class="dot active" type="button" data-slide="0" aria-label="Foto 1"></button>
                    <button class="dot" type="button" data-slide="1" aria-label="Foto 2"></button>
                    <button class="dot" type="button" data-slide="2" aria-label="Foto 3"></button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection