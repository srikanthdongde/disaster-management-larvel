@extends('layouts.app')

@section('title', 'Emergency Preparedness Checklist')

@section('content')
<div class="page-header">
    <div class="container">
        <span class="breadcrumb-link">
            <a href="{{ route('home') }}">Home</a> /
            <a href="{{ route('preparedness.index') }}">Preparedness</a> / Checklist
        </span>
        <h1><i class="bi bi-clipboard-check"></i> Emergency Preparedness Checklist</h1>
        <p>Track your preparedness progress. Your progress is saved in your browser.</p>
    </div>
</div>

<section class="section">
    <div class="container container--narrow">

        {{-- Progress Bar --}}
        <div class="progress-card">
            <div class="progress-header">
                <span>Your Preparedness Score</span>
                <span id="progressText">0 / 0 completed</span>
            </div>
            <div class="progress-bar-wrap">
                <div class="progress-bar" id="progressBar" style="width: 0%"></div>
            </div>
            <p id="progressMessage" class="progress-message">Start checking items off the list!</p>
        </div>

        {{-- Checklist Sections --}}
        @foreach([
            ['id'=>'water', 'icon'=>'💧', 'title'=>'Water Supply', 'items'=>[
                'Store at least 3 litres of water per person per day for 3 days',
                'Include water for pets if applicable',
                'Have water purification tablets or a filter',
                'Know the location of your nearest water source',
            ]],
            ['id'=>'food', 'icon'=>'🥫', 'title'=>'Food Supply', 'items'=>[
                'Non-perishable food for at least 3 days',
                'Manual can opener',
                'Infant formula or special dietary needs items',
                'Energy bars and ready-to-eat meals',
            ]],
            ['id'=>'documents', 'icon'=>'📄', 'title'=>'Important Documents', 'items'=>[
                'Aadhaar Card / ID proof (waterproof copies)',
                'Insurance documents',
                'Bank account details and emergency cash',
                'Medical records and prescriptions',
                'Property documents',
            ]],
            ['id'=>'firstaid', 'icon'=>'🏥', 'title'=>'First Aid Kit', 'items'=>[
                'Bandages, gauze and adhesive strips',
                'Antiseptic wipes and antibiotic ointment',
                'Scissors, tweezers and thermometer',
                'Pain relievers and personal medications (7-day supply)',
                'CPR face shield or mask',
            ]],
            ['id'=>'communication', 'icon'=>'📡', 'title'=>'Communication', 'items'=>[
                'Battery-powered or hand-crank radio',
                'Fully charged power bank',
                'Emergency contact list written on paper',
                'Whistle to signal for help',
                'Know your local emergency broadcast station',
            ]],
            ['id'=>'tools', 'icon'=>'🔦', 'title'=>'Tools & Safety', 'items'=>[
                'Flashlight with extra batteries',
                'Fire extinguisher (check expiry)',
                'Dust masks / N95 respirators',
                'Rain gear and sturdy shoes',
                'Blankets or sleeping bag',
                'Know how to turn off gas, water and electricity',
            ]],
            ['id'=>'plan', 'icon'=>'📋', 'title'=>'Emergency Plan', 'items'=>[
                'Family meeting point decided and communicated',
                'Evacuation routes from home identified',
                'Out-of-area contact person designated',
                'Children know what to do if separated',
                'Practiced evacuation drill at least once',
            ]],
        ] as $section)
        <div class="checklist-card" id="section-{{ $section['id'] }}">
            <div class="checklist-card-header">
                <span class="checklist-icon">{{ $section['icon'] }}</span>
                <h3>{{ $section['title'] }}</h3>
                <span class="section-progress" id="progress-{{ $section['id'] }}">0/{{ count($section['items']) }}</span>
            </div>
            <ul class="checklist-items">
                @foreach($section['items'] as $i => $item)
                <li class="checklist-item">
                    <label class="check-label">
                        <input type="checkbox"
                               class="checklist-check"
                               data-section="{{ $section['id'] }}"
                               id="item-{{ $section['id'] }}-{{ $i }}"
                               onchange="updateProgress()">
                        <span class="check-custom"></span>
                        <span class="check-text">{{ $item }}</span>
                    </label>
                </li>
                @endforeach
            </ul>
        </div>
        @endforeach

        <div class="checklist-actions">
            <button onclick="resetChecklist()" class="btn btn-ghost">
                <i class="bi bi-arrow-counterclockwise"></i> Reset Checklist
            </button>
            <button onclick="printChecklist()" class="btn btn-outline">
                <i class="bi bi-printer"></i> Print
            </button>
            <a href="{{ route('preparedness.index') }}" class="btn btn-primary">
                <i class="bi bi-book"></i> View Guides
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
// Load saved state from localStorage
function loadChecklist() {
    document.querySelectorAll('.checklist-check').forEach(cb => {
        const saved = localStorage.getItem(cb.id);
        if (saved === 'true') {
            cb.checked = true;
            cb.closest('.checklist-item').classList.add('completed');
        }
    });
    updateProgress();
}

function updateProgress() {
    const allChecks = document.querySelectorAll('.checklist-check');
    const checked = document.querySelectorAll('.checklist-check:checked');
    const total = allChecks.length;
    const done = checked.length;
    const pct = total > 0 ? Math.round((done / total) * 100) : 0;

    document.getElementById('progressBar').style.width = pct + '%';
    document.getElementById('progressText').textContent = done + ' / ' + total + ' completed';

    let msg = 'Start checking items off the list!';
    if (pct >= 100) msg = '🎉 Excellent! You are fully prepared!';
    else if (pct >= 75) msg = '💪 Great progress! Almost there.';
    else if (pct >= 50) msg = '👍 Good work! Keep going.';
    else if (pct >= 25) msg = '🔄 Good start! Keep adding items.';
    document.getElementById('progressMessage').textContent = msg;

    // Save state & update section counts
    document.querySelectorAll('.checklist-check').forEach(cb => {
        localStorage.setItem(cb.id, cb.checked);
        cb.closest('.checklist-item').classList.toggle('completed', cb.checked);
    });

    // Update per-section counters
    document.querySelectorAll('[data-section]').forEach(cb => {
        const sec = cb.dataset.section;
        const total = document.querySelectorAll('[data-section="'+sec+'"]').length;
        const done = document.querySelectorAll('[data-section="'+sec+'"]:checked').length;
        document.getElementById('progress-'+sec).textContent = done + '/' + total;
    });
}

function resetChecklist() {
    if (!confirm('Reset all checklist items?')) return;
    document.querySelectorAll('.checklist-check').forEach(cb => {
        cb.checked = false;
        localStorage.removeItem(cb.id);
    });
    updateProgress();
}

function printChecklist() { window.print(); }

loadChecklist();
</script>
@endpush
