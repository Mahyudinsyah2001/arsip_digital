<!-- resources/views/surat_keluar/edit.blade.php -->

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
                            <h2>Edit Surat Keluar</h2>
                        </div>
                        <hr>
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Whoops!</strong> Ada masalah dengan input Anda.<br><br>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('surat-keluar.update', $suratKeluar->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label for="penerima">Penerima:</label>
                                <input type="text" class="form-control" id="penerima" name="penerima" value="{{ $suratKeluar->penerima }}" required>
                            </div>
                            <div class="form-group">
                                <label for="tanggal">Tanggal:</label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ $suratKeluar->tanggal }}" required>
                            </div>
                            <div class="form-group">
                                <label for="telp">Telepon:</label>
                                <input type="text" class="form-control" id="telp" name="telp" value="{{ $suratKeluar->telp }}" required>
                            </div>
                            <div class="form-group">
                                <label for="tujuan">Tujuan:</label>
                                <input type="text" class="form-control" id="tujuan" name="tujuan" value="{{ $suratKeluar->tujuan }}" required>
                            </div>
                            <div class="form-group">
                                <label for="berkas">Berkas (PDF/DOC/DOCX):</label>
                                <input type="file" class="form-control-file" id="berkas" name="berkas" accept=".pdf,.doc,.docx">
                            </div>
                            <div class="form-group">
                                <label for="ttd">Tanda Tangan (PNG/JPG/JPEG):</label>
                                <input type="file" class="form-control-file" id="ttd" name="ttd" accept=".png,.jpg,.jpeg">
                            </div>
                            <button type="submit" class="btn btn-primary">Perbarui</button>
                            <a href="{{ route('surat-keluar.index') }}" class="btn btn-secondary">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- End Container fluid  -->
@endsection
