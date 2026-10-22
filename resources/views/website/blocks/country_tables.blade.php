<section class="vo-country-section vo-country-tables"><div class="vo-container">
    @if(!empty($data['heading']))<h2>{{ $data['heading'] }}</h2>@endif
    <div class="vo-country-table-grid {{ count($data['tables'] ?? []) > 1 ? 'vo-country-table-pair' : '' }}">
        @foreach(($data['tables'] ?? []) as $table)
        <div class="vo-country-table-card">
            <h3 id="table-title-{{ $blockIndex }}-{{ $loop->index }}">{{ $table['heading'] }}</h3>
            <div class="vo-country-table-scroll" role="region" tabindex="0" aria-labelledby="table-title-{{ $blockIndex }}-{{ $loop->index }}">
                <table><caption class="sr-only">{{ $table['heading'] }}</caption><thead><tr>@foreach($table['columns'] as $column)<th scope="col">{{ $column }}</th>@endforeach</tr></thead><tbody>
                @foreach($table['rows'] as $row)<tr>@foreach($row as $cell)@if($loop->first)<th scope="row">{{ $cell }}</th>@else<td>{{ $cell }}</td>@endif @endforeach</tr>@endforeach
                </tbody></table>
            </div>
            @if(!empty($table['note']))<p class="vo-country-table-note">{{ $table['note'] }}</p>@endif
        </div>
        @endforeach
    </div>
</div></section>
