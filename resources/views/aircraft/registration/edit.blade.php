@extends('layouts.app')

@section('title', 'Edit Aircraft Registration | AeroZeta Engineering')

@section('content')
<div class="col-12">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Edit Aircraft Registration</h4>
            <p class="card-title-desc">Update aircraft registration details</p>

            <form action="{{ route('regis-update', $ar->id) }}" method="POST">
                @csrf
                @method('put')
                <div class="modal-body">
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label">Aircraft Type</label>
                        <div class="col-sm-10">
                            <select name="aircraft_type" id="aircraft_type" class="form-control">
                                @forelse ($aircraft_types as $at)
                                    <option value="{{ old('aircraft_type', $at->id) }}" {{ $ar->aircraft_type == $at->id ? 'selected' : '' }}>
                                        {{ old('aircraft_type', $at->manufacturer) }} {{ old('aircraft_type', $at->model) }}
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
                        <label for="prefix_registration" class="col-sm-2 col-form-label">Prefix Registration</label>
                        <div class="col-sm-10">
                            <input type="text" id="prefix_registration" class="form-control" name="prefix_registration" placeholder="Enter Prefix Registration" value="{{ old('prefix_registration', $ar->prefix_registration) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="registration_code" class="col-sm-2 col-form-label">Registration Code</label>
                        <div class="col-sm-10">
                            <input type="text" id="registration_code" class="form-control" name="registration_code" placeholder="Enter Registration Code" value="{{ old('registration_code', $ar->registration_code) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="manufacture_serial_number" class="col-sm-2 col-form-label">Manufacture Serial Number</label>
                        <div class="col-sm-10">
                            <input type="text" id="manufacture_serial_number" class="form-control" name="manufacture_serial_number" placeholder="Enter Serial Number" value="{{ old('manufacture_serial_number', $ar->manufacture_serial_number) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="aircraft_line_number" class="col-sm-2 col-form-label">Aircraft Line Number</label>
                        <div class="col-sm-10">
                            <input type="text" id="aircraft_line_number" class="form-control" name="aircraft_line_number" placeholder="Enter Line Number" value="{{ old('aircraft_line_number', $ar->aircraft_line_number) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="aircraft_variable_number" class="col-sm-2 col-form-label">Aircraft Variable Number</label>
                        <div class="col-sm-10">
                            <input type="text" id="aircraft_variable_number" class="form-control" name="aircraft_variable_number" placeholder="Enter Variable Number" value="{{ old('aircraft_variable_number', $ar->aircraft_variable_number) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="manufacture_date" class="col-sm-2 col-form-label">Manufacture Date</label>
                        <div class="col-sm-10">
                            <input type="date" id="manufacture_date" class="form-control" name="manufacture_date" value="{{ old('manufacture_date', $ar->manufacture_date) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="delivery_date" class="col-sm-2 col-form-label">Delivery Date</label>
                        <div class="col-sm-10">
                            <input type="date" id="delivery_date" class="form-control" name="delivery_date" value="{{ old('delivery_date', $ar->delivery_date) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="cofa_validity" class="col-sm-2 col-form-label">(C of A) Validity</label>
                        <div class="col-sm-10">
                            <input type="date" id="cofa_validity" class="form-control" name="cofa_validity" value="{{ old('cofa_validity', $ar->cofa_validity) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="cofr_validity" class="col-sm-2 col-form-label">(C of R) Validity</label>
                        <div class="col-sm-10">
                            <input type="date" id="cofr_validity" class="form-control" name="cofr_validity" value="{{ old('cofr_validity', $ar->cofr_validity) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="owner" class="col-sm-2 col-form-label">Owner</label>
                        <div class="col-sm-10">
                            <input type="text" id="owner" class="form-control" name="owner" placeholder="Enter Owner" value="{{ old('owner', $ar->owner) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="lessor_servicer" class="col-sm-2 col-form-label">Lessor/Servicer</label>
                        <div class="col-sm-10">
                            <input type="text" id="lessor_servicer" class="form-control" name="lessor_servicer" placeholder="Enter Lessor/Servicer" value="{{ old('lessor_servicer', $ar->lessor_servicer) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="operator" class="col-sm-2 col-form-label">Operator</label>
                        <div class="col-sm-10">
                            <input type="text" id="operator" class="form-control" name="operator" placeholder="Enter Operator" value="{{ old('operator', $ar->operator) }}">
                        </div>
                    </div>
                </div>

                <div class="modal-footer mb-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div><!-- /.card-body -->
    </div><!-- /.card -->
</div><!-- /.col-12 -->
@endsection
