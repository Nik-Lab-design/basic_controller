<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ons Team - Ons Bedrijf</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 min-h-screen p-6">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-800 text-center mb-6">Ons Team</h1>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-lg shadow text-center">
                <div class="w-20 h-20 bg-blue-100 rounded-full mx-auto mb-3 flex items-center justify-center">
                    👤
                </div>
                <h3 class="font-semibold text-gray-800">Anna Jansen</h3>
                <p class="text-sm text-gray-600">Frontend Developer</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow text-center">
                <div class="w-20 h-20 bg-green-100 rounded-full mx-auto mb-3 flex items-center justify-center">
                    👤
                </div>
                <h3 class="font-semibold text-gray-800">Tom Vermeulen</h3>
                <p class="text-sm text-gray-600">Backend Developer</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow text-center">
                <div class="w-20 h-20 bg-purple-100 rounded-full mx-auto mb-3 flex items-center justify-center">
                    👤
                </div>
                <h3 class="font-semibold text-gray-800">Lisa de Vries</h3>
                <p class="text-sm text-gray-600">UX Designer</p>
            </div>
        </div>
        <div class="text-center mt-8">
            <a href="{{ route('Pages.home') }}" class="inline-block px-5 py-2 bg-gray-600 text-white rounded">← Terug naar Home</a>
        </div>
    </div>
</body>
</html>