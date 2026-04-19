<!-- resources/views/mou/edit.blade.php -->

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
                            <h2>Edit MOU</h2>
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

                        <form action="{{ route('mou.update', $mou->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label for="tanggal">Tanggal:</label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ $mou->tanggal }}" required>
                            </div>
                            <div class="form-group">
                                <label for="ket">Keterangan:</label>
                                <textarea class="form-control" id="ket" name="ket" rows="3" required>{{ $mou->ket }}</textarea>
                            </div>
                            <div class="form-group">
                                <label for="berkas">Berkas (PDF/DOC/DOCX):</label>
                                <input type="file" class="form-control-file" id="berkas" name="berkas" accept=".pdf,.doc,.docx">
                            </div>
                            <button type="submit" class="btn btn-primary">Perbarui</button>
                            <a href="{{ route('mou.index') }}" class="btn btn-secondary">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- End Container fluid  -->
@endsection
