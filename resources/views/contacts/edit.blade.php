@extends('layouts.app')

@section('content')
    <div class="max-w-lg mx-auto bg-white shadow-md rounded-lg p-6">
        <h1 class="text-2xl font-semibold mb-4">Editar Contacto</h1>
        <form action="{{ route('contacts.update', $contact->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="name" class="block font-medium text-gray-700 mb-1">Nombre</label>
                <input type="text" name="name" id="name" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" required value="{{ $contact->name }}">
            </div>
            <div class="mb-4">
                <label for="email" class="block font-medium text-gray-700 mb-1">Correo electronico</label>
                <input type="email" name="email" id="email" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" value="{{ $contact->email }}">
            </div>
            <div class="mb-4">
                <label for="address" class="block font-medium text-gray-700 mb-1">Dirección</label>
                <textarea name="address" id="address" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">{{$contact->address}}</textarea>
            </div>
            <div class="mb-4">
                <label for="group" class="block font-medium text-gray-700 mb-1">Grupo</label>
                <select name="group" id="group" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                    @foreach($groups as $group)
                        <option value="{{ $group->id }}" @selected($contact->id_group == $group->id)>{{$group->name}}</option>
                    @endforeach
                </select>
            </div>
            <div id="phones-section" class="mb-4">
                <label for="phones" class="block font-medium text-gray-700 mb-1">Telefonos</label>
                @foreach($contact->phones as $phone)
                    <input type="text" name="phones[]" placeholder="Ej. 449 123 4567" class="flex-1 border border-gray-300 rounded-lg px-3 py-2 focus: outline-none focus:ring-2 focus:ring-indigo-500" value="{{$phone->number}}">
                @endforeach
                    <button type="button" id="add-phone" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">+ Añadir telefono</button>
            </div>
            <div class="flex justify-end space-x-3">
                <a href="{{ route('contacts.index')}}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded">Cancelar</a>
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Actualizar</button>
            </div>
        </form>
    </div>
    <script>
        document.getElementById('add-phone').addEventListener('click', () => {
            const section = document.getElementById('phones-section');
            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'phones[]';
            input.placeholder = 'Ej. 449 123 4567';
            input.className = 'w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500';
            section.appendChild(input);
        })
    </script>

@endsection
