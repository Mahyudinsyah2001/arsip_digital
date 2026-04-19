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
                            <h2>Detail LHK</h2>
                        </div>
                        <hr>

                        <div>
                            <p><strong>Nama:</strong> {{ $lhk->nama }}</p>
                            <p><strong>Tahun:</strong> {{ $lhk->tahun }}</p>
                            <p><strong>Bidang:</strong> {{ $lhk->bidang }}</p>
                            <p><strong>Status:</strong> {{ $lhk->status }}</p>
                        </div>

                        <a href="{{ route('lhk.index') }}" class="btn btn-primary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- End Container fluid  -->
@endsection
