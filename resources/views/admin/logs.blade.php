@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold font-display text-slate-800">Log Aktivitas Sistem</h1>
            <p class="text-slate-500 text-sm mt-1">Memantau setiap aksi yang dilakukan oleh Admin/User</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-soft-md border border-slate-100 overflow-hidden mb-6">
        <div class="px-6 py-5 bg-[#4A3F5C] text-white">
            <h6 class="font-extrabold font-display text-base">Jejak Digital Aktivitas</h6>
        </div>
        <div class="p-0">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse" id="dataTable">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Waktu (WIB)</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-slate-500 uppercase tracking-wider w-[120px]">User ID</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider w-[220px]">Aksi / Modul</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Keterangan Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($logs as $log)
                        <tr class="hover:bg-slate-50/50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="inline-block px-2.5 py-1 text-xs font-semibold bg-slate-100 text-slate-700 rounded-lg shadow-sm">
                                    {{ \Carbon\Carbon::parse($log->created_at)->format('d M Y, H:i:s') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                <span class="inline-block px-2.5 py-1 text-xs font-semibold border border-amber-200 text-amber-600 rounded-lg bg-amber-50/30">ID: {{ $log->user_id }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm font-bold text-amber-600">
                                {{ $log->activity }}
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-500 leading-relaxed">
                                {{ $log->description }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-slate-400 text-sm">
                                <div class="flex flex-col items-center justify-center gap-3">
                                    <img src="https://illustrations.popsy.co/amber/no-results.svg" class="w-36 h-36" alt="No data">
                                    <span>Belum ada aktivitas yang tercatat hari ini.</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection