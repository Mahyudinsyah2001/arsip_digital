<!-- resources/views/sk/index.blade.php -->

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
                            <h2>Daftar SK</h2>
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
                                    <th>No. SK</th>
                                    <th>Tanggal</th>
                                    <th>Keterangan</th>
                                    <th>Berkas</th>
                                    @if (Auth::user()->role == 'admin')
                                        
                                        <th>Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sks as $sk)
                                    <tr>
                                        <td>{{ $sk->no_sk }}</td>
                                        <td>{{ $sk->tanggal }}</td>
                                        <td>{{ $sk->ket }}</td>
                                        <td>
                                            <a href="{{ route('sk.download', $sk->id) }}" class="btn btn-success"><i class="fa fa-download"></i></a>
                                        </td>
                                        @if (Auth::user()->role == 'admin')
                                            
                                        <td class="d-flex">
                                            <a href="{{ route('sk.edit', $sk->id) }}" class="btn btn-primary mx-1"><i class="fa fa-edit"></i></a>
                                            <form action="{{ route('sk.destroy', $sk->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger mx-1"><i class="fa fa-trash"></i></button>
                                            </form>
                                        </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                        <a href="{{ route('sk.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah SK Baru</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- End Container fluid  -->
@endsection
