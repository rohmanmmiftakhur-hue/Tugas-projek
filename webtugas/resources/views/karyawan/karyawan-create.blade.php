@extends('layouts.app')

@section('title', 'Tambah Data Karyawan')

@section('content')
    <div class="max-w-3xl mx-auto p-4 sm:p-6 lg:p-8">
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-2xl p-6">
            <h1 class="text-2xl font-semibold text-gray-800 dark:text-gray-100 mb-4">Tambah Data Karyawan</h1>

            {{-- Notifikasi sukses --}}
            @if (session('success'))
                <div
                    class="mb-4 p-3 rounded-md bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-200 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('karyawan.store') }}" method="POST" class="space-y-6" novalidate>
                @csrf

                {{-- NIK --}}
                <div>
                    <label for="nik" class="block text-sm font-medium text-gray-700 dark:text-gray-200">NIK</label>
                    <input id="nik" name="nik" type="text" value="{{ old('nik') }}" required
                        class="mt-1 block w-full rounded-lg border-gray-200 dark:border-gray-700 shadow-sm focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-600 focus:border-indigo-400 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500"
                        placeholder="Masukkan NIK">
                    @error('nik')
                        <p class="text-xs mt-1 text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nama --}}
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Nama</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required
                        class="mt-1 block w-full rounded-lg border-gray-200 dark:border-gray-700 shadow-sm focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-600 focus:border-indigo-400 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500"
                        placeholder="Masukkan nama lengkap">
                    @error('nama')
                        <p class="text-xs mt-1 text-red-600">{{ $message }}</p>
                    @enderror
                </div>


                {{-- Jenis Kelamin --}}
                <div>
                    <label for="jk" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Jenis
                        Kelamin</label>
                    <select id="jk" name="jk"
                        class="mt-1 block w-full rounded-lg border-gray-200 dark:border-gray-700 shadow-sm focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-600 focus:border-indigo-400 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                        <option value="" disabled {{ old('jenis_kelamin') ? '' : 'selected' }}>Pilih jenis kelamin
                        </option>
                        <option value="laki-laki" {{ old('jenis_kelamin') == 'laki-laki' ? 'selected' : '' }}>Laki-laki
                        </option>
                        <option value="perempuan" {{ old('jenis_kelamin') == 'perempuan' ? 'selected' : '' }}>Perempuan
                        </option>
                    </select>
                    @error('jk')
                        <p class="text-xs mt-1 text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Asal --}}
                <div>
                    <label for="asal" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Asal</label>
                    <input id="asal" name="asal" type="text" value="{{ old('asal') }}"
                        class="mt-1 block w-full rounded-lg border-gray-200 dark:border-gray-700 shadow-sm focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-600 focus:border-indigo-400 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100"
                        placeholder="Kota / Kabupaten">
                    @error('asal')
                        <p class="text-xs mt-1 text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tgl Lahir --}}
                <div>
                    <label for="tgl_lahir" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Tanggal
                        Lahir</label>
                    <input id="tgl_lahir" name="tgl_lahir" type="date" value="{{ old('tgl_lahir') }}"
                        class="mt-1 block w-full rounded-lg border-gray-200 dark:border-gray-700 shadow-sm focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-600 focus:border-indigo-400 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
                    @error('tgl_lahir')
                        <p class="text-xs mt-1 text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Alamat --}}
                <div>
                    <label for="alamat" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3"
                        class="mt-1 block w-full rounded-lg border-gray-200 dark:border-gray-700 shadow-sm focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-600 focus:border-indigo-400 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100"
                        placeholder="Alamat lengkap">{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <p class="text-xs mt-1 text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tombol aksi --}}
                <div class="flex items-center gap-3 justify-end">
                    <a href="{{ route('karyawan.index') }}"
                        class="inline-flex items-center px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-700 text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-900">Batal</a>
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-300">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
