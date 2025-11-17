@extends('layouts.app')

@section('title', 'Edit Antrian')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold mb-8 text-gray-800">✏️ Edit Antrian</h1>

    <form method="POST" action="{{ route('queues.update', $queue) }}" class="bg-white rounded-lg shadow-lg p-8">
        @csrf
        @method('PUT')

        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Antrian</label>
            <div class="px-4 py-2 bg-gray-100 rounded-lg text-gray-800 font-bold text-lg">
                {{ $queue->ticket_number }}
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Departemen</label>
            <div class="px-4 py-2 bg-gray-100 rounded-lg text-gray-800">
                {{ $queue->department->name }}
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Dokter</label>
            <select name="doctor_id" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                <option value="">-- Pilih Dokter --</option>
                @foreach($selectedDoctors as $doctor)
                    <option value="{{ $doctor->id }}" {{ $queue->doctor_id == $doctor->id ? 'selected' : '' }}>
                        {{ $doctor->name }}
                    </option>
                @endforeach
            </select>
            @error('doctor_id')
                <span class="text-red-500 text-sm mt-2 block">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Keluhan / Keperluan</label>
            <textarea name="complaint" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" rows="4" required>{{ $queue->complaint }}</textarea>
            @error('complaint')
                <span class="text-red-500 text-sm mt-2 block">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe Kunjungan</label>
            <div class="space-y-2">
                <label class="flex items-center">
                    <input type="radio" name="visit_type" value="regular" {{ $queue->visit_type == 'regular' ? 'checked' : '' }}>
                    <span class="ml-2">Reguler</span>
                </label>
                <label class="flex items-center">
                    <input type="radio" name="visit_type" value="urgent" {{ $queue->visit_type == 'urgent' ? 'checked' : '' }}>
                    <span class="ml-2">Urgent</span>
                </label>
            </div>
        </div>

        <div class="flex gap-4">
            <a href="{{ route('queues.show', $queue) }}" class="flex-1 bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded-lg text-center transition">
                Batal
            </a>
            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
