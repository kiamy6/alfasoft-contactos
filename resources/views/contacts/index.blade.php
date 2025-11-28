@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Contactos</h1>
        <a href="{{ route('contacts.create') }}" class="btn btn-primary">
            Novo contacto
        </a>
    </div>

    @if($contacts->count() === 0)
        <p>Não existem contactos.</p>
    @else
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Contacto</th>
                    <th>Email</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($contacts as $contact)
                    <tr>
                        <td>{{ $contact->name }}</td>
                        <td>{{ $contact->contact }}</td>
                        <td>{{ $contact->email }}</td>
                        <td class="text-end">
                            <a href="{{ route('contacts.show', $contact) }}" class="btn btn-sm btn-secondary">
                                Ver
                            </a>
                            <a href="{{ route('contacts.edit', $contact) }}" class="btn btn-sm btn-warning">
                                Editar
                            </a>
                            <form action="{{ route('contacts.destroy', $contact) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem a certeza que pretende apagar este contacto?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    Apagar
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $contacts->links() }}
    @endif
@endsection
