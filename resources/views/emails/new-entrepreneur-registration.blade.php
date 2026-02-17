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
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2>Nouvelle Inscription sur la Plateforme</h2>
        </div>
        <div class="content">
            <p>Bonjour,</p>
            <p>Un nouvel entrepreneur s'est inscrit en indiquant votre structure comme SAE de provenance.</p>

            <div class="info-box">
                <p><span class="label">Entrepreneur :</span> {{ $entrepreneur->nom }} {{ $entrepreneur->prenom }}</p>
                <p><span class="label">Email :</span> {{ $entrepreneur->email }}</p>
                <p><span class="label">Projet :</span> {{ $entrepreneur->projet?->nom_du_projet ?? 'Non spécifié' }}</p>
                <p><span class="label">Date d'inscription :</span> {{ $entrepreneur->created_at->format('d/m/Y H:i') }}
                </p>
            </div>

            <p>Le compte est actuellement en attente de validation. Vous pouvez gérer cette inscription depuis votre
                tableau de bord responsable.</p>
        </div>
        <div class="footer">
            <p>Ceci est un message automatique, merci de ne pas y répondre.</p>
        </div>
    </div>
</body>

</html>
