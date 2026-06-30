@extends('layouts.app')
@section('content')
@if(session('success'))
    <div class="bg-green-500 text-white p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="fixed top-5 right-5 bg-red-500 text-white px-4 py-2 rounded">
        {{ session('error') }}
    </div>
@endif

<div
    class="min-h-screen bg-cover bg-center flex items-center justify-center relative"
    style="background-image: url('{{ asset('images/kitchen.jpg') }}')">

    <!-- Overlay gelap -->
    <div class="absolute inset-0 bg-[#071426]/80"></div>

    <div class="absolute inset-0 bg-[#071426]/80"></div>

    <div
    class="relative z-10 w-[430px]
    bg-[#142544]/90
    backdrop-blur-sm
    rounded-[25px]
    p-10
    border border-[#2b3d63]">

        <div class="text-center mb-8">

            <div class="text-4xl text-[#E9B468] mb-4">
                🍴
            </div>

            <h1 class="text-5xl font-semibold text-[#E9B468]">
                Kuro Omakase
            </h1>

            <p class="text-[#d8c5a4] tracking-[4px] mt-3">
                SISTEM CERDAS DAPUR
            </p>

        </div>

        <form method="POST" action="/login">
            @csrf

            <label class="text-[#e6d7bc]">
                Email
            </label>

            <input
                name="email"
                type="email"
                placeholder="username@gmail.com"
                class="w-full mt-2 mb-6 p-4 rounded-xl bg-[#1B2D4D] border border-[#2F4266]"
            >

            <div class="flex justify-between mb-2">

                <label class="text-[#e6d7bc]">
                    Kata Sandi
                </label>

                <a href="#" class="text-[#E9B468]">
                    Lupa Password?
                </a>

            </div>

            <input
                name="password"
                type="password"
                placeholder="••••••••"
                class="w-full mb-6 p-4 rounded-xl bg-[#1B2D4D] border border-[#2F4266]"
            >

            <div class="mb-8">

                <label class="flex items-center gap-2">

                    <input type="checkbox">

                    <span class="text-[#e6d7bc]">
                        Bantu Saya Tetap Masuk
                    </span>

                </label>

            </div>

            <button
            class="w-full py-4 rounded-xl
            bg-[#E9B468]
            text-black
            font-bold
            text-xl" type="submit">

                MASUK

            </button>

        </form>

        <div class="mt-10 text-center">

            <p class="text-gray-300">
                Belum Punya Akun?
            </p>

            <a href="/register"
               class="text-[#E9B468] font-bold">

                Buat Akun

            </a>

        </div>

    </div>

</div>

@endsection