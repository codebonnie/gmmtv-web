<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $artist->name }} | GMMTV</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        .text-pre-line {
            white-space: pre-line; 
        }
        .profile-img {
            width: 100%;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
    </style>
  </head>
  <body class="bg-light">

    <nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
      <div class="container">
        <a class="navbar-brand fw-bold" href="/">GMMTV OFFICIAL</a>
        <a href="{{ route('artists.index') }}" class="btn btn-outline-dark btn-sm rounded-pill">
            <i class="bi bi-arrow-left me-1"></i> Back to List
        </a>
      </div>
    </nav>

    <div class="container py-5">
        <div class="row g-5">
            
            <div class="col-12 col-md-4">
                <div class="sticky-top" style="top: 100px; z-index: 1;">
                    <div style="width: 85%;" class="mx-auto">
                        <img src="{{ $artist->image ?? 'https://via.placeholder.com/400x600' }}" alt="{{ $artist->name }}" class="profile-img mb-4 d-block w-100">
                        
                        <div class="text-center">
                            <h5 class="fw-bold mb-3">Follow {{ $artist->nickname }}</h5>
                            <div class="d-flex justify-content-center gap-3">
                                @if($artist->instagram_url)
                                    <a href="{{ $artist->instagram_url }}" target="_blank" class="btn btn-danger rounded-circle"><i class="bi bi-instagram"></i></a>
                                @endif
                                @if($artist->x_url)
                                    <a href="{{ $artist->x_url }}" target="_blank" class="btn btn-dark rounded-circle"><i class="bi bi-twitter-x"></i></a>
                                @endif
                                @if($artist->tiktok_url)
                                    <a href="{{ $artist->tiktok_url }}" target="_blank" class="btn btn-dark rounded-circle"><i class="bi bi-tiktok"></i></a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-8">
                <div class="bg-white p-5 rounded-4 shadow-sm">
                    <span class="badge bg-primary mb-2">Artist</span>
                    <h1 class="display-4 fw-bold mb-0">{{ $artist->name }}</h1>
                    <p class="text-secondary fs-4 fw-light mb-4">({{ $artist->nickname }})</p>

                    <hr class="my-4">

                    <div class="mb-5">
                        <h4 class="fw-bold text-uppercase text-primary mb-3"><i class="bi bi-person-lines-fill me-2"></i> Biography</h4>
                        <p class="lead text-secondary">{{ $artist->biography ?? 'No biography available yet.' }}</p>
                    </div>

                    <div class="row mb-5">
                        <div class="col-md-6 mb-3">
                            <h6 class="fw-bold text-uppercase text-muted small">Birth Date</h6>
                            <p class="fs-5"><i class="bi bi-cake2 me-2"></i> {{ \Carbon\Carbon::parse($artist->birth_date)->format('d F Y') }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6 class="fw-bold text-uppercase text-muted small">Education</h6>
                            <p class="fs-5"><i class="bi bi-mortarboard me-2"></i> {{ $artist->education ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="mb-5">
                        <h4 class="fw-bold text-uppercase text-success mb-3"><i class="bi bi-film me-2"></i> Filmography</h4>
                        <div class="p-3 bg-light rounded-3 text-pre-line border-start border-4 border-success">
                            {{ $artist->filmography ?? '-' }}
                        </div>
                    </div>

                    @if($artist->awards)
                    <div class="mb-4">
                        <h4 class="fw-bold text-uppercase text-warning mb-3"><i class="bi bi-trophy-fill me-2"></i> Awards</h4>
                        <div class="p-3 bg-light rounded-3 text-pre-line border-start border-4 border-warning">
                            {{ $artist->awards }}
                        </div>
                    </div>
                    @endif

                    <hr class="my-5">

                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-4">
                            <h4 class="fw-bold text-uppercase text-dark mb-0">
                                <i class="bi bi-calendar-week me-2"></i> Upcoming Schedule
                            </h4>
                            <span class="badge bg-danger rounded-pill ms-2">{{ count($schedules) }} Upcoming</span>
                        </div>

                        @forelse($schedules as $schedule)
                        <div class="card border-0 shadow-sm mb-3 overflow-hidden">
                            <div class="card-body p-0">
                                <div class="row g-0">
                                    <div class="col-3 col-sm-2 bg-light d-flex flex-column align-items-center justify-content-center text-center py-3 border-end">
                                        <span class="d-block text-uppercase fw-bold text-secondary small">{{ $schedule['month'] }}</span>
                                        <h3 class="fw-bold text-dark mb-0">{{ $schedule['day'] }}</h3>
                                    </div>
                                    <div class="col-9 col-sm-10 p-3">
                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                            <h6 class="fw-bold mb-0 text-truncate pe-2">{{ $schedule['event'] }}</h6>
                                            <span class="badge bg-secondary opacity-75 small">{{ $schedule['type'] }}</span>
                                        </div>
                                        <div class="text-muted small mt-2">
                                            <div class="d-inline-block me-3">
                                                <i class="bi bi-clock text-primary me-1"></i> {{ $schedule['time'] }}
                                            </div>
                                            <div class="d-inline-block">
                                                <i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $schedule['location'] }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="alert alert-light text-center border-dashed py-4">
                            <i class="bi bi-calendar-x fs-3 text-secondary d-block mb-2"></i>
                            <p class="text-secondary mb-0">No upcoming schedule for {{ $artist->nickname }} yet.</p>
                        </div>
                        @endforelse 
                        </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-black text-white text-center py-4 mt-5">
        <p class="mb-0 small">Copyright GMMTV © 2026</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>