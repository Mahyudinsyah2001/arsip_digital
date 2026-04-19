<!-- resources/views/surat_masuk/edit.blade.php -->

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
                            <h2>Edit Surat Masuk</h2>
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

                        <form action="{{ route('surat-masuk.update', $suratMasuk->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label for="no_surat">No. Surat:</label>
                                <input type="text" class="form-control" id="no_surat" name="no_surat" value="{{ $suratMasuk->no_surat }}" required>
                            </div>
                            <div class="form-group">
                                <label for="masuk">Tanggal Masuk:</label>
                                <input type="date" class="form-control" id="masuk" name="masuk" value="{{ $suratMasuk->masuk }}" required>
                            </div>
                            <div class="form-group">
                                <label for="perihal">Perihal:</label>
                                <input type="text" class="form-control" id="perihal" name="perihal" value="{{ $suratMasuk->perihal }}" required>
                            </div>
                            <div class="form-group">
                                <label for="penerima">Penerima:</label>
                                <input type="text" class="form-control" id="penerima" name="penerima" value="{{ $suratMasuk->penerima }}" required>
                            </div>
                            <div class="form-group">
                                <label for="pengirim">Pengirim:</label>
                                <input type="text" class="form-control" id="pengirim" name="pengirim" value="{{ $suratMasuk->pengirim }}" required>
                            </div>
                            <div class="form-group">
                                <label for="berkas">Berkas (PDF/DOC/DOCX):</label>
                                <input type="file" class="form-control-file" id="berkas" name="berkas" accept=".pdf,.doc,.docx">
                            </div>
                            <div class="form-group">
                                <label for="ttd">Tanda Tangan (PNG/JPG/JPEG):</label>
                                <input type="file" class="form-control-file" id="ttd" name="ttd" accept=".png,.jpg,.jpeg">
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Perbarui</button>
                            <a href="{{ route('surat-masuk.index') }}" class="btn btn-secondary"><i class="fa fa-times"></i> Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- End Container fluid  -->
@endsection
