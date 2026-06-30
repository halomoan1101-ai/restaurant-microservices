@extends('layouts.app')

@section('content')

<div
class="min-h-screen bg-cover bg-center"
style="background-image:url('{{ asset('images/kitchen2.png') }}')">

<div class="min-h-screen bg-[#071426]/65 backdrop-blur-[1px]">

    <!-- HEADER -->

    <div class="flex justify-between items-center px-5 py-4">

        <div>

            <h1 class="text-[#E9B468] text-2xl font-bold">
                Dashboard
            </h1>

            <p class="text-gray-400 text-sm">
                Kuro Omakase
            </p>

        </div>

        <div class="flex items-center gap-4">

            <i class="fa-solid fa-bell text-white text-lg"></i>

            <a href="/logout"
               class="bg-[#E9B468]
               text-black
               px-5 py-3
               rounded-x1
               font-semibold">

                Logout

            </a>

        </div>

    </div>

    <!-- CONTENT -->

    <div class="max-w-lg mx-auto px-5 pb-28">

        <h1 class="text-4xl font-bold text-white leading-tight">

            Selamat Datang Kembali.

        </h1>

        <!-- TOTAL MENU -->

        <div class="bg-[#142544]/95 rounded-2xl p-5 mb-4">

            <div class="flex justify-between">

                <i class="fa-solid fa-utensils text-[#E9B468]"></i>

            </div>

            <p class="text-gray-400 text-sm mt-3">
                TOTAL MENU
            </p>

            <h2 class="text-[#E9B468] text-5xl font-bold">
                5
            </h2>

        </div>

        <!-- RESEP -->

        <div class="bg-[#142544]/95 rounded-2xl p-5 mb-4">

            <div class="flex justify-between">

                <i class="fa-solid fa-book-open text-green-400"></i>

            </div>

            <p class="text-gray-400 text-sm mt-3">
                RESEP POPULER
            </p>

            <h2 class="text-white text-5xl font-bold">
                10
            
            </h2>

        </div>

        <!-- PENDAPATAN -->

        <div class="bg-[#142544]/95 rounded-2xl p-5 mb-5">

            <div class="flex justify-between">

                <i class="fa-solid fa-wallet text-[#E9B468]"></i>

            </div>

            <p class="text-gray-400 text-sm mt-3">
                PENDAPATAN
            </p>

            <h2 class="text-white text-4xl font-bold">
                IDR 350.2K
            </h2>

        </div>

        <!-- MENU TERLARIS -->

        <div class="bg-[#142544]/95 rounded-3xl p-5 mb-5 text-center">

            <span class="text-[#E9B468] text-xs tracking-[3px]">
                MENU TERLARIS
            </span>

            <div class="flex justify-center my-4">

                <img
                src="{{ asset('images/sushi.jpg') }}"
                class="w-24 h-24
                       object-cover
                       rounded-full
                       border-2 border-[#E9B468]/40
                       shadow-lg">

            </div>

            <p class="text-gray-400 text-sm">
                Menu favorit pelanggan hari ini.
            </p>

        </div>

        <!-- OPERASI CEPAT -->

        <div class="bg-[#142544]/95 rounded-2xl p-5 mb-5">

            <h2 class="text-[#E9B468] font-bold mb-4">

                OPERASI CEPAT

            </h2>

            <a href="/inventory"
               class="block bg-[#1B2D4D] p-4 rounded-xl mb-3">

                📦 Persediaan Barang

            </a>

            <a href="#"
               class="block bg-[#1B2D4D] p-4 rounded-xl mb-3">

                👨‍🍳 Daftar Karyawan

            </a>

        </div>

        <!-- AKTIVITAS -->

        <div class="bg-[#142544]/95 rounded-2xl p-5">

            <div class="flex justify-between mb-4">

                <h2 class="text-[#E9B468] font-bold">
                    AKTIVITAS TERBARU
                </h2>

                <span class="text-[#E9B468] text-sm">
                    LIHAT SEMUA
                </span>

            </div>

            <ul class="space-y-3 text-gray-300 text-sm">

                <li>• Resep baru berhasil ditambahkan</li>

                <li>• Stok salmon mulai menipis</li>

                <li>• Chef baru bergabung</li>

            </ul>

        </div>

    </div>

    <!-- TOMBOL TAMBAH -->

    <button
    class="fixed bottom-24 right-5
    w-14 h-14
    rounded-full
    bg-[#E9B468]
    text-black
    text-3xl
    shadow-xl">

        +

    </button>

    <!-- BOTTOM NAVBAR -->

    <div
    class="fixed bottom-0 left-0 w-full
    bg-[#071426]/95
    backdrop-blur-md
    border-t border-[#223559]
    flex justify-around py-3">

        <a href="/dashboard"
           class="text-[#E9B468] text-center text-sm">

            <i class="fa-solid fa-house block mb-1"></i>
            Beranda

        </a>

        <a href="/inventory"
           class="text-gray-300 text-center text-sm">

            <i class="fa-solid fa-box block mb-1"></i>
            Inventory

        </a>

        <a href="/admin"
           class="text-gray-300 text-center text-sm">

            <i class="fa-solid fa-user block mb-1"></i>
            Admin

        </a>

    </div>

</div>

</div>

@endsection