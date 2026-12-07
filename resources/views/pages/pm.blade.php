@extends('layout.app')
@section('title', 'Project Manager')
@section('content')
<!-- PROJECT MANAGER -->
<div id="pm" class="section active">

    <div class="container">

        <div class="card">
            <h2>Divisi Project Manager</h2>

            <p>
                Project Manager merupakan divisi yang bertugas
                mengatur, merencanakan, mengoordinasikan,
                dan memantau pelaksanaan suatu proyek agar
                berjalan sesuai tujuan.
            </p>
        </div>

        <div class="card">
            <h2>Anggota Divisi</h2>

            <div class="member-grid">
                <div class="member"><div class="avatar"><img src="{{ asset('sources/pp/nur.png') }}" alt="Nur Wijaya Kusuma"></div><b>Nur Wijaya Kusuma</b><p class="role">Project Manager</p></div>
                <div class="member"><div class="avatar"><img src="{{ asset('sources/pp/nayla.jpg') }}" alt="Naya Rahmatika Ramadani"></div><b>Naya Rahmatika Ramadani</b><p class="role">Project Manager</p></div>
                <div class="member"><div class="avatar"><img src="{{ asset('sources/pp/asmiranda.png') }}" alt="Asmiranda Puspa Ningtyas"></div><b>Asmiranda Puspa Ningtyas</b><p class="role">Project Manager</p></div>
            </div>
        </div>

        <div class="card">
            <h2>Tugas dan Tanggung Jawab</h2>
            <ul>
                <li>Menyusun perencanaan proyek.</li>
                <li>Mengatur pembagian tugas tim.</li>
                <li>Mengatur jadwal pengerjaan proyek.</li>
                <li>Memantau perkembangan pekerjaan.</li>
                <li>Melakukan koordinasi antaranggota.</li>
                <li>Melakukan evaluasi hasil pekerjaan.</li>
            </ul>
        </div>

        <div class="card">
            <h2>Dokumentasi Kegiatan</h2>
            <p>Dokumentasi kegiatan anggota Project Manager selama melaksanakan PKL.</p>

            <div class="photo-slider" data-slider>
                <div class="slider-track">
                    <div class="slide active"><img src="{{ asset('sources/pm/pm1.jpeg') }}" alt="Dokumentasi Project Manager 1"></div>
                    <div class="slide"><img src="{{ asset('sources/pm/pm2.jpeg') }}" alt="Dokumentasi Project Manager 2"></div>
                    <div class="slide"><img src="{{ asset('sources/pm/pm3.jpeg') }}" alt="Dokumentasi Project Manager 3"></div>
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