@extends('layouts.app')

@section('title', 'Add User')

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
            <h4 class="card-title">Regist New User</h4>
            <p class="card-title-desc">Please fill in the form below.</p>

            <form action="/register-check" method="post">
                @csrf
                <div class="modal-body">

                    <div class="row mb-3">
                        <label for="name" class="col-sm-2 col-form-label">Name</label>
                        <div class="col-sm-10">
                            <input type="hidden" id="id" class="form-control" name="id">
                            <input type="text" id="name" class="form-control" name="name" placeholder="Enter your Name">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="email" class="col-sm-2 col-form-label">Email</label>
                        <div class="col-sm-10">
                            <input type="text" id="email" class="form-control" name="email" placeholder="Enter your Email">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="password" class="col-sm-2 col-form-label">Password</label>
                        <div class="col-sm-10">
                            <input type="password" id="password" class="form-control" name="password" placeholder="Enter your Password">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="repeat_password" class="col-sm-2 col-form-label">Repeat Password</label>
                        <div class="col-sm-10">
                            <input type="password" id="repeat_password" class="form-control" name="repeat_password" placeholder="Enter your Password again">
                        </div>
                    </div>

                </div>

                <div class="modal-footer mb-4">
                    <a href="{{ route('back') }}" type="button" class="btn btn-light me-3">Close</a>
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
