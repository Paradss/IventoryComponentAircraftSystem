<?php

namespace App\Http\Controllers;

use App\Models\AircraftType;
use Illuminate\Http\Request;
use App\Models\AircraftRegistration;
use Illuminate\Support\Facades\Validator;

class AircraftRegistrationController extends Controller
{
    public function create()
    {
        $aircraft_types = AircraftType::whereNull('deleted_at')->get();
        return view('aircraft.registration.create', compact('aircraft_types'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'aircraft_type' => 'required',
            'prefix_registration' => 'required',
            'registration_code' => 'required',
            'manufacture_serial_number' => 'required',
            'aircraft_line_number' => 'required',
            'aircraft_variable_number' => 'required',
            'manufacture_date' => 'required',
            'delivery_date' => 'required',
            'cofa_validity' => 'required',
            'cofr_validity' => 'required',
            'owner' => 'required',
            'lessor_servicer' => 'required',
            'operator' => 'required',
        ]);

        if($validator->fails()) return redirect()->back()->withInput()->withErrors($validator);

        $aircraftTypes = AircraftType::where('id', $request->aircraft_type)->first();;
        if (!$aircraftTypes) {
            return redirect()->back()->with('error', 'Aircraft Type not found.');
        }

        $aircraftType = $aircraftTypes->manufacturer . '-' . $aircraftTypes->model;

        $data['id_aircraft_type'] = $request->aircraft_type;
        $data['aircraft_type'] = $aircraftType;
        $data['prefix_registration'] = $request->prefix_registration;
        $data['registration_code'] = $request->registration_code;
        $data['manufacture_serial_number'] = $request->manufacture_serial_number;
        $data['aircraft_line_number'] = $request->aircraft_line_number;
        $data['aircraft_variable_number'] = $request->aircraft_variable_number;
        $data['manufacture_date'] = $request->manufacture_date;
        $data['delivery_date'] = $request->delivery_date;
        $data['cofa_validity'] = $request->cofa_validity;
        $data['cofr_validity'] = $request->cofr_validity;
        $data['owner'] = $request->owner;
        $data['lessor_servicer'] = $request->lessor_servicer;
        $data['operator'] = $request->operator;

        AircraftRegistration::create($data);

        return redirect()->route('aircraft-regis')->with('success', 'Aircraft Registration Created Successfully');
    }

    public function edit(Request $request,$id)
    {
        $ar = AircraftRegistration::whereNUll('deleted_at')->find($id);
        $aircraft_types = AircraftType::whereNull('deleted_at')->get();
        return view('aircraft.registration.edit', compact('ar', 'aircraft_types'));
    }

    public function update(Request $request,$id)
    {
        $validator = Validator::make($request->all(), [
            'aircraft_type' => 'required',
            'prefix_registration' => 'required',
            'registration_code' => 'required',
            'manufacture_serial_number' => 'required',
            'aircraft_line_number' => 'required',
            'aircraft_variable_number' => 'required',
            'manufacture_date' => 'required',
            'delivery_date' => 'required',
            'cofa_validity' => 'required',
            'cofr_validity' => 'required',
            'owner' => 'required',
            'lessor_servicer' => 'required',
            'operator' => 'required',
        ]);

        if($validator->fails()) return redirect()->back()->withInput()->withErrors($validator);

        $data['aircraft_type'] = $request->aircraft_type;
        $data['prefix_registration'] = $request->prefix_registration;
        $data['registration_code'] = $request->registration_code;
        $data['manufacture_serial_number'] = $request->manufacture_serial_number;
        $data['aircraft_line_number'] = $request->aircraft_line_number;
        $data['aircraft_variable_number'] = $request->aircraft_variable_number;
        $data['manufacture_date'] = $request->manufacture_date;
        $data['delivery_date'] = $request->delivery_date;
        $data['cofa_validity'] = $request->cofa_validity;
        $data['cofr_validity'] = $request->cofr_validity;
        $data['owner'] = $request->owner;
        $data['lessor_servicer'] = $request->lessor_servicer;
        $data['operator'] = $request->operator;

        AircraftRegistration::where('id', $id)->update($data);

        return redirect()->route('aircraft-regis')->with('success', 'Aircraft Registration Updated Successfully');
    }

    public function delete($id)
    {
        AircraftRegistration::find($id)->update(['deleted_at' => now()]);
        return redirect()->route('aircraft-regis')->with('success', 'Aircraft Registration Deleted Successfully');
    }

    public function restore($id)
    {
        AircraftRegistration::where('id', $id)->update(['deleted_at' => null]);
        return redirect()->route('trash')->with('success', 'Aircraft Registration Restored Successfully');
    }

    public function trash($id)
    {
        AircraftRegistration::where('id', $id)->delete();
        return redirect()->route('trash')->with('success', 'Aircraft Registration Deleted Successfully');
    }
}


