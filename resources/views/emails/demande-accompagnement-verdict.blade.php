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

        .status-accepte {
            color: #28a745;
            font-weight: bold;
        }

        .status-refuse {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2>Verdict de votre Demande d'Accompagnement</h2>
        </div>
        <div class="content">
            <p>Bonjour {{ $demandeAccompagnement->entrepreneur->prenom }},</p>
            <p>Le responsable de la SAE <strong>{{ $demandeAccompagnement->sae->nom_sae }}</strong> a rendu un verdict
                concernant votre demande d'accompagnement pour le programme
                <strong>{{ $demandeAccompagnement->programmeAccompagnement?->nom_du_programme ?? 'N/A' }}</strong>.</p>

            <div class="info-box">
                <p><span class="label">Décision :</span>
                    <span
                        class="{{ $demandeAccompagnement->statut_demande == \App\Enums\StatutDemandeEnum::Accepte->value ? 'status-accepte' : 'status-refuse' }}">
                        {{ $demandeAccompagnement->statut_demande }}
                    </span>
                </p>
                <p><span class="label">Date :</span> {{ now()->format('d/m/Y') }}</p>
            </div>

            @if ($demandeAccompagnement->notation && $demandeAccompagnement->notation->feedback)
                <p><span class="label">Feedback du responsable :</span></p>
                <div class="info-box">
                    {!! $demandeAccompagnement->notation->feedback !!}
                </div>
            @endif

            @if ($demandeAccompagnement->notation && $demandeAccompagnement->notation->actions_correctives)
                <p><span class="label">Actions ou points d'amélioration suggérés :</span></p>
                <div class="info-box">
                    {!! $demandeAccompagnement->notation->actions_correctives !!}
                </div>
            @endif

            <p>Vous pouvez consulter les détails complets et vos notes en vous connectant à votre tableau de bord
                entrepreneur.</p>
        </div>
        <div class="footer">
            <p>Ceci est un message automatique de la plateforme HUB-AFRICA.</p>
        </div>
    </div>
</body>

</html>
