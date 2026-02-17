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
            <h2>Assignation d'un Coach</h2>
        </div>
        <div class="content">
            <p>Bonjour {{ $projet->entrepreneur->prenom }},</p>
            <p>Nous avons le plaisir de vous informer qu'un coach a été assigné à votre projet
                <strong>{{ $projet->nom_du_projet }}</strong> pour vous accompagner dans votre développement.</p>

            <div class="info-box">
                <p><span class="label">Coach :</span> {{ $coach->name }} {{ $coach->prenom }}</p>
                <p><span class="label">Expertise :</span> {{ $coach->profession }}</p>
            </div>

            <p>Votre coach prendra prochainement contact avec vous. Vous pouvez également consulter les détails de votre
                projet sur votre tableau de bord.</p>
        </div>
        <div class="footer">
            <p>Ceci est un message automatique de la plateforme HUB-AFRICA.</p>
        </div>
    </div>
</body>

</html>
