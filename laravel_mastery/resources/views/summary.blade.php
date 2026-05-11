<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Summary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #ffdeeb;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='105' viewBox='0 0 80 105'%3E%3Cg fill-opacity='0.05' fill='%23ed016d'%3E%3Cpath d='M30.7 75.3s-10.7-3.6-11 5.3s10 7.3 11 7.3s10-3.3 10-7.3s-10-5.3-10-5.3m-15.7-14s-3.7-.3-4 3.7s3.7 4.7 4 4.7s3.7-2.3 4-4.7s-4-3.7-4-3.7m23 0s-3.7-.3-4 3.7s3.7 4.7 4 4.7s3.7-2.3 4-4.7s-4-3.7-4-3.7m-8-14.7c1.3.7 3.3 2.3 2 4s-4 1.7-4.3 0s2-4 2.3-4m18.7 0c1.3.7 3.3 2.3 2 4s-4 1.7-4.3 0s2-4 2.3-4'/%3E%3C/g%3E%3C/svg%3E");
            min-height: 100vh;
        }
        .card { border: none; border-radius: 20px; }
        .card-header {
            background: white !important;
            border-bottom: 1px solid #ffdeeb;
            border-radius: 20px 20px 0 0 !important;
            padding-top: 35px !important;
            position: relative;
        }
        .puppy-badge {
            position: absolute;
            top: -20px; left: 50%; transform: translateX(-50%);
            width: 50px; height: 50px; background: white; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem; color: #17a2b8; box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .data-label { font-weight: bold; color: #ec407a; text-transform: uppercase; font-size: 0.7rem; margin-bottom: 0; }
        .data-value { font-size: 0.95rem; margin-bottom: 12px; color: #333; }
        .btn-outline-pink { border: 2px solid #ec407a; color: #ec407a; font-weight: bold; border-radius: 10px; }
        .btn-outline-pink:hover { background-color: #ec407a; color: white; }
    </style>
</head>
<body class="d-flex align-items-center">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-11 col-md-6 col-lg-4">
            <div class="card shadow-lg">
                <div class="card-header text-center">
                    <div class="puppy-badge"><i class="fa-solid fa-paw"></i></div>
                    <h5 class="fw-bold text-info mb-0">Fetched Summary</h5>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-success small py-2 mb-4 text-center">
                        Registration successful! Displaying your submitted data.
                    </div>

                    @php $data = session('student_data'); @endphp
                    
                    <p class="data-label">Top Dog</p>
                    <div class="data-value">
                        {{ $data['first_name'] }} 
                        {{ $data['middle_initial'] ? strtoupper($data['middle_initial']).'.' : '' }} 
                        {{ $data['last_name'] }}
                    </div>

                    <p class="data-label">Communication</p>
                    <div class="data-value">{{ $data['email'] }}<br>{{ $data['contact_number'] }}</div>

                    <p class="data-label">Pack Location</p>
                    <div class="data-value">{{ $data['program'] }}<br><span class="text-muted small">{{ $data['college'] }}</span></div>

                    <div class="border-top pt-3 text-center">
                        <p class="text-muted" style="font-size: 0.75rem;">
                            Submitted on:<br>
                            <strong>{{ now()->format('F d, Y - h:i A') }}</strong>
                        </p>
                        <div class="d-grid">
                            <a href="{{ route('register.form') }}" class="btn btn-outline-pink btn-sm">Done</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>