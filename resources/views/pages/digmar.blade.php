@extends('layout.app')
@section('title', 'Digital Marketing')
@section('content')
<!-- DIGITAL MARKETING -->
<div id="digmar" class="section active">

    <div class="container">

        <div class="card">
            <h2>Divisi Digital Marketing</h2>

            <p>
                Digital Marketing berfokus pada kegiatan pemasaran dan promosi melalui
                media digital untuk memperkenalkan produk
                maupun layanan kepada masyarakat.
            </p>
        </div>

        <div class="card">
            <h2>Anggota Divisi</h2>

            <div class="member">
                <div class="avatar"><img src="{{ asset('sources/pp/siva.png') }}" alt="Siva Putri Atma Desti"></div>
                <b>Siva Putri Atma Desti</b>
                <p class="role">Digital Marketing</p>
            </div>
        </div>

        <div class="card">
            <h2>Tugas dan Tanggung Jawab</h2>

            <ul>
                <li>Membuat konten promosi digital.</li>
                <li>Mempelajari strategi pemasaran digital.</li>
                <li>Membantu mengelola media sosial.</li>
                <li>Membuat materi pemasaran.</li>
                <li>Mempelajari cara mempromosikan produk.</li>
                <li>Membantu memperkenalkan layanan perusahaan.</li>
            </ul>
        </div>

        <div class="card">
            <h2>Dokumentasi Kegiatan</h2>

            <div class="photo-slider" data-slider>
                <div class="slider-track">
                    <div class="slide active"><img src="{{ asset('sources/siva/s1.jpeg') }}" alt="Dokumentasi UI/UX 1"></div>
                    <div class="slide"><img src="{{ asset('sources/siva/s2.jpeg') }}" alt="Dokumentasi UI/UX 2"></div>
                    <div class="slide"><img src="{{ asset('sources/siva/s3.jpeg') }}" alt="Dokumentasi UI/UX 3"></div>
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