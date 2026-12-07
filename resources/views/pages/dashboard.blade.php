@extends('layout.app')
@section('title', 'Beranda')
@section('content')
<div id="beranda" class="section active">

    <section class="hero">
        <h1>Profil Dunia Usaha dan Dunia Industri</h1>

        <p>
            Selamat datang di website laporan Praktik Kerja
            Lapangan kelompok kami di HUMMATECH.
            Website ini berisi profil perusahaan, pembagian
            divisi, kegiatan, dan dokumentasi selama PKL.
        </p>
    </section>

    <div class="container">

        <div class="card">
            <h2>Tentang HUMMATECH</h2>

            <p>
                HUMMATECH merupakan perusahaan yang bergerak
                di bidang teknologi informasi dan pengembangan
                perangkat lunak. Perusahaan ini dikenal dengan
                nama PT Humma Teknologi Indonesia.
            </p>

            <p>
                HUMMATECH menyediakan berbagai layanan di bidang
                teknologi digital serta pengembangan solusi
                berbasis teknologi.
            </p>
        </div>

        <div class="card">
            <h2>Identitas Perusahaan</h2>

            <div class="info-grid">
                <div class="info"><b>Nama Perusahaan</b><p>PT Humma Teknologi Indonesia</p></div>
                <div class="info"><b>Nama Brand</b><p>HUMMATECH</p></div>
                <div class="info"><b>Bidang Usaha</b><p>Teknologi Informasi</p></div>
                <div class="info"><b>Tahun Berdiri</b><p>2013</p></div>
            </div>
        </div>

        <div class="card">
            <h2>Bidang Layanan</h2>
            <ul>
                <li>Software Development</li>
                <li>Web Development</li>
                <li>Mobile Development</li>
                <li>UI/UX Design</li>
                <li>Internet of Things (IoT)</li>
                <li>Artificial Intelligence (AI)</li>
            </ul>
        </div>

        <div class="card">
            <h2>Tujuan Praktik Kerja Lapangan</h2>
            <p>
                Praktik Kerja Lapangan merupakan kegiatan pembelajaran
                yang memberikan pengalaman kerja langsung kepada siswa.
                Melalui kegiatan ini, siswa dapat mengembangkan
                keterampilan, pengetahuan, kedisiplinan, dan tanggung jawab.
            </p>
        </div>

        <div class="card">
            <h2 class="team-title">Tim PKL HUMMATECH</h2>
            <div class="member-grid">
                <div class="member"><div class="avatar"><img src="{{ asset('sources/pp/nur.png') }}" alt="Nur Wijaya Kusuma"></div><b>Nur Wijaya Kusuma</b><p class="role">Project Manager</p></div>
                <div class="member"><div class="avatar"><img src="{{ asset('sources/pp/nayla.jpg') }}" alt="Nayla Rahmatika Ramadani"></div><b>Naya Rahmatika Ramadani</b><p class="role">Project Manager</p></div>
                <div class="member"><div class="avatar"><img src="{{ asset('sources/pp/asmiranda.png') }}" alt="Asmiranda Puspa Ningtyas"></div><b>Asmiranda Puspa Ningtyas</b><p class="role">Project Manager</p></div>
                <div class="member"><div class="avatar"><img src="{{ asset('sources/pp/raden.png') }}" alt="Raden Ajeng Aurora S"></div><b>Raden Ajeng Aurora S</b><p class="role">UI/UX Designer</p></div>
                <div class="member"><div class="avatar"><img src="{{ asset('sources/pp/siva.png') }}" alt="Siva Putri Atma Desti"></div><b>Siva Putri Atma Desti</b><p class="role">Digital Marketing</p></div>
                <div class="member"><div class="avatar"><img src="{{ asset('sources/pp/romi.png') }}" alt="Mohammad Romi Syach Putra"></div><b>Mohammad Romi Syach Putra</b><p class="role">Back End Developer</p></div>
            </div>
        </div>

    </div>
</div>
@endsection