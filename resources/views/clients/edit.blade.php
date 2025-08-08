@extends("layout")

@section("content")

<form action="{{ route("clients.update", $client->id) }}" method="post" class="w-xl mx-auto">
    @csrf
    @method("PUT")
    <div class="my-3">
        <label for="nom" class="font-bold mb-2 text-xl">Nom & Prénom</label>
        <input type="text" name="nom" id="nom" class="block w-full rounded-lg border border-gray-500 p-3 outline-gray-100 outline-2" value="{{ old("nom", $client->nom) }}">
    </div>
    <div class="my-3">
        <label for="email" class="font-bold mb-2 text-xl">Email</label>
        <input type="email" name="email" id="email" class="block w-full rounded-lg border border-gray-500 p-3 outline-gray-100 outline-2" value="{{ old("email", $client->email) }}">
    </div>
    <div class="my-3">
        <label for="telephone" class="font-bold mb-2 text-xl">Téléphone</label>
        <input type="tel" name="telephone" id="telephone" class="block w-full rounded-lg border border-gray-500 p-3 outline-gray-100 outline-2"
        value="{{ old("telephone", $client->telephone) }}">
    </div>
    <div class="my-3">
        <label for="adresse" class="font-bold mb-2 text-xl">Adresse</label>
        <input type="text" name="adresse" id="adresse" class="block w-full rounded-lg border border-gray-500 p-3 outline-gray-100 outline-2"
        value="{{ old("adresse", $client->adresse) }}">
    </div>
    <button type="submit" class="bg-blue-500 hover:bg-blue-600 p-3 rounded-lg block w-1/3 mx-auto text-white cursor-pointer">Modifier Client</button>
</form>

@endsection