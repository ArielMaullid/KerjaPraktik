@extends('layouts.admin.tabler')
@section('content')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        Data Departement
                    </h2>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="page-body">
            <div class="container-xl">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        @if (Session::get('success'))
                                            <div class="alert alert-success">
                                                {{ Session::get('success') }}
                                            </div>
                                        @endif

                                        @if (Session::get('warning'))
                                            <div class="alert alert-warning">
                                                {{ Session::get('warning') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- ✅ Tombol Tambah Data & Import CSV -->
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                    <a href="#" class="btn btn-primary d-flex align-items-center" id="btnTambahDepartement">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="icon icon-tabler icon-tabler-plus me-1" width="22" height="22"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M12 5v14"></path>
                                            <path d="M5 12h14"></path>
                                        </svg>
                                        Tambah Data
                                    </a>
                                </div>
                                <!-- ✅ END Tombol Tambah Data & Import CSV -->

                                <div class="row mt-2">
                                    <div class="col-12">
                                        <form action="/departement" method="GET">
                                            <div class="row">
                                                <div class="col-10">
                                                    <div class="form-group">
                                                        <input type="text" name="nama_dept" id="nama_dept"
                                                            class="form-control" placeholder="Nama Departement"
                                                            value="{{ Request('nama_dept') }}">
                                                    </div>
                                                </div>

                                                <div class="col-2">
                                                    <div class="form-group">
                                                        <button type="submit" class="btn btn-primary">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                class="icon icon-tabler icons-tabler-outline icon-tabler-search">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                                                                <path d="M21 21l-6 -6" />
                                                            </svg>
                                                            Cari
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <div class="row mt-2">
                                    <div class="col-12">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Kode Departement</th>
                                                    <th>Nama Departement</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($departement as $d)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $d->kode_dept }}</td>
                                                        <td>{{ $d->nama_dept }}</td>
                                                        <td style="text-align:center;">
                                                            <div class="btn-group"
                                                                style="display:inline-flex; justify-content:center; align-items:center;">
                                                                <a href="#" class="edit btn btn-info btn-sm"
                                                                    kode_dept="{{ $d->kode_dept }}"
                                                                    style="width:36px; height:36px; display:flex; align-items:center; justify-content:center; padding:0; margin-right:5px;">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        class="icon icon-tabler icon-tabler-edit" width="24"
                                                                        height="24" viewBox="0 0 24 24" stroke-width="2"
                                                                        stroke="currentColor" fill="none" stroke-linecap="round"
                                                                        stroke-linejoin="round">
                                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                        <path
                                                                            d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                                                        <path
                                                                            d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                                                        <path d="M16 5l3 3" />
                                                                    </svg>
                                                                </a>
                                                                <form action="/departement/{{ $d->kode_dept }}/delete"
                                                                    method="POST" style="display:inline-block; margin:0;">
                                                                    @csrf
                                                                    <a class="btn btn-danger btn-sm delete-confirm"
                                                                        style="width:36px; height:36px; display:flex; align-items:center; justify-content:center; padding:0;">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            class="icon icon-tabler icon-tabler-trash-filled"
                                                                            width="24" height="24" viewBox="0 0 24 24"
                                                                            stroke-width="2" stroke="currentColor" fill="none"
                                                                            stroke-linecap="round" stroke-linejoin="round">
                                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                            <path
                                                                                d="M20 6a1 1 0 0 1 .117 1.993l-.117 .007h-.081l-.919 11a3 3 0 0 1 -2.824 2.995l-.176 .005h-8c-1.598 0 -2.904 -1.249 -2.992 -2.75l-.005 -.167l-.923 -11.083h-.08a1 1 0 0 1 -1.993 -.117l-.007 -.117h20z"
                                                                                stroke-width="0" fill="currentColor"></path>
                                                                            <path
                                                                                d="M14 2a2 2 0 0 1 2 2a1 1 0 0 1 -1.993 .117l-.007 -.117h-4a1 1 0 0 1 -1.993 -.117l-.007 -.117a2 2 0 0 1 1.85 -1.995l.15 -.005h4z"
                                                                                stroke-width="0" fill="currentColor"></path>
                                                                        </svg>
                                                                    </a>
                                                                </form>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ✅ Modal Tambah Data (tidak diubah) -->
    <div class="modal modal-blur fade" id="modal-inputdepartement" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Departement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="/departement/store" method="POST" id="frmDepartement">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="input-icon mb-3">
                                    <span class="input-icon-addon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-code-dots">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M15 12h.01" />
                                            <path d="M12 12h.01" />
                                            <path d="M9 12h.01" />
                                            <path d="M6 19a2 2 0 0 1 -2 -2v-4l-1 -1l1 -1v-4a2 2 0 0 1 2 -2" />
                                            <path d="M18 19a2 2 0 0 0 2 -2v-4l1 -1l-1 -1v-4a2 2 0 0 0 -2 -2" />
                                        </svg>
                                    </span>
                                    <input type="text" value="" id="nik" class="form-control" placeholder="Kode Dept"
                                        name="kode_dept">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="input-icon mb-3">
                                    <span class="input-icon-addon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-user">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                            <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                        </svg>
                                    </span>
                                    <input type="text" id="nama_dept" value="" class="form-control"
                                        name="nama_dept" placeholder="Nama Departement">
                                </div>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-12">
                                <div class="form-group">
                                    <button class="btn btn-primary w-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-brand-telegram">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M15 10l-4 4l6 6l4 -16l-18 7l4 2l2 6l3 -4" />
                                        </svg>
                                        Simpan
                                    </button>
                                </div>
                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

    {{-- Modal Edit --}}
    <div class="modal modal-blur fade" id="modal-editdepartement" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data Departement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="loadeditform">
                </div>
            </div>
        </div>
    </div>
    {{-- Modal edit end --}}
@endsection

@push('myscript')
    <script>
        $(function () {
            // ✅ Tombol tambah data (modal lama)
            $("#btnTambahDepartement").click(function () {
                $("#modal-inputdepartement").modal("show");
            });

            $(".edit").click(function () {
                var kode_dept = $(this).attr('kode_dept');
                $.ajax({
                    type: 'POST'
                    , url: '/departement/edit'
                    , cache: false
                    , data: {
                        _token: "{{ csrf_token() }}"
                        , kode_dept: kode_dept
                    },
                    success: function (respond) {
                        $("#loadeditform").html(respond);
                    }
                })
                $("#modal-editdepartement").modal("show");
            });

            $(".delete-confirm").click(function (e) {
                var form = $(this).closest('form');
                e.preventDefault();
                Swal.fire({
                    title: 'Apakah Anda Yakin Data Ini Mau Di Hapus ?',
                    text: 'Jika Ya Maka Data Akan Terhapus Permanent',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Hapus'
                }).then((result) => {
                    /* Read more about isConfirmed, isDenied below */
                    if (result.isConfirmed) {
                        form.submit();
                        Swal.fire(
                            'Deleted!',
                            'Data Berhasil Di Hapus',
                            'success'
                        )
                    }
                })
            });

            // ✅ Tombol import CSV (modal baru)
            $("#btnUploadCSV").click(function () {
                $("#modal-importcsv").modal("show");
            });

            // ✅ Validasi form tambah karyawan (tidak diubah)
            $("#frmKaryawan").submit(function () {
                var nik = $("#nik").val();
                var nama_lengkap = $("#nama_lengkap").val();
                var jabatan = $("#jabatan").val();
                var no_hp = $("#no_hp").val();
                var kode_dept = $("#kode_dept_create").val();

                if (nik == "") {
                    Swal.fire({
                        title: 'Warning!',
                        text: 'Nik Harus Diisi !',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    }).then(() => $("#nik").focus());
                    return false;
                } else if (nama_lengkap == "") {
                    Swal.fire({
                        title: 'Warning!',
                        text: 'Nama Harus Diisi !',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    }).then(() => $("#nama_lengkap").focus());
                    return false;
                } else if (jabatan == "") {
                    Swal.fire({
                        title: 'Warning!',
                        text: 'Jabatan Harus Diisi !',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    }).then(() => $("#jabatan").focus());
                    return false;
                } else if (no_hp == "") {
                    Swal.fire({
                        title: 'Warning!',
                        text: 'No.Hp Harus Diisi !',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    }).then(() => $("#no_hp").focus());
                    return false;
                } else if (kode_dept == "") {
                    Swal.fire({
                        title: 'Warning!',
                        text: 'Departement Harus Diisi !',
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    }).then(() => $("#kode_dept_create").focus());
                    return false;
                }
            });
        });
    </script>
@endpush