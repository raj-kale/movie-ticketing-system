@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="col-md-4 mx-auto">
    <div class="card">
        <div class="card-header text-center"><h4>Create Account</h4></div>

        <div class="card-body">

            <form method="POST" action="{{ route('register.submit') }}">
                @csrf

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" class="form-control" name="name" required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" class="form-control" name="email" required>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" class="form-control" name="password" required>
                </div>

                <button class="btn btn-success w-100">Create Account</button>
            </form>

        </div>
    </div>
</div>
@endsection
