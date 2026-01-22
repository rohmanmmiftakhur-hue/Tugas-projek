@extends('layouts.app')

@section('title', 'Edit Karyawan')

@section('content')

    <div class="p-6">

        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold text-gray-800 dark:text-gray-200">Edit Karyawan</h1>
            <a href="{{ route('karyawan.index') }}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg">
                Kembali
            </a>
        </div>

        <div class="bg-white dark:bg-gray-900 shadow rounded-xl border border-gray-200 dark:border-gray-700 p-6">
            <form action="{{ route('karyawan.update', $karyawan) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    {{-- NIK --}}
                    <div>
                        <label for="nik"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">NIK</label>
                        <input type="text" name="nik" id="nik" value="{{ old('nik', $karyawan->nik) }}"
                            required
                            class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                               focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-gray-100">
                        @error('nik')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nama --}}
                    <div>
                        <label for="nama"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama</label>
                        <input type="text" name="nama" id="nama" value="{{ old('nama', $karyawan->nama) }}"
                            required
                            class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                               focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-gray-100">
                        @error('nama')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div>
                        <label for="jk" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jenis
                            Kelamin</label>
                        <select name="jk" id="jk" required
                            class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                               focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-gray-100">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="laki-laki" {{ old('jk', $karyawan->jk) == 'laki-laki' ? 'selected' : '' }}>
                                Laki-laki</option>
                            <option value="perempuan" {{ old('jk', $karyawan->jk) == 'perempuan' ? 'selected' : '' }}>
                                Perempuan</option>
                        </select>
                        @error('jk')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Asal --}}
                    <div>
                        <label for="asal"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Asal</label>
                        <input type="text" name="asal" id="asal" value="{{ old('asal', $karyawan->asal) }}"
                            required
                            class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                               focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-gray-100">
                        @error('asal')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tanggal Lahir --}}
                    <div>
                        <label for="tgl_lahir"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir" id="tgl_lahir"
                            value="{{ old('tgl_lahir', $karyawan->tgl_lahir) }}" required
                            class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                               focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-gray-100">
                        @error('tgl_lahir')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Alamat --}}
                    <div class="md:col-span-2">
                        <label for="alamat"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Alamat</label>
                        <textarea name="alamat" id="alamat" rows="3" required
                            class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                               focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-gray-100">{{ old('alamat', $karyawan->alamat) }}</textarea>
                        @error('alamat')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow">
                        Update
                    </button>
                </div>

            </form>
        </div>

    </div>

@endsection
