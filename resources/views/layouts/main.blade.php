<!DOCTYPE html>
<!--
Template Name: Midone - HTML Admin Dashboard Template
Author: Left4code
Website: http://www.left4code.com/
Contact: muhammadrizki@left4code.com
Purchase: https://themeforest.net/user/left4code/portfolio
Renew Support: https://themeforest.net/user/left4code/portfolio
License: You must have a valid license purchased only from themeforest(the above link) in order to legally use the theme for your project.
-->
<html lang="en">
<!-- BEGIN: Head -->

<head>
    <meta charset="utf-8">
    <link href="{{asset('midone/dist/images/logo.svg')}}" rel="shortcut icon">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Midone admin is super flexible, powerful, clean & modern responsive tailwind admin template with unlimited possibilities.">
    <meta name="keywords"
        content="admin template, Midone admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="LEFT4CODE">
    <title>@yield('title', 'SiKas - Sistem Keuangan Desa')</title>

    @include('layouts.css')
</head>
<!-- END: Head -->

<body class="app">
    <!-- BEGIN: Top Bar -->
    <div class="border-b border-theme-24 -mt-10 md:-mt-5 -mx-3 sm:-mx-8 px-3 sm:px-8 pt-3 md:pt-0 mb-10">
        <div class="top-bar-boxed flex items-center">
            <!-- BEGIN: Logo -->
            <a href="" class="-intro-x hidden md:flex">
                <img alt="Midone Tailwind HTML Admin Template" class="w-6"
                    src="{{asset('midone/dist/images/logo.svg')}}">
                <span class="text-white text-lg ml-3"> Si<span class="font-medium">Kas</span> </span>
            </a>
            <!-- END: Logo -->
            <!-- BEGIN: Breadcrumb -->
            <div class="-intro-x breadcrumb breadcrumb--light mr-auto"> <a href="" class="">Application</a> <i
                    data-feather="chevron-right" class="breadcrumb__icon"></i> <a href=""
                    class="breadcrumb--active">Dashboard</a> </div>
            <!-- END: Breadcrumb -->

            <!-- BEGIN: Account Menu -->
            <div class="intro-x dropdown w-8 h-8 relative">
                <div class="dropdown-toggle w-8 h-8 rounded-full overflow-hidden shadow-lg image-fit zoom-in scale-110">
                    <img alt="Midone Tailwind HTML Admin Template" src="{{asset('midone/dist/images/profile-9.jpg')}}">
                </div>
                <div class="dropdown-box mt-10 absolute w-56 top-0 right-0 z-20">
                    <div class="dropdown-box__content box bg-theme-38 text-white">
                        <div class="p-4 border-b border-theme-40">
                            <div class="font-medium">{{Auth::user()->name}}</div>
                            <div class="text-xs text-theme-41">{{Auth::user()->role}}</div>
                        </div>
                        <div class="p-2 border-t border-theme-40">
                            <form id="logout-form" method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <button type="submit"
                                    class="flex items-center w-full p-2 text-left transition duration-300 ease-in-out hover:bg-theme-1 dark:hover:bg-dark-3 rounded-md text-white dark:text-gray-300 hover:text-white">
                                    <i data-feather="log-out" class="w-4 h-4 mr-2"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
            <!-- END: Account Menu -->
        </div>
    </div>
    <!-- END: Top Bar -->

    <!-- BEGIN: Top Menu -->
    @include('layouts.sidebar')
    <!-- END: Top Menu -->

    <!-- BEGIN: Content -->
    <div class="content">
        @yield('content')
    </div>
    </div>

    <!-- END: Content -->
    @include('layouts.js')
    @yield('script')
</body>

</html>
