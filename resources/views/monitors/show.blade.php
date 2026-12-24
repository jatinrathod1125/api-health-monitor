@extends('layouts.app')

@section('title', $monitor->name.' - API Health Monitor')

@section('content')
    <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
        <div class="min-w-0">
            <h1 class="text-xl sm:text-2xl font-bold flex items-center gap-3">
                <span id="status-dot" class="w-3 h-3 rounded-full
                    {{ $monitor->current_status === 'up' ? 'bg-emerald-400' : ($monitor->current_status === 'down' ? 'bg-red-500' : 'bg-slate-500') }}"></span>
                {{ $monitor->name }}
            </h1>
            <p class="text-sm text-slate-400 mt-1 break-all">{{ $monitor->method }} · {{ $monitor->url }}</p>
        </div>
        <div class="flex gap-3">
            <button id="check-now" class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm">
                Check now
            </button>
            <a href="{{ route('monitors.edit', $monitor) }}" class="bg-slate-800 hover:bg-slate-700 px-4 py-2 rounded-lg text-sm">Edit</a>
        </div>
    </div>

    {{-- small stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-4">
            <p class="text-xs text-slate-400">Uptime (24h)</p>
            <p class="text-2xl font-bold mt-1" id="uptime-24">{{ $monitor->uptime(24) ?? '-' }}%</p>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-4">
            <p class="text-xs text-slate-400">Uptime (7 days)</p>
            <p class="text-2xl font-bold mt-1">{{ $monitor->uptime(24 * 7) ?? '-' }}%</p>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-4">
            <p class="text-xs text-slate-400">Avg Response (24h)</p>
            <p class="text-2xl font-bold mt-1">{{ $monitor->avgResponseTime(24) ?? '-' }}<span class="text-sm text-slate-400"> ms</span></p>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-4">
            <p class="text-xs text-slate-400">Last Checked</p>
            <p class="text-lg font-bold mt-1" id="last-checked">{{ $monitor->last_checked_at?->diffForHumans() ?? 'never' }}</p>
        </div>
    </div>

    {{-- response time chart --}}
    <div class="bg-slate-900 border border-slate-800 rounded-xl p-5 mb-6">
        <h2 class="font-semibold mb-4">Response Time (last 30 checks)</h2>
        <canvas id="responseChart" height="90"></canvas>
    </div>

    {{-- check history --}}
    <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-x-auto">
        <h2 class="font-semibold p-4 sm:p-5 pb-0">Check History</h2>
        <table class="w-full text-sm mt-4">
            <thead class="text-left text-slate-400 border-b border-slate-800">
                <tr>
                    <th class="px-3 sm:px-5 py-3">Time</th>
                    <th class="px-3 sm:px-5 py-3 whitespace-nowrap">Status</th>
                    <th class="px-3 sm:px-5 py-3 whitespace-nowrap">Code</th>
                    <th class="px-3 sm:px-5 py-3 whitespace-nowrap">Response</th>
                    <th class="px-3 sm:px-5 py-3 whitespace-nowrap">Error</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($checks as $check)
                    <tr class="border-b border-slate-800 last:border-0">
                        <td class="px-3 sm:px-5 py-3 text-slate-300 whitespace-nowrap"><span class="sm:hidden">{{ $check->checked_at->format('d M h:i A') }}</span><span class="hidden sm:inline">{{ $check->checked_at->format('d M, h:i A') }}</span></td>
                        <td class="px-3 sm:px-5 py-3 whitespace-nowrap">
                            <span class="{{ $check->is_up ? 'text-emerald-400' : 'text-red-400' }} font-medium">
                                {{ $check->is_up ? 'UP' : 'DOWN' }}
                            </span>
                        </td>
                        <td class="px-3 sm:px-5 py-3 whitespace-nowrap">{{ $check->status_code ?? '-' }}</td>
                        <td class="px-3 sm:px-5 py-3 whitespace-nowrap">{{ $check->response_time_ms ? $check->response_time_ms.' ms' : '-' }}</td>
                        <td class="px-3 sm:px-5 py-3 text-slate-400 break-words min-w-[120px]">{{ $check->error_message ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-slate-400">No checks yet. Click "Check now".</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $checks->links() }}</div>
@endsection

@push('scripts')
<script>
    // Chart.js - response time graph
    new Chart(document.getElementById('responseChart'), {
        type: 'line',
        data: {
            labels: @json($chartChecks->map(fn ($c) => $c->checked_at->format('h:i A'))),
            datasets: [{
                label: 'Response time (ms)',
                data: @json($chartChecks->pluck('response_time_ms')),
                borderColor: '#34d399',
                backgroundColor: 'rgba(52, 211, 153, 0.15)',
                fill: true,
                tension: 0.3,
                pointRadius: 2
            }]
        },
        options: {
            plugins: { legend: { labels: { color: '#cbd5e1' } } },
            scales: {
                x: { ticks: { color: '#94a3b8', maxTicksLimit: 6, maxRotation: 0, autoSkip: true }, grid: { color: '#1e293b' } },
                y: { ticks: { color: '#94a3b8' }, grid: { color: '#1e293b' } }
            }
        }
    });

    $('#check-now').on('click', function () {
        let btn = $(this);
        btn.prop('disabled', true).text('Checking...');

        $.post('{{ route('monitors.check', $monitor) }}', function (res) {
            $('#status-dot')
                .removeClass('bg-emerald-400 bg-red-500 bg-slate-500')
                .addClass(res.is_up ? 'bg-emerald-400' : 'bg-red-500');
            $('#uptime-24').text((res.uptime_24h ?? '-') + '%');
            $('#last-checked').text('just now');
            showToast(res.is_up ? 'Site is UP (' + res.response_time_ms + ' ms)' : 'Site is DOWN: ' + res.error, res.is_up);
            // reload after a bit to refresh history table
            setTimeout(() => location.reload(), 1200);
        }).always(() => btn.prop('disabled', false).text('Check now'));
    });
</script>
@endpush
