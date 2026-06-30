@extends('layouts.app')

@section('content')

{{ session('role') }}

<div class="min-h-screen bg-[#071426] text-white">

    <!-- HEADER -->

 <div class="p-4">

    <div class="flex justify-between items-center">

        <!-- LOGO -->

        <div class="bg-[#142544] px-4 py-2 rounded-xl">

            <h1 class="text-[#E9B468] font-bold text-sm">
                🍣 Kuro Omakase
            </h1>

        </div>

        <!-- LOGOUT -->

        <a href="/logout"
           class="bg-red-500
                  hover:bg-red-600
                  px-4 py-2
                  rounded-xl
                  text-white
                  text-sm
                  font-semibold">

            🚪 Logout

        </a>

    </div>
<br>
        <h2 class="text-3xl font-bold mt-5">
            Menu Utama
        </h2>

        <p class="text-gray-300 text-sm mt-2">
            Koleksi menu terbaik kami.
        </p>

        <!-- SEARCH -->
<form action="/menu" method="GET">

    <input
        type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="Cari hidangan..."
        class="w-full mt-4 bg-[#142544] rounded-xl p-3 text-white">

    @if(request('kategori'))
        <input
            type="hidden"
            name="kategori"
            value="{{ request('kategori') }}">
    @endif

</form>
</div>
    
<div class="flex justify-center gap-2 px-4 mb-4 flex-wrap">

    <a href="/menu?search={{ request('search') }}"
       class="{{ request('kategori') ? 'bg-[#142544] text-white' : 'bg-[#E9B468] text-black' }} px-4 py-2 rounded-full text-xs font-semibold">

        Semua

    </a>

    @foreach($categories as $category)

    <a href="/menu?kategori={{ $category }}&search={{ request('search') }}"
       class="{{ request('kategori') == $category ? 'bg-[#E9B468] text-black' : 'bg-[#142544] text-white' }} px-4 py-2 rounded-full text-xs font-semibold">

        {{ $category }}

    </a>

    @endforeach

</div>
<!-- MENU -->

<div class="flex flex-wrap justify-center gap-4 px-4">

  @foreach($menus as $menu)

<div class="bg-[#142544] rounded-2xl p-4 text-center w-40 h-auto">

    <div class="flex justify-center">

        <img
        src="http://127.0.0.1:8002/storage/{{ $menu['foto'] }}"
        class="w-32 h-24 rounded-xl object-cover mx-auto">

    </div>

    <div class="mt-3">

        <h3 class="font-bold text-sm">
            {{ $menu['nama_menu'] }}
        </h3>

        <p class="text-gray-400 text-xs">
            {{ $menu['deskripsi'] }}
        </p>

        <span class="text-[#E9B468] font-bold text-sm">
            Rp {{ $menu['harga'] }}
        </span>

    </div>

    @if(session('role') == 'admin')

    <div class="mt-3 flex gap-2 justify-center">

        <a href="/menu/edit/{{ $menu['id'] }}"
           class="bg-red-500 text-white px-3 py-1 rounded">

            Edit

        </a>
        <a href="/recipe/create/{{ $menu['id'] }}"
         class="bg-red-500 text-white px-3 py-1 rounded">

         +Resep

        </a>

        <a href="/menu/delete/{{ $menu['id'] }}"
           class="bg-red-500 text-white px-3 py-1 rounded">

            Hapus

        </a>
        
        <a href="/recipe/{{ $menu['id'] }}"
            class="bg-red-500 text-white px-3 py-1 rounded">

            Lihat Resep

        </a>

    </div>

    @endif

</div>

@endforeach

</div>

    <!-- TOMBOL TAMBAH -->

@if(session('role') == 'admin')

<a href="/menu/create"
   class="fixed bottom-24 right-6
          bg-[#E9B468]
          text-black
          px-5 py-3
          rounded-full
          font-bold">

    + Menu

</a>

@endif
