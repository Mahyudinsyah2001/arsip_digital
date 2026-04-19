<!-- resources/views/surat_keluar/create.blade.php -->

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
                            <h2>Formulir Surat Keluar Baru</h2>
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

                        <form action="{{ route('surat-keluar.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="penerima">Penerima:</label>
                                <input type="text" class="form-control" id="penerima" name="penerima" required>
                            </div>
                            <div class="form-group">
                                <label for="tanggal">Tanggal:</label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                            </div>
                            <div class="form-group">
                                <label for="telp">Telepon:</label>
                                <input type="text" class="form-control" id="telp" name="telp" required>
                            </div>
                            <div class="form-group">
                                <label for="tujuan">Tujuan:</label>
                                <input type="text" class="form-control" id="tujuan" name="tujuan" required>
                            </div>
                            <div class="form-group">
                                <label for="berkas">Berkas (PDF/DOC/DOCX):</label>
                                <input type="file" class="form-control-file" id="berkas" name="berkas" accept=".pdf,.doc,.docx" required>
                            </div>
                            <div class="form-group">
                                <label for="ttd">Tanda Tangan (PNG/JPG/JPEG):</label>
                                <input type="file" class="form-control-file" id="ttd" name="ttd" accept=".png,.jpg,.jpeg" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan</button>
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
