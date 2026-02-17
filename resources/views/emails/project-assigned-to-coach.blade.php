<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #eee;
            border-radius: 5px;
        }

        .header {
            background-color: #f8f9fa;
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        .content {
            padding: 20px;
        }

        .footer {
            font-size: 0.8em;
            color: #777;
            text-align: center;
            margin-top: 20px;
        }

        .info-box {
            background-color: #e9ecef;
            padding: 15px;
            border-radius: 4px;
            margin: 10px 0;
        }

        .label {
            font-weight: bold;
        }

        .button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #E44CBC;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2>Nouveau Projet Attribué</h2>
        </div>
        <div class="content">
            <p>Bonjour {{ $coach->name }},</p>
            <p>Un nouveau projet vient de vous être attribué par votre structure d'accompagnement.</p>

            <div class="info-box">
                <p><span class="label">Projet :</span> {{ $projet->nom_du_projet }}</p>
                <p><span class="label">Entrepreneur :</span> {{ $projet->entrepreneur->nom }}
                    {{ $projet->entrepreneur->prenom }}</p>
            </div>

            <p>Vous pouvez accéder aux détails du projet et commencer le suivi en cliquant sur le bouton ci-dessous :
            </p>

            <p style="text-align: center;">
                <a href="{{ \App\Filament\Coachs\Resources\Projets\ProjetResource::getUrl('view', ['record' => $projet]) }}"
                    class="button">Voir le projet</a>
            </p>
        </div>
        <div class="footer">
            <p>Ceci est un message automatique de la plateforme HUB-AFRICA.</p>
        </div>
    </div>
</body>

</html>
