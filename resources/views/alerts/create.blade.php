@extends('layouts.admin')

@section('title', 'Create Alert')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow p-8">
    <h1 class="text-2xl font-bold text-red-700 mb-6">🚨 Publish Emergency Alert</h1>

    @if($errors->any())
        <div class="alert-critical mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('alerts.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Alert Title</label>
            <input type="text" name="title" value="{{ old('title') }}"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Region / Area</label>
            <input type="text" name="region" value="{{ old('region') }}"
                   class="w-full border rounded-lg px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Severity</label>
            <select name="severity" class="w-full border rounded-lg px-3 py-2">
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
                <option value="critical">Critical</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
            <textarea name="message" rows="4"
                      class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500" required>{{ old('message') }}</textarea>
        </div>

        <div class="mb-6">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="send_email" value="1" class="rounded">
                <span class="text-sm text-gray-700">Send email notification to all registered users</span>
            </label>
        </div>

        <button type="submit" class="btn-primary bg-red-600 hover:bg-red-700">Publish Alert</button>
    </form>
</div>
@endsection
