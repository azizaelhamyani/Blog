<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Calcul de la somme</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-10 rounded-xl shadow-lg text-center">

        <h1 class="text-3xl font-bold text-blue-700 mb-6">
            Calcul de la somme
        </h1>

        <p class="text-xl text-gray-700 mb-4">
            X = {{ $x }}
        </p>

        <p class="text-xl text-gray-700 mb-4">
            Y = {{ $y }}
        </p>

        <div class="bg-blue-100 p-5 rounded-lg">
            <p class="text-2xl font-bold text-blue-800">
                {{ $x }} + {{ $y }} = {{ $resultat }}
            </p>
        </div>

    </div>

</body>
</html>