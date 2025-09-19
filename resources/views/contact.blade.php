<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Ons Bedrijf</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 min-h-screen p-6">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Contactgegevens</h1>
        <div class="space-y-3 text-gray-700">
            <p><strong>Adres:</strong> Innovatiestraat 123, Den Haag</p>
            <p><strong>Email:</strong> info@fictiefbedrijf.nl</p>
            <p><strong>Telefoon:</strong> +31 6 12345678</p>
        </div>
        <div class="mt-6">
            <a href="{{ route('Pages.home') }}" class="inline-block px-5 py-2 bg-gray-600 text-white rounded">← Terug naar Home</a>
        </div>
    </div>
</body>
</html>