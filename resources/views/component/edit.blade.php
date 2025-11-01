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
            <h4 class="card-title">Edit Component</h4>
            <p class="card-title-desc">Edit Component Data1.</p>

            <form action="{{ route('update-component', $data->id) }}" method="post">
                @csrf
                @method('put')

                <div class="modal-body">
                    <div class="row mb-3">
                        <label for="component" class="col-sm-2 col-form-label">Component</label>
                        <div class="col-sm-10">
                            <input type="hidden" id="id" class="form-control" name="id">
                            <input type="text" id="component" class="form-control" name="component" placeholder="Enter the Component Name" value="{{ old('component', $data->component) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="manufacturer" class="col-sm-2 col-form-label">Manufacturer</label>
                        <div class="col-sm-10">
                            <input type="text" id="manufacturer" class="form-control" name="manufacturer" placeholder="Enter the Manufacturer" value="{{ old('manufacturer', $data->manufacturer) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="ac_type" class="col-sm-2 col-form-label">Applicablity / Aircraft Type</label>
                        <div class="col-sm-10">
                            <select name="ac_type" id="ac_type" class="form-control">

                                <option value="{{ old('id_ac', $data->id_ac) }}">
                                    {{ old('aircraft_type', $data->ac_type) }}
                                </option>

                                @forelse ($aircraft_types as $at)
                                    <option value="{{ $at->id }}">
                                        {{ $at->manufacturer }} {{ $at->model }}
                                    </option>
                                @empty
                                    <tr>
                                        <td colspan="2">No record data aircraft type!</td>
                                    </tr>
                                @endforelse
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="part_number" class="col-sm-2 col-form-label">Part Number</label>
                        <div class="col-sm-10">
                            <input type="text" id="part_number" class="form-control" name="part_number" placeholder="Enter the Part Number" value="{{ old('part_number', $data->part_number) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="category" class="col-sm-2 col-form-label">Category</label>
                        <div class="col-sm-10">
                            <input type="text" id="category" class="form-control" name="category" placeholder="Enter the Category" value="{{ old('category', $data->category) }}">
                        </div>
                    </div>
                </div>

                <div class="modal-footer mb-4">
                    <a href="/component" type="button" class="btn btn-light me-3">Close</a>
                    <button type="submit" class="btn btn-primary">Save</button>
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
