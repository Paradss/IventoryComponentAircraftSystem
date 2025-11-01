@extends('layouts.app')

@section('title', 'Dashboard | Aerozeta Engineering')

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

@if ($errors->has('email'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ $errors->first('email') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    <div class="col-12">
        <div class="card shadow-lg border">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">Logs of Component</h4>
                    @if (session('role') == 'admin' || session('role') == 'teknisi')
                    <div align="right">
                        <a href="/take" class="btn btn-primary">
                            Take Component
                        </a>
                        <a href="/lend" class="btn btn-success">
                            Lend Component
                        </a>
                    </div>
                    @endif
                </div>

                <table id="user-table" class="table table-bordered dt-responsive nowrap"
                    style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th style="width: 50px;">Id User</th>
                            <th style="width: 50px;">Id Component</th>
                            <th>Component</th>
                            <th>Part Number</th>
                            <th>Serial Number</th>
                            <th>Category</th>
                            <th>In / Out</th>
                            <th>From / To</th>
                            <th style="width: 150px;">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $l)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $l->id_user }}</td>
                                <td>{{ $l->id_component }}</td>
                                <td>{{ $l->component }}</td>
                                <td>{{ $l->part_number }}</td>
                                <td>{{ $l->serial_number }}</td>
                                <td>{{ $l->category }}</td>
                                <td>{{ $l->in_out}}</td>
                                <td>{{ $l->from_to}}</td>
                                <td>{{ $l->created_at }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center">No Data</td>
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
