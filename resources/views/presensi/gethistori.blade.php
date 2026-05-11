@if ($histori->isEmpty())
    <div class="alert alert-outline-warning">
        Data Belum Ada
    </div>
@endif

@foreach ($histori as $d)
<ul class="listview image-listview">
    <li>
        <div class="item" style="display: flex; align-items: center; gap: 5px;">
            @php
            // Mendapatkan path gambar dari storage public untuk foto_in dan foto_out
            $path = Storage::url('uploads/absensi/' . $d->foto_in);
            $path_out = Storage::url('uploads/absensi/' . $d->foto_out);
            @endphp

            <img src="{{ url($path) }}" alt="image" class="image" style="max-width: 100px; border-radius: 10px;">

            <img src="{{ url($path_out) }}" alt="image_out" class="image" style="max-width: 100px; border-radius: 10px;">

            <div class="in">
                <div>
                    <b>{{ date('d-m-Y', strtotime($d->tgl_presensi)) }}</b><br>
                    {{-- <small class="text-muted">{{ $d->jabatan }}</small> --}}
                </div>
                {{-- jam_in: hijau jika <= 07:00, merah jika telat --}}
                <span class="badge {{ $d->jam_in <= "07:00" ? 'bg-success' : 'bg-danger' }}">
                    {{ $d->jam_in }}
                </span>

                {{-- jam_out: selalu merah --}}
                <span class="badge bg-danger">{{ $d->jam_out }}</span>
            </div>
        </div>
    </li>
</ul>
@endforeach
