@extends('layout.app')
@section('title', 'Profil DUDI')
@section('content')
<div class="section active profil-page">

    <section class="profile-hero">
        <div class="profile-hero-content">
            <span class="profile-eyebrow">Profil Dunia Usaha &amp; Dunia Industri</span>
            <h1>Mengenal <span>Hummatech</span></h1>
            <p>PT Humma Teknologi Indonesia adalah mitra industri tempat kami belajar, berkolaborasi, dan mengembangkan kemampuan di bidang teknologi.</p>
        </div>
        <div class="profile-orbit" aria-hidden="true">
            <div class="profile-logo-mark"><img src="{{ asset('sources/logo/logo-hummatech.png') }}" alt="logo"></div>
        </div>
    </section>

    <div class="container">
        <section class="profile-intro card">
            <div class="section-number">01 <span>/ Tentang Perusahaan</span></div>
            <div class="profile-intro-grid">
                <div>
                    <h2>Solusi digital,<br>dampak nyata.</h2>
                </div>
                <div class="profile-copy">
                    <p>Hummatech bergerak di bidang teknologi informasi sejak 21 Mei 2013, di bawah badan hukum PT Humma Teknologi Indonesia.</p>
                    <p>Perusahaan ini mengembangkan perangkat lunak desktop, web, dan aplikasi mobile untuk mitra perorangan, perusahaan swasta, serta lembaga pemerintahan.</p>
                </div>
            </div>

            <div class="profile-stats">
                <div class="profile-stat">
                    <span>Berdiri sejak</span>
                    <strong>21 Mei 2013</strong>
                </div>
                <div class="profile-stat">
                    <span>Lokasi</span>
                    <strong>Malang, Jawa Timur</strong>
                </div>
                <div class="profile-stat">
                    <span>Bidang</span>
                    <strong>Teknologi Informasi</strong>
                </div>
            </div>
        </section>

        <section class="profile-section card">
            <div class="section-number">02 <span>/ Bidang &amp; Layanan</span></div>
            <h2>Teknologi untuk berbagai kebutuhan.</h2>

            <div class="profile-services">
                <article class="profile-service"><span>01</span><h3>Software Development</h3><p>Pengembangan aplikasi desktop, website, dan mobile.</p></article>
                <article class="profile-service"><span>02</span><h3>Pendidikan Industri</h3><p>Kelas industri RPL dan kegiatan kunjungan industri.</p></article>
                <article class="profile-service"><span>03</span><h3>Magang / PKL</h3><p>Program pengalaman belajar di lingkungan industri teknologi.</p></article>
                <article class="profile-service"><span>04</span><h3>Hardware IT</h3><p>Pengadaan perangkat keras untuk kebutuhan teknologi.</p></article>
                <article class="profile-service"><span>05</span><h3>Hosting &amp; Domain</h3><p>Penyediaan layanan hosting dan domain untuk website.</p></article>
                <article class="profile-service"><span>06</span><h3>Lisensi Software</h3><p>Pengelolaan lisensi serta akun premium untuk kebutuhan digital.</p></article>
            </div>
        </section>

        <section class="profile-section card">
            <div class="section-number">03 <span>/ Produk Unggulan</span></div>
            <h2>Inovasi yang dekat dengan keseharian.</h2>

            <div class="profile-products">
                <article class="profile-product">
                    <div class="profile-product-icon">M</div>
                    <div><small>Manajemen Sekolah</small><h3>Mischool.id</h3><p>Administrasi sekolah berbasis web dan mobile yang terintegrasi secara real-time.</p></div>
                </article>
                <article class="profile-product">
                    <div class="profile-product-icon">G</div>
                    <div><small>Pembelajaran Digital</small><h3>Getskill.id</h3><p>Platform pembelajaran untuk mengembangkan keterampilan dan kompetensi.</p></div>
                </article>
                <article class="profile-product">
                    <div class="profile-product-icon">W</div>
                    <div><small>Kasir &amp; Operasional</small><h3>WiraPOS.id</h3><p>Sistem kasir untuk membantu UMKM mengelola transaksi dan laporan.</p></div>
                </article>
                <article class="profile-product">
                    <div class="profile-product-icon">J</div>
                    <div><small>Aktivitas Belajar</small><h3>Jurnal Siswa</h3><p>Aplikasi untuk mengatur jadwal, tugas, dan catatan belajar siswa.</p></div>
                </article>
            </div>
        </section>

        <section class="profile-section card">
            <div class="section-number">04 <span>/ Mitra Belajar Industri</span></div>
            <div class="industry-grid">
                <div>
                    <h2>Menghubungkan pendidikan dengan dunia teknologi.</h2>
                    <p>Melalui kelas industri, magang atau PKL, dan kunjungan industri, Hummatech berperan dalam peningkatan keterampilan teknologi di dunia pendidikan.</p>
                </div>
                <div class="industry-tags">
                    <span>Web &amp; Mobile</span>
                    <span>Internet of Things</span>
                    <span>Artificial Intelligence</span>
                    <span>Game Development</span>
                    <span>Augmented Reality</span>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
