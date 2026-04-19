<!-- resources/views/surat_keluar/index.blade.php -->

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
                            <h2>Daftar Surat Keluar</h2>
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
                                    <th>Penerima</th>
                                    <th>Tanggal</th>
                                    <th>Telp</th>
                                    <th>Tujuan</th>
                                    <th>Berkas</th>
                                    <th>Tanda Tangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($suratKeluars as $suratKeluar)
                                    <tr>
                                        <td>{{ $suratKeluar->penerima }}</td>
                                        <td>{{ $suratKeluar->tanggal }}</td>
                                        <td>{{ $suratKeluar->telp }}</td>
                                        <td>{{ $suratKeluar->tujuan }}</td>
                                        <td>
                                            <a href="{{ route('surat-keluar.downloadberkas', $suratKeluar->id) }}" class="btn btn-success"><i class="fa fa-download"></i></a>
                                        </td>
                                        <td>
                                            <a href="{{ route('surat-keluar.downloadttd', $suratKeluar->id) }}" class="btn btn-success"><i class="fa fa-download"></i></a>
                                        </td>
                                        <td class="d-flex">
                                            @if (Auth::user()->role == 'admin')
                                                
                                            <a href="{{ route('surat-keluar.edit', $suratKeluar->id) }}" class="btn btn-primary mx-1"><i class="fa fa-edit"></i></a>
                                            <form action="{{ route('surat-keluar.destroy', $suratKeluar->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger mx-1"><i class="fa fa-trash"></i></button>
                                            </form>
                                            @endif
                                            <a href="{{ route('surat-keluar.show', $suratKeluar->id) }}" class="btn btn-info mx-1"><i class="fa fa-eye"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                        <a href="{{ route('surat-keluar.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Surat Keluar Baru</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- End Container fluid  -->
@endsection
