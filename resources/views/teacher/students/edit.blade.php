@extends('layouts.teacher')

@section('title', 'Edit Siswa')

@section('teacher-content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('teacher.students.index') }}" class="text-indigo-600 hover:underline">← Kembali</a>
        </div>

        <div class="bg-white p-8 rounded-lg shadow">
            <h2 class="text-2xl font-bold mb-6">Edit Data Siswa</h2>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('teacher.students.update', $student->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $student->name) }}" required
                        class="w-full border rounded p-2 focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $student->email) }}" required
                        class="w-full border rounded p-2 focus:ring-2 focus:ring-indigo-500" placeholder="nama@sekolah.id">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password Baru
                        (Opsional)</label>
                    <input type="password" id="password" name="password"
                        class="w-full border rounded p-2 focus:ring-2 focus:ring-indigo-500" minlength="6">
                    <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah password. Minimal 6 karakter
                        jika diisi.</p>
                </div>

                <div>
                    <label for="class_id" class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                    <select id="class_id" name="class_id" required
                        class="w-full border rounded p-2 focus:ring-2 focus:ring-indigo-500">
                        <option value="">Pilih Kelas</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" @selected(old('class_id', $student->class_id) == $class->id)>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit"
                        class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded shadow hover:bg-indigo-700 transition">
                        Perbarui
                    </button>
                    <a href="{{ route('teacher.students.index') }}"
                        class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-50 transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection