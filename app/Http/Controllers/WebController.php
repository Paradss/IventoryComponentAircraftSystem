<?php

namespace App\Http\Controllers;

use App\Models\Log;
use App\Models\User;
use App\Models\Component;
use App\Models\AircraftType;
use Illuminate\Http\Request;
use App\Models\AircraftRegistration;

class WebController extends Controller
{
    public function dashboard() {
        $logs = Log::orderBy('created_at', 'desc')->get(); // urut terbaru ke terlama
        return view('dashboard', compact('logs'));
    }

    public function component() {
        $components = Component::whereNull('deleted_at')->orderBy('component', 'asc')->get();
        return view('component.index', compact('components'));
    }

    public function registration()
    {
        $aircraft_registrations = AircraftRegistration::whereNull('deleted_at')->get();
        $aircraft_types = AircraftType::whereNull('deleted_at')->get();

        return view('aircraft.registration.index', compact('aircraft_registrations', 'aircraft_types'));
    }

    public function type()
    {
        $aircraft_types = AircraftType::whereNull('deleted_at')->get();

        return view('aircraft.type.index', compact('aircraft_types'));
    }

    public function account()
    {
        $users = User::whereNull('deleted_at')->orderBy('name', 'asc')->get();
        return view('user.index', compact('users'));
    }

    public function trashList()
    {
        $register = AircraftRegistration::whereNotNull('deleted_at')->orderBy('deleted_at', 'asc')->get();
        $type = AircraftType::whereNotNull('deleted_at')->orderBy('deleted_at', 'asc')->get();
        $components = Component::whereNotNull('deleted_at')->orderBy('deleted_at', 'asc')->get();
        $users = User::whereNotNull('deleted_at')->orderBy('deleted_at', 'asc')->get();

        return view('trash', compact('register', 'type', 'users', 'components'));
    }

    public function back()
    {
        return redirect()->back();
    }
}
