@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi-person-circle me-2"></i>My Profile</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-muted mb-1">Name</label>
                            <div class="fw-semibold fs-5">{{ Auth::user()->name }}</div>
                        </div>
                        <hr>
                        <div class="mb-0">
                            <label class="form-label text-muted mb-1">Email</label>
                            <div class="fw-semibold fs-5">{{ Auth::user()->email }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
