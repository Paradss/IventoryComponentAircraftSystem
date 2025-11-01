<?php

namespace App\Http\Controllers;

use App\Models\AircraftType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AircraftTypeController extends Controller
{
    public function create()
    {
        return view('aircraft.type.create');
    }
    public function create_regis()
    {
        $aircraft_types = AircraftType::all();
        return view('aircraft.registration.create', compact('aircraft_types'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'manufacturer' => 'required',
            'series' => 'required',
            'max_takeoff_weight' => 'required',
            'fuel_capacity' => 'required',
            'wing_span' => 'required',
            'model' => 'required',
            'engine_type' => 'required',
            'max_landing_weight' => 'required',
            'range' => 'required',
        ]);

        if($validator->fails()) return redirect()->back()->withInput()->withErrors($validator);

        $data['manufacturer'] = $request->manufacturer;
        $data['series'] = $request->series;
        $data['max_takeoff_weight'] = $request->max_takeoff_weight;
        $data['fuel_capacity'] = $request->fuel_capacity;
        $data['wing_span'] = $request->wing_span;
        $data['model'] = $request->model;
        $data['engine_type'] = $request->engine_type;
        $data['max_landing_weight'] = $request->max_landing_weight;
        $data['range'] = $request->range;

        AircraftType::create($data);

        return redirect()->route('aircraft-type')->with('success', 'Aircraft Type Created Successfully');
    }

    public function edit(Request $request,$id)
    {
        $data = AircraftType::whereNull('deleted_at')->find($id);
        return view('aircraft.type.edit', ['data' => $data]);
    }

    public function update(Request $request,$id)
    {
        $validator = Validator::make($request->all(), [
            'manufacturer' => 'required',
            'series' => 'required',
            'max_takeoff_weight' => 'required',
            'fuel_capacity' => 'required',
            'wing_span' => 'required',
            'model' => 'required',
            'engine_type' => 'required',
            'max_landing_weight' => 'required',
            'range' => 'required',
        ]);

        if($validator->fails()) return redirect()->back()->withInput()->withErrors($validator);

        $data['manufacturer'] = $request->manufacturer;
        $data['series'] = $request->series;
        $data['max_takeoff_weight'] = $request->max_takeoff_weight;
        $data['fuel_capacity'] = $request->fuel_capacity;
        $data['wing_span'] = $request->wing_span;
        $data['model'] = $request->model;
        $data['engine_type'] = $request->engine_type;
        $data['max_landing_weight'] = $request->max_landing_weight;
        $data['range'] = $request->range;

        $aircraft = AircraftType::find($id);
        $aircraft->update($data);

        return redirect()->route('aircraft-type')->with('success', 'Aircraft Type Updated Successfully');
    }

    public function delete($id)
    {
        AircraftType::find($id)->update(['deleted_at' => now()]);
        return redirect()->route('aircraft-type')->with('success', 'Aircraft Type Deleted Successfully');
    }

    public function restore($id)
    {
        AircraftType::where('id', $id)->update(['deleted_at' => null]);
        return redirect()->route('trash')->with('success', 'Aircraft Type Restored Successfully');
    }

    public function trash($id)
    {
        AircraftType::where('id', $id)->delete();
        return redirect()->route('trash')->with('success', 'Aircraft Type Deleted Successfully');
    }
}
