@extends('layouts.app')

@section('content')

<div class="container">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">

            <h3 class="fw-bold mb-1">Tambah User Baru</h3>
            <p class="text-muted">Lengkapi form di bawah untuk menambahkan user</p>

            {{-- ERROR VALIDATION --}}
            @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                {{-- Informasi Personal --}}
                <h5 class="mt-4 mb-3">
                    <i class="bi bi-person"></i> Informasi Personal
                </h5>

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" name="name"
                        class="form-control rounded-3"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Ahmad Santoso" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email *</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input type="email" name="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            placeholder="user@email.com" required>
                    </div>
                </div>

                {{-- Keamanan --}}
                <h5 class="mt-4 mb-3">
                    <i class="bi bi-lock"></i> Keamanan
                </h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Password *</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" name="password"
                                class="form-control"
                                placeholder="Minimal 8 karakter" required>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Konfirmasi Password *</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" name="password_confirmation"
                                class="form-control"
                                placeholder="Ulangi password" required>
                        </div>
                    </div>
                </div>

                {{-- Role & Tanggal --}}
                <h5 class="mt-4 mb-3">
                    <i class="bi bi-shield-check"></i> Role & Tanggal Gabung
                </h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Role *</label>
                        <select name="role" class="form-select rounded-3" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin" {{ old('role')=='admin'?'selected':'' }}>Admin Wisata</option>
                            <option value="editor" {{ old('role')=='editor'?'selected':'' }}>Editor</option>
                            <option value="user" {{ old('role')=='user'?'selected':'' }}>User</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Tanggal Gabung *</label>
                        <input type="date" name="tanggal_gabung"
                            class="form-control rounded-3"
                            value="{{ old('tanggal_gabung', date('Y-m-d')) }}"
                            required>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between">
                    <a href="{{ route('users.index') }}"
                        class="btn btn-light rounded-3 px-4">
                        Batal
                    </a>

                    <button type="submit"
                        class="btn btn-primary rounded-3 px-4">
                        Simpan User
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection