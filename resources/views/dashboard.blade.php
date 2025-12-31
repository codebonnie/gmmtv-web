<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GMMTV Official</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/styles.css">

    <style>
        /* Background Gradient Body */
        body {
            background: linear-gradient(180deg, #ffffff 0%, #f0f4f8 100%);
            min-height: 100vh;
        }

        /* --- STYLE KHUSUS BANNER (CAROUSEL) --- */
        .hero-section {
            position: relative;
            margin-bottom: 3rem;
        }

        .carousel-item {
            height: 600px; /* Tinggi banner diperbesar agar leluasa */
            background-color: #000; /* Fallback color */
        }

        .carousel-item img {
            height: 100%;
            width: 100%;
            object-fit: cover;
            object-position: center 20%; /* Fokus gambar sedikit ke atas */
            opacity: 0.8; /* Sedikit redup supaya tulisan menonjol */
        }

        /* Gradient Overlay: Hitam di kiri/bawah, transparan di kanan/atas */
        .carousel-overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(90deg, rgba(0,0,0,0.95) 0%, rgba(0,0,0,0.6) 50%, rgba(0,0,0,0.1) 100%);
            display: flex;
            align-items: center; /* Tulisan vertikal di tengah */
        }

        .hero-content {
            padding-left: 5%;
            padding-right: 5%;
            max-width: 800px;
            color: white;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.8);
        }

        /* --- STYLE KARTU JADWAL --- */
        .schedule-card {
            transition: transform 0.3s;
            border-left: 5px solid #198754; /* Hijau GMMTV */
        }
        .schedule-card:hover {
            transform: translateX(10px);
            background-color: #fff;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        }
    </style>
  </head>
  <body>

    <section class="bg-white shadow-sm sticky-top">
        <div class="container">
            <header class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-between py-3">
                <div class="col-md-3 mb-2 mb-md-0">
                  <a href="/" class="d-inline-flex link-body-emphasis text-decoration-none">
                    <img src="/build/assets/img/gmmtv.jpg" alt="gmmtv" class="img-fluid" style="max-width: 120px; height: auto;">
                  </a>
                </div>

                <ul class="nav col-12 col-md-auto mb-2 justify-content-center mb-md-0 gap-3">
                  <li><a href="{{ route('home') }}" class="nav-link px-2 link-dark fw-bold">Home</a></li>
                  <li><a href="{{ route('artists.index') }}" class="nav-link px-2 link-secondary">Artist</a></li>
                  <li><a href="{{ route('schedule.index') }}" class="nav-link px-2 link-secondary">Schedule</a></li>
                  <li><a href="{{ route('event.index') }}" class="nav-link px-2 link-secondary">Event</a></li>
                  <li><a href="{{ route('shop.index') }}" class="nav-link px-2 link-secondary">Shop</a></li>
                  <li><a href="{{ route('achievement.index') }}" class="nav-link px-2 link-secondary">Achievement</a></li>
                </ul>

                <div class="col-md-3 text-end">
                  <button type="button" class="btn border-0 text-primary btn-sm me-2">Login</button>
                  <button type="button" class="btn btn-primary btn-sm text-light">Sign-up</button>
                </div>
            </header>
        </div>
    </section>
    <section class="hero-section p-0">
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">

            <div class="carousel-indicators">
                @foreach($featuredSeries as $key => $series)
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $key }}" class="{{ $key == 0 ? 'active' : '' }}" aria-label="Slide {{ $key + 1 }}"></button>
                @endforeach
            </div>

            <div class="carousel-inner">
                @foreach($featuredSeries as $key => $series)
                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                    <img src="{{ $series['image'] }}" alt="{{ $series['title'] }}">

                    <div class="carousel-overlay">
                        <div class="container">
                            <div class="hero-content">
                                <span class="badge {{ $series['status'] == 'Coming Soon' ? 'bg-warning text-dark' : 'bg-success' }} mb-3 px-3 py-2 rounded-pill fw-bold text-uppercase">
                                    {{ $series['status'] }}
                                </span>

                                <h1 class="display-3 fw-bold mb-3">{{ $series['title'] }}</h1>

                                <p class="lead mb-4 text-white-50" style="max-width: 600px;">{{ $series['description'] }}</p>

                                <div class="mb-4">
                                    <div class="d-flex align-items-start">
                                        <i class="bi bi-people-fill text-warning me-2 mt-1"></i>
                                        <div>
                                            <small class="text-uppercase fw-bold text-secondary d-block">Starring</small>
                                            <span class="fw-medium">{{ $series['cast'] ?? '-' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap gap-4 mb-5 border-top border-secondary pt-3" style="max-width: 600px;">
                                    <div>
                                        <small class="text-uppercase fw-bold text-secondary" style="font-size: 0.75rem;">Watch On</small>
                                        <div class="d-flex align-items-center mt-1">
                                            <i class="bi bi-play-circle-fill text-danger me-2 fs-5"></i>
                                            <span class="fw-bold">{{ $series['platform'] }}</span>
                                        </div>
                                    </div>

                                    <div class="border-start border-secondary ps-4">
                                        <small class="text-uppercase fw-bold text-secondary" style="font-size: 0.75rem;">Schedule</small>
                                        <div class="d-flex align-items-center mt-1">
                                            <i class="bi bi-calendar-event text-info me-2 fs-5"></i>
                                            <span class="fw-bold">{{ $series['schedule'] }}</span>
                                        </div>
                                    </div>
                                </div>

                               <div>
                                @if ($series['status'] == 'Coming Soon')
                                    <button class="btn btn-warning btn-lg rounded-pill px-4 me-3 fw-bold text-dark">
                                        <i class="bi bi-bell-fill me-1"></i> Remind Me
                                    </button>
                                    @else
                                    <button class="btn btn-primary btn-lg rounded-pill px-4 me-3 fw-bold">
                                        <i class="bi bi-play-fill me-1"></i> Watch Now
                                    </button>
                                @endif
                                <button class="btn btn-outline-light btn-lg rounded-pill px-4 fw-bold">More Info</button>
                               </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </section>
    <section class="schedule py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4 border-bottom pb-2">
                <div>
                    <h2 class="fw-bold text-grey-dark-cstm display-6 mb-0">Upcoming <span class="text-success-cstm">Schedule</span></h2>
                </div>
                <a href="{{ route('schedule.index') }}" class="btn btn-link text-decoration-none text-success fw-bold">
                    View All <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="row g-4">
                @foreach($upcomingSchedules as $schedule)
                <div class="col-12 col-md-6 col-lg-4"> <div class="card border-0 shadow-sm p-3 schedule-card h-100">
                        <div class="d-flex align-items-center h-100">
                            <div class="text-center border-end pe-3 me-3" style="min-width: 70px;">
                                <h2 class="fw-bold text-success-cstm mb-0">{{ \Carbon\Carbon::parse($schedule['date'])->format('d') }}</h2>
                                <span class="text-uppercase fw-bold text-secondary small">{{ \Carbon\Carbon::parse($schedule['date'])->format('M') }}</span>
                            </div>

                            <div>
                                <span class="badge bg-light text-dark border mb-1">{{ $schedule['artist'] }}</span>
                                <h5 class="fw-bold mb-1 text-truncate" style="max-width: 200px;" title="{{ $schedule['event'] }}">
                                    {{ $schedule['event'] }}
                                </h5>
                                <div class="text-muted small">
                                    <div class="mb-1"><i class="bi bi-clock me-1 text-primary"></i> {{ $schedule['time'] ?? '-' }}</div>
                                    <div><i class="bi bi-geo-alt me-1 text-danger"></i> {{ $schedule['location'] ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    <div class="py-5"></div>


    
    <section class="footer bg-netral-black-cstm mt-5">
        <div class="container">
            <footer class="row row-cols-1 row-cols-sm-2 row-cols-md-5 pt-5 text-light pb-5">
                <div class="col mb-3">
                  <a href="/" class="d-flex align-items-center mb-3 link-body-emphasis text-decoration-none">
                    <img src="/build/assets/img/gmmtv.jpg" alt="gmmtv" class="img-fluid" style="max-width: 120px; height: auto;">
                  </a>
                  <p class="text-black small">Copyright GMMTV © 2026</p>
                  <div class="d-flex gap-2">
                        <i class="bi bi-instagram bg-dark border border-secondary rounded-circle p-2 text-secondary"></i>
                        <i class="bi bi-facebook bg-dark border border-secondary rounded-circle p-2 text-secondary"></i>
                        <i class="bi bi-twitter-x bg-dark border border-secondary rounded-circle p-2 text-secondary"></i>
                  </div>
                </div>

                <div class="col mb-3"></div>

                <div class="col-12 mb-3">
                  <h5 class="text-black fw-bold mb-3">Section</h5>
                  <ul class="nav flex-column small">
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-secondary">Home</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-secondary">Artist</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-secondary">Schedule</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-secondary">Shop</a></li>
                  </ul>
                </div>

                <div class="col mb-3">
                  <h5 class="text-success-cstm fw-bold mb-3">Company</h5>
                  <ul class="nav flex-column small">
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-secondary">About Us</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-secondary">Careers</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-secondary">Contact</a></li>
                  </ul>
                </div>

                <div class="col mb-3">
                  <h5 class="text-success-cstm fw-bold mb-3">Subscribe</h5>
                  <div class="input-group">
                    <input type="search" class="form-control form-control-sm" placeholder="Your email..." aria-label="Search">
                    <span class="input-group-text bg-success text-white border-success">
                      <i class="bi bi-send"></i>
                    </span>
                  </div>
                </div>
            </footer>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
