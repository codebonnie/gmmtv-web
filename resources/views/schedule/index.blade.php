<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Schedule | GMMTV</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .schedule-date-box {
            width: 80px;
            height:80 px;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .artist-avatar {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .hover-lift:hover {
            transform: translateY(-3px);
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15)!important;
            transition: all 0.3s;
        }
    </style>
</head>
<body>
    <body class="bg-light">
        <nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
            <div class="container">
                <a  class="navbar-brand fw-bold" href="/">GMMTV ARTIST SCHEDULE</a>

                <div class="collapse navbar-collapse justify-content-center">
                    <ul class="navbar-nav gap-3">
                        <li class="nav-item"><a href="/" class="nav-link">Home</a></li>
                        <li class="nav-item"><a href="{{ route('artists.index') }}" class="nav-link">Artist</a></li>
                        <li class="nav-item"><a href="{{ route('schedule.index') }}" class="nav-link fw-bold active text-primary">Schedule</a></li>
                        <li class="nav-item"><a href="{{ route('event.index') }}" class="nav-link">Event</a></li>
                        <li class="nav-item"><a href="{{ route('shop.index') }}" class="nav-link">Shop</a></li>
                    </ul>
                    <div class="col-md-3 text-end">
                        <button type="button" class="btn btn-primary btn-sm text-light">Sign Up</button>
                    </div>
                </div>
            </div>
        </nav>

        <div class="bg-dark text-white py-5">
            <div class="container text-center">
                <h1 class="display-4 fw-bold">Event Calendar</h1>
                <p class="lead text-white-50">Keep in touch with your favorite artist activities:3</p>
            </div>
        </div>

        <div class="container py-5" style="max-width: 900px">
            @foreach ($allSchedules as $schedule )
                <div class="card border-0 shadow-sm mb-4 hover-lift overflow-hidden">
                    <div class="card-body p-0">
                        <div class="row g-0 align-items-center">
                            <div class="col-3 col-md-2 bg-light p-3 d-flex justify-content-center">
                                <div class="schedule-date-box bg-white shadow-sm">
                                    <span class="text-uppercase text-danger fw-bold small">{{ $schedule['month'] }}</span>
                                    <span class="display-6 fw-bold text-dark lh-1">{{ $schedule['day_num'] }}</span>
                                </div>
                            </div>

                            <div class="col-9 col-md-8 p-3">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge bg-primary me-2">{{ $schedule['day_name'] }}</span>
                                    <small class="text-muted"><i class="bi bi-clock me-1"></i>{{ $schedule['time'] }}</small>
                                </div>
                                <h4 class="fw-bold mb-1">{{ $schedule['event'] }}</h4>
                                <p class="text-secondary mb-0 small"><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $schedule['location'] }}</p>
                            </div>
                            <div class="col-md-2 d-none d-md-flex justify-content-center align-item-center p-3 border-start">
                                <img src="{{ $schedule['image'] }}" class="artist-avatar" alt="Artist">
                                <div class="small fw-bold text-center mt-2 d-none">{{ $schedule['artist'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </body>
</body>
</html>
