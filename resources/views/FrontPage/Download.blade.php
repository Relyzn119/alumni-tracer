@extends('Partials.Frontpage')
@section('title', 'Pusat Download Dokumen')

@section('content')
<section class="py-12 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">

        <!-- Header -->
        <div class="mb-8 io">
            <span class="text-xs font-mono text-[#829AB1] uppercase tracking-widest block mb-2">MEDIA ARCHIVE // DOWNLOAD CENTER</span>
            <h2 class="text-3xl sm:text-5xl font-extrabold uppercase text-snow tracking-tight">PUSAT DOWNLOAD &amp; DOKUMEN</h2>
            <p class="text-sm text-snow/70 mt-2 max-w-2xl">
                Unduh jadwal tahun ajaran, kalender akademik, panduan, formulir, dan berbagai berkas informasi resmi Universitas Methodist Indonesia untuk mahasiswa, orang tua, calon mahasiswa, maupun masyarakat umum.
            </p>
        </div>

        <!-- Search & Filter Container -->
        <div class="bg-surface border border-line rounded-2xl p-6 mb-8 io shadow-2xl">
            <form action="{{ route('media.download') }}" method="GET">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                    <div class="md:col-span-5">
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-snow/40">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </span>
                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   class="w-full bg-ground border border-line rounded-xl text-snow placeholder-snow/40 text-xs pl-10 pr-4 py-3 focus:outline-none focus:border-[#486581] transition-colors"
                                   placeholder="Cari dokumen (misal: jadwal ajaran 2027, panduan, kalender)...">
                        </div>
                    </div>

                    <div class="md:col-span-3">
                        <select name="kategori"
                                class="w-full bg-ground border border-line rounded-xl text-snow text-xs px-4 py-3 focus:outline-none focus:border-[#486581] transition-colors">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}" {{ request('kategori') == $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <select name="format"
                                class="w-full bg-ground border border-line rounded-xl text-snow text-xs px-4 py-3 focus:outline-none focus:border-[#486581] transition-colors">
                            <option value="">Semua Format</option>
                            <option value="pdf" {{ request('format') == 'pdf' ? 'selected' : '' }}>PDF</option>
                            <option value="word" {{ request('format') == 'word' ? 'selected' : '' }}>Word (DOC/DOCX)</option>
                            <option value="excel" {{ request('format') == 'excel' ? 'selected' : '' }}>Excel (XLS/XLSX)</option>
                            <option value="ppt" {{ request('format') == 'ppt' ? 'selected' : '' }}>PowerPoint</option>
                            <option value="gambar" {{ request('format') == 'gambar' ? 'selected' : '' }}>Gambar (JPG/PNG)</option>
                            <option value="arsip" {{ request('format') == 'arsip' ? 'selected' : '' }}>Arsip (ZIP/RAR)</option>
                        </select>
                    </div>

                    <div class="md:col-span-2 flex gap-2">
                        <button type="submit"
                                class="w-full bg-[#243B53] border border-[#486581] text-white font-semibold text-xs uppercase px-4 py-3 rounded-xl hover:bg-[#334E68] transition-colors">
                            <i class="fa-solid fa-filter me-1"></i> Cari
                        </button>
                        @if(request('search') || request('kategori') || request('format'))
                            <a href="{{ route('media.download') }}"
                               class="inline-flex items-center justify-center px-3.5 py-3 rounded-xl border border-line text-snow/70 hover:text-white hover:border-white/30 text-xs text-decoration-none transition-colors"
                               title="Reset Filter">
                                <i class="fa-solid fa-rotate-left"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            @if ($categories->isNotEmpty())
                <div class="mt-5 pt-4 border-t border-line flex flex-wrap gap-2">
                    <a href="{{ route('media.download') }}"
                       class="font-mono text-xs px-3 py-1.5 rounded-lg border text-decoration-none transition-colors {{ !request('kategori') ? 'border-[#486581] text-[#829AB1] bg-[#243B53]/40' : 'border-line text-snow/60 hover:text-snow' }}">
                        SEMUA
                    </a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('media.download', array_filter(['kategori' => $cat, 'search' => request('search'), 'format' => request('format')])) }}"
                           class="font-mono text-xs px-3 py-1.5 rounded-lg border text-decoration-none transition-colors {{ request('kategori') == $cat ? 'border-[#486581] text-[#829AB1] bg-[#243B53]/40' : 'border-line text-snow/60 hover:text-snow' }}">
                            {{ strtoupper($cat) }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Download Grid -->
        @if ($data->isEmpty())
            <div class="bg-surface border border-line rounded-2xl p-12 text-center font-mono text-xs text-snow/50 io">
                <i class="fa-solid fa-folder-open text-3xl text-snow/30 mb-3 block"></i>
                BELUM ADA DOKUMEN YANG TERSEDIA UNTUK DIUNDUH
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 io">
                @foreach ($data as $item)
                    @php
                        $meta = $item->file_meta;
                    @endphp
                    <div class="bg-surface border border-line rounded-2xl p-6 hover:border-[#486581] transition-all flex flex-col justify-between group shadow-lg">
                        <div>
                            <!-- Top Row: File Icon + Badges -->
                            <div class="flex items-start justify-between gap-3 mb-4">
                                <div class="w-12 h-12 rounded-xl bg-[#243B53]/30 border border-[#486581]/50 flex items-center justify-center text-[#829AB1] text-xl shrink-0">
                                    <i class="{{ $meta['icon'] }}"></i>
                                </div>
                                <div class="flex flex-wrap justify-end gap-1.5">
                                    <span class="px-2.5 py-1 rounded-md bg-white/[0.06] border border-white/10 font-mono text-[10px] text-[#829AB1] uppercase">
                                        {{ strtoupper($item->ekstensi ?: 'FILE') }}
                                    </span>
                                    <span class="px-2.5 py-1 rounded-md bg-[#243B53]/40 border border-[#486581]/40 font-mono text-[10px] text-white/80 uppercase">
                                        {{ $item->kategori ?: 'Umum' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Optional thumbnail if image -->
                            @if ($item->isImage())
                                <a href="{{ asset('dokumen/download/' . $item->file) }}" target="_blank" class="block mb-4 rounded-xl overflow-hidden border border-white/10 h-36 bg-ground">
                                    <img src="{{ asset('dokumen/download/' . $item->file) }}"
                                         alt="{{ $item->judul }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                         loading="lazy">
                                </a>
                            @endif

                            <!-- Title & Description -->
                            <h3 class="text-lg font-semibold text-white mb-2 group-hover:text-[#829AB1] transition-colors leading-snug">
                                {{ $item->judul }}
                            </h3>
                            @if ($item->keterangan)
                                <p class="text-xs text-neutral-400 leading-relaxed mb-4">
                                    {{ $item->keterangan }}
                                </p>
                            @endif
                        </div>

                        <div>
                            <!-- Meta Info -->
                            <div class="border-t border-white/10 pt-3 mb-4 flex flex-wrap items-center justify-between gap-2 font-mono text-[11px] text-neutral-400">
                                <span>
                                    <i class="fa-solid fa-hard-drive me-1 text-[#829AB1]"></i>{{ $item->formatted_size }}
                                </span>
                                <span>
                                    <i class="fa-regular fa-calendar me-1 text-[#829AB1]"></i>{{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}
                                </span>
                                <span>
                                    <i class="fa-solid fa-download me-1 text-[#829AB1]"></i>{{ $item->jumlah_download }}x
                                </span>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center gap-2">
                                <a href="{{ route('media.download.file', $item->id) }}"
                                   class="flex-1 inline-flex items-center justify-center gap-2 bg-[#243B53] border border-[#486581] text-white text-xs font-semibold uppercase tracking-wide px-4 py-2.5 rounded-xl hover:bg-[#334E68] transition-all text-decoration-none">
                                    <i class="fa-solid fa-download"></i>
                                    <span>Download</span>
                                </a>

                                @if ($item->isImage() || $item->isPdf())
                                    <a href="{{ asset('dokumen/download/' . $item->file) }}"
                                       target="_blank"
                                       class="inline-flex items-center justify-center px-3.5 py-2.5 rounded-xl border border-white/15 bg-white/[0.04] text-neutral-300 hover:text-white hover:border-[#486581] transition-all text-xs text-decoration-none"
                                       title="Lihat File">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
