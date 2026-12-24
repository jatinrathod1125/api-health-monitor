<div class="overflow-x-auto bg-slate-900 border border-slate-800 rounded-xl">
    <table class="w-full text-sm">
        <thead class="text-left text-slate-400 border-b border-slate-800">
            <tr>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Name / URL</th>
                <th class="px-4 py-3">Method</th>
                <th class="px-4 py-3">Response</th>
                <th class="px-4 py-3">Uptime 24h</th>
                <th class="px-4 py-3">Last Checked</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($monitors as $monitor)
                <tr class="border-b border-slate-800 last:border-0" id="row-{{ $monitor->id }}">
                    <td class="px-4 py-3">
                        <span class="status-badge px-2 py-1 rounded-full text-xs font-medium
                            {{ $monitor->current_status === 'up' ? 'bg-emerald-500/10 text-emerald-400' : ($monitor->current_status === 'down' ? 'bg-red-500/10 text-red-400' : 'bg-slate-700 text-slate-300') }}">
                            {{ strtoupper($monitor->current_status) }}
                        </span>
                        @unless ($monitor->is_active)
                            <span class="text-xs text-slate-500">(paused)</span>
                        @endunless
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('monitors.show', $monitor) }}" class="font-medium hover:text-emerald-400">{{ $monitor->name }}</a>
                        <p class="text-xs text-slate-400">{{ $monitor->url }}</p>
                    </td>
                    <td class="px-4 py-3">{{ $monitor->method }}</td>
                    <td class="px-4 py-3 response-time">
                        {{ $monitor->latestCheck?->response_time_ms ? $monitor->latestCheck->response_time_ms.' ms' : '-' }}
                    </td>
                    <td class="px-4 py-3">{{ $monitor->uptime(24) ?? '-' }}%</td>
                    <td class="px-4 py-3 text-slate-400">
                        {{ $monitor->last_checked_at?->diffForHumans() ?? 'never' }}
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <button class="check-now text-emerald-400 hover:underline mr-3" data-id="{{ $monitor->id }}">Check</button>
                        <a href="{{ route('monitors.edit', $monitor) }}" class="text-slate-300 hover:underline mr-3">Edit</a>
                        <button class="delete-monitor text-red-400 hover:underline" data-id="{{ $monitor->id }}">Delete</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-10 text-center text-slate-400">
                        No monitors found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $monitors->links() }}
</div>
