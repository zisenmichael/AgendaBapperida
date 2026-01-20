@extends('layouts.app')

@section('content')
    <style>
        body {
            height: 100vh;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            overflow: hidden;
        }

        html {
            height: 100vh;
            overflow: hidden;
        }

        .content-container {
            height: 100vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .fade-transition {
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .rotate-indicator {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.95);
            color: #1e3a8a;
            padding: 12px 20px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .progress-ring {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            overflow: hidden;
        }

        .progress-ring-circle {
            stroke: #3b82f6;
            stroke-width: 3;
            fill: transparent;
            stroke-dasharray: 75.4;
            stroke-dashoffset: 0;
            transform: rotate(-90deg);
            transform-origin: 50% 50%;
            transition: stroke-dashoffset 1s linear;
        }

        .modern-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            table-layout: fixed;
        }

        .modern-table thead th {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 1rem;
            font-size: 0.75rem;
            border-bottom: 3px solid #60a5fa;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .modern-table tbody tr {
            background: white;
            transition: all 0.3s ease;
            height: calc((100% - 60px) / 5);
        }

        .modern-table tbody tr:hover {
            background: linear-gradient(90deg, #eff6ff 0%, #dbeafe 100%);
            transform: translateX(5px);
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.1);
        }

        .modern-table tbody td {
            padding: 1rem 0.75rem;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
            overflow: visible;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .modern-table thead th {
                padding: 0.75rem 0.5rem;
                font-size: 0.65rem;
            }

            .modern-table tbody td {
                padding: 0.75rem 0.5rem;
                font-size: 0.85rem;
            }

            .time-badge {
                padding: 0.4rem 0.8rem;
                font-size: 0.75rem;
            }

            .activity-cell {
                font-size: 0.85rem;
            }

            .location-cell {
                font-size: 0.8rem;
            }
        }

        @media (max-width: 768px) {
            .modern-table thead th {
                padding: 0.6rem 0.4rem;
                font-size: 0.6rem;
            }

            .modern-table tbody td {
                padding: 0.6rem 0.4rem;
                font-size: 0.8rem;
            }

            .row-number {
                font-size: 1rem;
                min-width: 40px;
            }

            .time-badge {
                padding: 0.35rem 0.6rem;
                font-size: 0.7rem;
            }

            .activity-cell {
                font-size: 0.8rem;
            }

            .location-cell {
                font-size: 0.75rem;
            }
        }

        @media (max-width: 640px) {
            .content-container {
                padding: 0;
            }

            .modern-table thead th {
                padding: 0.5rem 0.3rem;
                font-size: 0.55rem;
            }

            .modern-table tbody td {
                padding: 0.5rem 0.3rem;
                font-size: 0.75rem;
            }

            .rotate-indicator {
                bottom: 10px;
                right: 10px;
                padding: 8px 14px;
                font-size: 12px;
            }

            .progress-ring {
                width: 20px;
                height: 20px;
            }
        }

        .row-number {
            font-size: 1.25rem;
            font-weight: 800;
            color: #1e40af;
            text-align: center;
            width: 5%;
        }

        .time-badge {
            display: inline-flex;
            align-items: center;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.875rem;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
            white-space: nowrap;
        }

        .activity-cell {
            font-size: 0.95rem;
            color: #1f2937;
            line-height: 1.5;
            font-weight: 500;
        }

        .activity-cell .content {
            display: block;
            overflow: visible;
            word-break: break-word;
        }

        .location-cell {
            font-size: 0.9rem;
            color: #4b5563;
            line-height: 1.5;
        }

        .location-cell .content {
            display: block;
            overflow: visible;
            word-break: break-word;
        }

        .bidang-cell {
            font-size: 0.85rem;
            color: #374151;
            line-height: 1.4;
            text-align: center;
        }

        .bidang-cell .content {
            display: block;
            overflow: visible;
            word-break: break-word;
        }

        .empty-state {
            background: white;
            border-radius: 20px;
            padding: 4rem 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .table-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            padding: 1rem 0rem 1.5rem;
            margin-top: -1rem;
            transform: scaleY(0.88) scaleX(0.98);
            transform-origin: top center;
        }

        .table-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: white;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        .table-scroll {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
        }

        /* Custom scrollbar */
        .table-scroll::-webkit-scrollbar {
            width: 8px;
        }

        .table-scroll::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        .table-scroll::-webkit-scrollbar-thumb {
            background: #3b82f6;
            border-radius: 4px;
        }

        .table-scroll::-webkit-scrollbar-thumb:hover {
            background: #2563eb;
        }
    </style>

    <div class="content-container fade-transition">
        <!-- Header Section -->
        <div class=" rounded-lg">
            <div class="px-3 sm:px-4 lg:px-6 py-3 sm:py-4">
                <div class="flex items-center justify-between flex-wrap gap-3">
                    <div class="flex items-center gap-2 sm:gap-3 lg:gap-4 min-w-0 flex-1">
                        <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">
                            {{-- <div
                                class="w-10 h-10 sm:w-12 sm:h-12 lg:w-14 lg:h-14 bg-gradient-to-br from-blue-600 to-blue-800 rounded-lg flex items-center justify-center shadow-lg">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6 lg:w-8 lg:h-8 text-white" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <h1 class="text-base sm:text-lg lg:text-2xl font-bold text-gray-900 truncate">AGENDA
                                    KEGIATAN BAPPERIDA</h1>
                                <p class="text-xs sm:text-sm text-gray-600 mt-0.5 truncate">
                                    {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM YYYY') }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">
                        <div class="text-right">
                            <div class="text-xl sm:text-2xl lg:text-3xl font-bold text-blue-600" id="clock">00:00</div>
                            <div class="text-xs text-gray-500">WIB</div>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="table-wrapper">
            @if ($agendas->count() > 0)
                <div class="table-container">
                    <div class="table-scroll">
                        <table class="modern-table">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 5%;">NO</th>
                                    <th class="text-center" style="width: 15%;">WAKTU</th>
                                    <th class="text-left" style="width: 35%;">KEGIATAN</th>
                                    <th class="text-left" style="width: 25%;">LOKASI</th>
                                    <th class="text-center" style="width: 20%;">BIDANG</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($agendas->take(5) as $index => $agenda)
                                    <tr>
                                        <td class="row-number">
                                            {{ $index + 1 + ($agendas->currentPage() - 1) * 5 }}
                                        </td>
                                        <td class="text-center">
                                            <div class="time-badge">
                                                {{-- <svg class="w-3 h-3 sm:w-4 sm:h-4 mr-1 sm:mr-2" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg> --}}
                                                <span class="hidden sm:inline">{{ date('H:i', strtotime($agenda->waktu)) }}
                                                    - {{ date('H:i', strtotime($agenda->waktu_selesai)) }}</span>
                                                <span class="sm:hidden">{{ date('H:i', strtotime($agenda->waktu)) }}</span>
                                            </div>
                                        </td>
                                        <td class="activity-cell">
                                            <div class="content font-semibold text-gray-900">{{ $agenda->name }}</div>
                                        </td>
                                        <td class="location-cell">
                                            <div class="content">{{ $agenda->lokasi }}</div>
                                        </td>
                                        <td class="bidang-cell">
                                            <div class="content">{{ $agenda->deskripsi }}</div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <svg class="w-16 h-16 sm:w-20 sm:h-20 lg:w-24 lg:h-24 mx-auto text-gray-300 mb-4" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-700 mb-2">Tidak Ada Agenda</h3>
                    <p class="text-sm sm:text-base text-gray-500">Belum ada agenda yang dijadwalkan untuk hari ini</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Hidden Pagination Info -->
    <div class="hidden" id="pagination-info" data-current-page="{{ $agendas->currentPage() }}"
        data-last-page="{{ $agendas->lastPage() }}" data-next-page-url="{{ $agendas->nextPageUrl() }}"
        data-first-page-url="{{ $agendas->url(1) }}">
    </div>

    <!-- Auto-rotate Indicator -->
    <div class="rotate-indicator">
        <svg class="progress-ring">
            <circle class="progress-ring-circle" cx="12" cy="12" r="12"></circle>
        </svg>
        <span id="countdown">15s</span>
    </div>

    <script>
        // Clock functionality
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            document.getElementById('clock').textContent = `${hours}:${minutes}`;
        }

        updateClock();
        setInterval(updateClock, 1000);

        // Auto-rotate functionality
        let countdownSeconds = 15;
        let countdownInterval;
        const progressCircle = document.querySelector('.progress-ring-circle');
        const totalDash = 75.4;

        function startCountdown() {
            countdownInterval = setInterval(() => {
                countdownSeconds--;
                document.getElementById('countdown').textContent = countdownSeconds + 's';

                // Update progress ring
                const progress = (15 - countdownSeconds) / 15;
                progressCircle.style.strokeDashoffset = totalDash * progress;

                if (countdownSeconds <= 0) {
                    navigateToNextPage();
                }
            }, 1000);
        }

        function navigateToNextPage() {
            const paginationInfo = document.getElementById('pagination-info');
            const currentPage = parseInt(paginationInfo.dataset.currentPage);
            const lastPage = parseInt(paginationInfo.dataset.lastPage);

            let nextUrl;

            if (currentPage < lastPage) {
                nextUrl = paginationInfo.dataset.nextPageUrl;
            } else {
                nextUrl = paginationInfo.dataset.firstPageUrl;
            }

            if (nextUrl) {
                window.location.href = nextUrl;
            }
        }

        startCountdown();

        // Reset countdown on user interaction
        document.addEventListener('click', () => {
            countdownSeconds = 15;
        });
    </script>
@endsection
