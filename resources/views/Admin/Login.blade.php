<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Laravel Project</title>
  <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <style>
    body {
        background: linear-gradient(135deg, #007bff, #6610f2, #6f42c1);
        background-size: 400% 400%;
        animation: gradientShift 8s ease infinite;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Poppins', sans-serif;
    }

    @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        width: 480px;
        animation: fadeIn 0.8s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .btn-primary {
        background: linear-gradient(45deg, #007bff, #6610f2);
        border: none;
        border-radius: 10px;
        font-size: 1.05rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: linear-gradient(45deg, #6610f2, #007bff);
        transform: scale(1.04);
    }

    .btn-primary:active {
        transform: scale(0.97);
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.2);
    }

    .form-control:focus {
        border-color: #6f42c1;
        box-shadow: 0 0 12px rgba(111, 66, 193, 0.4);
    }

    a.link-secondary {
        color: #007bff !important;
        font-weight: 500;
    }

    a.link-secondary:hover {
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .card {
        width: 100%;
        margin: 15px;
        }
    }
    </style>

</head>

<body>
  <section class="p-3 p-md-4 p-xl-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-auto">
          <div class="card">
            <div class="card-body p-4 p-md-5">
              <div class="text-center mb-4">
                <h4>Admin Login Here</h4>
              </div>

              <form action="{{ route('admin.authenticate') }}" method="POST">
                @csrf
                <div class="row gy-3 overflow-hidden">
                  <div class="col-12">
                    <div class="form-floating mb-3">
                        <input type="text" value="{{ old('login') }}" class="form-control @error('login') is-invalid @enderror" 
                            name="login" id="login" 
                            placeholder="Email or Username" 
                            value="{{ old('login') }}" 
                            required>
                        <label for="login" class="form-label">Email or Username</label>
                        @error('login')
                            <p class="invalid-feedback">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-floating mb-3">
                        <input type="password" 
                            class="form-control @error('password') is-invalid @enderror" 
                            name="password" id="password" 
                            placeholder="Password" 
                            required>
                        <label for="password" class="form-label">Password</label>
                        @error('password')
                            <p class="invalid-feedback">{{ $message }}</p>
                        @enderror
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="d-grid">
                      <button class="btn btn-primary py-3" type="submit">Log in now</button>
                    </div>
                  </div>
                </div>
              </form>

              <hr class="mt-5 mb-4 border-secondary-subtle">
              <div class="text-center">
                <a href="{{ route('admin.register') }}" class="link-secondary text-decoration-none">Create new account</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</body>
</html>
