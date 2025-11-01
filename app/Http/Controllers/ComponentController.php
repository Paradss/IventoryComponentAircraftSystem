<?php

namespace App\Http\Controllers;

use PDF;
use Carbon\Carbon;
use App\Models\Log;
use App\Models\Component;
use App\Models\ComponentOut;
use App\Models\AircraftType;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MonthlyComponentExport;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ComponentController extends Controller
{
    public function addComponent() {
        $aircraft_types = AircraftType::all();
        return view('component.add', compact('aircraft_types'));
    }

    public function storeComponent(Request $request) {
        $validator = Validator::make($request->all(), [
            'component' => 'required',
            'manufacturer' => 'required',
            'ac_type' => 'required',
            'part_number' => 'required',
            'category' => 'required',
            'stock' => 'required|integer|min:1',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:5000',
        ]);

        if($validator->fails()) {
            return redirect()->back()->with('error', 'Please fill up all the fields.');
        }

        $at = AircraftType::find($request->ac_type);
        $idAt = $at->id;
        $componentName = $request->component;
        $manufacturer = $request->manufacturer;
        $acType = $at->manufacturer . '-' . $at->model;
        $partNumber = $request->part_number;
        $category = $request->category;
        $stock = (int) $request->stock;

        // Handle image upload sekali saja (jika gambar sama untuk semua komponen)
        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
            $imagePath = 'images/' . $imageName;
        }

        for ($i = 1; $i <= $stock; $i++) {
            $serialNumber = $partNumber . '-' . str_pad($i, 4, '0', STR_PAD_LEFT);

            $component = Component::create([
                'id_at' => $idAt,
                'component' => $componentName,
                'manufacturer' => $manufacturer,
                'ac_type' => $acType,
                'part_number' => $partNumber,
                'serial_number' => $serialNumber,
                'category' => $category,
                'status' => 'Active',
                'image_path' => $imagePath,
            ]);

            // QR Code generation (jika ingin aktifkan kembali)
            /*
            $qrText = "Component: $componentName\nPart Number: $partNumber\nSerial Number: $serialNumber";
            $fileName = 'qrcodes/' . $serialNumber . '.png';
            $filePath = storage_path('app/public/' . $fileName);

            QrCode::format('png')->size(300)->generate($qrText, $filePath);

            $component->update([
                'qr_code_path' => 'storage/' . $fileName,
            ]);
            */
        }

        return redirect()->route('component')->with('success', 'Component berhasil ditambahkan.');
    }


    public function editComponent(Request $request, $id) {
        $data = Component::find($id);

        if (!$data) {
            return redirect()->back()->with('error', 'Component not found!');
        }

        $aircraft_types = AircraftType::all();

        return view('component.edit', compact('data', 'aircraft_types'));
    }

    public function updateComponent(Request $request, $id) {
        $validator = Validator::make($request->all(), [
            'component' => 'required',
            'manufacturer' => 'required',
            'ac_type' => 'required',
            'part_number' => 'required',
            'category' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('error', 'Please fill up all the fields.');
        }

        $data = [
            'component' => $request->component,
            'part_number' => $request->part_number,
            'category' => $request->category,
        ];

        $component = Component::find($id);

        if ($component) {
            Component::where('id', $id)->update($data);
            Log::where('id_component', $component->id)->update($data);
        } else {
            return redirect()->back()->with('error', 'Component tidak ditemukan.');
        }

        return redirect()->route('component')->with('success', 'Component berhasil diperbarui.');
    }

    public function deleteComponent($id) {
        $component = Component::where('id', $id)->update(['deleted_at' => now()]);

        if (!$component) {
            return redirect()->route('component')->with('error', 'Component tidak ditemukan.');
        }

        return redirect()->route('component')->with('success', 'Component berhasil dihapus.');
    }

    public function statusComponent($id)
    {
        $component = Component::find($id);

        if (!$component) {
            return redirect()->route('component')->with('error', 'Component tidak ditemukan.');
        }

        if ($component->status != 'Damaged') {
            return redirect()->route('component')->with('error', 'Anda hanya dapat mengubah status dari "Damaged" ke "Active".');
        }

        // Ubah status dari Damaged ke Active
        $component->status = 'Active';
        $component->save();

        return redirect()->route('component')->with('success', 'Status component berhasil diubah menjadi Active.');
    }

    public function monthlyComponentReportPDF($month)
    {
        $components = ComponentOut::
            whereMonth('created_at', Carbon::parse($month)->month)
            ->whereYear('created_at', Carbon::parse($month)->year)
            ->get();

        $pdf = PDF::loadView('component.report', compact('components', 'month'));
        return $pdf->download('report-' . $month . '.pdf');
    }

    public function exportExcelMonthly($month)
    {
        $date = Carbon::parse($month);
        $fileName = 'Laporan-Komponen-Keluar-' . $date->format('F-Y') . '.xlsx';

        return Excel::download(new MonthlyComponentExport($date), $fileName);
    }

    public function exportPdf($id)
    {
        $component = Component::find($id);

        if (!$component) {
            return redirect()->route('component')->with('error', 'Component not found.');
        }

        return view('component.pdf', compact('component'));
    }

    public function detailComponent($id)
    {
        $component = Component::find($id);

        if (!$component) {
            return redirect()->route('component')->with('error', 'Component not found.');
        }

        return view('component.detail', compact('component'));
    }

    public function restore($id)
    {
        Component::where('id', $id)->update(['deleted_at' => null]);
        return redirect()->route('trash')->with('success', 'Component Restored Successfully');
    }

    public function trash($id)
    {
        $component = Component::where('id', $id)->delete();
        return redirect()->route('trash')->with('success', 'Component Deleted Successfully');
    }
}
