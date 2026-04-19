<!-- resources/views/surat_masuk/index.blade.php -->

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
                            <h2>Daftar Surat Masuk</h2>
                        </div>
                        <hr>
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                            <div class="table-responsive">

                           
                        <table class="table" id="datatable">
                            <thead>
                                <tr>
                                    <th>No. Surat</th>
                                    <th>Masuk</th>
                                    <th>Perihal</th>
                                    <th>Penerima</th>
                                    <th>Pengirim</th>
                                    <th>Berkas</th>
                                    <th>Tanda Tangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($suratMasuks as $suratMasuk)
                                    <tr>
                                        <td>{{ $suratMasuk->no_surat }}</td>
                                        <td>{{ $suratMasuk->masuk }}</td>
                                        <td>{{ $suratMasuk->perihal }}</td>
                                        <td>{{ $suratMasuk->penerima }}</td>
                                        <td>{{ $suratMasuk->pengirim }}</td>
                                        <td>
                                            <a href="{{ route('surat-masuk.downloadberkas', $suratMasuk->id) }}" class="btn btn-success"><i class="fa fa-download"></i></a>
                                        </td>
                                        <td>
                                            <a href="{{ route('surat-masuk.downloadttd', $suratMasuk->id) }}" class="btn btn-success"><i class="fa fa-download"></i></a>
                                        </td>
                                        <td class="d-flex">
                                            @if (Auth::user()->role == 'admin')
                                            <a href="{{ route('surat-masuk.edit', $suratMasuk->id) }}" class="btn btn-primary mx-1"><i class="fa fa-edit"></i></a>
                                                
                                            <form action="{{ route('surat-masuk.destroy', $suratMasuk->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger mx-1"><i class="fa fa-trash"></i></button>
                                            </form>
                                            @endif
                                            <a href="{{ route('surat-masuk.show', $suratMasuk->id) }}" class="btn btn-info mx-1"><i class="fa fa-eye"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                        <a href="{{ route('surat-masuk.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Surat Masuk Baru</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- End Container fluid  -->
@endsection
