@extends('Partials.AdminDashboard')
@section('title', 'Edit Dokumen Download')

@section('content')
    <div class="container-xl min-vh-100">
        <div class="page-header d-print-none mb-5">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <div class="d-flex justify-content-between align-items-center">
                            <h2 class="page-title mt-3">
                                Pusat Download
                            </h2>

                            <nav aria-label="breadcrumb" class="ms-auto">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Home</a></li>
                                    <li class="breadcrumb-item"><a href="{{ route('admin.download.index') }}">Kelola Download</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Edit Dokumen</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <a href="{{ route('admin.download.index') }}" class="btn btn-primary ms-auto">
                        <i class="fa-solid fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.download.update', $find->id) }}" method="post" enctype="multipart/form-data">
                        @method('put')
                        @csrf
                        @include('admin.Download._form', ['find' => $find])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
