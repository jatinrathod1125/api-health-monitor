@extends('layouts.app')

@section('title', 'Monitors - API Health Monitor')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Monitors</h1>
        <a href="{{ route('monitors.create') }}"
           class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm whitespace-nowrap">
            + Add<span class="hidden sm:inline"> Monitor</span>
        </a>
    </div>

    {{-- search + filter --}}
    <div class="flex flex-col sm:flex-row gap-3 mb-5">
        <input type="text" id="search" placeholder="Search name or URL..."
               class="flex-1 bg-slate-900 border border-slate-700 rounded-lg px-4 py-2 text-sm focus:outline-none focus:border-emerald-500">
        <select id="status" class="bg-slate-900 border border-slate-700 rounded-lg px-4 py-2 text-sm">
            <option value="">All status</option>
            <option value="up">Up</option>
            <option value="down">Down</option>
            <option value="unknown">Unknown</option>
        </select>
    </div>

    <div id="table-wrap">
        @include('monitors._table')
    </div>
@endsection

@push('scripts')
<script>
    let timer;

    function loadMonitors() {
        $.get('{{ route('monitors.index') }}', {
            search: $('#search').val(),
            status: $('#status').val()
        }, function (html) {
            $('#table-wrap').html(html);
        });
    }

    // live search while typing, 400ms debounce
    $('#search').on('input', function () {
        clearTimeout(timer);
        timer = setTimeout(loadMonitors, 400);
    });
    $('#status').on('change', loadMonitors);

    // pagination also via AJAX
    $(document).on('click', '#table-wrap .pagination a', function (e) {
        e.preventDefault();
        $.get($(this).attr('href'), function (html) {
            $('#table-wrap').html(html);
        });
    });

    // check now
    $(document).on('click', '.check-now', function () {
        let btn = $(this), id = btn.data('id');
        btn.prop('disabled', true).text('...');

        $.post('/monitors/' + id + '/check', function (res) {
            let row = $('#row-' + id);
            row.find('.status-badge')
                .text(res.status.toUpperCase())
                .removeClass('bg-emerald-500/10 text-emerald-400 bg-red-500/10 text-red-400 bg-slate-700 text-slate-300')
                .addClass(res.is_up ? 'bg-emerald-500/10 text-emerald-400' : 'bg-red-500/10 text-red-400');
            row.find('.response-time').text(res.response_time_ms ? res.response_time_ms + ' ms' : '-');
            showToast(res.is_up ? 'Site is UP (' + res.response_time_ms + ' ms)' : 'Site is DOWN: ' + res.error, res.is_up);
        }).always(() => btn.prop('disabled', false).text('Check'));
    });

    // delete AJAX
    $(document).on('click', '.delete-monitor', function () {
        if (!confirm('Delete this monitor? All check history will also be deleted.')) return;
        let id = $(this).data('id');

        $.ajax({
            url: '/monitors/' + id,
            type: 'DELETE',
            success: function (res) {
                $('#row-' + id).fadeOut(300, function () { $(this).remove(); });
                showToast(res.message);
            },
            error: () => showToast('Delete failed.', false)
        });
    });

    // refresh status every 30 sec for live feel
    setInterval(loadMonitors, 30000);
</script>
@endpush
