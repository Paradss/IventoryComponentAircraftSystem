@extends('layouts.app')

@section('title', 'Create Aircraft Type | AeroZeta Engineering')

@section('content')
<div class="col-12">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Add Aircraft Type</h4>
            <p class="card-title-desc">Add new aircraft type</p>

            <form action="/type-store" method="post">
                @csrf
                <div class="modal-body">
                    <div class="row mb-3">
                        <label for="manufacturer" class="col-sm-2 col-form-label">Manufacturer</label>
                        <div class="col-sm-10">
                            <input type="hidden" id="id" class="form-control" name="id">
                            <input type="text" id="manufacturer" class="form-control" name="manufacturer" placeholder="Enter the Airplane Manufacturer">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="series" class="col-sm-2 col-form-label">Series</label>
                        <div class="col-sm-10">
                            <input type="text" id="series" class="form-control" name="series" placeholder="Enter the Series">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="max_takeoff_weight" class="col-sm-2 col-form-label">Max Takeoff Weight (kg)</label>
                        <div class="col-sm-10">
                            <input type="text" id="max_takeoff_weight" class="form-control" name="max_takeoff_weight" placeholder="Enter the Max Takeoff Weight">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="fuel_capacity" class="col-sm-2 col-form-label">Fuel Capacity (liters)</label>
                        <div class="col-sm-10">
                            <input type="text" id="fuel_capacity" class="form-control" name="fuel_capacity" placeholder="Enter the Fuel Capacity">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="wing_span" class="col-sm-2 col-form-label">Wing Span (meter)</label>
                        <div class="col-sm-10">
                            <input type="text" id="wing_span" class="form-control" name="wing_span" placeholder="Enter the Wing Span">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="model" class="col-sm-2 col-form-label">Model</label>
                        <div class="col-sm-10">
                            <input type="text" id="model" class="form-control" name="model" placeholder="Enter the Model">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="engine_type" class="col-sm-2 col-form-label">Engine Type</label>
                        <div class="col-sm-10">
                            <input type="text" id="engine_type" class="form-control" name="engine_type" placeholder="Enter the Engine Type">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="max_landing_weight" class="col-sm-2 col-form-label">Max Landing Weight (kg)</label>
                        <div class="col-sm-10">
                            <input type="text" id="max_landing_weight" class="form-control" name="max_landing_weight" placeholder="Enter the Max Landing Weight">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="range" class="col-sm-2 col-form-label">Range (m)</label>
                        <div class="col-sm-10">
                            <input type="text" id="range" class="form-control" name="range" placeholder="Enter the Range">
                        </div>
                    </div>
                </div>
                <div class="modal-footer mb-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div> <!-- end card-body -->
    </div> <!-- end card -->
</div> <!-- end col-12 -->
@endsection
