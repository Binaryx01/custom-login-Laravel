@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <span>Admin Dashboard</span>

                    <!-- Logout Button -->
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-light text-dark">
                            Logout
                        </button>
                    </form>
                </div>

                <div class="card-body">
                    <h4>Welcome Admin {{ auth()->user()->name }}!</h4>
                    <p>You have administrator privileges.</p>
                    
                    <!-- Admin-specific content -->
                    <div class="mt-4">
                        <a href="#" class="btn btn-danger">Manage Users</a>
                        <a href="#" class="btn btn-warning">System Settings</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
