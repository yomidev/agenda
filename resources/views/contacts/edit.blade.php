@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold mb-4">✏️ Editar Contacto</h1>
<div class="max-w-lg mx-auto bg-white shadow-md rounded-lg p-6">
<form action="{{ route('contacts.update', $contact) }}" method="POST" class="space-y-4">
  @csrf
  @method('PUT')

  <div class="mb-4">
    <label class="block font-medium text-gray-700 mb-1">Nombre</label>
    <input type="text" name="name" value="{{$contact->name }}" required
          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
  </div>

  <div class="mb-4">
    <label class="block font-medium text-gray-700 mb-1">Correo electrónico</label>
    <input type="email" name="email" value="{{$contact->email }}"
           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
  </div>
    <div class="mb-4">
        <label class="block font-medium text-gray-700 mb-1">Dirección</label>
        <textarea name="address"
            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">{{$contact->address}}</textarea>
    </div>

  <div class="mb-4">
    <label class="block font-medium text-gray-700 mb-1">Grupo</label>
    <select name="group" required
            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
      @foreach ($groups as $group)
        <option value="{{ $group->id }}" @selected($contact->group_id == $group->id)>{{ $group->name }}</option>
      @endforeach
    </select>
  </div>

  <div id="phones-section" class="mb-4">
    <label class="block font-medium text-gray-700 mb-2">Teléfonos</label>

    @foreach ($contact->phones as $phone)
      <input type="text" name="phones[]" value="{{ $phone->number }}"
             class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 mt-4">
    @endforeach

    <button type="button" id="add-phone" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">+ Añadir teléfono</button>
  </div>

  <div class="flex justify-end">
    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Actualizar</button>
  </div>
</form>
</div>

<script>
  document.getElementById('add-phone').addEventListener('click', () => {
    const section = document.getElementById('phones-section');
    const input = document.createElement('input');
    input.type = 'text';
    input.name = 'phones[]';
    input.placeholder = 'Ej: 4491234567';
    input.className = 'w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 mb-4';
    section.appendChild(input);
  });
</script>
@endsection
