<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>A4</title>

    <!-- Normalize or reset CSS with your favorite library -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/7.0.0/normalize.min.css">

    <!-- Load paper.css for happy printing -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/paper-css/0.4.1/paper.css">

    <!-- Set page size here: A5, A4 or A3 -->
    <!-- Set also "landscape" if you need -->
    <style>
        @page {
            size: A4;
            margin: 10mm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
        }

        #title {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 18px;
            font-weight: bold;
            line-height: 1.6;
        }

        .tabledatakaryawan {
            margin-top: 40px;
        }

        .tabeldatakaryawan tr td {
            padding: 5px;
        }

        .tabelpresensi {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            text-align: center;
        }

        .tabelpresensi th {
            border: 1px solid #131212;
            padding: 8px;
            background-color: #dbdbdb;
        }

        .tabelpresensi td {
            border: 1px solid #131212;
            padding: 6px;
            font-size: 12px;
            vertical-align: middle;
        }

        .foto {
            width: 45px;
            height: 35px;
            object-fit: cover;
            border-radius: 4px;
        }

        .keterangan-terlambat {
            color: red;
            font-weight: bold;
        }

        .keterangan-tepat {
            color: green;
            font-weight: bold;
        }
    </style>
</head>

<body class="A4">
    <section class="sheet padding-10mm">

        <table style="width: 100%; border-bottom: 2px solid #000; padding-bottom: 10px;">
            <tr>
                <td style="width: 110px;">
                    <img src="{{ asset('assets/img/logo-kabupaten-sukabumi.png') }}" width="100" height="120" alt="">
                </td>
                <td style="text-align: center;">
                    <span id="title">
                        LAPORAN PRESENSI KARYAWAN<br>
                        KANTOR KECAMATAN KADUDAMPIT<br>
                        {{ strtoupper('PADA BULAN ' . $namabulan[$bulan] . ' ' . $tahun) }}<br>
                    </span>
                    <span style="font-size: 12px; font-style: italic; color: #555;">
                        Gede Pangrango, Kec. Kadudampit, Kabupaten Sukabumi, Jawa Barat 43153
                    </span>
                </td>
            </tr>
        </table>

        <table class="tabeldatakaryawan">
            <tr>
                <td rowspan="6">
                    @php
                        $path = Storage::url('uploads/karyawan/' . $karyawan->foto);
                    @endphp
                    <img src="{{ url($path) }}" alt="" width="120px" height="150" style="border: 1px solid #ccc;">
                </td>
                <td>NIK</td>
                <td>:</td>
                <td>{{ $karyawan->nik }}</td>
            </tr>
            <tr>
                <td>Nama Karyawan</td>
                <td>:</td>
                <td>{{ $karyawan->nama_lengkap }}</td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>:</td>
                <td>{{ $karyawan->jabatan }}</td>
            </tr>
            <tr>
                <td>Departement</td>
                <td>:</td>
                <td>{{ $karyawan->nama_dept }}</td>
            </tr>
            <tr>
                <td>No. HP</td>
                <td>:</td>
                <td>{{ $karyawan->no_hp }}</td>
            </tr>
        </table>

        <table class="tabelpresensi">
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Foto Masuk</th>
                <th>Jam Pulang</th>
                <th>Foto Pulang</th>
                <th>Keterangan</th>
            </tr>
            @foreach ($presensi as $d)
                @php
                    $path_in = Storage::url('uploads/absensi/' . $d->foto_in);
                    $path_out = Storage::url('uploads/absensi/' . $d->foto_out);
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ date('d-m-Y', strtotime($d->tgl_presensi)) }}</td>
                    <td>{{ $d->jam_in }}</td>
                    <td><img src="{{ url($path_in) }}" alt="Foto Masuk" class="foto"></td>
                    <td>{{ $d->jam_out != null ? $d->jam_out : 'Belum Absen' }}</td>
                    <td>
                        @if ($d->jam_out != null)
                            <img src="{{ url($path_out) }}" alt="" class="foto">
                        @else
                            No Photo
                        @endif
                    </td>
                    <td>
                        @php
                            // Jam batas masuk yang ditentukan
                            $batas_waktu = strtotime('07:00');
                            $jam_masuk = strtotime($d->jam_in);

                            if ($jam_masuk > $batas_waktu) {
                                $selisih_detik = $jam_masuk - $batas_waktu;
                                $selisih_jam = floor($selisih_detik / 3600);
                                $selisih_menit = floor(($selisih_detik % 3600) / 60);
                            }
                        @endphp

                        @if ($jam_masuk > $batas_waktu)
                            <span class="keterangan-terlambat">
                                Terlambat
                                {{ $selisih_jam > 0 ? $selisih_jam . ' jam' : '' }}
                                {{ $selisih_menit > 0 ? $selisih_menit . ' menit' : '' }}
                            </span>
                        @else
                            <span class="keterangan-tepat">Tepat Waktu</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>

        <table width="100%" style="margin-top: 100px;">
    <tr>
        <td colspan="2" style="text-align: right;">
            Sukabumi, {{ date('d-m-Y') }}
        </td>
    </tr>
    <tr>
        <td style="text-align: center; vertical-align: bottom; height: 200px;">
            <u>WHO</u><br>
            <i><b>HRD Manager</b></i>
        </td>
        <td style="text-align: center; vertical-align: bottom; height: 200px;">
            <u>ArielMaullid</u><br>
            <i><b>Direktur</b></i>
        </td>
    </tr>
</table>


    </section>

</body>

</html>