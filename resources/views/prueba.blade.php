<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba Tailwind</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <h1 class="text-3xl font-bold text-blue-600">¡Hola Tailwind!</h1>
    <div x-data="{ open: false }">
    <button @click="open = !open" class="bg-blue-500 text-white px-4 py-2 rounded">
        Mostrar mensaje
    </button>
    <p x-show="open" class="mt-2 text-green-600">¡Alpine funciona!</p>
</div>
<p>Hoy es {{ date('d/m/Y') }}</p>

</body>
</html>
