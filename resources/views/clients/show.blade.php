@extends("layout")

@section("content")

<a href="{{ route("clients.index") }}" class="font-bold text-xl mb-5 block">
    <span class="fa-solid fa-arrow-left text-2xl hover:opacity-40 duration-300"></span>
</a>

<div class="border border-slate-200 rounded-2xl p-10 grid grid-cols-2 gap-10 text-center">
    <div class="flex flex-col gap-3">
        <p class="font-bold mb-2 text-xl">Prénom & Nom</p>
        <p>{{ $client->nom }}</p>
    </div>
    <div class="flex flex-col gap-3">
        <p class="font-bold mb-2 text-xl">Email</p>
        <p>{{ $client->email }}</p>
    </div>
    <div class="flex flex-col gap-3">
        <p class="font-bold mb-2 text-xl">Téléphone</p>
        <p>{{ $client->telephone }}</p>
    </div>
    <div class="flex flex-col gap-3">
        <p class="font-bold mb-2 text-xl">Adresse</p>
        <p>{{ $client->adresse }}</p>
    </div>
    <form action="{{ route("clients.destroy", $client->id) }}" method="post" class="col-span-2 flex justify-end">
        @csrf
        @method("DELETE")
        <button type="submit" class="bg-red-500 hover:bg-red-600 p-3 rounded-2xl text-white block w-1/4 cursor-pointer">Supprimer</button>
    </form>
</div>

@endsection