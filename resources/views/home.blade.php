<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Ons Bedrijf</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 min-h-screen flex flex-col items-center p-6">
    <div class="text-center mb-10">
        <h1 class="text-3xl font-bold text-gray-800">Welkom bij Ons Bedrijf</h1>
        <p class="mt-2 text-gray-600">Wij bieden digitale oplossingen met aandacht voor kwaliteit.</p>
    </div>

    <div class="flex flex-col sm:flex-row gap-4">
        <a href="{{ route('Pages.contact') }}" class="px-6 py-3 bg-blue-600 text-white font-medium rounded-lg">Contact</a>
        <a href="{{ route('Pages.aboutUs') }}" class="px-6 py-3 bg-green-600 text-white font-medium rounded-lg">Over Ons</a>
        <a href="{{ route('Pages.ourTeam') }}" class="px-6 py-3 bg-purple-600 text-white font-medium rounded-lg">Ons Team</a>
    </div>
</body>
</html>