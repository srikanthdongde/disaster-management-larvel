@extends('layouts.app')

@section('title', isset($disaster) ? 'Edit Disaster' : 'Add Disaster Type')

@section('content')
<div class="page-header">
    <div class="container">
        <span class="breadcrumb-link">
            <a href="{{ route('admin.dashboard') }}">Admin</a> /
            <a href="{{ route('disasters.index') }}">Disasters</a> /
            {{ isset($disaster) ? 'Edit' : 'Create' }}
        </span>
        <h1>{{ isset($disaster) ? 'Edit: ' . $disaster->name : 'Add New Disaster Type' }}</h1>
    </div>
</div>

<section class="section">
    <div class="container container--narrow">
        <div class="form-card">

            {{-- Unit V: CSRF field, Method Field, Form Validation --}}
            <form action="{{ isset($disaster) ? route('disasters.update', $disaster) : route('disasters.store') }}"
                  method="POST"
                  class="disaster-form">
                @csrf
                @if(isset($disaster))
                    @method('PUT')
                @endif

                {{-- Validation Error Summary --}}
                @if($errors->any())
                <div class="validation-errors">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <strong>Please fix the following errors:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Disaster Name <span class="required">*</span></label>
                        {{-- Unit V: Repopulating forms with old() --}}
                        <input type="text" id="name" name="name"
                               value="{{ old('name', $disaster->name ?? '') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="e.g. Earthquake">
                        @error('name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="icon">Emoji Icon <span class="required">*</span></label>
                        <input type="text" id="icon" name="icon"
                               value="{{ old('icon', $disaster->icon ?? '') }}"
                               class="form-control @error('icon') is-invalid @enderror"
                               placeholder="e.g. 🌊">
                        @error('icon')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="category">Category <span class="required">*</span></label>
                        <select id="category" name="category"
                                class="form-control @error('category') is-invalid @enderror">
                            <option value="">-- Select Category --</option>
                            @foreach(['Natural', 'Man-Made', 'Biological', 'Technological'] as $cat)
                            <option value="{{ $cat }}" {{ old('category', $disaster->category ?? '') === $cat ? 'selected' : '' }}>
                                {{ $cat }}
                            </option>
                            @endforeach
                        </select>
                        @error('category')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="severity">Severity <span class="required">*</span></label>
                        <select id="severity" name="severity"
                                class="form-control @error('severity') is-invalid @enderror">
                            @foreach(['Low', 'Medium', 'High', 'Extreme'] as $sev)
                            <option value="{{ $sev }}" {{ old('severity', $disaster->severity ?? '') === $sev ? 'selected' : '' }}>
                                {{ $sev }}
                            </option>
                            @endforeach
                        </select>
                        @error('severity')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Description <span class="required">*</span></label>
                    <textarea id="description" name="description" rows="4"
                              class="form-control @error('description') is-invalid @enderror"
                              placeholder="Describe this type of disaster...">{{ old('description', $disaster->description ?? '') }}</textarea>
                    @error('description')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="regions">Commonly Affected Regions</label>
                        <input type="text" id="regions" name="regions"
                               value="{{ old('regions', $disaster->regions ?? '') }}"
                               class="form-control"
                               placeholder="e.g. Coastal India, Northeast">
                    </div>

                    <div class="form-group">
                        <label for="season">Season / Period</label>
                        <input type="text" id="season" name="season"
                               value="{{ old('season', $disaster->season ?? '') }}"
                               class="form-control"
                               placeholder="e.g. June–September">
                    </div>
                </div>

                <div class="form-group">
                    <label for="warning_signs">Warning Signs <small>(one per line)</small></label>
                    <textarea id="warning_signs" name="warning_signs" rows="4"
                              class="form-control @error('warning_signs') is-invalid @enderror"
                              placeholder="Sudden tremors&#10;Ground cracking&#10;Water level rising">{{ old('warning_signs', isset($disaster) ? implode("\n", $disaster->listField('warning_signs')) : '') }}</textarea>
                    @error('warning_signs')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="before_tips">Before Tips <small>(one per line)</small></label>
                    <textarea id="before_tips" name="before_tips" rows="4" class="form-control"
                              placeholder="Store emergency water supply&#10;Know your evacuation route">{{ old('before_tips', isset($disaster) ? implode("\n", $disaster->listField('before_tips')) : '') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="during_tips">During Tips <small>(one per line)</small></label>
                    <textarea id="during_tips" name="during_tips" rows="4" class="form-control"
                              placeholder="Stay calm&#10;Follow official instructions">{{ old('during_tips', isset($disaster) ? implode("\n", $disaster->listField('during_tips')) : '') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="after_tips">After Tips <small>(one per line)</small></label>
                    <textarea id="after_tips" name="after_tips" rows="4" class="form-control"
                              placeholder="Check for structural damage&#10;Contact family">{{ old('after_tips', isset($disaster) ? implode("\n", $disaster->listField('after_tips')) : '') }}</textarea>
                </div>

                <div class="form-actions">
                    <a href="{{ route('disasters.index') }}" class="btn btn-ghost">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-{{ isset($disaster) ? 'pencil' : 'plus-circle' }}"></i>
                        {{ isset($disaster) ? 'Update Disaster' : 'Create Disaster' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
