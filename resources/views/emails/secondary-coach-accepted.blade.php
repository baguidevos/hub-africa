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
            background-color: #d4edda;
            padding: 15px;
            border-radius: 4px;
            margin: 10px 0;
            border: 1px solid #c3e6cb;
            color: #155724;
        }

        .label {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2>Félicitations ! Votre demande a été acceptée</h2>
        </div>
        <div class="content">
            <p>Bonjour {{ $coach->prenom }},</p>
            <p>Nous avons le plaisir de vous informer que votre demande pour rejoindre la SAE
                <strong>{{ $sae->nom_sae }}</strong> en tant que coach secondaire a été acceptée.</p>

            <div class="info-box">
                <p>Vous avez maintenant accès aux outils et projets de cette structure depuis votre panel coach.</p>
            </div>

            <p>À bientôt sur la plateforme !</p>
        </div>
        <div class="footer">
            <p>Ceci est un message automatique de la plateforme HUB-AFRICA.</p>
        </div>
    </div>
</body>

</html>
