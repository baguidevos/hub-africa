<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Erreur Serveur</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen flex items-center justify-center p-4">
    <div class="text-center max-w-md mx-auto">
        <!-- Illustration -->
        <div class="mb-8">
            <img src="{{ asset('images/errors/500.png') }}"
                 alt="Robot cassé"
                 class="w-72 h-56 mx-auto rounded-xl object-cover shadow-sm hover:scale-105 transition-transform duration-300">
        </div>

        <!-- Error Code -->
        <div class="text-6xl font-bold text-blue-500 mb-4 drop-shadow-sm">500</div>

        <!-- Title -->
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Erreur Serveur</h1>

        <!-- Message -->
        <p class="text-lg text-gray-600 mb-2">
            Houston, nous avons un problème ! Notre serveur rencontre une difficulté technique.
        </p>

        <!-- Description -->
        <p class="text-gray-500 mb-8">
            Une erreur interne s'est produite. Notre équipe technique a été notifiée.
        </p>

        <!-- Action Button -->
        <button onclick="window.location.reload()"
                class="inline-flex items-center gap-2 px-6 py-3 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-xl transition-all duration-300 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-blue-500/30">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 16 16">
                <path d="M11.534 7h3.932a.25.25 0 0 1 .192.41l-1.966 2.36a.25.25 0 0 1-.384 0l-1.966-2.36a.25.25 0 0 1 .192-.41zm-11 2h3.932a.25.25 0 0 0 .192-.41L2.692 6.23a.25.25 0 0 0-.384 0L.342 8.59A.25.25 0 0 0 .534 9z"/>
                <path fill-rule="evenodd" d="M8 3c-1.552 0-2.94.707-3.857 1.818a.5.5 0 1 1-.771-.636A6.002 6.002 0 0 1 13.917 7H12.9A5.002 5.002 0 0 0 8 3zM3.1 9a5.002 5.002 0 0 0 8.757 2.182.5.5 0 1 1 .771.636A6.002 6.002 0 0 1 2.083 9H3.1z"/>
            </svg>
            Rafraîchir la page
        </button>
    </div>
</body>
</html>
