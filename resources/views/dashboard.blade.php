@extends('layouts.app')

@section('title', 'Dashboard - API Health Monitor')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

    {{-- stats cards --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-3 sm:gap-4 mb-8">
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-4">
            <p class="text-xs text-slate-400">Total Monitors</p>
            <p class="text-3xl font-bold mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-4">
            <p class="text-xs text-slate-400">Up</p>
            <p class="text-3xl font-bold mt-1 text-emerald-400">{{ $stats['up'] }}</p>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-4">
            <p class="text-xs text-slate-400">Down</p>
            <p class="text-3xl font-bold mt-1 text-red-400">{{ $stats['down'] }}</p>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-4">
            <p class="text-xs text-slate-400">Avg Response (24h)</p>
            <p class="text-3xl font-bold mt-1">{{ $stats['avg_response'] }}<span class="text-sm text-slate-400"> ms</span></p>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-4">
            <p class="text-xs text-slate-400">Uptime (24h)</p>
            <p class="text-3xl font-bold mt-1">{{ $stats['uptime_24h'] ?? '-' }}<span class="text-sm text-slate-400">%</span></p>
        </div>
    </div>

    <div class="grid md:grid-cols-3 gap-6">
        {{-- monitor list --}}
        <div class="md:col-span-2 bg-slate-900 border border-slate-800 rounded-xl p-4 sm:p-5 min-w-0">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold">Monitors</h2>
                <a href="{{ route('monitors.index') }}" class="text-sm text-emerald-400 hover:underline">View all</a>
            </div>

            @forelse ($monitors as $monitor)
                <div class="flex flex-wrap items-center gap-x-3 gap-y-2 py-3 border-b border-slate-800 last:border-0" id="row-{{ $monitor->id }}">
                    <div class="flex items-center gap-3 min-w-0 flex-1 basis-[60%]">
                        <span class="status-dot w-2.5 h-2.5 rounded-full shrink-0
                            {{ $monitor->current_status === 'up' ? 'bg-emerald-400' : ($monitor->current_status === 'down' ? 'bg-red-500' : 'bg-slate-500') }}"></span>
                        <div class="min-w-0">
                            <a href="{{ route('monitors.show', $monitor) }}" class="font-medium hover:text-emerald-400 block truncate">{{ $monitor->name }}</a>
                            <p class="text-xs text-slate-400 truncate">{{ $monitor->url }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 sm:gap-4 text-sm shrink-0 ml-auto">
                        <span class="response-time text-slate-300">
                            {{ $monitor->latestCheck?->response_time_ms ? $monitor->latestCheck->response_time_ms.' ms' : '-' }}
                        </span>
                        <span class="uptime text-slate-400">{{ $monitor->uptime(24) ?? '-' }}%</span>
                        <button class="check-now bg-slate-800 hover:bg-slate-700 px-3 py-1 rounded-lg text-xs whitespace-nowrap"
                                data-id="{{ $monitor->id }}">Check now</button>
                    </div>
                </div>
            @empty
                <p class="text-slate-400 text-sm">No monitors yet. <a class="text-emerald-400" href="{{ route('monitors.create') }}">Add your first monitor</a></p>
            @endforelse
        </div>

        {{-- recent incidents --}}
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
            <h2 class="font-semibold mb-4">Recent Incidents</h2>
            @forelse ($recentIncidents as $incident)
                <div class="py-3 border-b border-slate-800 last:border-0 text-sm">
                    <p class="font-medium">{{ $incident->monitor->name }}
                        @if ($incident->isOpen())
                            <span class="text-red-400 text-xs">● still down</span>
                        @else
                            <span class="text-emerald-400 text-xs">● recovered</span>
                        @endif
                    </p>
                    <p class="text-xs text-slate-400 mt-1">{{ $incident->reason }}</p>
                    <p class="text-xs text-slate-500 mt-1">
                        {{ $incident->started_at->format('d M, h:i A') }}
                        @if ($incident->durationInMinutes() !== null)
                            · down for {{ $incident->durationInMinutes() }} min
                        @endif
                    </p>
                </div>
            @empty
                <p class="text-slate-400 text-sm">No incidents. All good 🎉</p>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Check now - update status without page reload
    $(document).on('click', '.check-now', function () {
        let btn = $(this);
        let id = btn.data('id');
        btn.prop('disabled', true).text('Checking...');

        $.post('/monitors/' + id + '/check', function (res) {
            let row = $('#row-' + id);
            row.find('.status-dot')
                .removeClass('bg-emerald-400 bg-red-500 bg-slate-500')
                .addClass(res.is_up ? 'bg-emerald-400' : 'bg-red-500');
            row.find('.response-time').text(res.response_time_ms ? res.response_time_ms + ' ms' : '-');
            row.find('.uptime').text((res.uptime_24h ?? '-') + '%');
            showToast(res.is_up ? 'Site is UP (' + res.response_time_ms + ' ms)' : 'Site is DOWN: ' + res.error, res.is_up);
        }).fail(function () {
            showToast('Check failed, try again.', false);
        }).always(function () {
            btn.prop('disabled', false).text('Check now');
        });
    });
</script>
@endpush
