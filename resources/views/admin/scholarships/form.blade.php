<div class="mb-3">
<label>Judul Beasiswa</label>
<input type="text"
name="title"
class="form-control"
value="{{ old('title',$scholarship->title ?? '') }}">
</div>

<div class="mb-3">
<label>Kategori</label>
<input type="text"
name="category"
class="form-control"
value="{{ old('category',$scholarship->category ?? '') }}">
</div>

<div class="mb-3">
<label>Deskripsi</label>
<textarea
name="description"
class="form-control"
rows="4">{{ old('description',$scholarship->description ?? '') }}</textarea>
</div>

<div class="mb-3">
<label>Minimum IPK</label>
<input type="number"
step="0.01"
name="minimum_gpa"
class="form-control"
value="{{ old('minimum_gpa',$scholarship->minimum_gpa ?? '') }}">
</div>

<div class="mb-3">
<label>Kuota</label>
<input type="number"
name="quota"
class="form-control"
value="{{ old('quota',$scholarship->quota ?? '') }}">
</div>

<div class="mb-3">
<label>Biaya Pendaftaran</label>
<input type="number"
name="registration_fee"
class="form-control"
value="{{ old('registration_fee',$scholarship->registration_fee ?? '') }}">
</div>

<div class="mb-3">
<label>Nama Bank</label>
<input type="text"
name="bank_name"
class="form-control"
value="{{ old('bank_name',$scholarship->bank_name ?? '') }}">
</div>

<div class="mb-3">
<label>Nomor Rekening</label>
<input type="text"
name="account_number"
class="form-control"
value="{{ old('account_number',$scholarship->account_number ?? '') }}">
</div>

<div class="mb-3">
<label>Atas Nama</label>
<input type="text"
name="account_name"
class="form-control"
value="{{ old('account_name',$scholarship->account_name ?? '') }}">
</div>

<div class="mb-3">
<label>Tanggal Mulai</label>
<input type="date"
name="registration_start"
class="form-control"
value="{{ old('registration_start',$scholarship->registration_start ?? '') }}">
</div>

<div class="mb-3">
<label>Tanggal Berakhir</label>
<input type="date"
name="registration_end"
class="form-control"
value="{{ old('registration_end',$scholarship->registration_end ?? '') }}">
</div>

<div class="mb-3">
<label>Status</label>

<select
name="status"
class="form-select">

<option value="open"
{{ old('status',$scholarship->status ?? '')=='open'?'selected':'' }}>

Open

</option>

<option value="closed"
{{ old('status',$scholarship->status ?? '')=='closed'?'selected':'' }}>

Closed

</option>

</select>

</div>
