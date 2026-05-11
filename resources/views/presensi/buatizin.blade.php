@extends('layouts.presensi')
@section('header')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0-beta/css/materialize.min.css">
<style>
    .datepicker-modal {
        max-height: 430px !important;
    }

    .datepicker-date-display {
        background-color: #1E80FF !important;
    }
</style>

<!-- App Header -->
<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="javascript:;" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>
    <div class="pageTitle">Form Izin</div>
    <div class="right"></div>
</div>
@endsection

@section('content')
<div class="row" style="margin-top:70px">
    <div class="col s12">
        <form method="POST" action="/presensi/storeizin" id="frmizin">
            @csrf

            <div class="input-field">
                <input type="text" name="tgl_izin" id="tgl_izin" class="datepicker">
                <label for="tgl_izin">Tanggal</label>
            </div>

            <div class="input-field">
                <select name="status" id="status">
                    <option value="" disabled selected>Pilih Status</option>
                    <option value="i">Izin</option>
                    <option value="s">Sakit</option>
                </select>
                <label for="status">Status</label>
            </div>

            <div class="input-field">
                <textarea name="keterangan" id="keterangan" class="materialize-textarea" rows="5"></textarea>
                <label for="keterangan">Keterangan</label>
            </div>

            <button type="submit" class="btn blue waves-effect waves-light w-100">Kirim</button>
        </form>
    </div>
</div>
@endsection

@push('myscript')
<script>
    var currYear = (new Date()).getFullYear();

    $(document).ready(function() {
        $('.datepicker').datepicker({
            format: "yyyy-mm-dd",
            yearRange: [1928, currYear],
            maxDate: new Date(currYear, 11, 31)
        });

        $('select').formSelect();

        // Validasi SweetAlert
        $("#frmizin").submit(function() {
            var tgl_izin = $("#tgl_izin").val();
            var status = $("#status").val();
            var keterangan = $("#keterangan").val();

            if (tgl_izin === "") {
                Swal.fire({
                    title: 'Oops!',
                    text: 'Tanggal Harus Diisi',
                    icon: 'warning'
                });
                return false;
            } else if (status === null || status === "") {
                Swal.fire({
                    title: 'Oops!',
                    text: 'Status Harus Diisi',
                    icon: 'warning'
                });
                return false;
            } else if (keterangan.trim() === "") {
                Swal.fire({
                    title: 'Oops!',
                    text: 'Keterangan Harus Diisi',
                    icon: 'warning'
                });
                return false;
            }

            return true;
        });
    });
</script>
@endpush