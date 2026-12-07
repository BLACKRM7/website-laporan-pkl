@extends('layout.app')
@section('title', 'Back End Developer')
@section('content')
<div id="backend" class="section active">
    <div class="container">
        <div class="card"><h2>Divisi Back End Developer</h2><p>Back End Developer bertanggung jawab mengembangkan bagian belakang website atau aplikasi, termasuk pengelolaan data, server, dan sistem.</p></div>
        <div class="card"><h2>Anggota Divisi</h2><div class="member"><div class="avatar"><img src="{{ asset('sources/pp/romi.png') }}" alt="Mohammad Romi Syach Putra"></div><b>Mohammad Romi Syach Putra</b><p class="role">Back End Developer</p></div></div>
        <div class="card"><h2>Tugas dan Tanggung Jawab</h2><ul><li>Mempelajari pengembangan sistem website.</li><li>Mengelola database.</li><li>Membuat dan mengelola API.</li><li>Mengatur pengolahan data.</li><li>Memastikan fungsi sistem berjalan dengan baik.</li></ul></div>
        <div class="card"><h2>Dokumentasi Kegiatan</h2>
            <div class="photo-slider" data-slider>
                <div class="slider-track">
                    <div class="slide active"><img src="{{ asset('sources/romi/r1.png') }}" alt="Dokumentasi Back End 1"></div>
                    <div class="slide"><img src="{{ asset('sources/romi/r2.png') }}" alt="Dokumentasi Back End 2"></div>
                    <div class="slide"><img src="{{ asset('sources/romi/r3.png') }}" alt="Dokumentasi Back End 3"></div>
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