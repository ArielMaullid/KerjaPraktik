<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Karyawan;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        $query = Karyawan::query();
        $query->select('karyawan.*', 'nama_dept');
        $query->join('departement', 'karyawan.kode_dept', '=', 'departement.kode_dept');
        $query->orderBy('nama_lengkap');

        if (!empty($request->nama_karyawan)) {
            $query->where('nama_lengkap', 'like', '%' . $request->nama_karyawan . '%');
        }

        if (!empty($request->kode_dept)) {
            $query->where('karyawan.kode_dept', $request->kode_dept);
        }

        $karyawan = $query->paginate(10);
        $departement = DB::table('departement')->get();

        return view('karyawan.index', compact('karyawan', 'departement'));
    }

    public function store(Request $request)
    {
        $nik = $request->nik;
        $nama_lengkap = $request->nama_lengkap;
        $jabatan = $request->jabatan;
        $no_hp = $request->no_hp;
        $kode_dept = $request->kode_dept;
        $password = Hash::make('123');
        if ($request->hasFile('foto')) {
            $foto = $nik . "." . $request->file('foto')->getClientOriginalExtension();
        } else {
            $foto = null;
        }

        try {
            $data = [
                'nik' => $nik,
                'nama_lengkap' => $nama_lengkap,
                'jabatan' => $jabatan,
                'no_hp' => $no_hp,
                'kode_dept' => $kode_dept,
                'foto' => $foto,
                'password' => $password
            ];

            $simpan = DB::table('karyawan')->insert($data);
            if ($simpan) {
                if ($request->hasFile('foto')) {
                    $folderPath = "public/uploads/karyawan/";
                    $request->file('foto')->storeAs($folderPath, $foto);
                }
                return Redirect::back()->with(['success' => 'Data Berhasil Disimpan']);
            }
        } catch (\Exception $e) {
            return Redirect::back()->with(['warning' => 'Data Gagal Disimpan']);
        }
    }

    // =====================================================
    // ✅ BAGIAN TAMBAHAN UNTUK FITUR IMPORT CSV
    // =====================================================
    public function importcsv(Request $request)
    {
        // Validasi file
        $request->validate([
            'file_csv' => 'required|mimes:csv,txt|max:2048',
        ]);

        try {
            $file = $request->file('file_csv');
            $path = $file->getRealPath();
            $handle = fopen($path, 'r');

            $header = true; // untuk melewati baris header (judul kolom)
            $jumlah_sukses = 0;
            $jumlah_gagal = 0;

            while (($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
                if ($header) {
                    $header = false;
                    continue;
                }

                // Pastikan kolom minimal sesuai urutan
                // nik, nama_lengkap, jabatan, no_hp, kode_dept
                if (count($data) < 5) {
                    $jumlah_gagal++;
                    continue;
                }

                $nik = trim($data[0]);
                $nama_lengkap = trim($data[1]);
                $jabatan = trim($data[2]);
                $no_hp = trim($data[3]);
                $kode_dept = trim($data[4]);
                $password = Hash::make('123');

                // Cek duplikasi NIK
                $cek = DB::table('karyawan')->where('nik', $nik)->first();
                if ($cek) {
                    $jumlah_gagal++;
                    continue;
                }

                $insert = [
                    'nik' => $nik,
                    'nama_lengkap' => $nama_lengkap,
                    'jabatan' => $jabatan,
                    'no_hp' => $no_hp,
                    'kode_dept' => $kode_dept,
                    'password' => $password,
                    'foto' => null,
                ];

                $simpan = DB::table('karyawan')->insert($insert);
                if ($simpan) {
                    $jumlah_sukses++;
                } else {
                    $jumlah_gagal++;
                }
            }

            fclose($handle);

            return Redirect::back()->with([
                'success' => "Import CSV selesai. Berhasil: $jumlah_sukses, Gagal: $jumlah_gagal"
            ]);
        } catch (\Exception $e) {
            return Redirect::back()->with([
                'warning' => 'Terjadi kesalahan saat memproses file CSV.'
            ]);
        }
    }

    public function edit(Request $request)
    {
        $nik = $request->nik;
        $departement = DB::table('departement')->get();
        $karyawan = DB::table('karyawan')->where('nik', $nik)->first();
        return view('karyawan.edit', compact('departement', 'karyawan'));
    }

    public function update($nik, Request $request)
    {
        $nik = $request->nik;
        $nama_lengkap = $request->nama_lengkap;
        $jabatan = $request->jabatan;
        $no_hp = $request->no_hp;
        $kode_dept = $request->kode_dept;
        $password = Hash::make('123');
        $old_foto = $request->old_foto;
        if ($request->hasFile('foto')) {
            $foto = $nik . "." . $request->file('foto')->getClientOriginalExtension();
        } else {
            $foto = $old_foto;
        }

        try {
            $data = [
                'nama_lengkap' => $nama_lengkap,
                'jabatan' => $jabatan,
                'no_hp' => $no_hp,
                'kode_dept' => $kode_dept,
                'foto' => $foto,
                'password' => $password
            ];

            $update = DB::table('karyawan')->where('nik', $nik)->update($data);
            if ($update) {
                if ($request->hasFile('foto')) {
                    $folderPath = "public/uploads/karyawan/";
                    $folderPathOld = "public/uploads/karyawan/" . $old_foto;
                    Storage::delete($folderPathOld);
                    $request->file('foto')->storeAs($folderPath, $foto);
                }
                return Redirect::back()->with(['success' => 'Data Berhasil Di Update']);
            }
        } catch (\Exception $e) {
            return Redirect::back()->with(['warning' => 'Data Gagal Di Update']);
        }
    }

    public function delete($nik)
    {
        $delete = DB::table('karyawan')->where('nik', $nik)->delete();
        if ($delete) {
            return Redirect::back()->with(['success' => 'Data Berhasil Dihapus']);
        } else {
            return Redirect::back()->with(['warning' => 'Data Gagal Dihapus']);
        }
    }
}
