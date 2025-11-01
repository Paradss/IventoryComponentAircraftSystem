@extends('layouts.app')

@section('title', 'Edit Aircraft Type | AeroZeta Engineering')

@section('content')
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header mb-3">
                <h4 class="modal-title" id="create-modalLabel">Edit Aircraft Type</h4>
                {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button> --}}
            </div>
            <form action="{{ route('type-update', $data->id) }}" method="post">
                @csrf
                @method('put')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="manufacturer" class="form-label">Manufacturer</label>
                                <input type="hidden" id="id" class="form-control" name="id">
                                <input type="text" id="manufacturer" class="form-control" name="manufacturer" placeholder="Enter the Airplane Manufacture" value="{{ old('manufacturer', $data->manufacturer) }}">
                            </div>
                            <div class="mb-3">
                                <label for="series" class="form-label">Series</label>
                                <input type="text" id="series" class="form-control" name="series" placeholder="Enter the Series" value="{{ old('series', $data->series) }}">
                            </div>
                            <div class="mb-3">
                                <label for="max_takeoff_weight" class="form-label">Max Takeoff Weight (kg)</label>
                                <input type="text" id="max_takeoff_weight" class="form-control" name="max_takeoff_weight" placeholder="Enter the Airplane Takeoff Weight" value="{{ old('max_takeoff_weight', $data->max_takeoff_weight) }}">
                            </div>
                            <div class="mb-3">
                                <label for="fuel_capacity" class="form-label">Fuel Capacity (liters)</label>
                                <input type="text" id="fuel_capacity" class="form-control" name="fuel_capacity" placeholder="Enter the Fuel Capacity" value="{{ old('fuel_capacity', $data->fuel_capacity) }}">
                            </div>
                            <div class="mb-3">
                                <label for="wing_span" class="form-label">Wing Span (meter)</label>
                                <input type="text" id="wing_span" class="form-control" name="wing_span" placeholder="Enter the Airplane Wing Span" value="{{ old('wing_span', $data->wing_span) }}">
                            </div>
                            <div class="mb-3">
                                <label for="model" class="form-label">Model</label>
                                <input type="text" id="model" class="form-control" name="model" placeholder="Enter the Airplane Model" value="{{ old('model', $data->model) }}">
                            </div>
                            <div class="mb-3">
                                <label for="engine_Type" class="form-label">Engine Type</label>
                                <input type="text" id="engine-type" class="form-control" name="engine_type" placeholder="Enter the Airplane Engine Type" value='{{ old('engine_type', $data->engine_type) }}'>
                            </div>
                            <div class="mb-3">
                                <label for="max_landing_weight" class="form-label">Max Landing Weight (kg)</label>
                                <input type="text" id="max_landing_weight" class="form-control" name="max_landing_weight" placeholder="Enter the Max Landing Weight" value="{{ old('max_landing_weight', $data->max_landing_weight)}} ">
                            </div>
                            <div class="mb-3">
                                <label for="range" class="form-label">Range (m)</label>
                                <input type="text" id="range" class="form-control" name="range" placeholder="Enter the Airplane Range" value="{{ old('range', $data->range) }}">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer mb-4">
                    <a type="button" href="{{ route('aircraft-type') }}" class="btn btn-light">Close</a>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
@endsection
