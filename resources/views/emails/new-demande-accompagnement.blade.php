<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle demande d'accompagnement</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #F0F4F8;
            color: #1A202C;
        }

        .ew {
            background-color: #F0F4F8;
            padding: 48px 16px;
        }

        .ec {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
        }

        .eh {
            background: linear-gradient(135deg, #0A2540 0%, #1A3A5C 60%, #1E4D7A 100%);
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        .eh::before {
            content: '';
            position: absolute;
            top: -60px;
            right: -60px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255, 180, 0, 0.12);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 28px;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #FFB400, #FF8C00);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-name {
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .hbadge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 180, 0, 0.2);
            border: 1px solid rgba(255, 180, 0, 0.4);
            color: #FFD166;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 100px;
            margin-bottom: 16px;
        }

        .hbadge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #FFD166;
            display: inline-block;
        }

        .eh h1 {
            font-size: 22px;
            font-weight: 700;
            color: #fff;
            line-height: 1.3;
        }

        .eb {
            padding: 40px;
        }

        .greeting {
            font-size: 15px;
            color: #4A5568;
            margin-bottom: 12px;
        }

        .intro {
            font-size: 15px;
            color: #2D3748;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .ic {
            background: #F7F9FC;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 24px;
        }

        .ich {
            background: #EBF0F7;
            padding: 14px 20px;
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .ich-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #3B82F6;
        }

        .ich span {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #4A6FA5;
        }

        .ir {
            display: flex;
            align-items: flex-start;
            padding: 14px 20px;
            border-bottom: 1px solid #EDF2F7;
        }

        .ir:last-child {
            border-bottom: none;
        }

        .il {
            font-size: 12px;
            font-weight: 600;
            color: #718096;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            width: 130px;
            flex-shrink: 0;
        }

        .iv {
            font-size: 14px;
            font-weight: 500;
            color: #1A202C;
            flex: 1;
        }

        .cblock {
            background: #FFFBEB;
            border: 1px solid #FDE68A;
            border-left: 4px solid #F59E0B;
            border-radius: 8px;
            padding: 18px 20px;
            margin-bottom: 28px;
        }

        .cbh {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 10px;
        }

        .cbh span {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #92400E;
        }

        .cbt {
            font-size: 14px;
            color: #78350F;
            line-height: 1.7;
        }

        .cta {
            text-align: center;
            margin-bottom: 8px;
        }

        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #0A2540, #1A3A5C);
            color: #fff !important;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 14px 32px;
            border-radius: 8px;
        }

        .ef {
            background: #F7F9FC;
            border-top: 1px solid #E2E8F0;
            padding: 28px 40px;
            text-align: center;
        }

        .flogo {
            font-size: 13px;
            font-weight: 700;
            color: #4A6FA5;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .fdiv {
            width: 40px;
            height: 2px;
            background: linear-gradient(90deg, #FFB400, #FF8C00);
            border-radius: 2px;
            margin: 12px auto;
        }

        .ft {
            font-size: 12px;
            color: #A0AEC0;
            line-height: 1.6;
        }
    </style>
</head>

<body>
    <div class="ew">
        <div class="ec">
            <div class="eh">
                <div class="brand">
                    <div class="brand-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2L2 7L12 12L22 7L12 2Z" fill="white" />
                            <path d="M2 17L12 22L22 17" stroke="white" stroke-width="2" stroke-linecap="round" />
                            <path d="M2 12L12 17L22 12" stroke="white" stroke-width="2" stroke-linecap="round" />
                        </svg>
                    </div>
                    <span class="brand-name">HUB-AFRICA</span>
                </div>
                <div class="hbadge">Nouvelle demande</div>
                <h1>Nouvelle demande<br>d'accompagnement reçue</h1>
            </div>
            <div class="eb">
                <p class="greeting">Bonjour,</p>
                <p class="intro">Un entrepreneur vient de soumettre une nouvelle demande d'accompagnement sur la
                    plateforme. Voici le récapitulatif :</p>
                <div class="ic">
                    <div class="ich">
                        <div class="ich-dot"></div><span>Détails de la demande</span>
                    </div>
                    <div class="ir"><span class="il">Entrepreneur</span><span
                            class="iv">{{ $demandeAccompagnement->entrepreneur->nom }}
                            {{ $demandeAccompagnement->entrepreneur->prenom }}</span></div>
                    <div class="ir"><span class="il">Programme</span><span
                            class="iv">{{ $demandeAccompagnement->programmeAccompagnement?->nom_du_programme ?? 'N/A' }}</span>
                    </div>
                    <div class="ir"><span class="il">Date</span><span
                            class="iv">{{ $demandeAccompagnement->created_at->format('d/m/Y à H:i') }}</span></div>
                </div>
                @if ($demandeAccompagnement->commentaire)
                    <div class="cblock">
                        <div class="cbh">
                            <svg width="14" height="14" viewBox="0 0 20 20" fill="#D97706">
                                <path fill-rule="evenodd"
                                    d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>Message de l'entrepreneur</span>
                        </div>
                        <p class="cbt">{!! $demandeAccompagnement->commentaire !!}</p>
                    </div>
                @endif
                <div class="cta"><a href="{{ route('filament.saes.resources.demande-accompagnements.index') }}" class="btn">Consulter la demande sur la plateforme →</a></div>
            </div>
            <div class="ef">
                <div class="flogo">HUB-AFRICA</div>
                <div class="fdiv"></div>
                <p class="ft">Ceci est un message automatique — merci de ne pas répondre directement à cet
                    email.<br>© {{ date('Y') }} HUB-AFRICA. Tous droits réservés.</p>
            </div>
        </div>
    </div>
</body>

</html>
