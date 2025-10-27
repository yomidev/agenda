@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-white shadow-md rounded-lg p-6">
    <h1 class="text-2xl font-semibold mb-4 text-center">✏️ Editar Grupo</h1>

    <form action="{{ route('groups.update', $group) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-medium mb-2">Nombre del grupo</label>
            <input type="text" name="name" id="name" value="{{ old('name', $group->name) }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                required>
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('groups.index') }}"
                class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300 transition">
                Cancelar
            </a>
            <button type="submit"
                class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">
                Actualizar Grupo
            </button>
        </div>
    </form>
</div>
@endsection
