@extends("layout")

@section("content")

<a href="{{ route("commandes.index") }}" class="font-bold text-xl mb-5 block">
    <span class="fa-solid fa-arrow-left text-2xl hover:opacity-40 duration-300"></span>
</a>

<h1 class="text-center font-thin">Commande N°<span class="text-4xl font-bold">{{ $commande->id }}</span></h1>

<div class="flex flex-col gap-5">
    <h1 class="text-xl font-thin">Informations du Client</h1>
    <div class="border border-slate-200 rounded-2xl p-10 grid grid-cols-2 gap-10 text-center">
        <div class="flex flex-col gap-3">
            <p class="font-bold mb-2 text-xl">Prénom & Nom du Client</p>
            <p>{{ $client->nom }}</p>
        </div>
        <div class="flex flex-col gap-3">
            <p class="font-bold mb-2 text-xl">Email du Client</p>
            <p>{{ $client->email }}</p>
        </div>
        <div class="flex flex-col gap-3">
            <p class="font-bold mb-2 text-xl">Téléphone du Client</p>
            <p>{{ $client->telephone }}</p>
        </div>
        <div class="flex flex-col gap-3">
            <p class="font-bold mb-2 text-xl">Adresse du Client</p>
            <p>{{ $client->adresse }}</p>
        </div>
    </div>

    {{-- Info sur les produits --}}
    <h1 class="text-xl font-thin">Informations de la Commande</h1>
    <div class="border border-slate-200 rounded-2xl p-10 text-center">
        <ul class="w-full grid grid-cols-2 gap-5">
            @foreach ($produits as $produit)
                <li class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300 transition flex justify-between items-center w-full">
                    <p>{{ $produit->nom }}</p>
                    <img src="{{ asset("item.jpg") }}" alt="Shop Item" class="block size-10 rounded-md hover:opacity-60" title="Item">
                </li>
            @endforeach
        </ul>
        <form action="{{ route("commandes.destroy", $commande->id) }}" method="post" class="mt-5 flex justify-end">
            @csrf
            @method("DELETE")
            <button type="submit" class="bg-red-500 hover:bg-red-600 p-3 rounded-2xl text-white block w-1/4 cursor-pointer">Supprimer la commande</button>
        </form>
    </div>
</div>

@endsection