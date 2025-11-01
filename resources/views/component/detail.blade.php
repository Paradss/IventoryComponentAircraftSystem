@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow rounded">
        <div class="row g-0">
            <div class="col-md-4">
                <div class="p-3">
                    @if($component->image_path)
                        <img src="{{ asset($component->image_path) }}" class="img-fluid rounded" alt="Component Image">
                    @else
                        <img src="{{ asset('images/default.png') }}" class="img-fluid rounded" alt="No Image">
                    @endif
                </div>
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h3 class="card-title mb-3">{{ $component->component }}</h3>
                    <div class="mb-2"><strong>Part Number:</strong> {{ $component->part_number }}</div>
                    <div class="mb-2"><strong>Serial Number:</strong> {{ $component->serial_number }}</div>
                    <div class="mb-2"><strong>Cocok untuk Aircraft:</strong> {{ $component->ac_type }}</div>
                    <div class="mb-2"><strong>Vendor:</strong> {{ $component->manufacturer }}</div>
                    <div class="mb-2"><strong>Kategori:</strong> {{ $component->category }}</div>
                    <div class="mb-2"><strong>Status:</strong>
                        <span class="badge {{ $component->status == 'Available' ? 'bg-success' : 'bg-danger' }}">
                            {{ $component->status }}
                        </span>
                    </div>
                    <div class="text-end text-md-end text-center">
                        <a href="{{ route('component') }}" class="btn btn-secondary btn-lg w-100 mt-4">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
