@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4">Novo contacto</h1>

    <form action="{{ route('contacts.store') }}" method="POST" class="card p-4">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Nome</label>
            <input
                type="text"
                name="name"
                id="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}"
            >
            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="contact" class="form-label">Contacto</label>
            <input
                type="text"
                name="contact"
                id="contact"
                class="form-control @error('contact') is-invalid @enderror"
                value="{{ old('contact') }}"
            >
            @error('contact')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input
                type="email"
                name="email"
                id="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}"
            >
            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('contacts.index') }}" class="btn btn-secondary">
                Voltar
            </a>
            <button type="submit" class="btn btn-primary">
                Guardar
            </button>
        </div>
    </form>
@endsection
