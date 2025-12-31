<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GMMTV Artists</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .artist-card img {
            height: 350px;
            object-fit: cover;
            object-position: top;
            width: 100%;
        }
        .artist-card {
            transition: all 0.3s ease-in-out;
        }
        .artist-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        }
    </style>
  </head>
  <body>

    <section class="bg-light sticky-top shadow-sm">
        <div class="container">
            <header class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-between py-3">
                <div class="col-md-3 mb-2 mb-md-0">
                  <a href="/" class="d-inline-flex link-body-emphasis text-decoration-none fw-bold fs-4">
                    GMMTV OFFICIAL
                  </a>
                </div>

                <ul class="nav col-12 col-md-auto mb-2 justify-content-center mb-md-0 gap-3">
                  <li><a href="/" class="nav-link px-2 link-secondary">Home</a></li>
                  <li><a href="{{ route('artists.index') }}" class="nav-link px-2 link-dark fw-bold">Artist</a></li>
                  <li><a href="{{ route('schedule.index') }}" class="nav-link px-2 link-secondary">Schedule</a></li>
                  <li><a href="{{ route('event.index') }}" class="nav-link px-2 link-secondary">Event</a></li>
                  <li><a href="{{route('shop.index')}}" class="nav-link px-2 link-secondary">Shop</a></li>
                </ul>

                <div class="col-md-3 text-end">
                  <button type="button" class="btn btn-primary btn-sm text-light">Sign-up</button>
                </div>
            </header>
        </div>
    </section>

    <section class="py-5 bg-light-subtle">
        <div class="container">
            <div class="text-center mb-5">
                <h1 class="fw-bold display-5">Our Artists</h1>
                <p class="text-secondary lead">Talented stars under GMMTV management</p>
            </div>

            <div class="row g-4">
                @foreach($artists as $artist)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card border-0 shadow-sm artist-card h-100 overflow-hidden rounded-4">

                        <img
                            src="{{ $artist->image ?? 'https://via.placeholder.com/400x600?text=' . urlencode($artist->name) }}"
                            class="card-img-top"
                            alt="{{ $artist->name }}"
                            loading="lazy"
                        >
                        <div class="card-body text-center p-4">
                            <h5 class="card-title fw-bold mb-0 text-dark">{{ $artist->name }}</h5>

                            @if($artist->nickname)
                                <p class="text-secondary small mb-2 fw-medium">({{ $artist->nickname }})</p>
                            @else
                                <div class="mb-3"></div>
                            @endif

                            <p class="card-text text-muted small mb-3">
                                <i class="bi bi-calendar-event me-1"></i>
                                {{ \Carbon\Carbon::parse($artist->birth_date)->format('d M Y') }}
                            </p>

                            <div class="d-flex justify-content-center gap-2 mb-4">
                                @if($artist->instagram_url)
                                    <a href="{{ $artist->instagram_url }}" target="_blank" class="text-danger fs-5"><i class="bi bi-instagram"></i></a>
                                @endif
                                @if($artist->x_url)
                                    <a href="{{ $artist->x_url }}" target="_blank" class="text-dark fs-5"><i class="bi bi-twitter-x"></i></a>
                                @endif
                                @if($artist->tiktok_url)
                                    <a href="{{ $artist->tiktok_url }}" target="_blank" class="text-black fs-5"><i class="bi bi-tiktok"></i></a>
                                @endif
                            </div>

                            <a href="{{ route('artists.show', $artist->id) }}" class="btn btn-dark w-100 rounded-pill py-2">View Profile</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="footer bg-black text-light py-5 mt-5">
        <div class="container">
            <footer class="row row-cols-1 row-cols-sm-2 row-cols-md-5 pt-3">
                <div class="col mb-3">
                  <a href="/" class="d-flex align-items-center mb-3 link-body-emphasis text-decoration-none text-light fw-bold fs-5">
                    GMMTV
                  </a>
                  <p class="text-secondary small">Copyright GMMTV © 2026</p>
                </div>
            </footer>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
