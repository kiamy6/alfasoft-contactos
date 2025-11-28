@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4">Detalhes do contacto</h1>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Nome:</strong> {{ $contact->name }}</p>
            <p><strong>Contacto:</strong> {{ $contact->contact }}</p>
            <p><strong>Email:</strong> {{ $contact->email }}</p>
        </div>
    </div>

    <div class="d-flex justify-content-between">
        <a href="{{ route('contacts.index') }}" class="btn btn-secondary">
            Voltar
        </a>

        <div>
            <a href="{{ route('contacts.edit', $contact) }}" class="btn btn-warning">
                Editar
            </a>

            <form action="{{ route('contacts.destroy', $contact) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem a certeza que pretende apagar este contacto?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    Apagar
                </button>
            </form>
        </div>
    </div>
@endsection
