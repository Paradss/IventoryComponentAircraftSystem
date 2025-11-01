@extends('layouts.app')

@section('title', 'Account | Aerozeta Engineering')

@section('content')

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-error">
        {{ session('error') }}
    </div>
@endif

<div class="row">
    <div class="col-12">
        <div class="card shadow-lg border">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">User Account List</h4>
                    @if (session('role') == 'admin')
                        <a href="/register" class="btn btn-primary">Regist New User</a>
                    @endif
                </div>

                <table id="user-table" class="table table-bordered dt-responsive nowrap"
                    style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th style="width: 150px;">Name</th>
                            <th style="width: 150px;">Role</th>
                            <th style="width: 500px;">Email</th>
                            <th style="width: 150px;">Date Added</th>
                            @if (session('role') == 'admin')
                                <th style="width: 150px;">Action</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $u)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $u->name }}</td>
                                <td>{{ $u->role }}</td>
                                <td>{{ $u->email }}</td>
                                <td>{{ $u->created_at }}</td>
                                @if (session('role') == 'admin')
                                    <td class="text-nowrap" align="center">
                                        <a class="btn btn-success btn-sm me-2" href="{{ route('edit-user',  ['id' => $u->id]) }}">Edit</a>
                                        <a class="btn btn-danger btn-sm" href="{{ route('delete-user',  ['id' => $u->id]) }}">Delete</a>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No Data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <!-- DataTables -->
    <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" />
    <link href="assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" />
    <link href="assets/libs/datatables.net-select-bs4/css/select.bootstrap4.min.css" rel="stylesheet" />
    <style>
        /* Pastikan gaya ini lebih spesifik */
        table.dataTable thead {
            background-color: #000 !important; /* Warna hitam */
            color: #fff !important; /* Warna teks putih */
        }
        table.dataTable thead th {
            color: #fff !important; /* Warna teks putih untuk th */
        }
    </style>
@endpush

@push('script')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#user-table').DataTable();
        });
    </script>
@endpush
