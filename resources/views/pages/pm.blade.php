@extends('layout.app')
@section('title', 'pm)
@section('content')
<!-- PROJECT MANAGER -->
<div id="pm" class="section">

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

                <div class="member">
                    <div class="avatar">N</div>
                    <b>Nur Wijaya Kusuma</b>
                    <p class="role">Project Manager</p>
                </div>

                <div class="member">
                    <div class="avatar">N</div>
                    <b>Naya Rahmatika Ramadani</b>
                    <p class="role">Project Manager</p>
                </div>

                <div class="member">
                    <div class="avatar">A</div>
                    <b>Asmiranda Puspa Ningtyas</b>
                    <p class="role">Project Manager</p>
                </div>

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

            <p>
                Dokumentasi kegiatan anggota Project Manager
                selama melaksanakan PKL.
            </p>

            <div class="photo-box">
                <b>Foto Kegiatan Project Manager</b>
                <p>Tambahkan foto dokumentasi di sini.</p>
            </div>
        </div>

    </div>
</div>
@endsection