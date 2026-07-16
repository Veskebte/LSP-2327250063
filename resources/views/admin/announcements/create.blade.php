@extends('layouts.admin')

@section('title', 'Tambah Pengumuman')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.announcements.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Judul</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Pengumuman</label>
                <textarea name="content" rows="6" class="form-control">{{ old('content') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                </select>
            </div>

            <button class="btn btn-success">Simpan</button>
            <a href="{{ route('admin.announcements.index') }}" class="btn btn-secondary">← Kembali</a>
        </form>
    </div>
</div>
@endsection
