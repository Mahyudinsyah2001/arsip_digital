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
                            <h2>Daftar LHK</h2>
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
                                    <th>Nama</th>
                                    <th>Tahun</th>
                                    <th>Bidang</th>
                                    <th>Status</th>
                                    <th>Berkas</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lhks as $lhk)
                                    <tr>
                                        <td>{{ $lhk->nama }}</td>
                                        <td>{{ $lhk->tahun }}</td>
                                        <td>{{ $lhk->bidang }}</td>
                                        <td>{{ $lhk->status }}</td>
                                        <td>
                                            <a href="{{ route('lhk.download', $lhk->id) }}" class="btn btn-success"><i class="fa fa-download"></i></a>
                                        </td>
                                        <td class="d-flex">
                                            @if (Auth::user()->role == 'admin')
                                                
                                            <a href="{{ route('lhk.edit', $lhk->id) }}" class="btn btn-primary mx-1"><i class="fa fa-edit"></i></a>
                                            <form action="{{ route('lhk.destroy', $lhk->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger mx-1"><i class="fa fa-trash"></i></button>
                                            </form>
                                            @endif
                                            <a href="{{ route('lhk.show', $lhk->id) }}" class="btn btn-info mx-1"><i class="fa fa-eye"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                        <a href="{{ route('lhk.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Buat LHK Baru</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- End Container fluid  -->
@endsection
