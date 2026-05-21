@extends('layouts.admin')

@section('title', 'Edit Disaster – ' . $disaster->name)

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow p-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Disaster: {{ $disaster->name }}</h1>

    @if($errors->any())
        <div class="alert-critical mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('disasters.update', $disaster) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name', $disaster->name) }}"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
            <select name="category" class="w-full border rounded-lg px-3 py-2">
                @foreach(['natural','industrial','biological','technological'] as $cat)
                    <option value="{{ $cat }}" {{ old('category', $disaster->category) === $cat ? 'selected' : '' }}>
                        {{ ucfirst($cat) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Severity</label>
            <select name="severity" class="w-full border rounded-lg px-3 py-2">
                @foreach(['low','medium','high','critical'] as $sev)
                    <option value="{{ $sev }}" {{ old('severity', $disaster->severity) === $sev ? 'selected' : '' }}>
                        {{ ucfirst($sev) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="4"
                      class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">{{ old('description', $disaster->description) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Preparedness Tips</label>
            <textarea name="preparedness_tips" rows="5"
                      class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">{{ old('preparedness_tips', $disaster->preparedness_tips) }}</textarea>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn-primary">Update Disaster</button>
            <a href="{{ route('disasters.index') }}" class="btn-danger">Cancel</a>
        </div>
    </form>
</div>
@endsection
