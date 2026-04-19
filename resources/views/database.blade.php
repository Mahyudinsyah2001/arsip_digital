
@extends('layout.apps')
@section('content') <div class="container">

    <div class="container mt-5 ">
        <div class="card-group">
            <div class="card border-right">
                <div class="card-body">
                    @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="row">
                    
                    <div class="col d-flex justify-content-center">
                        <a href="{{ route('backup.database') }}" class="btn btn-primary">Backup Database</a></li>

                        <form action="{{ route('hapus.database') }}" method="GET" id="deleteDatabaseForm">
                            @csrf
                            <button type="button" class="btn btn-danger" onclick="confirmDelete()">Hapus Database</button>
                        </form>
                    </div>
                </div>
                   
                </div>
            </div>
            
        </div>
    </div>
    <script>
        function confirmDelete() {
            if (confirm('Anda yakin ingin menghapus semua data?')) {
                document.getElementById('deleteDatabaseForm').submit();
            }
        }
    </script>
@endsection
