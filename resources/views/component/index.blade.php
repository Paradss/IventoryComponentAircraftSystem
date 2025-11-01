@extends('layouts.app')

@section('title', 'Component | Aerozeta Engineering')

@section('content')

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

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
                <div class="card-body" style="overflow-x: auto;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="card-title mb-0">Aircraft Component List</h4>

                        <div class="d-flex gap-2 ms-auto">
                            @if (session('role') == 'admin' || session('role') == 'officer')
                                <a href="/add-component" class="btn btn-primary">Add Component</a>
                            @endif
                        </div>

                    </div>

                    <form class="d-flex mb-3" method="GET" target="_blank">
                        <input type="month" name="month" value="{{ now()->format('Y-m') }}" class="form-control me-2"
                            onchange="
                                document.getElementById('exportPdfBtn').href = '/component/report/' + this.value;
                                document.getElementById('exportExcelBtn').href = '/component/report-excel/' + this.value;
                            ">

                        <div class="btn-group">
                            <button type="button" class="btn btn-danger dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                Export Bulanan
                            </button>
                            <ul class="dropdown-menu">
                                <li>
                                    <a id="exportPdfBtn" class="dropdown-item" href="{{ route('component-report', ['month' => now()->format('Y-m')]) }}" target="_blank">
                                        Export PDF
                                    </a>
                                </li>

                                {{-- <li>
                                    <a id="exportExcelBtn" class="dropdown-item" href="{{ route('component-report-excel', ['month' => now()->format('Y-m')]) }}" target="_blank">
                                        Export Excel
                                    </a>
                                </li> --}}
                            </ul>
                        </div>
                    </form>

                    <table id="user-table" class="table table-bordered dt-responsive nowrap"
                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>QR Code</th>
                                <th style="width: {{ session('role') == 'admin' || session('role') == 'officer' ? '150px' : '300px' }};">Component</th>
                                <th>Manufacturer</th>
                                <th>A/C Type</th>
                                <th style="width: 150px;">Part Number</th>
                                <th style="width: {{ session('role') == 'admin' || session('role') == 'officer' ? '150px' : '200px' }};">Serial Number</th>
                                <th>Category</th>
                                <th style="width: {{ session('role') == 'admin' || session('role') == 'officer' ? 'auto' : '50px' }};">Status</th>
                                <th>Date Added</th>
                                @if (session('role') == 'admin' || session('role') == 'officer')
                                    <th style="width: 150px;">Action</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($components as $c)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    {{-- Qr Code Redirect --}}
                                    {{-- <td align="center">
                                        <a href="{{ route('detail-component', ['id' => $c->id]) }}">
                                            {!! QrCode::size(100)->generate(route('detail-component', ['id' => $c->id])) !!}
                                        </a>
                                    </td> --}}

                                    {{-- Qr Code Redirect with IP Local --}}
                                    <td align="center">
                                        @php
                                            $ipLocal = '17.5.45.151';
                                            $detailUrl = 'http://' . $ipLocal . ':8000' . route('detail-component', ['id' => $c->id], false);
                                        @endphp
                                        <a href="{{ $detailUrl }}" target="_blank">
                                            {!! QrCode::size(100)->generate($detailUrl) !!}
                                        </a>
                                    </td>

                                    {{-- QR Code Image Pop-Up 1 --}}
                                    {{-- <td align="center">
                                        {!! QrCode::size(100)->generate(
                                            $c->image_path ? asset($c->image_path) : asset('images/default.png') . ' | ' .
                                            $c->component . ' | ' .
                                            $c->part_number . ' | ' .
                                            $c->serial_number. ' | ' .
                                            $c->manufacturer . ' | ' .
                                            $c->ac_type . ' | ' .
                                            $c->category . ' | ' .
                                            $c->status . ' | ' .
                                            $c->created_at->format('Y-m-d H:i'),
                                        ) !!}
                                    </td> --}}

                                    {{-- QR Code Image Pop-Up 2 --}}
                                    {{-- <td align="center">
                                        {!! QrCode::size(100)->generate(
                                            ($c->image_path ?? 'default.png') . ' | ' . $c->component . ' | ' . $c->part_number . ' | ' . $c->serial_number
                                        ) !!}
                                    </td> --}}
                                    <td>{{ $c->component }}</td>
                                    <td>{{ $c->manufacturer }}</td>
                                    <td>{{ $c->ac_type }}</td>
                                    <td>{{ $c->part_number }}</td>
                                    <td>{{ $c->serial_number }}</td>
                                    <td>{{ $c->category }}</td>
                                    <td id="status-{{ $c->id }}" style="font-weight: bold; font-size: 18px;" align="center">
                                        @if ($c->status == 'Active')
                                            <span class="badge bg-success">{{ $c->status }}</span>
                                        @elseif ($c->status == 'Damaged')
                                            <span class="badge bg-danger"><a href="{{ route('status-component', ['id' => $c->id]) }}" class="text-white">{{ $c->status }}</a></span>
                                        @elseif ($c->status == 'Out')
                                            <span class="badge bg-warning">{{ $c->status }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $c->created_at->format('Y-m-d H:i') }}</td>
                                    @if (session('role') == 'admin' || session('role') == 'officer')
                                        <td class="text-nowrap" align="center">
                                            <a class="btn btn-success btn-sm me-2" href="{{ route('edit-component', ['id' => $c->id]) }}">Edit</a>
                                            <a class="btn btn-danger btn-sm me-2" href="{{ route('delete-component', ['id' => $c->id]) }}">Delete</a>
                                            <a class="btn btn-info btn-sm" href="{{ route('export-pdf-component', ['id' => $c->id]) }}" target="_blank">Export PDF</a>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ session('role') == 'admin' || session('role') == 'officer' ? '11' : '10' }}" class="text-center">No Data</td>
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
