@extends('layouts.app')

@section('content')

<div class="p-10 text-white">

    <h1 class="text-3xl mb-5">
        Tambah Resep
    </h1>

    <form action="/recipe/store" method="POST">

        @csrf

        <input
            type="hidden"
            name="menu_id"
            value="{{ $menuId }}">

        <textarea
            name="bahan"
            placeholder="Bahan"
            class="w-full p-3 mb-3 bg-slate-700"></textarea>

        <textarea
            name="takaran"
            placeholder="Takaran"
            class="w-full p-3 mb-3 bg-slate-700"></textarea>

        <textarea
            name="cara_masak"
            placeholder="Cara Masak"
            class="w-full p-3 mb-3 bg-slate-700"></textarea>

        <button
            class="bg-green-500 px-5 py-3 rounded">

            Simpan Resep

        </button>

    </form>

</div>

@endsection