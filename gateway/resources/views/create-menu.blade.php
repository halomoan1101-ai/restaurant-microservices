@extends('layouts.app')

@section('content')

<div class="p-10">

    <h1 class="text-3xl mb-5">
        Tambah Menu
    </h1>

    <form action="/menu/store" method="POST" enctype="multipart/form-data">

        @csrf

        <input
            type="text"
            name="nama_menu"
            placeholder="Nama Menu"
            class="w-full p-3 mb-3 bg-slate-700">

        <textarea
            name="deskripsi"
            placeholder="Deskripsi"
            class="w-full p-3 mb-3 bg-slate-700"></textarea>

        <input
            type="number"
            name="harga"
            placeholder="Harga"
            class="w-full p-3 mb-3 bg-slate-700">

        <input
            type="text"
            name="kategori"
            placeholder="Kategori"
            class="w-full p-3 mb-3 bg-slate-700">
            
        <input
            type="file"
            name="foto"
            class="w-full p-3 mb-3 bg-slate-700">

        <button
            class="bg-yellow-500 px-6 py-3 rounded text-white">

            Simpan

        </button>

    </form>

</div>

@endsection