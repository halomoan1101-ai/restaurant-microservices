@extends('layouts.app')

@section('content')

<div
    
 class="min-h-screen flex items-center justify-center">

    <div class="bg-[#142544] p-10 rounded-3xl w-[430px]">

        <h1 class="text-3xl text-white-900 mb-6">
            Buat Akun
        </h1>

        <form method="POST" action="/register">

            @csrf

            <input
                name="name"
                placeholder="Nama"
                class="w-full p-3 mb-4 rounded-xl bg-slate-700">

            <input
                name="email"
                placeholder="Email"
                class="w-full p-3 mb-4 rounded-xl bg-slate-700">

            <input
                name="password"
                type="password"
                placeholder="Password"
                class="w-full p-3 mb-6 rounded-xl bg-slate-700">

            <button
                type="submit"
                class="w-full bg-yellow-700 font-semibold py-4 rounded-xl">
                    DAFTAR

            </button>

        </form>

    </div>

</div>

@endsection