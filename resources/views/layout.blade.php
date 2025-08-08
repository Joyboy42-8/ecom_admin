<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Gestion E-Commerce</title>
    @vite('resources/css/app.css')
    <script src="https://kit.fontawesome.com/7880d5522c.js" crossorigin="anonymous"></script>
</head>
<body class="bg-gray-50 flex h-screen text-gray-800">
    <aside class="w-64 h-screen bg-blue-900 p-4 text-white flex flex-col justify-between items-center">
        <a href="{{ route("home") }}">
            <h2 class="text-2xl font-bold mb-4">
                <span class="fa-solid fa-shop"></span> 
                JB Panel
            </h2>
        </a>
        <ul class="space-y-10 text-center w-full px-5">
          <li class="bg-blue-600/30 p-3 rounded-xl cursor-pointer hover:scale-105 duration-300"><a href="{{ route("clients.index") }}" class="w-full"><span class="fa-solid fa-users"></span> Clients</a></li>
          <li class="bg-blue-600/30 p-3 rounded-xl cursor-pointer hover:scale-105 duration-300"><a href="{{ route("produits.index") }}" class="w-full"><span class="fa-solid fa-bag-shopping"></span> Produits</a></li>
          <li class="bg-blue-600/30 p-3 rounded-xl cursor-pointer hover:scale-105 duration-300"><a href="{{ route("commandes.index") }}" class="w-full"><span class="fa-solid fa-money-bills"></span> Commandes</a></li>
        </ul>
        <p class="font-thin hover:underline">By JOYBOY_42-8</p>
    </aside>
    <main class="grow flex flex-col h-screen">
        <header class="bg-white shadow-sm border-b-2 border-b-blue-900 py-3 px-10 flex justify-between items-center">
            <h1 class="text-blue-900 font-bold text-2xl">Sung Jin Woo</h1>
            <div class="size-12 rounded-full bg-blue-900 flex justify-center items-center"><span class="fa-solid fa-user text-white"></span></div>
        </header>
        <section class="grow overflow-y-auto p-5">
            {{-- Components Boutons
            <button class="bg-blue-500 hover:bg-blue-600 p-3 rounded-2xl block w-30">Ok</button>
            <button class="bg-green-500 hover:bg-green-600 p-3 rounded-2xl block w-30">Ok</button> --}}
            @yield("content")
        </section>
    </main>

    <script>
        let msg = document.getElementById("msg");
        setTimeout(() => {
            msg.style.display = "none";
        }, 2000);
    </script>
</body>
</html>