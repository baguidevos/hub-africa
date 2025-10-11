<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Accès Interdit</title>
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
            <img src="{{ asset('images/errors/403.png') }}"
                 alt="Accès sécurisé"
                 class="w-72 h-56 mx-auto rounded-xl object-cover shadow-sm hover:scale-105 transition-transform duration-300">
        </div>

        <!-- Error Code -->
        <div class="text-6xl font-bold text-blue-500 mb-4 drop-shadow-sm">403</div>

        <!-- Title -->
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Accès Interdit</h1>

        <!-- Message -->
        <p class="text-lg text-gray-600 mb-2">
            Vous n'avez pas les autorisations nécessaires pour accéder à cette ressource.
        </p>

        <!-- Description -->
        <p class="text-gray-500 mb-8">
            Cette page est protégée et nécessite des permissions spéciales.
        </p>

        <!-- Action Button -->
        <a href="#"
           class="inline-flex items-center gap-2 px-6 py-3 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-xl transition-all duration-300 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-blue-500/30">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 16 16">
                <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zM7.5 3.5a.5.5 0 0 1 1 0v1.71l4.097 4.097a.75.75 0 1 1-1.06 1.06L8.5 7.31V12.5a.5.5 0 0 1-1 0V7.31L4.463 10.347a.75.75 0 0 1-1.06-1.06L7.5 5.21V3.5z"/>
            </svg>
            Retourner à l'accueil
        </a>
    </div>
</body>
</html>
