<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>Laravel Project</title>
    <link href="https://unpkg.com/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-floating > .form-control:focus ~ label,
        .form-floating > .form-control:not(:placeholder-shown) ~ label,
        .form-floating > .form-select ~ label { opacity: .65; transform: scale(.85) translateY(-.5rem) translateX(.15rem); }
    </style>
</head>
<body class="bg-light">

<section class="p-3 p-md-4 p-xl-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-9 col-lg-7 col-xl-6 col-xxl-5">
                <div class="card border border-light-subtle rounded-4">
                    <div class="card-body p-3 p-md-4 p-xl-5">

                        <div class="text-center mb-5">
                            <h4>Admin Register Here</h4>
                        </div>

                        <form action="{{ route('admin.processRegister') }}" method="POST">
                            @csrf

                            <!-- ==== BASIC INFO ==== -->
                            <div class="row gy-3">

                                <!-- Username -->
                                <div class="col-12 col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('username') is-invalid @enderror"
                                               name="username" id="username" placeholder="username" value="{{ old('username') }}">
                                        <label for="username">Username <small class="text-muted">(optional)</small></label>
                                        @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <!-- Name -->
                                <div class="col-12 col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                               name="name" id="name" placeholder="Full Name" required value="{{ old('name') }}">
                                        <label for="name">Full Name</label>
                                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                                               name="email" id="email" placeholder="name@example.com" required value="{{ old('email') }}">
                                        <label for="email">Email</label>
                                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="form-floating">
                                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                                               name="password" id="password" placeholder="Password" required>
                                        <label for="password">Password</label>
                                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="form-floating">
                                        <input type="password" class="form-control"
                                               name="password_confirmation" id="password_confirmation" placeholder="Confirm Password" required>
                                        <label for="password_confirmation">Confirm Password</label>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <div class="col-12">
                                    <label class="form-label">Profile Picture <small class="text-muted">(optional)</small></label>
                                    <input type="file" class="form-control @error('profile_picture') is-invalid @enderror"
                                           name="profile_picture" id="profile_picture">
                                    @error('profile_picture') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-12 col-md-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('address') is-invalid @enderror"
                                               name="address" id="address" placeholder="Address" value="{{ old('address') }}">
                                        <label for="address">Address <small class="text-muted">(optional)</small></label>
                                        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="col-12 col-md-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('city') is-invalid @enderror"
                                               name="city" id="city" placeholder="City" value="{{ old('city') }}">
                                        <label for="city">City <small class="text-muted">(optional)</small></label>
                                        @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="col-12 col-md-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('country') is-invalid @enderror"
                                               name="country" id="country" placeholder="Country" value="{{ old('country') }}">
                                        <label for="country">Country <small class="text-muted">(optional)</small></label>
                                        @error('country') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <!-- Phone -->
                                <div class="col-12 col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                               name="phone" id="phone" placeholder="Phone" value="{{ old('phone') }}">
                                        <label for="phone">Phone <small class="text-muted">(optional)</small></label>
                                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <!-- Date of Birth -->
                                <div class="col-12 col-md-6">
                                    <div class="form-floating">
                                        <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror"
                                               name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth') }}">
                                        <label for="date_of_birth">Date of Birth <small class="text-muted">(optional)</small></label>
                                        @error('date_of_birth') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <!-- Gender -->
                                <div class="col-12 col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select @error('gender') is-invalid @enderror"
                                                name="gender" id="gender">
                                            <option value="">-- Select --</option>
                                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                            <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        <label for="gender">Gender <small class="text-muted">(optional)</small></label>
                                        @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <!-- Bio -->
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control @error('bio') is-invalid @enderror"
                                                  name="bio" id="bio" rows="3" style="height: 100px;"
                                                  placeholder="Short bio (max 500 chars)">{{ old('bio') }}</textarea>
                                        <label for="bio">Bio <small class="text-muted">(optional, max 500 chars)</small></label>
                                        @error('bio') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <hr class="my-4">

                                <div class="col-12">
                                    <p class="mb-2"><strong>Preferences</strong> <small class="text-muted">(optional JSON)</small></p>
                                    <textarea class="form-control @error('settings') is-invalid @enderror"
                                              name="settings" id="settings" rows="2"
                                              placeholder='{"theme":"dark","notifications":true}'>{{ old('settings') }}</textarea>
                                    @error('settings') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>

                                <!-- ==== SUBMIT ==== -->
                                <div class="col-12 mt-4">
                                    <div class="d-grid">
                                        <button class="btn btn-primary btn-lg py-3" type="submit">Register Now</button>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <hr class="mt-5 mb-4 border-secondary-subtle">
                        <div class="text-center">
                            <a href="{{ route('admin.login') }}" class="link-secondary text-decoration-none">Already have an account? Login here</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4"
        crossorigin="anonymous"></script>
</body>
</html>