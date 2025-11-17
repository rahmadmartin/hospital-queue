@extends('layouts.app')

@section('title', 'Detail Antrian')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-gradient-to-r from-green-100 to-green-50 rounded-lg p-6 mb-8 border-l-4 border-green-600">
        <h1 class="text-2xl font-bold text-green-900 mb-2">✓ Antrian Berhasil Dibuat!</h1>
        <p class="text-green-700">Silakan tunggu di ruang tunggu. Nomor Anda akan dipanggil.</p>
    </div>

    <!-- Main Queue Card -->
    <div class="bg-white rounded-lg shadow-lg p-8 mb-6">
        <div class="text-center mb-8">
            <p class="text-gray-600 text-sm mb-2">NOMOR ANTRIAN ANDA</p>
            <h2 class="text-7xl font-bold text-blue-600 my-6 animate-pulse">{{ $queue->ticket_number }}</h2>
            <p class="text-2xl font-semibold text-gray-800">{{ $queue->department->name }}</p>
        </div>

        <hr class="my-8">

        <!-- Queue Details -->
        <div class="grid grid-cols-2 gap-6 mb-8">
            <div class="text-center p-4 bg-blue-50 rounded-lg">
                <p class="text-gray-600 text-sm mb-1">📋 Status</p>
                <p class="text-2xl font-bold text-blue-600">
                    {{ $queue->status === 'waiting' ? '⏳ Menunggu' : '🔄 Dilayani' }}
                </p>
            </div>

            <div class="text-center p-4 bg-blue-50 rounded-lg">
                <p class="text-gray-600 text-sm mb-1">👨‍⚕️ Dokter</p>
                <p class="text-lg font-bold text-blue-600">{{ $queue->doctor?->name ?? 'Belum dipilih' }}</p>
            </div>

            <div class="text-center p-4 bg-blue-50 rounded-lg">
                <p class="text-gray-600 text-sm mb-1">⏱️ Estimasi Tunggu</p>
                <p class="text-2xl font-bold text-blue-600" id="waitTime">{{ $queue->estimated_wait_time }}</p>
                <p class="text-gray-600">menit</p>
            </div>

            <div class="text-center p-4 bg-blue-50 rounded-lg">
                <p class="text-gray-600 text-sm mb-1">🕐 Waktu Daftar</p>
                <p class="text-lg font-bold text-blue-600">{{ $queue->created_at->format('H:i') }}
            <p class="text-gray-600">{{ $queue->created_at->format('d M Y') }}</p>
        </div>
    </div>

    <!-- Complaint Section -->
    <div class="mb-8 p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded">
        <p class="font-semibold text-gray-800 mb-2">💬 Keluhan/Keperluan:</p>
        <p class="text-gray-700">{{ $queue->complaint }}</p>
    </div>

    <!-- Visit Type Badge -->
    <div class="mb-8">
        <span class="inline-block px-4 py-2 rounded-full font-bold text-sm
            {{ $queue->visit_type === 'urgent' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
            {{ $queue->visit_type === 'urgent' ? '🚨 URGENT' : '✓ REGULER' }}
        </span>
    </div>

    <!-- Important Info -->
    <div class="bg-blue-50 rounded-lg p-6 mb-6 border border-blue-200">
        <h3 class="font-bold text-blue-900 mb-3">ℹ️ Informasi Penting</h3>
        <ul class="text-blue-800 space-y-2 text-sm">
            <li>✓ Harap menunggu di ruang tunggu</li>
            <li>✓ Nomor antrian Anda akan ditampilkan di layar</li>
            <li>✓ Datang ke ruang pemeriksaan sesuai panggilan</li>
            <li>✓ Pastikan membawa identitas diri dan kartu BPJS (jika ada)</li>
        </ul>
    </div>

    <!-- Action Buttons -->
    <div class="flex gap-4 flex-col sm:flex-row">
        <a href="{{ route('dashboard') }}" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white font-bold py-3 px-4 rounded-lg text-center transition">
            ← Kembali ke Dashboard
        </a>
        @if($queue->status === 'waiting')
            <a href="{{ route('queues.edit', $queue) }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg text-center transition">
                ✏️ Edit Antrian
            </a>
        @endif
        <form method="POST" action="{{ route('queues.cancel', $queue) }}" class="flex-1">
            @csrf
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded-lg transition" onclick="return confirm('Batalkan antrian ini?')">
                ❌ Batalkan Antrian
            </button>
        </form>
    </div>
</div>

<!-- Real-time Status Widget -->
<div class="bg-white rounded-lg shadow-lg p-6">
    <h3 class="font-bold text-lg text-gray-800 mb-4">📊 Status Real-time</h3>

    <div class="space-y-3">
        <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
            <span class="text-gray-700">Posisi Antrian:</span>
            <span class="font-bold text-blue-600" id="position">--</span>
        </div>
        <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
            <span class="text-gray-700">Status:</span>
            <span class="font-bold" id="statusBadge">
                <span class="inline-block px-3 py-1 rounded-full text-sm bg-yellow-100 text-yellow-800">Menunggu</span>
            </span>
        </div>
    </div>

    <p class="text-xs text-gray-500 mt-4 text-center">
        ♻️ Diperbarui otomatis setiap 5 detik
    </p>
</div>
</div>
<script>
    // Auto-refresh queue status setiap 5 detik
    function refreshQueueStatus() {
        fetch('{{ route("queues.status", $queue) }}')
            .then(response => response.json())
            .then(data => {
                // Update position
                document.getElementById('position').textContent = data.position + ' dari ' + data.estimated_wait_time;

                // Update wait time
                document.getElementById('waitTime').textContent = data.estimated_wait_time;

                // Update status badge
                const statusBadge = document.getElementById('statusBadge');
                if (data.status === 'waiting') {
                    statusBadge.innerHTML = '<span class="inline-block px-3 py-1 rounded-full text-sm bg-yellow-100 text-yellow-800">⏳ Menunggu</span>';
                } else if (data.status === 'in_service') {
                    statusBadge.innerHTML = '<span class="inline-block px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800">🔄 Sedang Dilayani</span>';
                } else if (data.status === 'completed') {
                    statusBadge.innerHTML = '<span class="inline-block px-3 py-1 rounded-full text-sm bg-green-100 text-green-800">✓ Selesai</span>';
                    window.location.reload();
                }
            })
            .catch(error => console.error('Error:', error));
    }

    // Refresh immediately and then every 5 seconds
    refreshQueueStatus();
    setInterval(refreshQueueStatus, 5000);

    // Add animation to ticket number
    const ticketNumber = document.querySelector('h2');
    if (ticketNumber) {
        ticketNumber.style.animation = 'pulse 2s infinite';
    }
</script>
<style>
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }
</style>
@endsection
