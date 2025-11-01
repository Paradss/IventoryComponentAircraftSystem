{{-- filepath: d:\xampp\htdocs\PKL\inventory-project\resources\views\trash.blade.php --}}
@extends('layouts.app')

@section('title', 'Trash List | Aerozeta Engineering')

@section('content')
<div class="container">
    <h1 class="mb-4">Trash List</h1>

    {{-- Aircraft Registrations --}}
    <div class="card shadow-lg border mb-4">
        <div class="card-body">
            <h4 class="card-title">Deleted Aircraft Registrations</h4>
            @if($register->isEmpty())
                <p>No deleted aircraft registrations found.</p>
            @else
                <table id="aircraft-registration-table" class="table table-bordered dt-responsive nowrap" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Registration Number</th>
                            <th>Deleted At</th>
                            <th style="width:90px;min-width:70px;max-width:110px;text-align:center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($register as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->registration_number }}</td>
                                <td>{{ $item->deleted_at }}</td>
                                <td style="width:90px;min-width:70px;max-width:110px;text-align:center;">
                                    <a href="{{ route('registration.restore', $item->id) }}" class="btn btn-success btn-sm" style="padding:2px 8px;font-size:12px;">Restore</a>
                                    <a href="{{ route('registration.trash', $item->id) }}" class="btn btn-danger btn-sm" style="padding:2px 8px;font-size:12px;" onclick="return confirm('Delete permanently?')">Delete</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    {{-- Aircraft Types --}}
    <div class="card shadow-lg border mb-4">
        <div class="card-body">
            <h4 class="card-title">Deleted Aircraft Types</h4>
            @if($type->isEmpty())
                <p>No deleted aircraft types found.</p>
            @else
                <table id="aircraft-type-table" class="table table-bordered dt-responsive nowrap" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Type Name</th>
                            <th>Deleted At</th>
                            <th style="width:90px;min-width:70px;max-width:110px;text-align:center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($type as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->type_name }}</td>
                                <td>{{ $item->deleted_at }}</td>
                                <td style="width:90px;min-width:70px;max-width:110px;text-align:center;">
                                    <a href="{{ route('type.restore', $item->id) }}" class="btn btn-success btn-sm" style="padding:2px 8px;font-size:12px;">Restore</a>
                                    <a href="{{ route('type.trash', $item->id) }}" class="btn btn-danger btn-sm" style="padding:2px 8px;font-size:12px;" onclick="return confirm('Delete permanently?')">Delete</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    {{-- Components --}}
    <div class="card shadow-lg border mb-4">
        <div class="card-body">
            <h4 class="card-title">Deleted Components</h4>
            @if($components->isEmpty())
                <p>No deleted components found.</p>
            @else
                <table id="component-table" class="table table-bordered dt-responsive nowrap" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Component</th>
                            <th>Deleted At</th>
                            <th style="width:90px;min-width:70px;max-width:110px;text-align:center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($components as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->component }}</td>
                                <td>{{ $item->deleted_at }}</td>
                                <td style="width:90px;min-width:70px;max-width:110px;text-align:center;">
                                    <a href="{{ route('component.restore', ['id' => $item->id]) }}" class="btn btn-success btn-sm" style="padding:2px 8px;font-size:12px;">Restore</a>
                                    <a href="{{ route('component.trash', ['id' => $item->id]) }}" class="btn btn-danger btn-sm" style="padding:2px 8px;font-size:12px;" onclick="return confirm('Delete permanently?')">Delete</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    {{-- Users --}}
    <div class="card shadow-lg border mb-4">
        <div class="card-body">
            <h4 class="card-title">Deleted Users</h4>
            @if($users->isEmpty())
                <p>No deleted users found.</p>
            @else
                <table id="user-table" class="table table-bordered dt-responsive nowrap" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Deleted At</th>
                            <th style="width:90px;min-width:70px;max-width:110px;text-align:center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->deleted_at }}</td>
                                <td style="width:90px;min-width:70px;max-width:110px;text-align:center;">
                                    <a href="{{ route('user.restore', $user->id) }}" class="btn btn-success btn-sm" style="padding:2px 8px;font-size:12px;">Restore</a>
                                    <a href="{{ route('user.trash', $user->id) }}" class="btn btn-danger btn-sm" style="padding:2px 8px;font-size:12px;" onclick="return confirm('Delete permanently?')">Delete</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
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
        table.dataTable thead {
            background-color: #000 !important;
            color: #fff !important;
        }
        table.dataTable thead th {
            color: #fff !important;
        }
    </style>
@endpush

@push('script')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#aircraft-registration-table').DataTable();
            $('#aircraft-type-table').DataTable();
            $('#component-table').DataTable();
            $('#user-table').DataTable();
        });
    </script>
@endpush
