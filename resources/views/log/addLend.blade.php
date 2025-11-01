@extends('layouts.app')

@section('title', 'Add Component')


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

<div class="col-12">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Lend Component</h4>
            <p class="card-title-desc">Please fill in the form below.</p>

            <form action="/store-lend" method="post">
                @csrf
                <div class="modal-body">

                    <div class="row mb-3">
                        <label for="component" class="col-sm-2 col-form-label">Component</label>
                        <div class="col-sm-10">
                            <select name="component" id="component" class="form-control">
                                <option value="#">-- Select Component --</option>
                                @forelse ($components as $c)
                                    <option value="{{ $c->id }}">{{ $c->component }} ({{ $c->serial_number }})</option>
                                @empty
                                    <tr>
                                        <td colspan="2"> No record data component! </td>
                                    </tr>
                                @endforelse
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="from_to" class="col-sm-2 col-form-label">From</label>
                        <div class="col-sm-10">
                            <input type="text" id="from_to" class="form-control" name="from_to" placeholder="Enter the Origin of Component">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="condition" class="col-sm-2 col-form-label">Condition</label>
                        <div class="col-sm-10">
                            <select name="condition" id="condition" class="form-control">
                                <option value="#">-- Select Condition --</option>
                                <option value="Active">Active</option>
                                <option value="Damaged">Damaged</option>
                            </select>
                        </div>
                    </div>

                </div>
                <div class="modal-footer mb-4">
                    <a href="/component" type="button" class="btn btn-light me-3">Close</a>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div> <!-- end card-body -->
    </div> <!-- end card -->
</div> <!-- end col-12 -->
@endsection

@push('styles')
    <!-- DataTables -->
    <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" />
    <link href="assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" />
    <link href="assets/libs/datatables.net-select-bs4/css/select.bootstrap4.min.css" rel="stylesheet" />
@endpush

@push('script')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#logs-table').DataTable();
        });
    </script>
@endpush
