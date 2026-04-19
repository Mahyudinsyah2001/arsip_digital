<!-- resources/views/surat_keluar/show.blade.php -->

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
                            <h2>Detail Surat Keluar</h2>
                        </div>
                        <hr>

                        <div class="form-group">
                            <label for="penerima">Penerima:</label>
                            <p>{{ $suratKeluar->penerima }}</p>
                        </div>
                        <div class="form-group">
                            <label for="tanggal">Tanggal:</label>
                            <p>{{ $suratKeluar->tanggal }}</p>
                        </div>
                        <div class="form-group">
                            <label for="telp">Telepon:</label>
                            <p>{{ $suratKeluar->telp }}</p>
                        </div>
                        <div class="form-group">
                            <label for="tujuan">Tujuan:</label>
                            <p>{{ $suratKeluar->tujuan }}</p>
                        </div>
                        <div class="form-group">
                            <label for="berkas">Berkas:</label>
                            <a href="{{ route('surat-keluar.downloadberkas', $suratKeluar->id) }}" class="btn btn-success"><i class="fa fa-download"></i> Unduh Berkas</a>
                        </div>
                        <div class="form-group">
                            <label for="ttd">Tanda Tangan:</label>
                            <a href="{{ route('surat-keluar.downloadttd', $suratKeluar->id) }}" class="btn btn-success"><i class="fa fa-download"></i> Unduh Tanda Tangan</a>
                        </div>
                        <a href="{{ route('surat-keluar.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- End Container fluid  -->
@endsection
