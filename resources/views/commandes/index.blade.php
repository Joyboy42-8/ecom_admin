@extends("layout")

@section("content")

<a href="{{ route("commandes.create") }}" class="bg-green-500 hover:bg-green-600 p-3 rounded-2xl block mx-auto mb-5 w-1/5 text-center text-white">Ajouter Commande</a>

@if(session("success"))
    <p class="bg-green-500/50 p-3 w-1/3 mx-auto my-3" id="msg">{{ session("success") }}</p>
@endif

<table class="min-w-full bg-white border border-gray-200 rounded-lg overflow-x-auto mb-5">
    <thead class="bg-gray-50">
        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Commande</th>
        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Client</th>
        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Actions</th>
    </thead>
    <tbody>
        @forelse ($commandes as $commande)
            <tr class="border-t border-t-blue-500 hover:bg-gray-50">
                <td class="px-4 py-3 text-sm text-gray-700">#{{ $commande->id }}</td>
                <td class="px-4 py-3 text-sm text-gray-700">{{ $commande->client->nom}}</td>
                <td class="px-4 py-3 text-sm text-gray-700">{{ $commande->created_at->format("d/m/Y") }}</td>
                <td class="px-4 py-3 text-sm text-gray-700 flex gap-5 justify-center items-center">
                    <a href="{{ route("commandes.show", $commande->id) }}" class="bg-amber-300 hover:bg-amber-400 p-3 rounded-2xl text-white">
                        <span class="fa-solid fa-eye"></span>
                    </a>
                    <a href="{{ route("commandes.edit", $commande->id) }}" class="bg-blue-300 hover:bg-blue-400 p-3 rounded-2xl text-white">
                        <span class="fa-solid fa-pen-to-square"></span>
                    </a>
                    <form action="{{ route("commandes.destroy", $commande->id) }}" method="post">
                        @csrf
                        @method("DELETE")
                        <button type="submit" class="bg-red-300 hover:bg-red-400 p-3 rounded-2xl text-white"><span class="fa-solid fa-trash"></span></</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr colspan="4" class="px-4 py-4 text-center text-gray-500">
                Aucune Commande trouvée
            </tr>
        @endforelse
        
    </tbody>

</table>

    {{ $commandes->links() }}
@endsection