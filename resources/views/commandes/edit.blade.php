@extends("layout")

@section("content")

@if ($errors->any())
    <p class="bg-red-500/50 p-3 w-1/3 mx-auto my-3" id="msg">
        $errors->all()
    </p>
@endif

<form action="{{ route("commandes.update", $commande) }}" method="post" class="w-xl mx-auto">
    @csrf
    @method("PUT")
    <div class="my-3">
        <label for="client_id" class="font-bold mb-2 text-xl">Client</label>
        <select type="text" name="client_id" id="client_id" class="block w-full rounded-lg border border-gray-500 p-3 outline-gray-100 outline-2">
            @foreach ($clients as $client)
                <option value="{{ $client->id }}" {{ $commande->client_id == $client->id ? "selected" : "" }}>{{ $client->nom }}</option>
            @endforeach
        </select>
    </div>

    <label for="produits" class="font-bold mb-2 text-xl">Produits</label>
    <div class="my-3 grid grid-cols-2 gap-5 max-h-96 overflow-y-auto">
        @foreach ($produits as $produit)
            <div>
                <input type="checkbox" name="produits[]" id="prod{{ $produit->id }}" value="{{ $produit->id }}" {{ in_array($produit->id, $commande->produits) ? "checked" : "" }}>
                <label for="prod{{ $produit->id }}" class="mb-2 text-xl">{{ $produit->nom }}</label>
            </div>
        @endforeach
    </div>
    <button type="submit" class="bg-blue-500 hover:bg-blue-600 p-3 rounded-lg block w-1/3 mx-auto text-white cursor-pointer">Modifier Commande</button>
</form>

@endsection