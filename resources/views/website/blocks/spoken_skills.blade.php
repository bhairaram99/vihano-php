<section class="vs-skills"><div class="vo-container">
    <h2 class="sr-only">{{ $data['heading'] }}</h2>
    <img src="{{ \App\Services\Website::image($data['image']) }}" alt="{{ implode(', ', $data['skills']) }} — core skills in our Spoken English course" width="1536" height="1177" loading="lazy">
    <ul class="vs-skill-tags" aria-label="Core speaking skills">@foreach($data['skills'] as $skill)<li>{{ $skill }}</li>@endforeach</ul>
</div></section>
