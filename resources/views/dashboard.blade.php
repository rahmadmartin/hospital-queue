@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Header with Animation -->
    <div class="bg-gradient-to-r from-blue-600 via-blue-700 to-blue-800 text-white rounded-lg p-6 sm:p-8 shadow-lg transform transition hover:scale-105">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl sm:text-4xl font-bold mb-2 animate-bounce">
                    👋 Selamat datang, {{ auth()->user()->name }}!
                </h1>
                <p class="text-blue-100 text-sm sm:text-base">
                    Kelola antrian dan riwayat kunjungan Anda di sini
                </p>
            </div>
            <div class="text-5xl sm:text-6xl opacity-20">🏥</div>
        </div>
    </div>

    <!-- Active Queue - Dynamic Card -->
    @if($activeQueue)
        <div class="bg-white rounded-lg shadow-lg overflow-hidden border-l-4 border-blue-600 hover:shadow-xl transition transform hover:scale-102">

            <!-- Animated Header -->
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-4 sm:p-6">
                <h2 class="text-xl sm:text-2xl font-bold flex items-center animate-pulse">
                    <span class="text-2xl sm:text-3xl mr-3">🎫</span> ANTRIAN AKTIF
                </h2>
            </div>

            <div class="p-4 sm:p-6">

                <!-- Large Ticket Number -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-6 sm:p-8 mb-6 text-center border-2 border-blue-300">
                    <p class="text-gray-600 text-xs sm:text-sm font-semibold mb-2">NOMOR ANTRIAN</p>
                    <h3 class="text-5xl sm:text-6xl font-bold text-blue-600 mb-2 animate-pulse">
                        {{ $activeQueue->ticket_number }}
                    </h3>
                    <p class="text-lg sm:text-xl font-semibold text-gray-800">
                        {{ $activeQueue->department->name }}
                    </p>
                </div>

                <!-- Queue Info Grid -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-2 sm:gap-3 mb-6">

                    <div class="bg-yellow-50 rounded-lg p-3 sm:p-4 text-center border border-yellow-200 hover:bg-yellow-100 transition">
                        <p class="text-gray-600 text-xs font-semibold mb-1">STATUS</p>
                        <p class="text-sm sm:text-lg font-bold text-yellow-600">
                            {{ $activeQueue->status === 'waiting' ? '⏳ Menunggu' : '🔄 Dilayani' }}
                        </p>
                    </div>

                    <div class="bg-blue-50 rounded-lg p-3 sm:p-4 text-center border border-blue-200 hover:bg-blue-100 transition">
                        <p class="text-gray-600 text-xs font-semibold mb-1">DOKTER</p>
                        <p class="text-xs sm:text-sm font-bold text-blue-600 truncate">
                            {{ $activeQueue->doctor?->name ?? 'N/A' }}
                        </p>
                    </div>

                    <div class="bg-green-50 rounded-lg p-3 sm:p-4 text-center border border-green-200 hover:bg-green-100 transition">
                        <p class="text-gray-600 text-xs font-semibold mb-1">ESTIMASI</p>
                        <p class="text-sm sm:text-lg font-bold text-green-600">
                            {{ $activeQueue->estimated_wait_time }} min
                        </p>
                    </div>

                    <div class="bg-purple-50 rounded-lg p-3 sm:p-4 text-center border border-purple-200 hover:bg-purple-100 transition">
                        <p class="text-gray-600 text-xs font-semibold mb-1">JAM DAFTAR</p>
                        <p class="text-sm sm:text-lg font-bold text-purple-600">
                            {{ $activeQueue->created_at->format('H:i') }}
                        </p>
                    </div>

                </div>

                <!-- Complaint Display -->
                @if($activeQueue->complaint)
                    <div class="mb-6 p-3 sm:p-4 bg-blue-50 border-l-4 border-blue-500 rounded text-sm">
                        <p class="font-semibold text-gray-700 mb-1">💬 Keluhan Anda:</p>
                        <p class="text-gray-700">{{ $activeQueue->complaint }}</p>
                    </div>
                @endif

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
                    <a href="{{ route('queues.show', $activeQueue) }}"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 sm:py-3 px-4 rounded-lg text-center transition transform hover:scale-105 text-sm sm:text-base">
                        👁️ Lihat Detail
                    </a>
                    <a href="{{ route('queues.edit', $activeQueue) }}"
                        class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-2 sm:py-3 px-4 rounded-lg text-center transition transform hover:scale-105 text-sm sm:text-base">
                        ✏️ Edit Antrian
                    </a>
                    <form method="POST" action="{{ route('queues.cancel', $activeQueue) }}" class="flex-1">
                        @csrf
                        <button type="submit"
                            class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 sm:py-3 px-4 rounded-lg transition transform hover:scale-105 text-sm sm:text-base"
                            onclick="return confirm('Batalkan antrian?')">
                            ❌ Batalkan
                        </button>
                    </form>
                </div>

            </div>

        </div>
    @else
        <!-- No Active Queue Card -->
        <div class="bg-gradient-to-r from-yellow-50 to-orange-50 rounded-lg shadow-lg p-6 sm:p-8 border-l-4 border-yellow-600 transform transition hover:scale-102">
            <h2 class="text-xl sm:text-2xl font-bold text-yellow-900 mb-2 sm:mb-3 flex items-center">
                <span class="text-2xl sm:text-3xl mr-3">📭</span> Tidak Ada Antrian Aktif
            </h2>
            <p class="text-yellow-800 mb-4 sm:mb-6 text-sm sm:text-base">
                Buat antrian baru untuk melakukan pemeriksaan atau konsultasi kesehatan
            </p>
            <a href="{{ route('queues.create') }}"
                class="inline-block bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold py-2 sm:py-3 px-6 sm:px-8 rounded-lg transition transform hover:scale-105 text-sm sm:text-base">
                ➕ Buat Antrian Baru
            </a>
        </div>
    @endif

    <!-- Statistics Cards - Animated -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="bg-white rounded-lg shadow-lg p-6 transform transition hover:scale-105 hover:shadow-xl border-t-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-xs sm:text-sm font-semibold">Total Kunjungan</p>
                    <p class="text-3xl sm:text-4xl font-bold text-blue-600 mt-2">{{ $stats['total_visits'] }}</p>
                </div>
                <div class="text-4xl sm:text-5xl opacity-20">📊</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6 transform transition hover:scale-105 hover:shadow-xl border-t-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-xs sm:text-sm font-semibold">Kehadiran</p>
                    <p class="text-3xl sm:text-4xl font-bold text-green-600 mt-2">
                        {{ $stats['total_visits'] - $stats['no_show_count'] }}
                    </p>
                </div>
                <div class="text-4xl sm:text-5xl opacity-20">✓</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6 transform transition hover:scale-105 hover:shadow-xl border-t-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-xs sm:text-sm font-semibold">Tidak Datang</p>
                    <p class="text-3xl sm:text-4xl font-bold text-red-600 mt-2">{{ $stats['no_show_count'] }}</p>
                </div>
                <div class="text-4xl sm:text-5xl opacity-20">✗</div>
            </div>
        </div>

    </div>

    <!-- Queue History -->
    <div class="bg-white rounded-lg shadow-lg p-4 sm:p-6">
        <h2 class="text-xl sm:text-2xl font-bold mb-4 sm:mb-6 text-gray-800 flex items-center">
            <span class="text-xl sm:text-2xl mr-3">📋</span> Riwayat Kunjungan
        </h2>

        @if($queueHistory->count() > 0)
            <div class="space-y-2 sm:space-y-3 max-h-96 overflow-y-auto">
                @foreach($queueHistory as $history)
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center p-3 sm:p-4 bg-gradient-to-r from-gray-50 to-white rounded-lg border-l-4 hover:shadow-md transition transform hover:scale-101 gap-2
                        @if($history->status === 'completed') border-green-500
                        @elseif($history->status === 'no_show') border-red-500
                        @else border-gray-300
                        @endif">
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-800 text-sm sm:text-base">
                                {{ $history->department->name }}
                            </p>
                            <p class="text-xs sm:text-sm text-gray-600">
                                {{ $history->created_at->format('d M Y H:i') }}
                            </p>
                            @if($history->complaint)
                                <p class="text-xs text-gray-500 mt-1 truncate">
                                    Keluhan: {{ Str::limit($history->complaint, 50) }}
                                </p>
                            @endif
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs sm:text-sm font-semibold whitespace-nowrap
                            @if($history->status === 'completed') bg-green-100 text-green-800
                            @elseif($history->status === 'no_show') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            @if($history->status === 'completed')
                                ✓ Selesai
                            @elseif($history->status === 'no_show')
                                ✗ Tidak Datang
                            @else
                                ⊘ Dibatalkan
                            @endif
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-600 text-center py-8 text-sm">
                <span class="text-4xl opacity-30 block mb-2">📭</span>
                Belum ada riwayat kunjungan
            </p>
        @endif
    </div>

    <!-- Notifications -->
    @if($notifications->count() > 0)
        <div class="bg-white rounded-lg shadow-lg p-4 sm:p-6">
            <h2 class="text-xl sm:text-2xl font-bold mb-4 sm:mb-6 text-gray-800 flex items-center">
                <span class="text-xl sm:text-2xl mr-3">🔔</span> Notifikasi Terbaru
            </h2>

            <div class="space-y-2 sm:space-y-3 max-h-64 overflow-y-auto">
                @foreach($notifications as $notif)
                    <div class="p-3 sm:p-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg border-l-4 border-blue-500 hover:shadow-md transition text-sm">
                        <p class="font-semibold text-blue-900">{{ $notif->title }}</p>
                        <p class="text-xs sm:text-sm text-blue-700 mt-1">{{ $notif->message }}</p>
                        <p class="text-xs text-blue-500 mt-2">{{ $notif->created_at->diffForHumans() }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>

<style>
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    .animate-bounce {
        animation: bounce 1s infinite;
    }

    .animate-pulse {
        animation: pulse 2s infinite;
    }

    .transform.hover\:scale-102:hover {
        transform: scale(1.02);
    }

    .transform.hover\:scale-105:hover {
        transform: scale(1.05);
    }

    .transform.hover\:scale-101:hover {
        transform: scale(1.01);
    }
</style>
@endsection
