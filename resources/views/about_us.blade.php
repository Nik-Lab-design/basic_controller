<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Over Ons - Ons Bedrijf</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 min-h-screen p-6">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Over Ons</h1>
        <p class="text-gray-700 leading-relaxed">
            Wij geloven in het bouwen van digitale oplossingen die écht helpen. Onze kernwaarden zijn kwaliteit, innovatie en samenwerking.
        </p>
        <div class="mt-6">
            <a href="{{ route('Pages.home') }}" class="inline-block px-5 py-2 bg-gray-600 text-white rounded">← Terug naar Home</a>
        </div>
    </div>
</body>
</html>