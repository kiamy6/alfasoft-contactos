@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4">Editar contacto</h1>

    <form action="{{ route('contacts.update', $contact) }}" method="POST" class="card p-4">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Nome</label>
            <input
                type="text"
                name="name"
                id="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $contact->name) }}"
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
                value="{{ old('contact', $contact->contact) }}"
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
                value="{{ old('email', $contact->email) }}"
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
                Atualizar
            </button>
        </div>
    </form>
@endsection
