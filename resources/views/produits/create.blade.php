@extends("layout")

@section("content")

<form action="{{ route("produits.store") }}" method="post" class="w-xl mx-auto">
    @csrf
    <div class="my-3">
        <label for="nom" class="font-bold mb-2 text-xl">Nom</label>
        <input type="text" name="nom" id="nom" class="block w-full rounded-lg border border-gray-500 p-3 outline-gray-100 outline-2">
    </div>
    <div class="my-3">
        <label for="description" class="font-bold mb-2 text-xl">Description</label>
        <textarea name="description" id="description" class="block w-full rounded-lg border border-gray-500 p-3 outline-gray-100 outline-2"></textarea>
    </div>
    <div class="my-3">
        <label for="prix" class="font-bold mb-2 text-xl">Prix (en CFA)</label>
        <input type="number" name="prix" id="prix" class="block w-full rounded-lg border border-gray-500 p-3 outline-gray-100 outline-2">
    </div>
    <button type="submit" class="bg-blue-500 hover:bg-blue-600 p-3 rounded-lg block w-1/3 mx-auto text-white cursor-pointer">Ajouter produit</button>
</form>

@endsection