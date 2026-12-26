@extends('layouts.app')
@section('title', 'Login - CampusFind')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-3 text-center">Login CampusFind</h4>
                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label d-block">Login Sebagai:</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="role" id="roleMhs" value="mahasiswa" checked>
                            <label class="btn btn-outline-primary" for="roleMhs">Mahasiswa</label>
                            <input type="radio" class="btn-check" name="role" id="roleAdmin" value="admin">
                            <label class="btn btn-outline-primary" for="roleAdmin">Admin</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
