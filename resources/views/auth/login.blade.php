<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <link href="{{ asset('midone/dist/images/logo.svg') }}" rel="shortcut icon">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Login') - SiKas</title>

    <meta name="description" content="Sistem Informasi Keuangan Desa">
    <meta name="author" content="SiKas">

    <!-- Midone CSS -->
    <link rel="stylesheet" href="{{ asset('midone/dist/css/app.css') }}">
</head>

<body class="login">
    <div class="container sm:px-10">
        <div class="block xl:grid grid-cols-2 gap-4">

            <!-- LEFT INFO -->
            <div class="hidden xl:flex flex-col min-h-screen">
                <a href="#" class="-intro-x flex items-center pt-5">
                    <img class="w-6" src="{{ asset('midone/dist/images/logo.svg') }}">
                    <span class="text-white text-lg ml-3 font-semibold">SiKas</span>
                </a>

                <div class="my-auto">
                    <img class="-intro-x w-1/2 -mt-16" src="{{ asset('midone/dist/images/illustration.svg') }}">
                    <div class="-intro-x text-white font-medium text-4xl leading-tight mt-10">
                        Transparansi<br>Keuangan Desa
                    </div>
                    <div class="-intro-x mt-5 text-lg text-white">
                        Pantau pemasukan & pengeluaran desa secara akuntabel
                    </div>
                </div>
            </div>

            <!-- LOGIN FORM -->
            <div class="h-screen xl:h-auto flex py-5 xl:py-0 my-10 xl:my-0">
                <div
                    class="my-auto mx-auto xl:ml-20 bg-white xl:bg-transparent px-5 sm:px-8 py-8 xl:p-0 rounded-md shadow-md xl:shadow-none w-full sm:w-3/4 lg:w-2/4 xl:w-auto">

                    <h2 class="intro-x font-bold text-2xl xl:text-3xl text-center xl:text-left">
                        Masuk ke SiKas
                    </h2>

                    <div class="intro-x mt-2 text-gray-500 xl:hidden text-center">
                        Sistem Informasi Keuangan Desa
                    </div>

                    {{-- ERROR GLOBAL (login gagal) --}}
                    @if(session('error'))
                    <div class="intro-x mt-5 alert alert-danger show">
                        <i data-feather="alert-circle" class="w-5 h-5 mr-2"></i>
                        {{ session('error') }}
                    </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- EMAIL -->
                        <div class="intro-x mt-8">
                            <input type="text" name="email" value="{{ old('email') }}" placeholder="Email atau Username"
                                class="login__input input input--lg w-full border
                               {{ $errors->has('email') ? 'border-danger' : 'border-gray-300' }}" required>

                            @error('email')
                            <div class="text-danger text-xs mt-1">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <!-- PASSWORD -->
                        <div class="intro-x mt-4">
                            <input type="password" name="password" placeholder="Password" class="login__input input input--lg w-full border
                               {{ $errors->has('password') ? 'border-danger' : 'border-gray-300' }}" required>

                            @error('password')
                            <div class="text-danger text-xs mt-1">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <!-- REMEMBER -->
                        <div class="intro-x flex text-gray-700 text-xs sm:text-sm mt-4">
                            <div class="flex items-center mr-auto">
                                <input type="checkbox" name="remember" class="input border mr-2">
                                <label class="cursor-pointer select-none">Ingat saya</label>
                            </div>
                            <a href="#" class="text-theme-1">Lupa password?</a>
                        </div>

                        <!-- SUBMIT -->
                        <div class="intro-x mt-5 xl:mt-8 text-center xl:text-left">
                            <button type="submit"
                                class="button button--lg w-full xl:w-32 text-white bg-theme-1 xl:mr-3">
                                Masuk
                            </button>
                        </div>

                        <div class="intro-x mt-10 xl:mt-24 text-gray-700 text-center xl:text-left text-sm">
                            © {{ date('Y') }} SiKas – Sistem Keuangan Desa
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- Midone JS -->
    <script src="{{ asset('midone/dist/js/app.js') }}"></script>
</body>

</html>
