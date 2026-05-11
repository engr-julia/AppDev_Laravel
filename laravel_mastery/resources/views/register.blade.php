<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Puppy Registration</title>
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
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 50px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: #ec407a;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            z-index: 10;
        }
        .text-pink { color: #ec407a; }
        .btn-pink { background-color: #ec407a; color: white; border-radius: 10px; border: none; }
        .btn-pink:hover { background-color: #d81b60; color: white; }
        .form-control { border-radius: 8px; border: 1px solid #ffdeeb; }
        .form-control:focus { border-color: #ec407a; box-shadow: 0 0 0 0.2rem rgba(236, 64, 122, 0.1); }
        .error-msg { font-size: 0.75rem; color: #dc3545; margin-top: 2px; display: block; }
    </style>
</head>
<body class="d-flex align-items-center">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-11 col-md-6 col-lg-4">
            <div class="card shadow-lg">
                <div class="card-header text-center">
                    <div class="puppy-badge"><i class="fa-solid fa-dog"></i></div>
                    <h4 class="fw-bold text-pink mb-0">Student Pawsport</h4>
                    <p class="text-muted small">Fetch your registration details</p>
                </div>
                
                <div class="card-body p-4 pt-3">
                    <form action="{{ route('register.submit') }}" method="POST">
                        @csrf
                        
                        <div class="mb-2">
                            <label class="form-label small fw-bold text-muted mb-1">Full Name</label>
                            <div class="input-group input-group-sm">
                                <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" placeholder="First" value="{{ old('first_name') }}">
                                <input type="text" name="middle_initial" class="form-control @error('middle_initial') is-invalid @enderror" placeholder="M.I." value="{{ old('middle_initial') }}" maxlength="1" style="max-width: 50px;">
                                <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" placeholder="Last" value="{{ old('last_name') }}">
                            </div>
                            @error('first_name') <span class="error-msg">{{ $message }}</span> @enderror
                            @error('middle_initial') <span class="error-msg">{{ $message }}</span> @enderror
                            @error('last_name') <span class="error-msg">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-2">
                            <label class="form-label small fw-bold text-muted mb-1">Email</label>
                            <input type="email" name="email" class="form-control form-control-sm @error('email') is-invalid @enderror" placeholder="email@paws.edu" value="{{ old('email') }}">
                            @error('email') <span class="error-msg">{{ $message }}</span> @enderror
                        </div>

                        <div class="row mb-2">
                            <div class="col-6">
                                <label class="form-label small fw-bold text-muted mb-1">Password</label>
                                <input type="password" name="password" class="form-control form-control-sm @error('password') is-invalid @enderror">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold text-muted mb-1">Confirm</label>
                                <input type="password" name="password_confirmation" class="form-control form-control-sm">
                            </div>
                            @error('password') <div class="col-12"><span class="error-msg">{{ $message }}</span></div> @enderror
                        </div>

                        <div class="mb-2">
                            <label class="form-label small fw-bold text-muted mb-1">Contact Number</label>
                            <input type="text" name="contact_number" class="form-control form-control-sm @error('contact_number') is-invalid @enderror" value="{{ old('contact_number') }}" placeholder="09xxxxxxxxx">
                            @error('contact_number') <span class="error-msg">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted mb-1">Academic Info</label>
                            <input type="text" name="college" placeholder="College" class="form-control form-control-sm mb-1 @error('college') is-invalid @enderror" value="{{ old('college') }}">
                            @error('college') <span class="error-msg">{{ $message }}</span> @enderror
                            
                            <input type="text" name="program" placeholder="Program" class="form-control form-control-sm @error('program') is-invalid @enderror" value="{{ old('program') }}">
                            @error('program') <span class="error-msg">{{ $message }}</span> @enderror
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-pink py-2 fw-bold">Register Now</button>
                            <button type="reset" class="btn btn-link btn-sm text-muted text-decoration-none">Reset Form</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>