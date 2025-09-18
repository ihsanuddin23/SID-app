@extends('backend.master')
@section('content')

    <body>
        <!-- Content -->

        <div class="container-xxl">
            <div class="authentication-wrapper authentication-basic container-p-y">
                <div class="authentication-inner">
                    <!-- Register Card -->
                    <div class="card px-sm-6 px-0">
                        <div class="card-body">
                            <!-- Logo -->
                            <div class="app-brand justify-content-center mb-6">
                                <a href="index.html" class="app-brand-link gap-2">
                                    <img src="{{ asset('assets/img/elements/cikedokan.png') }}" alt="">
                                    <span class="app-brand-text demo text-heading fw-bold">Desa Cikedokan</span>
                                </a>
                            </div>
                            <!-- /Logo -->
                            <h4 class="mb-1 text-center text-capitalize">Sistem Informasi Desa</h4>
                            <p class="mb-6 text-center">Desa Pintar, Masa Depan Cerah!</p>

                            <!-- Pesan Sukses -->
                            @if (Session::has('success'))
                                <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                                    {{ Session::get('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif

                            <form action="{{ route('proses_register') }}" method="POST" id="formAuthentication"
                                class="mb-6">
                                @csrf
                                <div class="mb-6">
                                    <label for="name" class="form-label">Nama</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        placeholder="Masukkan Nama Anda" autofocus value="{{ old('name') }}" />
                                    @error('name')
                                        <div class="mt-2" style="color: red; font-size: 14px;">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="mb-6">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" class="form-control" id="username" name="username"
                                        placeholder="Masukkan Username Anda" autofocus value="{{ old('username') }}" />
                                    @error('username')
                                        <div class="mt-2" style="color: red; font-size: 14px;">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="mb-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="text" class="form-control" id="email" name="email"
                                        placeholder="Masukkan Email Anda" value="{{ old('email') }}" />
                                    @error('email')
                                        <div class="mt-2" style="color: red; font-size: 14px;">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="mb-6 form-password-toggle">
                                    <label class="form-label" for="password">Kata sandi</label>
                                    <div class="input-group input-group-merge">
                                        <input type="password" id="password" class="form-control" name="password"
                                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                            aria-describedby="password" value="{{ old('password') }}" />
                                        <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                    </div>
                                    @error('password')
                                        <div class="mt-2" style="color: red; font-size: 14px;">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <button class="btn btn-primary d-grid w-100">Daftar</button>
                            </form>

                            <p class="text-center">
                                <span>Sudah punya akun?</span>
                                <a href="{{ route('login') }}">
                                    <span>Masuk</span>
                                </a>
                            </p>
                        </div>
                    </div>
                    <!-- Register Card -->
                </div>
            </div>
        </div>

        <!-- / Content -->


    </body>
@endsection
