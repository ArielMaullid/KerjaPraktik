@extends('layouts.presensi')
@section('content')

    <!-- Menambahkan CSS di dalam file Blade -->
    <style>
        .avatar-img {
            width: 65px;
            /* Ukuran gambar avatar yang lebih besar */
            height: 65px;
            /* Ukuran gambar avatar yang lebih besar */
            border-radius: 50%;
            /* Membuat gambar bulat */
            object-fit: cover;
            /* Memastikan gambar menutupi area tanpa mengubah proporsinya */
            margin-top: -8px;
            /* Mengatur margin atas agar avatar sedikit lebih ke atas */
        }
    </style>

    <div class="section" id="user-section">
        <div id="user-detail">
            <div class="avatar">
                @if(!empty(Auth::guard('karyawan')->user()->foto))
                    @php
                        // Menentukan path untuk foto berdasarkan NIK
                        $path = 'uploads/karyawan/' . Auth::guard('karyawan')->user()->foto;
                    @endphp
                    <img src="{{ Storage::url($path) }}" alt="avatar" class="avatar-img">
                @else
                    <img src="assets/img/sample/avatar/avatar1.jpg" alt="avatar" class="avatar-img">
                @endif
            </div>
            <div id="user-info">
                <h2 id="user-name">{{ Auth::guard('karyawan')->user()->nama_lengkap }}</h2>
                <span id="user-role">{{ Auth::guard('karyawan')->user()->jabatan }}</span>
            </div>
        </div>
    </div>

    <div class="section" id="menu-section">
        <div class="card">
            <div class="card-body text-center">
                <div class="list-menu">
                    <div class="item-menu text-center">
                        <div class="menu-icon">
                            <a href="/editprofile" class="green" style="font-size: 40px;">
                                <ion-icon name="person-sharp"></ion-icon>
                            </a>
                        </div>
                        <div class="menu-name">
                            <span class="text-center">Profil</span>
                        </div>
                    </div>
                    <div class="item-menu text-center">
                        <div class="menu-icon">
                            <a href="/presensi/izin" class="danger" style="font-size: 40px;">
                                <ion-icon name="calendar-number"></ion-icon>
                            </a>
                        </div>
                        <div class="menu-name">
                            <span class="text-center">Cuti</span>
                        </div>
                    </div>
                    <div class="item-menu text-center">
                        <div class="menu-icon">
                            <a href="/presensi/histori" class="warning" style="font-size: 40px;">
                                <ion-icon name="file-tray-full"></ion-icon>
                            </a>
                        </div>
                        <div class="menu-name">
                            <span class="text-center">Histori</span>
                        </div>
                    </div>
                    <div class="item-menu text-center">
                        <div class="menu-icon">
                            <a href="https://youtube.com" class="orange" style="font-size: 40px;">
                                <ion-icon name="location"></ion-icon>
                            </a>
                        </div>
                        <div class="menu-name">
                            Lokasi
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section mt-2" id="presence-section">
        <div class="todaypresence">
            <div class="row">
                <div class="col-6">
                    <div class="card gradasigreen">
                        <div class="card-body">
                            <div class="presencecontent">
                                <div class="iconpresence">
                                    @if ($presensihariini != null)
                                        @php
                                            $path = Storage::url('uploads/absensi/' . $presensihariini->foto_in);
                                        @endphp
                                        <img src="{{ url($path) }}" alt="" class="imaged w64">
                                    @else
                                        <ion-icon name="camera"></ion-icon>
                                    @endif
                                </div>
                                <div class="presencedetail">
                                    <h4 class="presencetitle">MASUK</h4>
                                    <span>{{ $presensihariini != null ? $presensihariini->jam_in : 'Belum Absen' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card gradasired">
                        <div class="card-body">
                            <div class="presencecontent">
                                <div class="iconpresence">
                                    @if ($presensihariini != null && $presensihariini->jam_out != null)
                                        @php
                                            $path = Storage::url('uploads/absensi/' . $presensihariini->foto_out);
                                        @endphp
                                        <img src="{{ url($path) }}" alt="" class="imaged w64">
                                    @else
                                        <ion-icon name="camera"></ion-icon>
                                    @endif
                                </div>
                                <div class="presencedetail">
                                    <h4 class="presencetitle">PULANG</h4>
                                    <span>{{ $presensihariini != null && $presensihariini->jam_out != null ? $presensihariini->jam_out : 'Belum Absen' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-3">
                <div class="card">
                    <div class="card-body text-center" style="padding: 12px 12px !important; line-height:0.8rem">
                        <span class="badge bg-danger"
                            style="position: absolute; top:3px; right:10px; font-size:0.6rem; z-index:999">
                            {{ $rekappresensi->jmlhadir ?? 0 }}
                        </span>
                        <ion-icon name="accessibility" style="font-size: 2rem;" class="text-primary mb-1"></ion-icon>
                        <br>
                        <span style="font-size: 0.8rem; font-weight: 500">HADIR</span>
                    </div>
                </div>
            </div>

            <div class="col-3">
                <div class="card">
                    <div class="card-body text-center" style="padding: 12px 12px !important; line-height:0.8rem">
                        <span class="badge bg-danger"
                            style="position: absolute; top:3px; right:10px; font-size:0.6rem; z-index:999">
                            {{ $rekapizin->jmlizin ?? 0 }}
                        </span>
                        <ion-icon name="reader" style="font-size: 2rem;" class="text-success mb-1"></ion-icon>
                        <br>
                        <span style="font-size: 0.8rem; font-weight: 500">IZIN</span>
                    </div>
                </div>
            </div>

            <div class="col-3">
                <div class="card">
                    <div class="card-body text-center" style="padding: 12px 12px !important; line-height:0.8rem">
                        <span class="badge bg-danger"
                            style="position: absolute; top:3px; right:10px; font-size:0.6rem; z-index:999">
                            {{ $rekapizin->jmlsakit ?? 0 }}
                        </span>
                        <ion-icon name="fitness" style="font-size: 2rem;" class="text-warning mb-1"></ion-icon>
                        <br>
                        <span style="font-size: 0.8rem; font-weight: 500">SAKIT</span>
                    </div>
                </div>
            </div>

            <div class="col-3">
                <div class="card">
                    <div class="card-body text-center" style="padding: 12px 12px !important; line-height:0.8rem">
                        <span class="badge bg-danger"
                            style="position: absolute; top:3px; right:10px; font-size:0.6rem; z-index:999">
                            {{ $rekappresensi->jmlterlambat ?? 0 }}
                        </span>
                        <ion-icon name="alarm" style="font-size: 2rem;" class="text-danger mb-1"></ion-icon>
                        <br>
                        <span style="font-size: 0.8rem; font-weight: 500">TELAT</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="presencetab mt-2">
            <h3>Rekap Presensi Bulan {{ $namabulan[$bulanini] }} Tahun {{ $tahunini }}</h3>
            <div class="tab-pane fade show active" id="pilled" role="tabpanel">
                <ul class="nav nav-tabs style1" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#home" role="tab">
                            Bulan Ini
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#profile" role="tab">
                            Leaderboard
                        </a>
                    </li>
                </ul>
            </div>
            <div class="tab-content mt-2" style="margin-bottom:100px;">
                <div class="tab-pane fade show active" id="home" role="tabpanel">
                    <ul class="listview image-listview">
                        @forelse ($historibulanini as $d)
                            <li>
                                <div class="item">
                                    <div class="icon-box bg-primary">
                                        <ion-icon name="calendar-outline" role="img" aria-label="calendar outline"></ion-icon>
                                    </div>
                                    <div class="in">
                                        <div>
                                            {{ $d->tgl_presensi ? date("d-m-Y", strtotime($d->tgl_presensi)) : 'Tanggal tidak tersedia' }}
                                        </div>
                                        <span class="badge {{ $d->jam_in > "07:00" ? 'badge-danger' : 'badge-success' }}">
                                            {{ $d->jam_in }}
                                        </span>
                                        <span class="badge badge-danger">
                                            {{ $presensihariini != null && $d->jam_out != null ? $d->jam_out : 'Belum Absen' }}
                                        </span>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li>
                                <div class="item">
                                    <div class="icon-box bg-secondary">
                                        <ion-icon name="alert-circle-outline"></ion-icon>
                                    </div>
                                    <div class="in">
                                        <div>Tidak ada data presensi bulan ini.</div>
                                    </div>
                                </div>
                            </li>
                        @endforelse
                    </ul>
                </div>
                <div class="tab-pane fade" id="profile" role="tabpanel">
                    <ul class="listview image-listview">
                        @forelse ($leaderboard as $d)
                            <li>
                                <div class="item">
                                    <div class="icon-box bg-primary">
                                        <ion-icon name="person" role="img" aria-label="person outline"></ion-icon>
                                    </div>
                                    <div class="in">
                                        <div>
                                            <b>{{ $d->nama_lengkap }}</b><br>
                                            <small class="text-muted">{{ $d->jabatan }}</small>
                                        </div>
                                        <span class="badge {{ $d->jam_in > "07:00" ? 'bg-danger' : 'bg-success' }}">
                                            {{ $d->jam_in }}
                                        </span>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li>
                                <div class="item">
                                    <div class="icon-box bg-secondary">
                                        <ion-icon name="alert-circle-outline"></ion-icon>
                                    </div>
                                    <div class="in">
                                        <div>Belum ada yang absen hari ini.</div>
                                    </div>
                                </div>
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- * App Capsule -->
@endsection