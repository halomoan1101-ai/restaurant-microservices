@extends('layouts.app')

@section('content')

<div class="p-10">

    <h1 class="text-3xl mb-5">
        Edit Menu
    </h1>

    <form action="/menu/update/{{ $menu['id'] }}" method="POST">

        @csrf

        <input
            type="text"
            name="nama_menu"
            value="{{ $menu['nama_menu'] }}"
            class="w-full p-3 mb-3 bg-slate-700">

        <textarea
            name="deskripsi"
            class="w-full p-3 mb-3 bg-slate-700">{{ $menu['deskripsi'] }}</textarea>

        <input
            type="number"
            name="harga"
            value="{{ $menu['harga'] }}"
            class="w-full p-3 mb-3 bg-slate-700">

        <input
            type="text"
            name="kategori"
            value="{{ $menu['kategori'] }}"
            class="w-full p-3 mb-3 bg-slate-700">

        <button
            class="bg-yellow-500 px-6 py-3 rounded">

            Update

        </button>

    </form>

</div>

@endsection