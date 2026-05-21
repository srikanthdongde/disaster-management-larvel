@extends('layouts.app')

@section('title', 'Disaster Types – Disaster Management Portal')

@section('content')
<div class="page-header">
    <div class="container">
        <span class="breadcrumb-link"><a href="{{ route('home') }}">Home</a> / Disasters</span>
        <h1>Disaster Types</h1>
        <p>Learn about different types of disasters that affect India, their causes, warning signs, and how to respond.</p>
    </div>
</div>

<section class="section">
    <div class="container">

        <div class="filter-bar">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="natural">Natural</button>
            <button class="filter-btn" data-filter="manmade">Man-Made</button>
            <button class="filter-btn" data-filter="biological">Biological</button>
        </div>

        <div class="disaster-grid" id="disasterGrid">
            @forelse($disasters as $disaster)
            <a href="{{ route('disasters.show', $disaster) }}"
               class="disaster-card"
               data-category="{{ strtolower($disaster->category) }}">
                <div class="card-icon">{{ $disaster->icon }}</div>
                <div class="card-body">
                    <div class="card-badges">
                        <span class="category-tag">{{ $disaster->category }}</span>
                        <span class="severity-badge sev-{{ strtolower($disaster->severity) }}">{{ $disaster->severity }}</span>
                    </div>
                    <h3>{{ $disaster->name }}</h3>
                    <p>{{ Str::limit($disaster->description, 100) }}</p>
                    <span class="card-link">Read more →</span>
                </div>
            </a>
            @empty
            <div class="empty-state">
                <i class="bi bi-exclamation-circle"></i>
                <p>No disaster types found. <a href="{{ route('admin.dashboard') }}">Add some</a>.</p>
            </div>
            @endforelse
        </div>

        {{ $disasters->links() }}
    </div>
</section>

@auth
    @if(auth()->user()->is_admin)
    <div class="fab-container">
        <a href="{{ route('disasters.create') }}" class="fab" title="Add Disaster Type">
            <i class="bi bi-plus-lg"></i>
        </a>
    </div>
    @endif
@endauth

@endsection

@push('scripts')
<script>
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const filter = this.dataset.filter;
        document.querySelectorAll('.disaster-card').forEach(card => {
            card.style.display = (filter === 'all' || card.dataset.category === filter) ? '' : 'none';
        });
    });
});
</script>
@endpush
