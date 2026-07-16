<div class="card">
    <div class="card-body">
        <div class="mb-3">
            <label class="form-label">
                Judul Beasiswa
            </label>
            <input
                type="text"
                name="title"
                class="form-control @error('title') is-invalid @enderror"
                value="{{ old('title', $scholarship->title ?? '') }}">
            @error('title')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">
                Thumbnail
            </label>
            @if(isset($scholarship) && $scholarship->thumbnail)
                <div class="mb-3">
                    <img
                        src="{{ asset('storage/'.$scholarship->thumbnail) }}"
                        class="img-thumbnail"
                        style="max-width:250px;">
                </div>
            @endif
            <input
                type="file"
                name="thumbnail"
                class="form-control">
            <small class="text-muted">
                Format: JPG, JPEG, PNG (maks. 2 MB)
            </small>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Kategori
            </label>
            <select
                name="category"
                class="form-select">
                <option
                    value="full-scholarship"
                    {{ old('category', $scholarship->category ?? '')=='full-scholarship' ? 'selected' : '' }}>
                    Full Scholarship
                </option>
                <option
                    value="partial-scholarship"
                    {{ old('category', $scholarship->category ?? '')=='partial-scholarship' ? 'selected' : '' }}>
                    Partial Scholarship
                </option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Deskripsi
            </label>
            <textarea
                name="description"
                rows="5"
                class="form-control">{{ old('description', $scholarship->description ?? '') }}</textarea>
        </div>

        <div class="row">
            <div class="col-md-6">
                <label>
                    Minimum IPK
                </label>
                <input
                    type="number"
                    step="0.01"
                    name="minimum_gpa"
                    class="form-control"
                    value="{{ old('minimum_gpa', $scholarship->minimum_gpa ?? '') }}">
            </div>
            <div class="col-md-6">
                <label>
                    Kuota
                </label>

                <input
                    type="number"
                    name="quota"
                    class="form-control"
                    value="{{ old('quota', $scholarship->quota ?? '') }}">
            </div>
        </div>

        <br>

        <div class="mb-3">
            <label>
                Biaya Pendaftaran
            </label>
            <input
                type="number"
                name="registration_fee"
                class="form-control"
                value="{{ old('registration_fee', $scholarship->registration_fee ?? '') }}">
        </div>

        <div class="row">
            <div class="col-md-4">
                <label>
                    Nama Bank
                </label>
                <input
                    type="text"
                    name="bank_name"
                    class="form-control"
                    value="{{ old('bank_name', $scholarship->bank_name ?? '') }}">
            </div>
            <div class="col-md-4">
                <label>
                    Nomor Rekening
                </label>
                <input
                    type="text"
                    name="account_number"
                    class="form-control"
                    value="{{ old('account_number', $scholarship->account_number ?? '') }}">
            </div>
            <div class="col-md-4">
                <label>
                    Atas Nama
                </label>
                <input
                    type="text"
                    name="account_name"
                    class="form-control"
                    value="{{ old('account_name', $scholarship->account_name ?? '') }}">
            </div>
        </div>

        <br>

        <div class="row">
            <div class="col-md-6">
                <label>
                    Tanggal Dibuka
                </label>
                <input
                    type="date"
                    name="registration_start"
                    class="form-control"
                    value="{{ old('registration_start', $scholarship->registration_start ?? '') }}">
            </div>
            <div class="col-md-6">
                <label>
                    Tanggal Ditutup
                </label>

                <input
                    type="date"
                    name="registration_end"
                    class="form-control"
                    value="{{ old('registration_end', $scholarship->registration_end ?? '') }}">
            </div>
        </div>

        <br>

        <div class="mb-3">
            <label>
                Status
            </label>
            <select
                name="status"
                class="form-select">
                <option
                    value="open"
                    {{ old('status', $scholarship->status ?? '')=='open' ? 'selected' : '' }}>

                    Open
                </option>
                <option
                    value="closed"
                    {{ old('status', $scholarship->status ?? '')=='closed' ? 'selected' : '' }}>
                    Closed
                </option>
            </select>
        </div>
    </div>
</div>
