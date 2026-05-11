@extends('layouts.presensi')

@section('header')
<!-- App Header -->
<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="javascript:;" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>
    <div class="pageTitle">Edit Profile</div>
    <div class="right"></div>
</div>
<!-- App Header -->
@endsection

@section('content')
<div class="row" style="margin-top:4rem">
    <div class="col">
        @php
        $messagesuccess = Session::get('success');
        $messageerror = Session::get('error');
        @endphp

        @if(Session::get('success'))
        <div class="alert alert-success toggle-alert">
            {{ $messagesuccess }}
        </div>
        @endif

        @if(Session::get('error'))
        <div class="alert alert-danger toggle-alert">
            {{ $messageerror }}
        </div>
        @endif
    </div>
</div>

<!-- FORM EDIT PROFILE -->
<form action="/presensi/{{ $karyawan->nik }}/updateprofile" method="POST" enctype="multipart/form-data" class="edit-profile-form">
    @csrf
    <div class="card profile-form-card">
        <div class="card-body">

            <!-- Nama Lengkap -->
            <div class="form-group mb-3">
                <label class="form-label">Nama Lengkap</label>
                <div class="input-wrapper">
                    <input type="text" class="form-control" value="{{ $karyawan->nama_lengkap }}" name="nama_lengkap" placeholder="Nama Lengkap" autocomplete="off">
                </div>
            </div>

            <!-- Nomor HP -->
            <div class="form-group mb-3">
                <label class="form-label">Nomor HP</label>
                <div class="input-wrapper">
                    <input type="text" class="form-control" value="{{ $karyawan->no_hp }}" name="no_hp" placeholder="No. HP" autocomplete="off">
                </div>
            </div>

            <!-- Password -->
            <div class="form-group mb-3">
                <label class="form-label">Password Baru (Kosongkan jika tidak diubah)</label>
                <div class="input-wrapper">
                    <input type="password" class="form-control" name="password" placeholder="Password" autocomplete="off">
                </div>
            </div>

            <!-- Upload Foto -->
            <div class="form-group mb-4">
                <label class="form-label mb-2">Unggah Foto Profil</label>
                <div class="custom-file-upload" id="fileUpload1">
                    <input type="file" name="foto" id="fileuploadInput" accept=".png, .jpg, .jpeg">
                    <label for="fileuploadInput" class="upload-label">
                        <ion-icon name="cloud-upload-outline"></ion-icon>
                        <p class="mt-1 mb-0">Tap to Upload Foto</p>
                    </label>
                </div>
            </div>

            <!-- Tombol Update -->
            <div class="form-group mt-4">
                <div class="input-wrapper">
                    <button type="submit" class="btn btn-primary btn-block update-button">
                        <ion-icon name="refresh-outline"></ion-icon>
                        Update Profile
                    </button>
                </div>
            </div>

        </div>
    </div>
</form>

<!-- STYLING -->
<style>
    body {
        background-color: #f0f2f5 !important;
    }

    .edit-profile-form {
        padding: 10px 15px 90px 15px; /* ada jarak bawah biar aman dari footer */
    }

    .profile-form-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    }

    .form-label {
        font-weight: 600;
        color: #495057;
        font-size: 0.9rem;
    }

    .form-control {
        border: 1px solid #dee2e6;
        border-radius: 10px;
        padding: 12px 15px;
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    .form-control:focus {
        border-color: #4c84ff;
        box-shadow: 0 0 0 0.2rem rgba(76, 132, 255, 0.25);
    }

    .custom-file-upload {
        display: block;
        padding: 12px;
        border: 2px dashed #a8a8a8;
        border-radius: 10px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        width: 70%;
        margin: 0 auto;
    }

    .custom-file-upload:hover {
        border-color: #4c84ff;
        background-color: #f5f8ff;
    }

    .custom-file-upload input[type="file"] {
        display: none;
    }

    .upload-label {
        display: block;
        font-size: 14px;
        color: #4c84ff;
        font-weight: 600;
    }

    .upload-label ion-icon {
        font-size: 1.5rem;
        display: block;
        margin-bottom: 5px;
    }

    .update-button {
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 1rem;
        padding: 12px 0;
        background-color: #4c84ff;
        box-shadow: 0 4px 15px rgba(76, 132, 255, 0.4);
    }

    .update-button:hover {
        background-color: #386ce8;
    }

    .update-button ion-icon {
        margin-right: 6px;
        vertical-align: middle;
    }

    .toggle-alert {
        border-radius: 10px;
        font-weight: 600;
        margin: 10px 15px;
        padding: 15px;
        opacity: 0.95;
    }
</style>
@endsection
