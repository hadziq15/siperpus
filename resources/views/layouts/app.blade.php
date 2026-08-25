<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SIPERPUS') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

{{-- x-data di sini adalah "sumber kebenaran" untuk buka/tutup sidebar.
     Sidebar (aside) dan tombol hamburger di topbar sama-sama anak dari <body>,
     jadi keduanya bisa baca/ubah variabel sidebarOpen yang sama. --}}

<body class="bg-slate-50 font-sans text-slate-900 antialiased" x-data="{ sidebarOpen: false }">

    @include('layouts.navigation')

    {{-- lg:pl-64 = beri jarak kiri seukuran lebar sidebar (w-64),
         supaya konten tidak ketiban sidebar saat sidebar statis di desktop --}}
    <div class="lg:pl-64">

        {{-- Topbar: cuma berisi tombol hamburger (mobile) + judul halaman --}}
        <div
            class="sticky top-0 z-20 flex h-16 items-center gap-4 border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">
            <button @click="sidebarOpen = true" type="button"
                class="rounded-md p-2 text-slate-500 hover:bg-slate-100 lg:hidden" aria-label="Buka menu">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                </svg>
            </button>

            @isset($header)
                <h1 class="text-lg font-semibold text-slate-800">
                    {{ $header }}
                </h1>
            @endisset
        </div>

        {{-- Konten halaman --}}
        <main class="px-4 py-6 sm:px-6 lg:px-8">
            {{ $slot }}
        </main>
    </div>
</body>

</html>
