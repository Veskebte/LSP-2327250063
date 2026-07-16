@extends('layouts.admin')

@section('title','Tambah Beasiswa')

@section('content')
    <div class="container">
        <form
            action="{{ route('admin.scholarships.store') }}"
            method="POST"
            enctype="multipart/form-data">
            @csrf
            @include('admin.scholarships.form')
            <div class="d-flex flex-column-reverse flex-sm-row justify-content-between align-items-center gap-3 mt-4 pt-3 border-top">
                <a href="{{ route('admin.scholarships.index') }}" class="btn btn-light border px-4 py-2 rounded-3 shadow-sm w-100 w-sm-auto">
                    <i class="fa-solid fa-arrow-left me-2"></i> Kembali
                </a>
                <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm w-100 w-sm-auto">
                    <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Data Beasiswa
                </button>
            </div>
        </form>
    </div>
@endsection
