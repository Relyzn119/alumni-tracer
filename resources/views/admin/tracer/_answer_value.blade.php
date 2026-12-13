@php
    $opsi = $q->opsi ?? [];
    $choices = collect($opsi['choices'] ?? [])->keyBy(fn ($c) => (string) ($c['value'] ?? ''));
@endphp

@if ($ans === null || $ans === '' || $ans === [])
    <span class="text-muted fst-italic">Belum diisi</span>
@elseif (in_array($q->tipe_field, ['select', 'radio', 'radio_card'], true))
    @php $matched = $choices->get((string) $ans); @endphp
    {{ $matched['label'] ?? $ans }}
@elseif (in_array($q->tipe_field, ['checkbox', 'multiselect'], true))
    @if (is_array($ans))
        <div class="d-flex flex-wrap gap-1">
            @foreach ($ans as $val)
                @php $matched = $choices->get((string) $val); @endphp
                <span class="badge bg-blue-lt">{{ $matched['label'] ?? $val }}</span>
            @endforeach
        </div>
    @else
        {{ $ans }}
    @endif
@elseif ($q->tipe_field === 'toggle')
    @if ((string) $ans === '1')
        <span class="badge bg-teal-lt">Ya</span>
    @else
        <span class="badge bg-secondary-lt">Tidak</span>
    @endif
@elseif ($q->tipe_field === 'currency')
    Rp {{ number_format((float) $ans, 0, ',', '.') }}
@elseif (in_array($q->tipe_field, ['rating_star', 'scale_likert', 'range'], true))
    @php $maxScale = $opsi['max'] ?? 5; @endphp
    <span class="badge bg-warning-lt">
        @if ($q->tipe_field === 'rating_star')
            <i class="fa-solid fa-star me-1"></i>
        @endif
        {{ $ans }} / {{ $maxScale }}
    </span>
@elseif ($q->tipe_field === 'matrix_single' && is_array($ans))
    @php
        $rows = $opsi['rows'] ?? [];
        $colMap = collect($opsi['columns'] ?? [])->keyBy(fn ($c) => (string) ($c['value'] ?? ''));
    @endphp
    <table class="table table-sm table-bordered mb-0">
        <thead>
            <tr class="bg-light">
                <th>{{ $opsi['row_header'] ?? 'Aspek' }}</th>
                <th class="text-center" width="35%">Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                @php
                    $rKey = $row['key'];
                    $val = $ans[$rKey] ?? null;
                    $colLabel = $val !== null ? ($colMap->get((string) $val)['label'] ?? $val) : '-';
                @endphp
                <tr>
                    <td>{{ $row['label'] }}</td>
                    <td class="text-center fw-semibold">{{ $colLabel }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@elseif ($q->tipe_field === 'matrix_dual' && is_array($ans))
    @php
        $rows = $opsi['rows'] ?? [];
    @endphp
    <table class="table table-sm table-bordered mb-0">
        <thead>
            <tr class="bg-light">
                <th>{{ $opsi['row_header'] ?? 'Aspek' }}</th>
                <th class="text-center" width="22%">{{ $opsi['group_a_label'] ?? '(A)' }}</th>
                <th class="text-center" width="22%">{{ $opsi['group_b_label'] ?? '(B)' }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                @php
                    $rKey = $row['key'];
                    $valA = $ans[$rKey]['A'] ?? '-';
                    $valB = $ans[$rKey]['B'] ?? '-';
                @endphp
                <tr>
                    <td>{{ $row['label'] }}</td>
                    <td class="text-center fw-semibold">{{ $valA }}</td>
                    <td class="text-center fw-semibold">{{ $valB }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@elseif ($q->tipe_field === 'file')
    <a href="{{ asset('dokumen/tracer/' . $ans) }}" target="_blank" class="btn btn-sm btn-outline-primary">
        <i class="fa-solid fa-file-arrow-down me-1"></i>{{ $ans }}
    </a>
@elseif (is_array($ans))
    {{ implode(', ', array_map(fn ($v) => is_scalar($v) ? (string) $v : json_encode($v), $ans)) }}
@else
    @php
        $prefix = $opsi['prefix'] ?? null;
        $suffix = $opsi['suffix'] ?? null;
    @endphp
    {{ $prefix ? $prefix . ' ' : '' }}{{ $ans }}{{ $suffix ? ' ' . $suffix : '' }}
@endif
