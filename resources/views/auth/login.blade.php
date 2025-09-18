@extends('backend.master')
@section('content')

    <body>
        <!-- Content -->
        <div class="container-xxl">
            <div class="authentication-wrapper authentication-basic container-p-y">
                <div class="authentication-inner">
                    <!-- Register -->
                    <div class="card px-sm-6 px-0">
                        <div class="card-body">
                            <!-- Logo -->
                            <div class="app-brand justify-content-center">
                                <a href="index.html" class="app-brand-link gap-2">
                                    <img src="{{ asset('assets/img/elements/cikedokan.png') }}" alt="">
                                    <span class="app-brand-text demo text-heading fw-bold">Desa Cikedokan</span>
                                </a>
                            </div>
                            <!-- /Logo -->
                            <h4 class="mb-1 text-center">Sistem Informasi Desa</h4>
                            <p class="mb-6 text-center">Desa Pintar, Masa Depan Cerah!</p>

                            <!-- Pesan Sukses -->
                            @if (Session::has('success'))
                                <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                                    {{ Session::get('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif
                            <!-- Pesan error -->
                            @if ($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                                    @foreach ($errors->all() as $error)
                                        <p class="mb-0">{{ $error }}</p>
                                    @endforeach
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif


                            <form action="{{ route('proses_login') }}" method="POST" id="formAuthentication"
                                class="mb-6">
                                @csrf
                                <div class="mb-6">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" class="form-control" id="username" name="username"
                                        placeholder="Masukkan Username Anda" autofocus />
                                    @error('username')
                                        <div class="error-message" style="color: red;">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-6 form-password-toggle">
                                    <label class="form-label" for="password">Kata sandi</label>
                                    <div class="input-group input-group-merge">
                                        <input type="password" id="password" class="form-control" name="password"
                                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                            aria-describedby="password" required />
                                        <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                        @error('password')
                                            <div class="error-message" style="color: red;">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mb-8">
                                    <div class="d-flex justify-content-between mt-8">
                                        <div class="form-check mb-0 ms-2">
                                            <input class="form-check-input" type="checkbox" id="remember-me"
                                                name="remember" />
                                            <label class="form-check-label" for="remember-me"> Ingat Saya </label>
                                        </div>
                                        <a href="{{ route('password.request') }}">
                                            <span>Lupa Kata Sandi?</span>
                                        </a>
                                    </div>
                                </div>
                                <div class="mb-6">
                                    <button class="btn btn-primary d-grid w-100" type="submit">Login</button>
                                </div>
                            </form>

                            <p class="text-center">
                                <span>Belum punya akun?</span>
                                <a href="{{ route('signup') }}">
                                    <span>Daftar</span>
                                </a>
                            </p>
                        </div>
                    </div>
                    <!-- /Register -->
                </div>
            </div>
        </div>

        <!-- / Content -->


    </body>
@endsection
