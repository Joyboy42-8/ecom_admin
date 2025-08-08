@extends("layout")

@section("content")

<section class="px-5 flex justify-between items-center mb-5">
    <a href="{{ route("produits.create") }}" class="bg-green-500 hover:bg-green-600 p-3 rounded-2xl w-1/5 text-center text-white">Ajouter Produit</a>

    <form method="GET" action="{{ route('produits.index') }}" class="flex gap-3">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Rechercher..." class="w-full rounded-lg border border-gray-500 p-3 outline-gray-100 outline-2">
        <button type="submit" class="bg-blue-500 hover:bg-blue-600 p-3 rounded-lg w-1/3 mx-auto text-white cursor-pointer">Rechercher</button>
    </form>
</section>

@if (session("success"))
    <p class="bg-green-500/50 p-3 w-1/3 mx-auto my-3" id="msg">{{ session("success") }}</p>
@endif

<div class="grid grid-cols-3 gap-4 mb-5">
    @foreach ($produits as $produit)
        <article class="max-w-sm rounded-xl overflow-hidden shadow-lg bg-white border border-gray-200 p-3">
            <img src="{{ asset("item.jpg") }}" alt="Shop Item" class="block max-h-50 rounded-xl w-full hover:opacity-60" title="Item">
            <h2 class="text-xl text-primary font-thin mt-3">{{ $produit->nom }}</h2>
            <p class="mb-3 font-bold text-xl">{{ $produit->prix }} FCFA</p>
            <div class="flex gap-3 justify-end">
                <a href="{{ route("produits.show", $produit->id) }}" class="bg-amber-300 hover:bg-amber-400 p-3 rounded-xl text-white"><span class="fa-solid fa-eye"></span></a>
                <a href="{{ route("produits.edit", $produit->id) }}" class="bg-blue-300 hover:bg-blue-400 p-3 rounded-xl text-white"><span class="fa-solid fa-pen-to-square"></span></a>
                <form action="{{ route("produits.destroy", $produit->id) }}" method="post">
                    @csrf
                    @method("DELETE")
                    <button type="submit" class="bg-red-300 hover:bg-red-400 p-3 rounded-xl text-white"><span class="fa-solid fa-trash"></span></button>
                </form>
            </div>
        </article>
    @endforeach
</div>

{{ $produits->appends(['search' => $search])->links() }}

@endsection