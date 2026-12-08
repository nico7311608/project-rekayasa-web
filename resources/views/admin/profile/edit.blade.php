@extends('layouts.admin')
@section('title', 'Profil Perusahaan')
@section('content')
<div class="card shadow-sm"><div class="card-body">
<form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    @php
        $fields = [['name','Nama Usaha','text'],['address','Alamat','text'],['phone','No. Telepon / WhatsApp','text'],['email','Email','email'],['operational_hours','Jam Operasional','text']];
    @endphp
    @foreach ($fields as [$f, $label, $type])
    <div class="mb-3">
        <label class="form-label">{{ $label }}</label>
        <input type="{{ $type }}" name="{{ $f }}" value="{{ old($f, $profile->$f) }}" class="form-control @error($f) is-invalid @enderror">
        @error($f) <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    @endforeach
    @foreach ([['description','Deskripsi'],['vision','Visi'],['mission','Misi']] as [$f, $label])
    <div class="mb-3">
        <label class="form-label">{{ $label }}</label>
        <textarea name="{{ $f }}" rows="3" class="form-control @error($f) is-invalid @enderror">{{ old($f, $profile->$f) }}</textarea>
        @error($f) <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    @endforeach
    <div class="mb-3">
        <label class="form-label">Logo (jpg/png, maks 2 MB)</label>
        <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/png,image/jpeg">
        @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if ($profile->logo) <img src="{{ asset('storage/' . $profile->logo) }}" width="100" class="mt-2"> @endif
    </div>
    <button class="btn btn-primary">Simpan Perubahan</button>
</form></div></div>
@endsection
