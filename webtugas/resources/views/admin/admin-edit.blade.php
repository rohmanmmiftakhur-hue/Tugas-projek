@extends('layouts.app')

@section('title', 'Edit Data Admin')

@section('content')
    <div class="max-w-3xl mx-auto p-4 sm:p-6 lg:p-8">
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-2xl p-6">
            <h1 class="text-2xl font-semibold text-gray-800 dark:text-gray-100 mb-4">Edit Data Admin</h1>

            {{-- Notifikasi sukses --}}
            @if (session('success'))
                <div
                    class="mb-4 p-3 rounded-md bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-200 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.update', $admin->id) }}" method="POST" class="space-y-6" novalidate>
                @csrf
                @method('PUT')

                {{-- karyawan --}}
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Pemilik
                        Akun</label>
                    <input id="nama" name="nama" type="text" value="{{ $admin->karyawan->nama }}" readonly
                        class="mt-1 block w-full rounded-lg border-gray-200 dark:border-gray-700 shadow-sm focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-600 focus:border-indigo-400 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500">
                </div>



                {{-- email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $admin->email) }}" required
                        class="mt-1 block w-full rounded-lg border-gray-200 dark:border-gray-700 shadow-sm focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-600 focus:border-indigo-400 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500"
                        placeholder="contoh@mail.com">
                    @error('email')
                        <p class="text-xs mt-1 text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- password --}}
                <div>
                    <label for="password"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-200">Password</label>
                    <input id="password" name="password" type="password" value="{{ old('password') }}" required
                        class="mt-1 block w-full rounded-lg border-gray-200 dark:border-gray-700 shadow-sm focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-600 focus:border-indigo-400 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500">
                    @error('password')
                        <p class="text-xs mt-1 text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- password_confirm --}}
                <div>
                    <label for="password_confirmation"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-200">Konfirmasi Password</label>
                    <input id="password_confirmation"" name="password_confirmation"" type="password"
                        value="{{ old('password_confirmation"') }}" required
                        class="mt-1 block w-full rounded-lg border-gray-200 dark:border-gray-700 shadow-sm focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-600 focus:border-indigo-400 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500">
                    @error('password_confirmation"')
                        <p class="text-xs mt-1 text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tombol aksi --}}
                <div class="flex items-center gap-3 justify-end">
                    <a href="{{ route('admin.index') }}"
                        class="inline-flex items-center px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-700 text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-900">Batal</a>
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-300">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
