<?php

namespace App\Http\Controllers;

use PDF;
use Carbon\Carbon;
use App\Models\Log;
use App\Models\User;
use App\Models\Component;
use App\Models\ComponentOut;
use App\Models\AircraftType;
use Illuminate\Http\Request;
use App\Models\AircraftRegistration;
use Illuminate\Support\Facades\Validator;

class LogController extends Controller
{
    public function take() {
        $components = Component::whereNull('deleted_at')->where('status', 'Active')->orderBy('component', 'asc')->get();
        $aircraft = AircraftRegistration::all();
        return view('log.addTake', compact('components', 'aircraft'));
    }

    public function lend() {
        $components = Component::whereNull('deleted_at')->where('status', 'Out')->orderBy('component', 'asc')->get();
        return view('log.addLend', compact('components'));
    }

    public function storeTake(Request $request) {
        $validator = Validator::make($request->all(), [
            'component' => 'required',
            'from_to' => 'required',
        ]);

        if($validator->fails()) {
            return redirect()->back()->with('error', 'Please fill up all the fields.');
        }

        // dd($request->component);

        $component = Component::where('id', $request->component)->first();

        if (!$component) {
            return redirect()->back()->with('error', 'Component not found.');
        }

        $componentData = [
            'id'             => $component->id,
            'component'      => $component->component,
            'part_number'    => $component->part_number,
            'serial_number'  => $component->serial_number,
            'category'       => $component->category,

        ];
        Component::where('id', $component->id)->update($componentData);

        $id_user = auth()->user()->id;
        Log::create([
            'id_user' => $id_user,
            'id_component' => $component->id,
            'component' => $component->component,
            'part_number' => $component->part_number,
            'serial_number' => $component->serial_number,
            'category' => $component->category,
            'in_out' => 'OUT',
            'from_to' => $request->from_to,
        ]);

        $status = 'Out';
        Component::where('id', $component->id)->update(['status' => $status]);

        $userData = User::find($component->id_user);

        ComponentOut::create([
            'id_user' => $id_user,
            'id_at' => $component->id_at,
            'id_component' => $component->id,
            'name_user' => auth()->user()->name,
            'component' => $component->component,
            'manufacturer' => $component->manufacturer,
            'ac_type' => $component->ac_type,
            'part_number' => $component->part_number,
            'serial_number' => $component->serial_number,
            'category' => $component->category,
            'status' => 'OUT',
            'from_to' => $request->from_to,
        ]);

        return redirect()->route('dashboard')->with('success', 'Log has been added successfully.');
    }

    public function storeLend(Request $request) {
        $validator = Validator::make($request->all(), [
            'component' => 'required',
            'from_to' => 'required',
            'condition' => 'required',
        ]);

        if($validator->fails()) {
            return redirect()->back()->with('error', 'Please fill up all the fields.');
        }

        // Ambil component berdasarkan ID (asumsinya 'component' adalah ID)
        $component = Component::find($request->component);

        if (!$component) {
            return redirect()->back()->with('error', 'Component not found.');
        }

        // dd($request->condition);

        $componentData = [
            'id'             => $component->id,
            'component'      => $component->component,
            'part_number'    => $component->part_number,
            'serial_number'  => $component->serial_number,
            'category'       => $component->category,
            'status'         => $request->condition,
        ];
        Component::where('id', $component->id)->update($componentData);

        $id_user = auth()->user()->id;
        Log::create([
            'id_user' => $id_user,
            'id_component' => $component->id,
            'component' => $component->component,
            'part_number' => $component->part_number,
            'serial_number' => $component->serial_number,
            'category' => $component->category,
            'in_out' => 'IN',
            'from_to' => $request->from_to,
        ]);

        $condition = $request->condition;

        // if($condition == 'active') {
        //     $status = 'Active';
        // } else {
        //     $status = 'Damaged';
        // }
        // Component::where('id', $component->id)->update(['status' => $status]);

        return redirect()->route('dashboard')->with('success', 'Log has been added successfully.');
    }

    public function monthlyLogReport($month)
    {
        $logs = Log::whereMonth('created_at', Carbon::parse($month)->month)
            ->whereYear('created_at', Carbon::parse($month)->year)
            ->get();

        $pdf = PDF::loadView('log.report', compact('logs', 'month'));
        return $pdf->download('logs-' . $month . '.pdf');
    }
}
