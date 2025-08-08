@extends("layout")

@section("content")

<a href="{{ route("produits.index") }}" class="font-bold text-xl mb-5 block">
    <span class="fa-solid fa-arrow-left text-2xl hover:opacity-40 duration-300"></span>
</a>

<div class="border border-slate-200 rounded-2xl p-10 grid grid-cols-2 gap-10 text-center">
    <div class="flex flex-col gap-3">
        <p class="font-bold mb-2 text-xl">Nom</p>
        <p>{{ $produit->nom }}</p>
    </div>
    <div class="flex flex-col gap-3">
        <p class="font-bold mb-2 text-xl">Description</p>
        <p>{{ $produit->description }}</p>
    </div>
    <div class="flex flex-col gap-3">
        <p class="font-bold mb-2 text-xl">Prix</p>
        <p>{{ $produit->prix }}</p>
    </div>
    <form action="{{ route("produits.destroy", $produit->id) }}" method="post" class="col-span-2 flex justify-end">
        @csrf
        @method("DELETE")
        <button type="submit" class="bg-red-500 hover:bg-red-600 p-3 rounded-2xl text-white block w-1/4 cursor-pointer">Supprimer</button>
    </form>
</div>

@endsection