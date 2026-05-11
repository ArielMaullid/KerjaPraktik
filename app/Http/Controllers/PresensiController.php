<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Hash;

class PresensiController extends Controller
{
    public function create()
    {
        $hariini = date("Y-m-d");
        $nik = Auth::guard('karyawan')->user()->nik;

        $cek = DB::table('presensi')
            ->where('tgl_presensi', $hariini)
            ->where('nik', $nik)
            ->count();

        return view('presensi.create', compact('cek'));
    }

    public function store(Request $request)
    {
        $nik = Auth::guard('karyawan')->user()->nik;
        $tgl_presensi = date("Y-m-d");
        $jam = date("H:i:s");

        $latitudekantor = -6.8462162;
        $longitudekantor = 106.9219122;

        $lokasi = $request->lokasi;
        $lokasiuser = explode(",", $lokasi);
        $latitudeuser = $lokasiuser[0];
        $longitudeuser = $lokasiuser[1];

        $jarak = $this->distance($latitudekantor, $longitudekantor, $latitudeuser, $longitudeuser);
        $radius = round($jarak['meters']);

        $image = $request->image;

        // Validasi input image base64
        if (!$image || !str_contains($image, ';base64,')) {
            echo "error|Gambar tidak valid|in";
            return;
        }

        $folderPath = 'public/uploads/absensi/';
        $formatName = $nik . '_' . $tgl_presensi;
        $image_parts = explode(";base64,", $image);

        if (count($image_parts) !== 2) {
            echo "error|Format gambar tidak sesuai|in";
            return;
        }

        $image_base64 = base64_decode($image_parts[1]);

        if ($radius > 5) {
            echo "error|Maaf Anda Berada Diluar Radius, Jarak Anda " . $radius . " Meter Dari Kantor";
        } else {
            $cek = DB::table('presensi')
                ->where('tgl_presensi', $tgl_presensi)
                ->where('nik', $nik)
                ->count();

            if ($cek > 0) {
                // Foto untuk jam_out
                $fileName = $formatName . '_out.png';
                $file = $folderPath . $fileName;

                $data_pulang = [
                    'jam_out' => $jam,
                    'foto_out' => $fileName,
                    'lokasi_out' => $lokasi
                ];

                $update = DB::table('presensi')->where('tgl_presensi', $tgl_presensi)->where('nik', $nik)->update($data_pulang);

                if ($update) {
                    echo "success|Terimakasih Sudah Bekerja|out";
                    Storage::put($file, $image_base64);
                } else {
                    echo 1;
                }
            } else {
                // Foto untuk jam_in
                $fileName = $formatName . '_in.png';
                $file = $folderPath . $fileName;

                // Absen masuk
                $data = [
                    'nik'           => $nik,
                    'tgl_presensi'  => $tgl_presensi,
                    'jam_in'        => $jam,
                    'foto_in'       => $fileName,
                    'lokasi_in'     => $lokasi
                ];

                $simpan = DB::table('presensi')->insert($data);

                if ($simpan) {
                    echo "success|Selamat Bekerja|in";
                    Storage::put($file, $image_base64);
                } else {
                    echo "error|Maaf gagal absen|in";
                }
            }
        }
    }

    //Menghitung Jarak
    function distance($lat1, $lon1, $lat2, $lon2)
    {
        $theta = $lon1 - $lon2;
        $miles = (sin(deg2rad($lat1)) * sin(deg2rad($lat2))) + (cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta)));
        $miles = acos($miles);
        $miles = rad2deg($miles);
        $miles = $miles * 60 * 1.1515;
        $feet = $miles * 5280;
        $yards = $feet / 3;
        $kilometers = $miles * 1.609344;
        $meters = $kilometers * 1000;
        return compact('meters');
    }

    public function editprofile()
    {
        $nik = Auth::guard('karyawan')->user()->nik; // Mengambil NIK dari pengguna yang sedang login
        $karyawan = DB::table('karyawan')->where('nik', $nik)->first(); // Mengambil data karyawan berdasarkan NIK
        return view('presensi.editprofile', compact('karyawan')); // Mengirim data karyawan ke view
    }

    public function updateprofile(Request $request)
    {
        $nik = Auth::guard('karyawan')->user()->nik; // Mengambil NIK dari pengguna yang sedang login
        $nama_lengkap = $request->nama_lengkap; // Mengambil nama lengkap dari request
        $no_hp = $request->no_hp; // Mengambil nomor HP dari request
        $karyawan = DB::table('karyawan')->where('nik', $nik)->first();

        // Handle foto upload atau gunakan yang sudah ada
        if ($request->hasFile('foto')) {
            // Menggunakan NIK sebagai nama file, sehingga akan menimpa foto lama
            $foto = $nik . '.' . $request->file('foto')->getClientOriginalExtension();

            // Hapus foto lama hanya jika nama file lama berbeda dengan yang baru (meskipun NIK-nya sama)
            // Namun, karena kita menggunakan NIK sebagai nama file baru, kita perlu
            // memastikan bahwa field 'foto' di database di-update.

            // Logika sederhana: hapus file lama yang namanya tersimpan di database
            // sebelum menyimpan file baru, untuk memastikan file lama yang sudah
            // tidak relevan benar-benar hilang (meskipun namanya mungkin sama).
            // Kita harus hati-hati agar tidak menghapus file yang baru saja kita simpan.

            // Perbaikan: Karena nama file baru akan selalu NIK.ext, jika ada foto lama
            // yang namanya berbeda, kita hapus dulu. Jika namanya sama, file akan ditimpa.
            if (!empty($karyawan->foto) && $karyawan->foto !== $foto) {
                // Hapus file dari disk 'public' di folder 'uploads/karyawan'
                Storage::disk('public')->delete('uploads/karyawan/' . $karyawan->foto);
            }

            // Upload foto baru ke folder 'uploads/karyawan' di disk 'public'
            // Jika nama file sama, file lama akan otomatis ditimpa oleh file baru.
            $request->file('foto')->storeAs('uploads/karyawan', $foto, 'public');
        } else {
            // Gunakan foto yang sudah ada jika tidak ada file foto baru yang diunggah
            $foto = $karyawan->foto;
        }

        // Update data yang akan disimpan
        if (empty($request->password)) {
            $data = [
                'nama_lengkap' => $nama_lengkap,
                'no_hp' => $no_hp,
                'foto' => $foto,
            ];
        } else {
            $password = Hash::make($request->password); // Hash password hanya jika disediakan
            $data = [
                'nama_lengkap' => $nama_lengkap,
                'no_hp' => $no_hp,
                'password' => $password, // Jika password disediakan, update password
                'foto' => $foto,
            ];
        }

        DB::table('karyawan')->where('nik', $nik)->update($data);
        return Redirect::back()->with(['success' => 'Data Berhasil Di Update']);
    }

    public function histori()
    {
        $namabulan = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
        return view('presensi.histori', compact('namabulan'));
    }

    public function gethistori(Request $request)
{
    $bulan = $request->bulan;
    $tahun = $request->tahun;
    $tanggal = $request->tanggal; // ← tambahan
    $nik = Auth::guard('karyawan')->user()->nik;

    // Jika user memilih tanggal, maka filter tanggal saja
    if ($tanggal) {
        $histori = DB::table('presensi')
            ->whereDate('tgl_presensi', $tanggal)
            ->where('nik', $nik)
            ->orderBy('tgl_presensi')
            ->get();

        return view('presensi.gethistori', compact('histori'));
    }

    // KODE ASLI ANDA (TIDAK DIUBAH)
    $histori = DB::table('presensi')
        ->whereRaw("MONTH(tgl_presensi) = " . $bulan . "")
        ->whereRaw("YEAR(tgl_presensi) = " . $tahun . "")
        ->where('nik', $nik)
        ->orderBy('tgl_presensi')
        ->get();

    return view('presensi.gethistori', compact('histori'));
}


    public function izin()
    {
        $nik = Auth::guard('karyawan')->user()->nik;
        $dataizin = DB::table('pengajuan_izin')->where('nik', $nik)->get();
        return view('presensi.izin', compact('dataizin'));
    }


    public function buatizin()
    {
        return view('presensi.buatizin');
    }

    public function storeizin(Request $request)
    {
        $nik = Auth::guard('karyawan')->user()->nik;
        $tgl_izin = $request->tgl_izin;
        $status = $request->status;
        $keterangan = $request->keterangan;

        $data = [
            'nik' => $nik,
            'tgl_izin' => $tgl_izin,
            'status' => $status,
            'keterangan' => $keterangan
        ];

        $simpan = DB::table('pengajuan_izin')->insert($data);

        if ($simpan) {
            return redirect('/presensi/izin')->with(['success' => 'Data Berhasil Disimpan']);
        } else {
            return redirect('/presensi/izin')->with(['error' => 'Data Gagal Disimpan']);
        }
    }

    public function profile()
    {
        return view('presensi.profile');
    }

    public function monitoring()
    {
        return view('presensi.monitoring');
    }

    public function getpresensi(Request $request)
    {
        $tanggal = $request->tanggal;
        $presensi = DB::table('presensi')
            ->select('presensi.*', 'nama_lengkap', 'nama_dept')
            ->join('karyawan', 'presensi.nik', '=', 'karyawan.nik')
            ->join('departement', 'karyawan.kode_dept', '=', 'departement.kode_dept')
            ->where('tgl_presensi', $tanggal)
            ->get();

        return view('presensi.getpresensi', compact('presensi'));
    }

    public function laporan()
    {
        $namabulan = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
        $karyawan = DB::table('karyawan')->orderBy('nama_lengkap')->get();
        return view('presensi.laporan', compact('namabulan', 'karyawan'));
    }

    public function cetaklaporan(Request $request)
    {
        $nik = $request->nik;
        $bulan = $request->bulan;
        $tahun = $request->tahun;

        $namabulan = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

        $karyawan = DB::table('karyawan')->where('nik', $nik)
            ->join('departement', 'karyawan.kode_dept', '=', 'departement.kode_dept')
            ->first();

        $presensi = DB::table('presensi')
            ->where('nik', $nik)
            ->whereRaw('MONTH(tgl_presensi) = ' . $bulan)
            ->whereRaw('YEAR(tgl_presensi) = ' . $tahun)
            ->orderBy('tgl_presensi')
            ->get();

        return view('presensi.cetaklaporan', compact('bulan', 'tahun', 'namabulan', 'karyawan', 'presensi'));
    }
}
