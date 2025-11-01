@extends('layouts.app')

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

@section('title', 'Aircraft Type | AeroZeta Engineering')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="text-end">
                    <a type="button" href="{{ route('type-create') }}" class="btn btn-sm btn-primary mb-3">Add Data</a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body" style="overflow-x: auto;">

                        <h4 class="card-title mb-3">Aircraft Type</h4>
                        {{-- <p class="card-title-desc">DataTables has most features enabled by
                            default, so all you need to do to use it with your own tables is to call
                            the construction function: <code>$().DataTable();</code>.
                        </p> --}}

                        <table id="aircraft-table" class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead style="font-size: 18px; white-space: nowrap;">
                                <tr>
                                    <th size='2'>No</th>
                                    <th size='2'>Manufacturer</th>
                                    <th size='2'>Series</th>
                                    <th size='2'>Max Takeoff Weight (kg)</th>
                                    <th size='2'>Fuel Capacity (liters)</th>
                                    <th size='2'>Wing Span (meter)</th>
                                    <th size='2'>Model</th>
                                    <th size='2'>Engine Type</th>
                                    <th size='2'>Max Landing Weight (kg)</th>
                                    <th size='2'>Range (m)</th>
                                    <th size='2'>Actions</th>
                                </tr>
                            </thead>

                            <tbody style="font-size: 14px; white-space: nowrap;">
                                <tr>
                                    @forelse($aircraft_types as $at)
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $at->manufacturer }}</td>
                                        <td>{{ $at->series }}</td>
                                        <td>{{ $at->max_takeoff_weight }}</td>
                                        <td>{{ $at->fuel_capacity }}</td>
                                        <td>{{ $at->wing_span }}</td>
                                        <td>{{ $at->model }}</td>
                                        <td>{{ $at->engine_type }}</td>
                                        <td>{{ $at->max_landing_weight }}</td>
                                        <td>{{ $at->range }}</td>
                                        <td class="mb-2">
                                            <a class="btn btn-success btn-sm edit-btn" href="{{ route('type-edit', ['id' => $at->id]) }}">Edit</a>
                                            <a class="btn btn-danger btn-sm delete-type" href="{{ route('type-delete', ['id' => $at->id]) }}">Delete</a>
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



