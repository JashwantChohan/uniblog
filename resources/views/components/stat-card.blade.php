{{-- One statistics box on the admin dashboard, e.g. "Total Users 6".
     Use it like: <x-stat-card label="Total Users" :value="$totalUsers" icon="bi-people" color="amber" /> --}}
@props(['label', 'value', 'icon', 'color' => 'blue'])

<div class="card shadow-sm h-100">
    <div class="card-body d-flex align-items-center justify-content-between p-4">
        <div>
            <div class="small text-muted mb-1">{{ $label }}</div>
            {{-- number_format() adds the thousands comma: 1284 becomes 1,284 --}}
            <div class="h2 mb-0">{{ number_format($value) }}</div>
        </div>

        <span class="stat-icon stat-icon-{{ $color }}">
            <i class="bi {{ $icon }}"></i>
        </span>
    </div>
</div>
