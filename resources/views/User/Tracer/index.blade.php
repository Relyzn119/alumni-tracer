@extends('Partials.Person')

@section('title', 'Form Kuesioner Tracer Study')

@section('content')
<div class="container-xl my-4">
    <div class="page-header d-print-none mb-4">
        <div class="row align-items-center">
            <div class="col">
                <h2 class="page-title text-primary">
                    <i class="fa-solid fa-clipboard-question me-2"></i> Kuesioner Tracer Study Universitas Methodist Indonesia
                </h2>
                <p class="text-secondary mb-0">
                    Mohon diisi dengan sebenar-benarnya untuk kepentingan evaluasi &amp; peningkatan akreditasi institusi.
                </p>
            </div>
        </div>
    </div>

    @if(isset($tracer) && $tracer->status_approval == 1)
        <div class="alert alert-success d-flex align-items-center" role="alert">
            <i class="fa-solid fa-circle-check fs-2 me-3"></i>
            <div>
                <h4 class="alert-title mb-1">Kuesioner Anda Telah Disetujui (Approved)</h4>
                <p class="mb-0 text-secondary">Data Tracer Study &amp; Jejak Karir Anda telah diverifikasi oleh Admin dan dipublikasikan.</p>
            </div>
        </div>
    @elseif(isset($tracer) && $tracer->status_approval == 0)
        <div class="alert alert-warning d-flex align-items-center mb-4" role="alert">
            <i class="fa-solid fa-clock fs-2 me-3"></i>
            <div>
                <h4 class="alert-title mb-1">Status Pengisian: Menunggu Verifikasi Admin (Pending)</h4>
                <p class="mb-0 text-secondary">Anda masih dapat memperbarui atau memperbaiki jawaban kuesioner Anda di bawah ini sebelum disetujui Admin.</p>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger mb-4">
            <h4 class="alert-title mb-1">Periksa Kembali Isian Anda</h4>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('user.tracer.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @foreach ($categories as $category)
            @php
                $catCond = !empty($category->conditional_status) ? implode(',', $category->conditional_status) : '';
            @endphp

            <div class="card mb-4 shadow-sm dynamic-category"
                 @if($catCond !== '') data-status-condition="{{ $catCond }}" style="display: none;" @endif>
                <div class="card-header {{ $category->header_css_class }}">
                    <h3 class="card-title mb-0">
                        <i class="{{ $category->ikon ?: 'fa-solid fa-clipboard-list' }} me-2"></i>
                        {{ $category->judul }}
                    </h3>
                </div>
                <div class="card-body">
                    @if ($category->deskripsi)
                        <p class="text-secondary small mb-3">{{ $category->deskripsi }}</p>
                    @endif

                    @if ($category->show_alumni_profile)
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Perguruan Tinggi</label>
                                <input type="text" class="form-control bg-light" value="Universitas Methodist Indonesia" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NPM / NIM</label>
                                <input type="text" class="form-control bg-light" value="{{ $alumni->npm }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control bg-light" value="{{ $alumni->nama }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Fakultas</label>
                                <input type="text" class="form-control bg-light" value="{{ $alumni->fakultas }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Program Studi</label>
                                <input type="text" class="form-control bg-light" value="{{ $alumni->prodis->prodi ?? '-' }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Peminatan</label>
                                <input type="text" class="form-control bg-light" value="{{ $alumni->minat->peminatan ?? '-' }}" readonly>
                            </div>
                        </div>
                    @endif

                    @if ($category->activeQuestions->isNotEmpty())
                        <div class="row g-3">
                            @foreach ($category->activeQuestions as $q)
                                @include('User.Tracer._field', ['q' => $q, 'tracer' => $tracer, 'alumni' => $alumni])
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endforeach

        <!-- BUTTON SUBMIT -->
        <div class="d-flex justify-content-end mb-5">
            <button type="submit" class="btn btn-primary btn-lg px-5 shadow">
                <i class="fa-solid fa-paper-plane me-2"></i> Simpan &amp; Kirim Kuesioner
            </button>
        </div>
    </form>
</div>
@endsection

@push('script')
<script>
$(document).ready(function() {
    function syncRequiredState($container, visible) {
        $container.find('[data-required="1"]').each(function() {
            $(this).prop('required', visible);
        });
    }

    function toggleDynamicSections() {
        var status = ($('input.status-radio:checked').val() || '').toString();

        $('.dynamic-category').each(function() {
            var $cat = $(this);
            var cond = ($cat.attr('data-status-condition') || '').toString();

            if (!cond) {
                $cat.show();
                syncRequiredState($cat, true);
            } else {
                var allowed = cond.split(',');
                var isMatch = status !== '' && allowed.includes(status);
                if (isMatch) {
                    $cat.slideDown();
                    syncRequiredState($cat, true);
                } else {
                    $cat.hide();
                    syncRequiredState($cat, false);
                }
            }
        });

        $('.dynamic-question[data-status-condition]').each(function() {
            var $q = $(this);
            var cond = ($q.attr('data-status-condition') || '').toString();
            var allowed = cond.split(',');
            var catVisible = $q.closest('.dynamic-category').is(':visible');
            var isMatch = catVisible && status !== '' && allowed.includes(status);

            if (isMatch) {
                $q.slideDown();
                syncRequiredState($q, true);
            } else {
                $q.hide();
                syncRequiredState($q, false);
            }
        });
    }

    toggleDynamicSections();

    $(document).on('change', '.status-radio', function() {
        toggleDynamicSections();
    });
});
</script>
@endpush
