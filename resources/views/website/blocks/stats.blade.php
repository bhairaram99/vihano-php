<section class="vo-stats" aria-label="Vihaan in numbers"><div class="vo-container vo-stats-grid">
@foreach(($data['items'] ?? []) as $item)
    @php
        $statImage = $item['image'] ?? ([
            'stat_visa_approvals' => 'assets/data/university-1.png',
            'stat_years_experience' => 'assets/data/Experience.png',
            'stat_students_counseled' => 'assets/data/Students-Counseled.png',
            'stat_success_rate' => 'assets/data/Success-rate.png',
        ][$item['setting'] ?? ''] ?? null);
    @endphp
    <div class="vo-stat">
        @if($statImage)<img class="vo-stat-image" src="{{ \App\Services\Website::image($statImage) }}" alt="" width="48" height="48" loading="lazy">
        @else<x-home-icon :name="$item['icon'] ?? 'globe'" />@endif
        <div><strong>{{ $site[$item['setting'] ?? ''] ?? $item['number'] ?? '' }}</strong><span>{{ $item['label'] ?? '' }}</span></div>
    </div>
@endforeach
</div></section>
