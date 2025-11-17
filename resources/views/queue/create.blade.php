@extends('layouts.app')

@section('title', 'Buat Antrian')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-8 text-gray-800">📋 Buat Antrian Baru</h1>

    <form id="queueForm" method="POST" action="{{ route('queues.store') }}" class="bg-white rounded-lg shadow-lg p-8">
        @csrf

        <!-- Step 1: Select Department -->
        <div class="mb-8">
            <label class="block text-lg font-semibold text-gray-800 mb-4">
                Langkah 1: Pilih Departemen
            </label>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($departments as $dept)
                    <label class="cursor-pointer">
                        <input type="radio" name="department_id" value="{{ $dept->id }}"
                            class="hidden department-radio" required>
                        <div class="p-4 border-2 border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition"
                            id="dept-{{ $dept->id }}">
                            <p class="font-bold text-gray-800">{{ $dept->name }}</p>
                            <p class="text-sm text-gray-600">{{ $dept->description }}</p>
                        </div>
                    </label>
                @endforeach
            </div>
            @error('department_id')
                <span class="text-red-500 text-sm mt-2 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Step 2: Select Doctor -->
        <div class="mb-8">
            <label class="block text-lg font-semibold text-gray-800 mb-4">
                Langkah 2: Pilih Dokter
            </label>
            <select name="doctor_id" id="doctorSelect"
                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                required disabled>
                <option value="">-- Pilih departemen terlebih dahulu --</option>
            </select>
            @error('doctor_id')
                <span class="text-red-500 text-sm mt-2 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Step 3: Fill Complaint -->
        <div class="mb-8">
            <label class="block text-lg font-semibold text-gray-800 mb-4">
                Langkah 3: Keluhan / Keperluan
            </label>
            <textarea name="complaint"
                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                placeholder="Jelaskan keluhan atau keperluan pemeriksaan Anda..."
                rows="4" required></textarea>
            <p class="text-sm text-gray-500 mt-2">Minimal 10 karakter</p>
            @error('complaint')
                <span class="text-red-500 text-sm mt-2 block">{{ $message }}</span>
            @enderror
        </div>

        <!-- Step 4: Select Visit Type -->
        <div class="mb-8">
            <label class="block text-lg font-semibold text-gray-800 mb-4">
                Langkah 4: Tipe Kunjungan
            </label>
            <div class="space-y-3">
                <label class="flex items-center cursor-pointer p-3 border-2 border-gray-200 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition">
                    <input type="radio" name="visit_type" value="regular" checked class="mr-3" required>
                    <div>
                        <p class="font-semibold text-gray-800">Reguler</p>
                        <p class="text-sm text-gray-600">Kunjungan biasa</p>
                    </div>
                </label>
                <label class="flex items-center cursor-pointer p-3 border-2 border-gray-200 rounded-lg hover:border-red-500 hover:bg-red-50 transition">
                    <input type="radio" name="visit_type" value="urgent" class="mr-3" required>
                    <div>
                        <p class="font-semibold text-gray-800">Urgent</p>
                        <p class="text-sm text-gray-600">Kasus mendesak</p>
                    </div>
                </label>
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex gap-4">
            <a href="{{ route('dashboard') }}" class="flex-1 bg-gray-400 hover:bg-gray-500 text-white font-bold py-3 px-4 rounded-lg text-center transition">
                Batal
            </a>
            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition">
                Buat Antrian
            </button>
        </div>
    </form>
</div>

<script>
document.querySelectorAll('.department-radio').forEach(radio => {
    radio.addEventListener('change', async function() {
        const departmentId = this.value;
        const doctorSelect = document.getElementById('doctorSelect');

        // Highlight selected department
        document.querySelectorAll('[id^="dept-"]').forEach(el => {
            el.classList.remove('border-blue-500', 'bg-blue-50');
            el.classList.add('border-gray-200');
        });
        document.getElementById(`dept-${departmentId}`).classList.add('border-blue-500', 'bg-blue-50');

        // Fetch doctors
        try {
            const response = await fetch(`/api/doctors/${departmentId}`);
            const doctors = await response.json();

            doctorSelect.innerHTML = '<option value="">-- Pilih Dokter --</option>';
            doctors.forEach(doctor => {
                const option = document.createElement('option');
                option.value = doctor.id;
                option.textContent = `${doctor.name} (${doctor.specialization})`;
                doctorSelect.appendChild(option);
            });

            doctorSelect.disabled = false;
        } catch (error) {
            console.error('Error fetching doctors:', error);
        }
    });
});

// Form validation
document.getElementById('queueForm').addEventListener('submit', function(e) {
    const complaint = document.querySelector('textarea[name="complaint"]').value;
    if (complaint.length < 10) {
        e.preventDefault();
        alert('Keluhan minimal 10 karakter');
    }
});
</script>
@endsection
