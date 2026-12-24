@extends('layouts.app')

@section('title', 'Edit Monitor - API Health Monitor')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Edit Monitor</h1>

    <form action="{{ route('monitors.update', $monitor) }}" method="POST"
          class="bg-slate-900 border border-slate-800 rounded-xl p-6 max-w-2xl">
        @csrf
        @method('PUT')
        @include('monitors._form')
    </form>
@endsection
