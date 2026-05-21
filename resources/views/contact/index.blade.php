@extends('layouts.app')

@section('title', 'Contact Us – Disaster Management Portal')

@section('content')
<div class="page-header">
    <div class="container">
        <h1>Contact Us</h1>
        <p>Report disasters, request information, or get in touch with the disaster management team.</p>
    </div>
</div>

<section class="section">
    <div class="container layout-two-col">

        {{-- Contact Form (Unit IV – Request Data, Emails; Unit V – Validation) --}}
        <div class="content-main">
            <div class="form-card">
                <h2>Send a Message</h2>

                @if(session('success'))
                <div class="flash flash-success">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                </div>
                @endif

                <form action="{{ route('contact.send') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    @if($errors->any())
                    <div class="validation-errors">
                        @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
                    </div>
                    @endif

                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Your Name <span class="required">*</span></label>
                            <input type="text" id="name" name="name"
                                   value="{{ old('name') }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Full Name">
                            @error('name')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address <span class="required">*</span></label>
                            <input type="email" id="email" name="email"
                                   value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="you@example.com">
                            @error('email')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject <span class="required">*</span></label>
                        <select id="subject" name="subject"
                                class="form-control @error('subject') is-invalid @enderror">
                            <option value="">-- Select Subject --</option>
                            @foreach([
                                'Report a Disaster',
                                'Request Information',
                                'Alert Subscription Issue',
                                'Preparedness Query',
                                'Feedback / Suggestion',
                                'Other'
                            ] as $subj)
                            <option value="{{ $subj }}" {{ old('subject') === $subj ? 'selected' : '' }}>{{ $subj }}</option>
                            @endforeach
                        </select>
                        @error('subject')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="message">Message <span class="required">*</span></label>
                        <textarea id="message" name="message" rows="5"
                                  class="form-control @error('message') is-invalid @enderror"
                                  placeholder="Describe your query or report...">{{ old('message') }}</textarea>
                        @error('message')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    {{-- Unit IV – Uploaded Files --}}
                    <div class="form-group">
                        <label for="attachment">Attachment <small>(optional – images or PDFs)</small></label>
                        <input type="file" id="attachment" name="attachment" class="form-control-file"
                               accept=".jpg,.jpeg,.png,.pdf">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send"></i> Send Message
                    </button>
                </form>
            </div>
        </div>

        {{-- Contact Info Sidebar --}}
        <aside class="content-sidebar">
            <div class="sidebar-card">
                <h3>Emergency Contacts</h3>
                <ul class="emergency-list">
                    <li><strong>Disaster Helpline</strong><br><a href="tel:1078">1078</a></li>
                    <li><strong>NDRF Control Room</strong><br><a href="tel:01124363260">011-24363260</a></li>
                    <li><strong>Police</strong><br><a href="tel:100">100</a></li>
                    <li><strong>Ambulance</strong><br><a href="tel:102">102</a></li>
                    <li><strong>Fire</strong><br><a href="tel:101">101</a></li>
                </ul>
            </div>

            <div class="sidebar-card">
                <h3>NDMA Headquarters</h3>
                <address>
                    National Disaster Management Authority<br>
                    NDMA Bhawan, A-1, Safdarjung Enclave,<br>
                    New Delhi – 110 029<br>
                    <a href="tel:01126701700">011-26701700</a><br>
                    <a href="mailto:info@ndma.gov.in">info@ndma.gov.in</a>
                </address>
            </div>

            <div class="sidebar-card sidebar-card--highlight">
                <h3>🌐 Useful Links</h3>
                <ul>
                    <li><a href="https://ndma.gov.in" target="_blank">NDMA – National Disaster Management Authority</a></li>
                    <li><a href="https://ndrf.gov.in" target="_blank">NDRF – National Disaster Response Force</a></li>
                    <li><a href="https://imd.gov.in" target="_blank">IMD – India Meteorological Department</a></li>
                    <li><a href="https://moha.gov.in" target="_blank">Ministry of Home Affairs</a></li>
                </ul>
            </div>
        </aside>
    </div>
</section>
@endsection
