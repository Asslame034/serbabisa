<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>SerbaBisa - Marketplace Side Job</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="/assets/img/logo SerbaBisa.png" rel="icon">
  <link href="/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="/assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="/assets/css/main.css" rel="stylesheet">
</head>

<style>
  /* SerbaBisa quick polish for homepage */
  :root{ --accent-color:#231D8F; }
  .btn-primary{ background-color: var(--accent-color); border-color: var(--accent-color); }
  .btn-primary:hover{ background-color: color-mix(in srgb, var(--accent-color), #000 10%); border-color: color-mix(in srgb, var(--accent-color), #000 10%); }
  .btn-outline-primary{ color: var(--accent-color); border-color: var(--accent-color); }
  .btn-outline-primary:hover{ background-color: var(--accent-color); color: #fff; }
  /* Cards & spacing tweaks */
  .feature-box{ min-height: 140px; }
  .job-card{ border: 1px solid rgba(35,29,143,.08); }
  .job-title{ letter-spacing: .2px; }
  footer .footer-top{ padding-top: 30px; }
</style>
 

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container position-relative d-flex align-items-center justify-content-between">

      <a href="index.html" class="logo d-flex align-items-center me-auto me-xl-0">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="/assets/img/logo.webp" alt=""> -->
        <h1 class="sitename">SerbaBisa</h1><span>.</span>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="active">Beranda</a></li>
          <li><a href="#how-we-work">Tentang</a></li>
          <li><a href="#jobs">Pekerjaan</a></li>
          <li><a href="#contact">Kontak</a></li>
          @auth
            @if(auth()->user()->isMitra())
              <li><a href="/mitra/dashboard">Dashboard Mitra</a></li>
            @endif
            <li><a href="/profil">Profil</a></li>
          @endauth
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      @auth
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
          @csrf
          <button type="submit" class="btn-getstarted">Log Out</button>
        </form>
      @else
        <a class="btn-getstarted" href="/login">Daftar Sekarang</a>
      @endauth

    </div>
  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center mb-5">
          <div class="col-lg-6 mb-4 mb-lg-0">
            <div class="badge-wrapper mb-3">
              <div class="d-inline-flex align-items-center rounded-pill border border-accent-light">
                <div class="icon-circle me-2">
                  <i class="bi bi-briefcase"></i>
                </div>
                <span class="badge-text me-3">Marketplace Side Job</span>
              </div>
            </div>

            <h1 class="hero-title mb-4">Cari kerja sampingan. Tambah penghasilan dengan mudah.</h1>

            <p class="hero-description mb-4">SerbaBisa menghubungkan pekerja harian dan freelancer dengan kebutuhan klien di sekitar Anda: cuci mobil, bersih-bersih rumah, desain grafis, dan banyak lagi.</p>

            <div class="cta-wrapper">
              <a href="#jobs" class="btn btn-primary">Lihat Daftar Pekerjaan</a>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="hero-image">
              <img src="/assets/img/illustration/gambar.png" alt="Business Growth" class="img-fluid" loading="lazy">
            </div>
          </div>
        </div>

        <div class="row feature-boxes">
          <div class="col-lg-4 mb-4 mb-lg-0" data-aos="fade-up" data-aos-delay="200">
            <div class="feature-box">
              <div class="feature-icon me-sm-4 mb-3 mb-sm-0">
                <i class="bi bi-gear"></i>
              </div>
              <div class="feature-content">
                <h3 class="feature-title">Implementasi Cepat</h3>
                <p class="feature-text">Mulai pekerjaan dengan cepat berkat proses yang sederhana dan jelas.</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4 mb-4 mb-lg-0" data-aos="fade-up" data-aos-delay="300">
            <div class="feature-box">
              <div class="feature-icon me-sm-4 mb-3 mb-sm-0">
                <i class="bi bi-window"></i>
              </div>
              <div class="feature-content">
                <h3 class="feature-title">Keamanan Tingkat Lanjut</h3>
                <p class="feature-text">Data Anda dilindungi dengan praktik keamanan yang ketat dan transparan.</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
            <div class="feature-box">
              <div class="feature-icon me-sm-4 mb-3 mb-sm-0">
                <i class="bi bi-headset"></i>
              </div>
              <div class="feature-content">
                <h3 class="feature-title">Dukungan Khusus</h3>
                <p class="feature-text">Tim dukungan siap membantu kapan pun Anda membutuhkan bantuan.</p>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Hero Section -->


    <!-- How We Work Section -->
    <section id="how-we-work" class="how-we-work section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Cara Kami Bekerja</h2>
        <p>Langkah sederhana dari perencanaan hingga dukungan setelah pekerjaan selesai.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="steps-5">
          <div class="process-container">

            <div class="process-item" data-aos="fade-up" data-aos-delay="200">
              <div class="content">
                <span class="step-number">01</span>
                <div class="card-body">
                  <div class="step-icon">
                    <i class="bi bi-pencil-square"></i>
                  </div>
                  <div class="step-content">
                    <h3>Perencanaan Proyek</h3>
                    <p>Kami bantu mendefinisikan kebutuhan pekerjaan, ruang lingkup, dan target hasil yang jelas.</p>
                  </div>
                </div>
              </div>
            </div><!-- End Process Item -->

            <div class="process-item" data-aos="fade-up" data-aos-delay="300">
              <div class="content">
                <span class="step-number">02</span>
                <div class="card-body">
                  <div class="step-icon">
                    <i class="bi bi-gear"></i>
                  </div>
                  <div class="step-content">
                    <h3>Pelaksanaan</h3>
                    <p>Pekerja menjalankan tugas sesuai kesepakatan dengan komunikasi yang terbuka.</p>
                  </div>
                </div>
              </div>
            </div><!-- End Process Item -->

            <div class="process-item" data-aos="fade-up" data-aos-delay="400">
              <div class="content">
                <span class="step-number">03</span>
                <div class="card-body">
                  <div class="step-icon">
                    <i class="bi bi-search"></i>
                  </div>
                  <div class="step-content">
                    <h3>Pengecekan &amp; Kualitas</h3>
                    <p>Hasil ditinjau bersama untuk memastikan sesuai standar dan kebutuhan klien.</p>
                  </div>
                </div>
              </div>
            </div><!-- End Process Item -->

            <div class="process-item" data-aos="fade-up" data-aos-delay="500">
              <div class="content">
                <span class="step-number">04</span>
                <div class="card-body">
                  <div class="step-icon">
                    <i class="bi bi-rocket-takeoff"></i>
                  </div>
                  <div class="step-content">
                    <h3>Selesai &amp; Dukungan</h3>
                    <p>Kami tetap tersedia untuk dukungan lanjutan setelah pekerjaan selesai.</p>
                  </div>
                </div>
              </div>
            </div><!-- End Process Item -->

          </div>
        </div>

      </div>

    </section><!-- /How We Work Section -->

            <!-- Jobs Section -->
    <section id="jobs" class="section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Daftar Pekerjaan</h2>
        <p>Temukan pekerjaan sampingan yang cocok dengan keahlian dan waktu Anda.</p>
      </div><!-- End Section Title -->

            <style>
        /* Single-column, larger cards */
        .job-card{background:#fff;border-radius:20px;box-shadow:0 14px 36px rgba(0,0,0,.08);padding:28px;min-height:280px}
        .job-title{font-weight:700;margin-bottom:.3rem;font-size:1.15rem}
        .job-sub{color:#6c757d;font-size:.95rem;margin-bottom:1rem}
        .job-label{font-weight:700;margin-bottom:.25rem}
        .job-text{margin-bottom:1rem;line-height:1.65}
        .job-meta{color:#6c757d;font-size:.92rem}
        .job-cover{height:240px;object-fit:cover;border-radius:14px}
        .price-amount{font-weight:800;color:#4c33ff;font-size:1.6rem;white-space:nowrap}
        .key-points{list-style:none;padding-left:0;margin-bottom:1rem}
        .key-points li{display:flex;align-items:flex-start;gap:.6rem;margin-bottom:.5rem}
        .key-points i{color:#4c33ff;margin-top:.18rem}
        .deadline-badge{display:inline-block;background:#fff4e5;color:#b35c00;border-radius:12px;padding:4px 10px;font-size:.8rem;margin-top:.25rem}
        .status-pill{display:inline-block;padding:8px 14px;border-radius:999px;font-size:.85rem;font-weight:700;}
        .status-pending{background:#fff3cd;color:#856404;}
        .status-diterima{background:#d4edda;color:#155724;}
        .status-ditolak{background:#f8d7da;color:#721c24;}
        .job-right{display:flex;flex-direction:column;gap:10px;align-items:flex-end}
        @media (min-width: 992px){
          .job-right{text-align:right}
        }
      </style>

      @php
        if (!function_exists('format_rupiah')) {
            function format_rupiah($val) {
                if ($val === null || $val === '') return null;
                $num = preg_replace('/[^0-9]/', '', (string) $val);
                if ($num === '') return null;
                return 'Rp ' . number_format((float)$num, 0, ',', '.');
            }
        }
      @endphp

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          @if($pekerjaan->count() > 0)
            @foreach($pekerjaan as $job)
              <div class="col-12">
                <div class="job-card">
                  <div class="row g-3 align-items-center">
                    <div class="col-md-5">
                      @if($job->image_path)
                        <img src="{{ route('pekerjaan.image.public', $job->id) }}" alt="{{ $job->judul }}" class="img-fluid job-cover" onerror="this.onerror=null;this.src='/assets/img/about/about-8.webp';">
                      @else
                        <img src="/assets/img/about/about-8.webp" alt="{{ $job->judul }}" class="img-fluid job-cover">
                      @endif
                    </div>
                    <div class="col-md-4">
                      <h5 class="job-title">{{ $job->judul }}</h5>
                      @if($job->kategori)
                        <div class="job-sub">{{ ucfirst($job->kategori) }}</div>
                      @endif
                      <div class="job-label">Lokasi</div>
                      <div class="job-text">{{ $job->lokasi }}</div>
                      @if($job->deadline)
                        <div class="deadline-badge">Deadline: {{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }}</div>
                      @endif
                      <div class="job-label">Deskripsi</div>
                      <p class="job-text">{{ $job->deskripsi }}</p>
                    </div>
                    <div class="col-md-3 job-right">
                      @php $formatted = format_rupiah($job->gaji); @endphp
                      @if($formatted)
                        <div class="price-amount mb-2">{{ $formatted }}</div>
                      @else
                        <div class="price-amount mb-2">Gaji Dirahasiakan</div>
                      @endif
                      @auth
                        @if(auth()->user()->isPekerja())
                          @php
                            $statusLamaran = ($lamaranByJobId ?? [])[$job->id] ?? null;
                          @endphp
                          @if($statusLamaran === 'pending')
                            <span class="status-pill status-pending">Menunggu Konfirmasi</span>
                          @elseif($statusLamaran === 'diterima')
                            <span class="status-pill status-diterima">Diterima</span>
                          @elseif($statusLamaran === 'ditolak')
                            <span class="status-pill status-ditolak">Ditolak</span>
                          @else
                            <a href="/pekerjaan" class="btn btn-primary btn-sm rounded-pill">Lamar Pekerjaan</a>
                          @endif
                        @elseif(auth()->user()->isMitra())
                          @if($job->user_id === auth()->id())
                            @php
                              $jumlahLamaran = ($lamaranCountByJobId ?? [])[$job->id] ?? 0;
                            @endphp
                            @if($jumlahLamaran > 0)
                              <span class="status-pill" style="background:#4c33ff;color:#fff;">{{ $jumlahLamaran }} Lamaran</span>
                            @else
                              <span class="status-pill" style="background:#e0e0e0;color:#666;">Belum ada lamaran</span>
                            @endif
                          @else
                            <span style="color:#999;font-size:.85rem;">Pekerjaan Mitra Lain</span>
                          @endif
                        @else
                          <a href="/login" class="btn btn-primary btn-sm rounded-pill">Lamar Pekerjaan</a>
                        @endif
                      @else
                        <a href="/login" class="btn btn-primary btn-sm rounded-pill">Lamar Pekerjaan</a>
                      @endauth
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          @else
            <div class="col-12">
              <div class="text-center" style="padding:60px 20px;">
                <p style="font-size:1.2rem;color:#999;">Belum ada pekerjaan tersedia saat ini.</p>
              </div>
            </div>
          @endif
        </div>

        <div class="text-center mt-4">
          @auth
            @if(auth()->user()->isPekerja())
              <a href="/pekerjaan" class="btn btn-outline-primary rounded-pill px-4">Lihat lebih banyak lagi</a>
            @endif
          @else
            <a href="/login" class="btn btn-outline-primary rounded-pill px-4">Lihat lebih banyak lagi</a>
          @endauth
        </div>

      </div>

    </section><!-- /Jobs Section -->

    <!-- Team Section -->
    <section id="team" class="team section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Tim</h2>
        <p>Tim profesional yang berdedikasi membantu Anda menyelesaikan pekerjaan tepat waktu dan berkualitas.</p>
      </div><!-- End Section Title -->
      <style>
        /* Standarisasi ukuran nama anggota tim */
        .team .team-content h4 {
          font-size: 1rem;
          line-height: 1.2;
          margin: 8px 0 0;
          text-align: center;
          font-weight: 600;
        }
      </style>

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-5">

          <div class="col" data-aos="zoom-in" data-aos-delay="100">
            <div class="team-card">
              <div class="team-image">
                <img src="/assets/img/person/aslam.jpeg" class="img-fluid" alt="">
                <div class="team-overlay">
                  
                  <div class="team-social">
                    <a href=""><i class="bi bi-twitter-x"></i></a>
                    <a href=""><i class="bi bi-facebook"></i></a>
                    <a href=""><i class="bi bi-instagram"></i></a>
                    <a href=""><i class="bi bi-linkedin"></i></a>
                  </div>
                </div>
              </div>
              <div class="team-content">
                <h4>Aslam</h4>
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col" data-aos="zoom-in" data-aos-delay="200">
            <div class="team-card">
              <div class="team-image">
                <img src="/assets/img/person/abdillah.jpeg" class="img-fluid" alt="">
                <div class="team-overlay">
                  
                  <div class="team-social">
                    <a href=""><i class="bi bi-twitter-x"></i></a>
                    <a href=""><i class="bi bi-facebook"></i></a>
                    <a href=""><i class="bi bi-instagram"></i></a>
                    <a href=""><i class="bi bi-linkedin"></i></a>
                  </div>
                </div>
              </div>
              <div class="team-content">
                <h4>Abdillah</h4>
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col" data-aos="zoom-in" data-aos-delay="300">
            <div class="team-card">
              <div class="team-image">
                <img src="/assets/img/person/jo.jpeg" class="img-fluid" alt="">
                <div class="team-overlay">
                  
                  <div class="team-social">
                    <a href=""><i class="bi bi-twitter-x"></i></a>
                    <a href=""><i class="bi bi-facebook"></i></a>
                    <a href=""><i class="bi bi-instagram"></i></a>
                    <a href=""><i class="bi bi-linkedin"></i></a>
                  </div>
                </div>
              </div>
              <div class="team-content">
                <h4>Jonathan</h4>
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col" data-aos="zoom-in" data-aos-delay="400">
            <div class="team-card">
              <div class="team-image">
                <img src="/assets/img/person/segaf.jpeg" class="img-fluid" alt="">
                <div class="team-overlay">
                  
                  <div class="team-social">
                    <a href=""><i class="bi bi-twitter-x"></i></a>
                    <a href=""><i class="bi bi-facebook"></i></a>
                    <a href=""><i class="bi bi-instagram"></i></a>
                    <a href=""><i class="bi bi-linkedin"></i></a>
                  </div>
                </div>
              </div>
              <div class="team-content">
                <h4>Assegaf</h4>
              </div>
            </div>
          </div><!-- End Team Member -->

          <div class="col" data-aos="zoom-in" data-aos-delay="400">
            <div class="team-card">
              <div class="team-image">
                <img src="/assets/img/person/firza.jpeg" class="img-fluid" alt="">
                <div class="team-overlay">
                  
                  <div class="team-social">
                    <a href=""><i class="bi bi-twitter-x"></i></a>
                    <a href=""><i class="bi bi-facebook"></i></a>
                    <a href=""><i class="bi bi-instagram"></i></a>
                    <a href=""><i class="bi bi-linkedin"></i></a>
                  </div>
                </div>
              </div>
              <div class="team-content">
                <h4>Firzha</h4>
              </div>
            </div>
          </div><!-- End Team Member -->
        </div>

      </div>

    </section><!-- /Team Section -->


    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Kontak</h2>
        <p>Hubungi kami untuk pertanyaan, kerja sama, atau bantuan terkait SerbaBisa.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4 mb-5">
          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="info-card">
              <div class="icon-box">
                <i class="bi bi-geo-alt"></i>
              </div>
              <h3>Alamat Kami</h3>
              <p>Jl. Srengseng Sawah Raya No.17, RT.8/RW.3</p>
            </div>
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="info-card">
              <div class="icon-box">
                <i class="bi bi-telephone"></i>
              </div>
              <h3>Kontak</h3>
              <p>Ponsel: +62 812-3456-7890<br>
                Email: serbabisa@gmail.com</p>
            </div>
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <div class="info-card">
              <div class="icon-box">
                <i class="bi bi-clock"></i>
              </div>
              <h3>Jam Operasional</h3>
              <p>Senin - Sabtu: 09.00 - 18.00<br>
                Minggu: Tutup</p>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-12">
            <div class="form-wrapper" data-aos="fade-up" data-aos-delay="400">
              @if(session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
              @endif
              @if($errors->any())
                <div class="alert alert-danger" role="alert">
                  <ul style="margin:0;padding-left:18px;">
                    @foreach($errors->all() as $error)
                      <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                </div>
              @endif
              <form action="{{ route('contact.store') }}" method="post" role="form">
                @csrf
                <div class="row">
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-person"></i></span>
                      <input type="text" name="name" class="form-control" placeholder="Nama Anda*" required="">
                    </div>
                  </div>
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                      <input type="email" class="form-control" name="email" placeholder="Alamat email*" required="">
                    </div>
                  </div>
                </div>
                <div class="row mt-3">
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-phone"></i></span>
                      <input type="text" class="form-control" name="phone" placeholder="Nomor telepon*" required="">
                    </div>
                  </div>
                  <div class="col-md-6 form-group">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-list"></i></span>
                      <select name="subject" class="form-control" required="">
                        <option value="">Pilih layanan*</option>
                        <option value="Service 1">Konsultasi</option>
                        <option value="Service 2">Pengembangan</option>
                        <option value="Service 3">Pemasaran</option>
                        <option value="Service 4">Dukungan</option>
                      </select>
                    </div>
                  </div>
                  <div class="form-group mt-3">
                    <div class="input-group">
                      <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>
                      <textarea class="form-control" name="message" rows="6" placeholder="Tulis pesan*" required=""></textarea>
                    </div>
                  </div>
                  <div class="my-3"></div>
                  <div class="text-center">
                    <button type="submit">Kirim Pesan</button>
                  </div>

                </div>
              </form>
            </div>
          </div>

        </div>

      </div>
    </section><!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer light-background">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="index.html" class="logo d-flex align-items-center">
            <span class="sitename">SerbaBisa</span>
          </a>
          <div class="footer-contact pt-3">
            <p>Jl. Srengseng Sawah Raya No.17, RT.8/RW.3</p>
            <p>Jakarta Selatan, Indonesia</p>
            <p class="mt-3"><strong>Phone:</strong> <span>+62 812-3456-7890</span></p>
            <p><strong>Email:</strong> <span>serbabisa@gmail.com</span></p>
          </div>
          <div class="social-links d-flex mt-4">
            <a href=""><i class="bi bi-twitter-x"></i></a>
            <a href=""><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Tautan Bermanfaat</h4>
          <ul>
            <li><a href="#hero">Beranda</a></li>
            <li><a href="#about">Tentang Kami</a></li>
            <li><a href="#jobs">Pekerjaan</a></li>
            <li><a href="#">Syarat Layanan</a></li>
            <li><a href="#">Kebijakan Privasi</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Layanan Kami</h4>
          <ul>
            <li><a href="#">Desain Web</a></li>
            <li><a href="#">Pengembangan Web</a></li>
            <li><a href="#">Manajemen Produk</a></li>
            <li><a href="#">Pemasaran</a></li>
            <li><a href="#">Desain Grafis</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Lainnya</h4>
          <ul>
            <li><a href="#">Pusat Bantuan</a></li>
            <li><a href="#">Kebijakan Keamanan</a></li>
            <li><a href="#">Panduan Pengguna</a></li>
            <li><a href="#">Karier</a></li>
            <li><a href="#">Kontak Media</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Perusahaan</h4>
          <ul>
            <li><a href="#about">Tentang SerbaBisa</a></li>
            <li><a href="#">Blog</a></li>
            <li><a href="#">Kebijakan Cookie</a></li>
            <li><a href="#">Mitramu</a></li>
            <li><a href="#">Hubungi Kami</a></li>
          </ul>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>Â© <span>Copyright</span> <strong class="px-1 sitename">SerbaBisa</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="/assets/vendor/php-email-form/validate.js"></script>
  <script src="/assets/vendor/aos/aos.js"></script>
  <script src="/assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="/assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="/assets/js/main.js"></script>

</body>

</html>





