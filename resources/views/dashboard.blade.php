{{-- <!-- resources/views/dashboard.blade.php -->

@extends('layout.apps')
@section('content')

    <!-- Container fluid  -->
    <!-- ============================================================== -->
    <div class="container-fluid">
        <!-- ============================================================== -->
        <!-- Start Page Content -->
        <!-- ============================================================== -->
        <div class="row">
            <div class="col-md-6 col-lg-4">
                <div class="card bg-c-blue order-card">
                    <div class="card-block">
                        <h6 class="m-b-20">Jumlah SK</h6>
                        <h2 class="text-right"><i class="ti-clipboard"></i> {{ $skCount }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card bg-c-yellow order-card">
                    <div class="card-block">
                        <h6 class="m-b-20">Jumlah MOU</h6>
                        <h2 class="text-right"><i class="ti-clipboard"></i> {{ $mouCount }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card bg-c-green order-card">
                    <div class="card-block">
                        <h6 class="m-b-20">Jumlah Surat Masuk</h6>
                        <h2 class="text-right"><i class="ti-email"></i> {{ $suratMasukCount }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card bg-c-pink order-card">
                    <div class="card-block">
                        <h6 class="m-b-20">Jumlah Surat Keluar</h6>
                        <h2 class="text-right"><i class="ti-export"></i> {{ $suratKeluarCount }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card bg-c-lite-green order-card">
                    <div class="card-block">
                        <h6 class="m-b-20">Jumlah User</h6>
                        <h2 class="text-right"><i class="ti-user"></i> {{ $userCount }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- End PAge Content -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Container fluid  -->

@endsection --}}



@extends('layout.apps')
@section('content') <div class="container">
    <div class="card">
        <div class="card-body">
            <h2>Halo, {{Auth::user()->name}}</h2>
            <p>Selamat datang di aplikasi Arsip Surat Geopark Rinjani, aplikasi ini dibuat untuk mempermudah dalam mengelola surat masuk, surat keluar, SK, dan MOU.</p>
        </div>
    </div>
</div>
    <div class="container">
        <div class="card-group">
            <div class="card border-right">
                <div class="card-body">
                    <div class="d-flex d-lg-flex d-md-block align-items-center">
                        <div>
                            <div class="d-inline-flex align-items-center">
                                <h2 class="text-dark mb-1 font-weight-medium">{{ $userCount }}</h2>
                                
                            </div>
                            <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">User</h6>
                        </div>
                        <div class="ml-auto mt-md-3 mt-lg-0">
                            <span class="opacity-7 text-muted"><i data-feather="user-plus"></i></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card border-right">
                <div class="card-body">
                    <div class="d-flex d-lg-flex d-md-block align-items-center">
                        <div>
                            <h2 class="text-dark mb-1 font-weight-medium">{{ $suratMasukCount }}</h2>
                            <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Surat Masuk
                            </h6>
                        </div>
                        <div class="ml-auto mt-md-3 mt-lg-0">
                            <span class="opacity-7 text-muted"><i class="far fa-folder"></i></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card border-right">
                <div class="card-body">
                    <div class="d-flex d-lg-flex d-md-block align-items-center">
                        <div>
                            <h2 class="text-dark mb-1 font-weight-medium">{{ $suratKeluarCount }}</h2>
                            <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Surat Keluar
                            </h6>
                        </div>
                        <div class="ml-auto mt-md-3 mt-lg-0">
                            <span class="opacity-7 text-muted"><i class="far fa-folder-open"></i></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card border-right">
                <div class="card-body">
                    <div class="d-flex d-lg-flex d-md-block align-items-center">
                        <div>
                            <h2 class="text-dark mb-1 font-weight-medium">{{ $skCount }}</h2>
                            <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">SK
                            </h6>
                        </div>
                        <div class="ml-auto mt-md-3 mt-lg-0">
                            <span class="opacity-7 text-muted"><i  class="far fa-file-alt"></i></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card border-right">
                <div class="card-body">
                    <div class="d-flex d-lg-flex d-md-block align-items-center">
                        <div>
                            <h2 class="text-dark mb-1 font-weight-medium">{{ $lhkCount }}</h2>
                            <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">LHK
                            </h6>
                        </div>
                        <div class="ml-auto mt-md-3 mt-lg-0">
                            <span class="opacity-7 text-muted"><i  class="far fa-file-alt"></i></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card border-right">
                <div class="card-body">
                    <div class="d-flex d-lg-flex d-md-block align-items-center">
                        <div>
                            <h2 class="text-dark mb-1 font-weight-medium">{{ $mouCount }}</h2>
                            <h6 class="text-muted font-weight-normal mb-0 w-100 text-truncate">Mou
                            </h6>
                        </div>
                        <div class="ml-auto mt-md-3 mt-lg-0">
                            <span class="opacity-7 text-muted"><i class="far fa-comment-alt"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
   
@endsection
