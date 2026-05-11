@extends('layouts.presensi')

@section('header')
    <!-- App Header -->
    <div class="appHeader bg-primary text-light shadow-sm">
        <div class="left">
            <a href="javascript:;" class="headerButton goBack">
                <ion-icon name="chevron-back-outline"></ion-icon>
            </a>
        </div>
        <div class="pageTitle fw-bold">Profile</div>
        <div class="right"></div>
    </div>
    <!-- App Header -->
@endsection

@section('content')
    <div id="appCapsule">
        <div class="section text-center">
            <div class="avatar-section">
                @if(!empty(Auth::guard('karyawan')->user()->foto))
                    @php
                        $path = 'uploads/karyawan/' . Auth::guard('karyawan')->user()->foto;
                    @endphp
                    <img src="{{ Storage::url($path) }}" alt="Profile Picture" class="imaged rounded-circle profile-avatar">
                @else
                    <img src="{{ asset('assets/img/sample/avatar/avatar1.jpg') }}" alt="Profile Picture"
                        class="imaged rounded-circle profile-avatar">
                @endif
                <h3 class="mt-2 fw-bold">{{ Auth::guard('karyawan')->user()->nama_lengkap }}</h3>
            </div>
        </div>

        <div class="section mt-2">
            <div class="card small-card shadow-sm elegant-card">
                <div class="card-body">
                    <h5 class="card-title">Informasi Akun</h5>
                    <ul class="listview flush transparent no-line image-listview">
                        <li>
                            <div class="item">
                                <div class="in d-flex justify-content-between">
                                    <div class="fw-semibold">NIK</div>
                                    <span class="text-muted">{{ Auth::guard('karyawan')->user()->nik }}</span>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="item">
                                <div class="in d-flex justify-content-between">
                                    <div class="fw-semibold">No. Telepon</div>
                                    <span class="text-muted">{{ Auth::guard('karyawan')->user()->no_hp }}</span>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="item">
                                <div class="in d-flex justify-content-between">
                                    <div class="fw-semibold">Jabatan</div>
                                    <span class="text-muted">{{ Auth::guard('karyawan')->user()->jabatan }}</span>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="section mt-2">
            <div class="card small-card shadow-sm elegant-card">
                <div class="card-body">
                    <h5 class="card-title">Pengaturan</h5>
                    <ul class="listview flush transparent no-line image-listview">
                        <li>
                            <a href="{{ url('/editprofile') }}" class="item">
                                <div class="in d-flex justify-content-between align-items-center">
                                    <div class="fw-semibold">Edit Profile</div>
                                    <span class="text-primary"><ion-icon name="create-outline" size="large"></ion-icon></span>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

    <style>
        /* Avatar styling */
        .avatar-section {
            margin-top: 90px;
        }

        .profile-avatar {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border: 4px solid #ffffff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        /* Card Styling */
        .small-card .card-body {
            padding: 15px 18px;
        }

        .small-card .card-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 12px;
            color: #333;
        }

        .elegant-card {
            border-radius: 14px;
            overflow: hidden;
            border: none;
            background: #fff;
        }

        /* List styling */
        .listview .item .in {
            font-size: 14px;
            padding: 6px 0;
        }

        /* Responsiveness */
        @media (max-width: 576px) {
            .profile-avatar {
                width: 90px;
                height: 90px;
            }

            .small-card .card-title {
                font-size: 15px;
            }

            .listview .item .in {
                font-size: 13px;
            }
        }
    </style>
@endsection
