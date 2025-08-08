@extends("layout")

@section("content")

<section class="px-5 flex justify-between items-center mb-5">
    <a href="{{ route("clients.create") }}" class="bg-green-500 hover:bg-green-600 p-3 rounded-2xl w-1/5 text-center text-white">Ajouter Client</a>

    <form method="GET" action="{{ route('clients.index') }}" class="flex gap-3">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Rechercher..." class="w-full rounded-lg border border-gray-500 p-3 outline-gray-100 outline-2">
        <button type="submit" class="bg-blue-500 hover:bg-blue-600 p-3 rounded-lg w-1/3 mx-auto text-white cursor-pointer">Rechercher</button>
    </form>
</section>

@if(session("success"))
    <p class="bg-green-500/50 p-3 w-1/3 mx-auto my-3" id="msg">{{ session("success") }}</p>
@endif

<div class="overflow-x-auto">
    <table class="table-auto w-full mb-5">
        <thead class="bg-slate-400">
            <th class="p-3">Nom & Prénom</th>
            <th class="p-3">Email</th>
            <th class="p-3">Actions</th>
        </thead>
        <tbody>
            @foreach ($clients as $client)
                <tr class="border-y border-y-slate-300 hover:bg-slate-200 duration-300">
                    <td class="p-3">{{ $client->nom }}</td>
                    <td class="p-3">{{ $client->email }}</td>
                    <td class="p-3 flex gap-5 items-center justify-center">
                        <a href="{{ route("clients.show", $client->id) }}" class="bg-amber-300 hover:bg-amber-400 p-2 rounded-xl text-white">
                            <span class="fa-solid fa-eye"></span>
                        </a>
                        <a href="{{ route("clients.edit", $client->id) }}" class="bg-blue-300 hover:bg-blue-400 p-2 rounded-xl text-white">
                            <span class="fa-solid fa-pen-to-square"></span>
                        </a>
                        <form action="{{ route("clients.destroy", $client->id) }}" method="post">
                            @csrf
                            @method("DELETE")
                            <button type="submit" class="bg-red-400 hover:bg-red-600 p-2 rounded-xl text-white">
                                <span class="fa-solid fa-trash"></span>
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $clients->appends(['search' => $search])->links() }}

@endsection