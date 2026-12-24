{{-- shared form for create + edit --}}
<div class="space-y-5">
    <div>
        <label class="block text-sm mb-1">Name</label>
        <input type="text" name="name" value="{{ old('name', $monitor->name ?? '') }}"
               placeholder="eg. My Portfolio Website"
               class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-emerald-500">
        @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm mb-1">URL</label>
        <input type="url" name="url" value="{{ old('url', $monitor->url ?? '') }}"
               placeholder="https://example.com"
               class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-emerald-500">
        @error('url') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-3 gap-4">
        <div>
            <label class="block text-sm mb-1">Method</label>
            <select name="method" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2 text-sm">
                <option value="GET" @selected(old('method', $monitor->method ?? 'GET') === 'GET')>GET</option>
                <option value="POST" @selected(old('method', $monitor->method ?? '') === 'POST')>POST</option>
            </select>
        </div>

        <div>
            <label class="block text-sm mb-1">Expected Status</label>
            <input type="number" name="expected_status"
                   value="{{ old('expected_status', $monitor->expected_status ?? 200) }}"
                   class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-emerald-500">
            @error('expected_status') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm mb-1">Check Every</label>
            <select name="interval_minutes" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-4 py-2 text-sm">
                @foreach ([1, 5, 10, 15, 30, 60] as $minutes)
                    <option value="{{ $minutes }}"
                        @selected(old('interval_minutes', $monitor->interval_minutes ?? 5) == $minutes)>
                        {{ $minutes }} min
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1"
               @checked(old('is_active', $monitor->is_active ?? true))
               class="rounded bg-slate-900 border-slate-700">
        Active (scheduler will check this monitor)
    </label>

    <div class="flex gap-3 pt-2">
        <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white px-5 py-2 rounded-lg text-sm">
            {{ isset($monitor) ? 'Update Monitor' : 'Add Monitor' }}
        </button>
        <a href="{{ route('monitors.index') }}" class="bg-slate-800 hover:bg-slate-700 px-5 py-2 rounded-lg text-sm">Cancel</a>
    </div>
</div>
