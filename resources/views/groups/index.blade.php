@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mt-8">
    <h1 class="text-2xl font-bold mb-4">📂 Grupos</h1>

    @if (session('success'))
        <div class="p-3 mb-4 bg-green-100 text-green-800 border border-green-300 rounded">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('groups.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">➕ Nuevo grupo</a>

    <table class="w-full mt-6 bg-white shadow rounded">
        <thead class="bg-gray-100 text-gray-600">
            <tr>
                <th class="p-2 text-left">Nombre</th>
                <th class="p-2 text-left">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($groups as $group)
            <tr class="border-t">
                <td class="p-2">{{ $group->name }}</td>
                <td class="p-2 flex gap-2">
                    <a href="{{ route('groups.edit', $group->id) }}" class="text-blue-600 hover:underline">Editar</a>
                    <form method="POST" action="{{ route('groups.delete', $group->id) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
