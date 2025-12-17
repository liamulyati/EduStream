@extends('layouts.teacher')

@section('title', 'Edit Kelas')

@section('teacher-content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('teacher.classes.index') }}" class="text-indigo-600 hover:underline">← Kembali</a>
        </div>

        <div class="bg-white p-8 rounded-lg shadow">
            <h2 class="text-2xl font-bold mb-6">Edit Kelas</h2>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('teacher.classes.update', $class->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Kelas</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $class->name) }}" required
                        class="w-full border rounded p-2 focus:ring-2 focus:ring-indigo-500" placeholder="Contoh: 10 RPL 1">
                    <p class="text-xs text-gray-500 mt-1">Format: [Tingkat] [Jurusan] [Nomor]</p>
                </div>

                <div>
                    <label for="grade_level" class="block text-sm font-medium text-gray-700 mb-1">Tingkat Kelas</label>
                    <select id="grade_level" name="grade_level" required
                        class="w-full border rounded p-2 focus:ring-2 focus:ring-indigo-500">
                        <option value="">Pilih Tingkat</option>
                        <option value="10" {{ old('grade_level', $class->grade_level) == '10' ? 'selected' : '' }}>Kelas 10
                        </option>
                        <option value="11" {{ old('grade_level', $class->grade_level) == '11' ? 'selected' : '' }}>Kelas 11
                        </option>
                        <option value="12" {{ old('grade_level', $class->grade_level) == '12' ? 'selected' : '' }}>Kelas 12
                        </option>
                    </select>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit"
                        class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded shadow hover:bg-indigo-700 transition">
                        Perbarui
                    </button>
                    <a href="{{ route('teacher.classes.index') }}"
                        class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-50 transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection