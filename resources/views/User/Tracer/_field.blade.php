@php
    $key = $q->field_key;
    $inputName = "answers[{$key}]";
    $storedValue = $tracer ? $tracer->getAnswer($key) : null;
    if ($key === 'nik' && ($storedValue === null || $storedValue === '')) {
        $storedValue = $alumni->nik ?? null;
    }
    $val = old("answers.{$key}", $storedValue);
    $opsi = $q->opsi ?? [];
    $choices = $opsi['choices'] ?? [];
    $reqAttr = $q->is_required ? 'data-required=1 required' : '';
    $qCond = !empty($q->conditional_status) ? implode(',', $q->conditional_status) : '';
@endphp

<div class="col-md-{{ $q->lebar_kolom ?? 12 }} dynamic-question"
     @if($qCond !== '') data-status-condition="{{ $qCond }}" @endif>
    <label class="form-label {{ $q->is_required ? 'required' : '' }}">
        {{ $q->label }}
    </label>

    @switch($q->tipe_field)
        @case('textarea')
            <textarea name="{{ $inputName }}"
                      class="form-control"
                      rows="3"
                      placeholder="{{ $q->placeholder }}"
                      {{ $reqAttr }}>{{ is_string($val) ? $val : '' }}</textarea>
            @break

        @case('number')
        @case('currency')
            @php
                $prefix = $opsi['prefix'] ?? ($q->tipe_field === 'currency' ? 'Rp' : null);
                $suffix = $opsi['suffix'] ?? null;
            @endphp
            @if ($prefix || $suffix)
                <div class="input-group">
                    @if ($prefix)
                        <span class="input-group-text">{{ $prefix }}</span>
                    @endif
                    <input type="number"
                           name="{{ $inputName }}"
                           class="form-control"
                           value="{{ is_scalar($val) ? $val : '' }}"
                           placeholder="{{ $q->placeholder }}"
                           {{ $reqAttr }}>
                    @if ($suffix)
                        <span class="input-group-text">{{ $suffix }}</span>
                    @endif
                </div>
            @else
                <input type="number"
                       name="{{ $inputName }}"
                       class="form-control"
                       value="{{ is_scalar($val) ? $val : '' }}"
                       placeholder="{{ $q->placeholder }}"
                       {{ $reqAttr }}>
            @endif
            @break

        @case('radio_card')
            <div class="form-selectgroup form-selectgroup-boxes d-flex flex-column gap-2">
                @foreach ($choices as $idx => $choice)
                    @php
                        $cVal = (string) ($choice['value'] ?? '');
                        $cLbl = $choice['label'] ?? $cVal;
                    @endphp
                    <label class="form-selectgroup-item">
                        <input type="radio"
                               name="{{ $inputName }}"
                               value="{{ $cVal }}"
                               class="form-selectgroup-input {{ $key === 'f8_status' ? 'status-radio' : '' }}"
                               {{ (string) $val === $cVal ? 'checked' : '' }}
                               @if($q->is_required && $idx === 0) data-required="1" required @endif>
                        <span class="form-selectgroup-label d-flex align-items-center p-3">
                            <span class="me-3"><span class="form-selectgroup-check"></span></span>
                            <span class="form-selectgroup-title">{{ $cLbl }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
            @break

        @case('radio')
            <div class="d-flex flex-column gap-2 pt-1">
                @foreach ($choices as $idx => $choice)
                    @php
                        $cVal = (string) ($choice['value'] ?? '');
                        $cLbl = $choice['label'] ?? $cVal;
                    @endphp
                    <label class="form-check">
                        <input class="form-check-input {{ $key === 'f8_status' ? 'status-radio' : '' }}"
                               type="radio"
                               name="{{ $inputName }}"
                               value="{{ $cVal }}"
                               {{ (string) $val === $cVal ? 'checked' : '' }}
                               @if($q->is_required && $idx === 0) data-required="1" required @endif>
                        <span class="form-check-label">{{ $cLbl }}</span>
                    </label>
                @endforeach
            </div>
            @break

        @case('checkbox')
            @php $valArray = is_array($val) ? array_map('strval', $val) : []; @endphp
            <div class="d-flex flex-wrap gap-3 pt-1">
                @foreach ($choices as $choice)
                    @php
                        $cVal = (string) ($choice['value'] ?? '');
                        $cLbl = $choice['label'] ?? $cVal;
                    @endphp
                    <label class="form-check">
                        <input class="form-check-input"
                               type="checkbox"
                               name="{{ $inputName }}[]"
                               value="{{ $cVal }}"
                               {{ in_array($cVal, $valArray, true) ? 'checked' : '' }}>
                        <span class="form-check-label">{{ $cLbl }}</span>
                    </label>
                @endforeach
            </div>
            @break

        @case('select')
            <select name="{{ $inputName }}" class="form-select" {{ $reqAttr }}>
                <option value="">{{ $q->placeholder ?: '-- Pilih --' }}</option>
                @foreach ($choices as $choice)
                    @php
                        $cVal = (string) ($choice['value'] ?? '');
                        $cLbl = $choice['label'] ?? $cVal;
                    @endphp
                    <option value="{{ $cVal }}" {{ (string) $val === $cVal ? 'selected' : '' }}>
                        {{ $cLbl }}
                    </option>
                @endforeach
            </select>
            @break

        @case('multiselect')
            @php $valArray = is_array($val) ? array_map('strval', $val) : []; @endphp
            <select name="{{ $inputName }}[]" class="form-select" multiple size="4" {{ $reqAttr }}>
                @foreach ($choices as $choice)
                    @php
                        $cVal = (string) ($choice['value'] ?? '');
                        $cLbl = $choice['label'] ?? $cVal;
                    @endphp
                    <option value="{{ $cVal }}" {{ in_array($cVal, $valArray, true) ? 'selected' : '' }}>
                        {{ $cLbl }}
                    </option>
                @endforeach
            </select>
            <div class="form-hint">Tahan tombol Ctrl (Windows) atau Cmd (Mac) untuk memilih lebih dari satu.</div>
            @break

        @case('toggle')
            <div class="pt-1">
                <input type="hidden" name="{{ $inputName }}" value="0">
                <label class="form-check form-switch">
                    <input class="form-check-input"
                           type="checkbox"
                           name="{{ $inputName }}"
                           value="1"
                           {{ (string) $val === '1' ? 'checked' : '' }}>
                    <span class="form-check-label">{{ $q->placeholder ?: 'Ya' }}</span>
                </label>
            </div>
            @break

        @case('rating_star')
            @php
                $min = (int) ($opsi['min'] ?? 1);
                $max = max($min + 1, (int) ($opsi['max'] ?? 5));
            @endphp
            <div class="d-flex align-items-center gap-3 flex-wrap pt-1">
                @if (!empty($opsi['min_label']))
                    <span class="text-muted small">{{ $opsi['min_label'] }}</span>
                @endif
                <div class="btn-group" role="group">
                    @for ($s = $min; $s <= $max; $s++)
                        <input type="radio"
                               class="btn-check"
                               name="{{ $inputName }}"
                               id="star_{{ $q->id }}_{{ $s }}"
                               value="{{ $s }}"
                               {{ (string) $val === (string) $s ? 'checked' : '' }}
                               @if($q->is_required && $s === $min) data-required="1" required @endif>
                        <label class="btn btn-outline-warning" for="star_{{ $q->id }}_{{ $s }}">
                            <i class="fa-solid fa-star me-1"></i>{{ $s }}
                        </label>
                    @endfor
                </div>
                @if (!empty($opsi['max_label']))
                    <span class="text-muted small">{{ $opsi['max_label'] }}</span>
                @endif
            </div>
            @break

        @case('scale_likert')
            @php
                $min = (int) ($opsi['min'] ?? 1);
                $max = max($min + 1, (int) ($opsi['max'] ?? 5));
                $step = max(1, (int) ($opsi['step'] ?? 1));
            @endphp
            <div class="d-flex align-items-center gap-3 flex-wrap pt-1">
                @if (!empty($opsi['min_label']))
                    <span class="text-muted small">{{ $opsi['min_label'] }}</span>
                @endif
                <div class="d-flex flex-wrap gap-3">
                    @for ($s = $min; $s <= $max; $s += $step)
                        <label class="form-check form-check-inline">
                            <input class="form-check-input"
                                   type="radio"
                                   name="{{ $inputName }}"
                                   value="{{ $s }}"
                                   {{ (string) $val === (string) $s ? 'checked' : '' }}
                                   @if($q->is_required && $s === $min) data-required="1" required @endif>
                            <span class="form-check-label fw-medium">{{ $s }}</span>
                        </label>
                    @endfor
                </div>
                @if (!empty($opsi['max_label']))
                    <span class="text-muted small">{{ $opsi['max_label'] }}</span>
                @endif
            </div>
            @break

        @case('range')
            @php
                $min = (int) ($opsi['min'] ?? 1);
                $max = max($min + 1, (int) ($opsi['max'] ?? 5));
                $step = max(1, (int) ($opsi['step'] ?? 1));
                $rangeVal = is_numeric($val) ? $val : $min;
            @endphp
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small">{{ $opsi['min_label'] ?? $min }}</span>
                <input type="range"
                       class="form-range"
                       name="{{ $inputName }}"
                       min="{{ $min }}"
                       max="{{ $max }}"
                       step="{{ $step }}"
                       value="{{ $rangeVal }}"
                       oninput="document.getElementById('range_val_{{ $q->id }}').textContent = this.value">
                <span class="text-muted small">{{ $opsi['max_label'] ?? $max }}</span>
                <span class="badge bg-primary" id="range_val_{{ $q->id }}">{{ $rangeVal }}</span>
            </div>
            @break

        @case('matrix_single')
            @php
                $rows = $opsi['rows'] ?? [];
                $cols = $opsi['columns'] ?? [];
                $matrixVal = is_array($val) ? $val : [];
            @endphp
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-start">{{ $opsi['row_header'] ?? 'Aspek' }}</th>
                            @foreach ($cols as $col)
                                <th>{{ $col['label'] ?? $col['value'] }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $row)
                            @php $rKey = $row['key']; @endphp
                            <tr>
                                <td class="text-start fw-bold">{{ $row['label'] }}</td>
                                @foreach ($cols as $colIdx => $col)
                                    @php $cVal = (string) ($col['value'] ?? ''); @endphp
                                    <td>
                                        <input type="radio"
                                               name="{{ $inputName }}[{{ $rKey }}]"
                                               value="{{ $cVal }}"
                                               {{ (string) ($matrixVal[$rKey] ?? '') === $cVal ? 'checked' : '' }}
                                               @if($q->is_required && $colIdx === 0) data-required="1" required @endif>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @break

        @case('matrix_dual')
            @php
                $rows = $opsi['rows'] ?? [];
                $cols = $opsi['columns'] ?? [];
                $matrixVal = is_array($val) ? $val : [];
            @endphp
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th rowspan="2" class="text-start">{{ $opsi['row_header'] ?? 'Aspek Penilaian' }}</th>
                            <th colspan="{{ count($cols) }}">{{ $opsi['group_a_label'] ?? '(A)' }}</th>
                            <th colspan="{{ count($cols) }}">{{ $opsi['group_b_label'] ?? '(B)' }}</th>
                        </tr>
                        <tr>
                            @foreach ($cols as $col)
                                <th>{{ $col['label'] ?? $col['value'] }}</th>
                            @endforeach
                            @foreach ($cols as $col)
                                <th>{{ $col['label'] ?? $col['value'] }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $row)
                            @php $rKey = $row['key']; @endphp
                            <tr>
                                <td class="text-start fw-bold">{{ $row['label'] }}</td>
                                @foreach ($cols as $colIdx => $col)
                                    @php $cVal = (string) ($col['value'] ?? ''); @endphp
                                    <td>
                                        <input type="radio"
                                               name="{{ $inputName }}[{{ $rKey }}][A]"
                                               value="{{ $cVal }}"
                                               {{ (string) ($matrixVal[$rKey]['A'] ?? '') === $cVal ? 'checked' : '' }}
                                               @if($q->is_required && $colIdx === 0) data-required="1" required @endif>
                                    </td>
                                @endforeach
                                @foreach ($cols as $colIdx => $col)
                                    @php $cVal = (string) ($col['value'] ?? ''); @endphp
                                    <td>
                                        <input type="radio"
                                               name="{{ $inputName }}[{{ $rKey }}][B]"
                                               value="{{ $cVal }}"
                                               {{ (string) ($matrixVal[$rKey]['B'] ?? '') === $cVal ? 'checked' : '' }}
                                               @if($q->is_required && $colIdx === 0) data-required="1" required @endif>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @break

        @case('file')
            <input type="file"
                   name="{{ $inputName }}"
                   class="form-control"
                   @if($q->is_required && empty($storedValue)) data-required="1" required @endif>
            @if (!empty($storedValue) && is_string($storedValue))
                <div class="mt-2 small">
                    File tersimpan:
                    <a href="{{ asset('dokumen/tracer/' . $storedValue) }}" target="_blank" class="text-primary">
                        <i class="fa-solid fa-file me-1"></i>{{ $storedValue }}
                    </a>
                </div>
            @endif
            @break

        @default
            @php
                $prefix = $opsi['prefix'] ?? null;
                $suffix = $opsi['suffix'] ?? null;
                $htmlType = in_array($q->tipe_field, ['email', 'tel', 'url', 'date', 'month', 'time'], true) ? $q->tipe_field : 'text';
            @endphp
            @if ($prefix || $suffix)
                <div class="input-group">
                    @if ($prefix)
                        <span class="input-group-text">{{ $prefix }}</span>
                    @endif
                    <input type="{{ $htmlType }}"
                           name="{{ $inputName }}"
                           class="form-control"
                           value="{{ is_scalar($val) ? $val : '' }}"
                           placeholder="{{ $q->placeholder }}"
                           {{ $reqAttr }}>
                    @if ($suffix)
                        <span class="input-group-text">{{ $suffix }}</span>
                    @endif
                </div>
            @else
                <input type="{{ $htmlType }}"
                       name="{{ $inputName }}"
                       class="form-control"
                       value="{{ is_scalar($val) ? $val : '' }}"
                       placeholder="{{ $q->placeholder }}"
                       {{ $reqAttr }}>
            @endif
    @endswitch

    @if ($q->help_text)
        <div class="form-hint">{{ $q->help_text }}</div>
    @endif
</div>
