
@extends('layouts.app')

@section('title', 'Resky | Software Developer')

@section('content')

<!-- NAVBAR -->
<header class="navbar">
    <div class="container nav-content">
        <a href="#home" class="logo">PORTOFOLIO<span>.DEV</span></a>

        <nav class="nav-links" id="navLinks">
            <a href="#home">Beranda</a>
            <a href="#about">Tentang</a>
            <a href="#skills">Keahlian</a>
            <a href="#projects">Project</a>
            <a href="#contact">Kontak</a>
        </nav>

        <a href="#contact" class="nav-button">Hubungi Saya ↗</a>

        <button class="menu-toggle" id="menuToggle"
            aria-label="Buka menu navigasi"
            aria-expanded="false">
            ☰
        </button>
    </div>
</header>

<main>

    <!-- HERO SECTION -->
    <section class="hero container" id="home">
        <div class="hero-content reveal">
            <div class="availability">
                <span class="status-dot"></span>
                Selamat datang di portofolio saya
            </div>

            <p class="eyebrow">HALO, SAYA MUHAMMAD RESKY AZZAMY</p>

            <h1>
                Membangun Ide Menjadi
                <span>Solusi Digital.</span>
            </h1>

            <p class="hero-description">
                Saya seorang Software Developer yang tertarik
                dengan pengembangan aplikasi dan teknologi.
                Saya senang mempelajari hal baru dan menciptakan
                solusi melalui kode.
            </p>

            <div class="hero-actions">
                <a href="#projects" class="btn-primary">
                    Lihat Project <span>↗</span>
                </a>

                <a href="#about" class="btn-secondary">
                    Tentang Saya
                </a>
            </div>

            <div class="social-links">
                <a href="https://github.com/reskt1" target="_blank"
                    rel="noopener noreferrer">GitHub ↗</a>
                <a href="https://www.instagram.com/reskt_/" target="_blank"
                    rel="noopener noreferrer">Instagram ↗</a>
            </div>
        </div>

        <div class="hero-visual reveal">
            <div class="visual-glow"></div>

            <div class="code-card">
                <div class="code-header">
                    <div class="window-dots">
                        <span></span><span></span><span></span>
                    </div>
                    <span>developer.php</span>
                </div>

                <div class="code-content">
                    <p><span class="code-purple">class</span>
                        <span class="code-blue">Developer</span></p>
                    <p>{</p>
                    <p class="indent">
                        <span class="code-purple">public string</span>
                        $name = <span class="code-green">"Resky"</span>;
                    </p>
                    <p class="indent">
                        <span class="code-purple">public string</span>
                        $role =
                        <span class="code-green">"Software Developer"</span>;
                    </p>
                    <br>
                    <p class="indent">
                        <span class="code-purple">public function</span>
                        <span class="code-blue">create</span>()
                    </p>
                    <p class="indent">{</p>
                    <p class="indent double">
                        <span class="code-purple">return</span>
                        <span class="code-green">"Something great";</span>
                    </p>
                    <p class="indent">}</p>
                    <p>}</p>
                </div>

                <div class="code-footer">
                    <span class="status-dot"></span>
                    Always learning, always building.
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section class="section container" id="about">
        <div class="section-heading reveal">
            <p class="eyebrow">01 / TENTANG SAYA</p>
            <h2>Mengenal <span>Saya.</span></h2>
        </div>

        <div class="about-card reveal">
            <div class="about-number">01</div>
            <div>
                <h3>Belajar, Berkembang, dan Berkarya.</h3>
                <p>
                    Saya adalah pelajar Rekayasa Perangkat Lunak
                    yang memiliki ketertarikan pada dunia teknologi,
                    khususnya pengembangan website dan aplikasi.
                    Saya terus mengembangkan kemampuan programming
                    melalui pembelajaran dan berbagai project.
                </p>
            </div>

            
        </div>

        <div class="about-card reveal">
             <div class="about-number">02</div>

            <div class="about-content">
                <h3>Latar Belakang dan Ketertarikan.</h3>

                <p>
                    Berikut adalah informasi singkat mengenai latar belakang
                    pribadi, pendidikan, serta hal-hal yang saya minati.
                </p>

                <div class="about-details">

                    <!-- Informasi Pribadi -->
                    <div class="about-detail-item">
                        <h4>Informasi Pribadi</h4>
                        <div class="detail-row">
                            <span>Tanggal Lahir</span>
                            <span>7 November 2008</span>
                        </div>
                        <div class="detail-row">
                            <span>Domisili</span>
                            <span>Jakarta Timur </span>
                        </div>
                    </div>

                    <!-- Pendidikan -->
                    <div class="about-detail-item">
                        <h4>Riwayat Pendidikan</h4>
                        <div class="detail-row">
                            <span>SD</span>
                            <span>SD Negeri 03 Jakarta</span>
                        </div>
                        <div class="detail-row">
                            <span>SMP</span>
                            <span>SMP Negeri 150 Jakarta</span>
                        </div>
                        <div class="detail-row">
                            <span>SMK</span>
                            <span>SMK Negeri 64 Jakarta</span>
                        </div>
                    </div>

                    <!-- Hobi -->
                    <div class="about-detail-item">
                        <h4>Hobi & Ketertarikan</h4>
                        <div class="interest-list">
                            <span>Workout</span>
                            <span>Web Development</span>
                            <span>Technology</span>
                            <span>Music</span>
                            <span>Anime</span>
                            <span>Problem Solving</span>
                        </div>
                    </div>

                </div>
            </div>  
        </div>
    </section>

    <!-- SKILLS SECTION -->
    <section class="section container" id="skills">
        <div class="section-heading reveal">
            <p class="eyebrow">02 / KEMAMPUAN</p>
            <h2>Teknologi yang <span>Saya Pelajari.</span></h2>
        </div>

        <div class="skills-grid">
            <div class="skill-card reveal">
                <span>01</span>
                <h3>PHP & Laravel</h3>
                <p>Backend Development</p>
            </div>

            <div class="skill-card reveal">
                <span>02</span>
                <h3>HTML & CSS</h3>
                <p>Web Development</p>
            </div>

            <div class="skill-card reveal">
                <span>03</span>
                <h3>JavaScript</h3>
                <p>Frontend Development</p>
            </div>

            <div class="skill-card reveal">
                <span>04</span>
                <h3>MySQL</h3>
                <p>Database Management</p>
            </div>

            <div class="skill-card reveal">
                <span>05</span>
                <h3>Figma & Canva</h3>
                <p>Desain User Interface</p>
            </div>

            <div class="skill-card reveal">
                <span>06</span>
                <h3>Git & GitHub</h3>
                <p>Version Control</p>
            </div>
        </div>
    </section>

    <!-- PROJECT SECTION -->
    <section class="section container" id="projects">
        <div class="section-heading reveal">
            <p class="eyebrow">03 / PORTOFOLIO</p>
            <h2>Project <span>Pilihan.</span></h2>
            <p>Beberapa karya yang akan saya kembangkan dan tampilkan.</p>
        </div>

        <div class="projects-grid">
            <article class="project-card reveal">
                 <div class="project-image">
                    <img
                        src="{{ asset('images/peminjaman-alat.png') }}"
                        alt="Sistem Peminjaman Alat"
                    >
                </div>
                <div class="project-info">
                    <p class="project-category">WEB APPLICATION</p>
                    <h3>Aplikasi Peminjaman Alat</h3>
                    <p>
                        Aplikasi untuk mengelola proses peminjaman
                        dan pengembalian peralatan.
                    </p>
                    <div class="tags">
                        <span>Laravel</span>
                        <span>PHP</span>
                        <span>MySQL</span>
                    </div>
                    <div class="social-links">
                        <a href="https://github.com/reskt1/peminjaman_alat" target="_blank"
                            rel="noopener noreferrer">GitHub ↗</a>
                    </div>
                </div>
            </article>

            <article class="project-card reveal">
                <div class="project-image project-two">
                    <img
                        src="{{ asset('images/skema-pendaftaran.png') }}"
                        alt="Skema Pendaftaran"
                    >
                </div>
                <div class="project-info">
                    <p class="project-category">WEB APPLICATION</p>
                    <h3>Aplikasi Pendaftaran Skema Siswa</h3>
                    <p>
                        Mendaftarkan siswa sesuai dengan Skema yang dipilih sekaligus kelola admin
                    </p>
                    <div class="tags">
                        <span>Laravel</span>
                        <span>PHP</span>
                        <span>MySQL</span>
                    </div>
                    <div class="social-links">
                        <a href="https://github.com/reskt1/skema_sertifikasi" target="_blank"
                            rel="noopener noreferrer">GitHub ↗</a>
                    </div>
                </div>
            </article>
        </div>
    </section>


<!-- EXPERIENCE SECTION -->
<section id="experience" class="experience-section">
    <div class="container">

        <div class="section-heading reveal">
            <p class="eyebrow">04 / Experience</p>
            <h2>Pengalaman <span>Bekerja.</span></h2>
            <p>Beberapa pengalaman saya selama PKL.</p>
        </div>

        <div class="experience-list">

            <div class="experience-card">
                <div class="experience-number">01</div>

                <div class="experience-content">

                    <div class="experience-top">
                        <span class="experience-status">
                            Sedang Berlangsung
                        </span>

                        <span class="experience-date">
                            1 Desember 2026 – 30 April 2027
                        </span>
                    </div>

                    <h3>Praktik Kerja Lapangan (PKL)</h3>

                    <h4>Universitas Siber Asia (UNSIA) </h4>

                    <p class="experience-position">
                        Posisi: Isi posisi atau divisi kamu
                    </p>

                    <p class="experience-description">
                        Menjalani kegiatan Praktik Kerja Lapangan
                        untuk memperoleh pengalaman langsung di
                        lingkungan kerja, menerapkan ilmu yang
                        telah dipelajari di sekolah, serta
                        mengembangkan keterampilan di bidang
                        teknologi dan pengembangan perangkat lunak.
                    </p>

                    <div class="experience-tags">
                        <span>Professional Experience</span>
                        <span>Software Development</span>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


    <!-- CONTACT SECTION -->
    <section class="section container" id="contact">
        <div class="contact-card reveal">
            <p class="eyebrow">05 / KONTAK</p>
            <h2>Mari Bangun Sesuatu <span>Bersama.</span></h2>
            <p>
                Terbuka untuk berbagi ide, berdiskusi,
                dan berkolaborasi dalam project menarik.
            </p>
            <div class="contact-actions">
                <a href="mailto:reskyazzamy698@gmail.com"
                class="btn-primary">
                Hubungi Saya via Email ↗
            </a>
            <a href="https://wa.me/6285796633831"
                class="btn-primary"
                target="_blank"
                rel="noopener noreferrer">
                Hubungi Saya via WhatsApp ↗
            </a>
            </div>
            
        </div>
    </section>

</main>

<footer class="footer">
    <p>© {{ date('Y') }} Resky. Dibuat dengan Laravel.</p>
    <a href="#home">Kembali ke atas ↑</a>
</footer>

@endsection
