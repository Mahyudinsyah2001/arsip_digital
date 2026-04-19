<!-- resources/views/surat_masuk/show.blade.php -->

@extends('layout.apps')
@section('content')

    <!-- Container fluid  -->
    <!-- ============================================================== -->
    <div class="container-fluid">
        <!-- ============================================================== -->
        <!-- Start Page Content -->
        <!-- ============================================================== -->
        <!-- basic table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title">
                            <h2>Detail Surat Masuk</h2>
                        </div>
                        <hr>

                        <div class="form-group">
                            <label for="no_surat">Nomor Surat:</label>
                            <p>{{ $suratMasuk->no_surat }}</p>
                        </div>
                        <div class="form-group">
                            <label for="masuk">Tanggal Masuk:</label>
                            <p>{{ $suratMasuk->masuk }}</p>
                        </div>
                        <div class="form-group">
                            <label for="perihal">Perihal:</label>
                            <p>{{ $suratMasuk->perihal }}</p>
                        </div>
                        <div class="form-group">
                            <label for="penerima">Penerima:</label>
                            <p>{{ $suratMasuk->penerima }}</p>
                        </div>
                        <div class="form-group">
                            <label for="pengirim">Pengirim:</label>
                            <p>{{ $suratMasuk->pengirim }}</p>
                        </div>
                        <div class="form-group">
                            <label for="berkas">Berkas:</label>
                            <a href="{{ route('surat-masuk.downloadberkas', $suratMasuk->id) }}" class="btn btn-success"><i class="fa fa-download"></i> Unduh Berkas</a>
                        </div>
                        <div class="form-group">
                            <label for="ttd">Tanda Tangan:</label>
                            <a href="{{ route('surat-masuk.downloadttd', $suratMasuk->id) }}" class="btn btn-success"><i class="fa fa-download"></i> Unduh Tanda Tangan</a>
                        </div>
                        <a href="{{ route('surat-masuk.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- End Container fluid  -->
@endsection
