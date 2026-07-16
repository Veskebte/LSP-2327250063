@extends('layouts.admin')

@section('title', 'Edit Pengumuman')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.announcements.update', $announcement->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Judul</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $announcement->title) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Pengumuman</label>
                <textarea name="content" rows="6" class="form-control">{{ old('content', $announcement->content) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="published" {{ $announcement->status == 'published' ? 'selected' : '' }}>Aktif</option>
                    <option value="draft" {{ $announcement->status == 'draft' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('admin.announcements.index') }}" class="btn btn-secondary">← Kembali</a>
        </form>
    </div>
</div>
@endsection
