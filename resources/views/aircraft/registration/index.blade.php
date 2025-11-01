@extends('layouts.app');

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

@section('title', 'Aircraft Registration | AeroZeta Engineering')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="text-end">
                    <a type="button" class="btn btn-sm btn-primary mb-3" href="{{ route('regis-create') }}">Add Data</a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body" style="overflow-x: auto;">

                        <h4 class="card-title mb-3">Aircraft Registration</h4>
                        {{-- <p class="card-title-desc">DataTables has most features enabled by
                            default, so all you need to do to use it with your own tables is to call
                            the construction function: <code>$().DataTable();</code>.
                        </p> --}}

                        <table id="aircraft-table" class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead style="font-size: 18px; white-space: nowrap;">
                                <tr>
                                    <th size='3'>No</th>
                                    <th size='3'>Aircraft Type</th>
                                    <th size='3'>Prefix Registration</th>
                                    <th size='3'>Registration Code</th>
                                    <th size='3'>Manufacture Serial Number</th>
                                    <th size='3'>Aircraft Line Number</th>
                                    <th size='3'>Aircraft Variable Number</th>
                                    <th size='3'>Manufacture Date</th>
                                    <th size='3'>Delivery Date</th>
                                    <th size='3'>(C of A) Validity</th>
                                    <th size='3'>(C of R) Validity</th>
                                    <th size='3'>Owner</th>
                                    <th size='3'>Lessor/Servicer</th>
                                    <th size='3'>Operator</th>
                                    <th size='3'>Actions</th>
                                </tr>
                            </thead>

                            <tbody style="font-size: 16px; white-space: nowrap;">
                                @forelse($aircraft_registrations as $ar)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $ar->aircraft_type }}</td>
                                        <td>{{ $ar->prefix_registration }}</td>
                                        <td>{{ $ar->registration_code }}</td>
                                        <td>{{ $ar->manufacture_serial_number }}</td>
                                        <td>{{ $ar->aircraft_line_number }}</td>
                                        <td>{{ $ar->aircraft_variable_number }}</td>
                                        <td>{{ $ar->manufacture_date }}</td>
                                        <td>{{ $ar->delivery_date }}</td>
                                        <td>{{ $ar->cofa_validity }}</td>
                                        <td>{{ $ar->cofr_validity }}</td>
                                        <td>{{ $ar->owner }}</td>
                                        <td>{{ $ar->lessor_servicer }}</td>
                                        <td>{{ $ar->operator }}</td>
                                        <td>
                                            <a class="btn btn-success btn-sm edit-btn" href="{{ route('regis-edit', ['id' => $ar->id]) }}">Edit</a>
                                            <a class="btn btn-danger btn-sm delete-type" href="{{ route('regis-delete', ['id' => $ar->id]) }}">Delete</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2"> No record data aircraft type! </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                    </div>
                </div>
            </div> <!-- end col -->
        </div> <!-- end row -->
    </div>
</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-select-bs4/css/select.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <style>
        /* Pastikan gaya ini lebih spesifik */
        table#aircraft-table thead {
            background-color: #000 !important; /* Warna hitam */
            color: #fff !important; /* Warna teks putih */
        }
        table#aircraft-table thead th {
            color: #fff !important; /* Warna teks putih untuk th */
        }
        table thead th {
            font-size: 12px;
            white-space: nowrap;
            padding: 5px 10px;
            vertical-align: middle;
        }
    </style>
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        $('#aircraft-table').DataTable();
    });
</script>
@endpush
