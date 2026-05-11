<?php
function selisih($jam_masuk, $jam_keluar): string
{
    list($h, $m, $s) = explode(separator: ":", string: $jam_masuk);
    $dtAwal = mktime($h, $m, $s, "1", "1", "1");
    list($h, $m, $s) = explode(separator: ":", string: $jam_keluar);
    $dtAkhir = mktime($h, $m, $s, "1", "1", "1");
    $dtSelisih = $dtAkhir - $dtAwal;
    $totalmenit = $dtSelisih / 60;
    $jam = explode(separator: ".", string: $totalmenit / 60);
    $sisamenit = ($totalmenit / 60) - $jam[0];
    $sisamenit2 = $sisamenit * 60;
    $jml_jam = $jam[0];
    return $jml_jam . ":" . round(num: $sisamenit2);
}
?>

@foreach ($presensi as $d)
    @php
        $foto_in = Storage::url('/uploads/absensi/' . $d->foto_in);
        $foto_out = Storage::url('/uploads/absensi/' . $d->foto_out);
    @endphp
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $d->nik }}</td>
        <td>{{ $d->nama_lengkap }}</td>
        <td>{{ $d->nama_dept }}</td>
        <td>{!! $d->jam_in == null ? '<span class="badge bg-danger">Belum Check-In</span>' : $d->jam_in !!}</td>
        <td>
            <img src="{{ url($foto_in) }}" class="foto" alt="Foto Masuk">
        </td>
        <td>{!! $d->jam_out == null ? '<span class="badge bg-danger">Belum Absen</span>' : $d->jam_out !!}</td>
        <td>
            @if ($d->jam_out != null)
                <img src="{{ url($foto_out) }}" class="foto" alt="Foto Pulang">
            @else
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-hourglass-high">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M6.5 7h11" />
                    <path d="M6 20v-2a6 6 0 1 1 12 0v2a1 1 0 0 1 -1 1h-10a1 1 0 0 1 -1 -1z" />
                    <path d="M6 4v2a6 6 0 1 0 12 0v-2a1 1 0 0 0 -1 -1h-10a1 1 0 0 0 -1 1z" />
                </svg>
            @endif
        </td>
        <td>
            @if ($d->jam_in > '07:00')
                @php
                    $jamterlambat = selisih('07:00:00', $d->jam_in);
                    list($j, $m) = explode(":", $jamterlambat);
                @endphp
                <span class="keterangan-terlambat">
                    Terlambat {{ $j }} jam {{ $m }} menit
                </span>
            @else
                <span class="keterangan-tepat">Tepat Waktu</span>
            @endif
        </td>
    </tr>
@endforeach

<style>
    table {
        width: 100%;
        border-collapse: collapse;
        text-align: center;
        margin-top: 10px;
    }

    th,
    td {
        border: 1px solid #131212;
        padding: 6px;
        vertical-align: middle;
        text-align: center;
        font-size: 12px;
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