@extends('layouts.app')

@section('content')

<div class="p-10 text-white">

    <h1 class="text-3xl mb-5">
        Detail Resep
    </h1>

    <div class="bg-[#142544] p-6 rounded-xl">

        <h2 class="font-bold text-xl mb-2">
            Bahan
        </h2>

        <p>
            {{ $recipe['bahan'] }}
        </p>

        <br>

        <h2 class="font-bold text-xl mb-2">
            Takaran
        </h2>

        <p>
            {{ $recipe['takaran'] }}
        </p>

        <br>

        <h2 class="font-bold text-xl mb-2">
            Cara Masak
        </h2>

        <p>
            {{ $recipe['cara_masak'] }}
        </p>

    </div>

</div>

@endsection