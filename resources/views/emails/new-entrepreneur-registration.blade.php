<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle inscription entrepreneur</title>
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

        .notice {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            background: #EFF6FF;
            border: 1px solid #BFDBFE;
            border-left: 4px solid #3B82F6;
            border-radius: 8px;
            padding: 16px 18px;
            margin-bottom: 28px;
        }

        .notice p {
            font-size: 14px;
            color: #1E40AF;
            line-height: 1.6;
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
                <div class="hbadge">Nouvelle inscription</div>
                <h1>Un nouvel entrepreneur<br>a rejoint la plateforme</h1>
            </div>
            <div class="eb">
                <p class="greeting">Bonjour,</p>
                <p class="intro">Un nouvel entrepreneur s'est inscrit sur la plateforme en indiquant votre structure
                    comme SAE de provenance. Voici son profil :</p>
                <div class="ic">
                    <div class="ich">
                        <div class="ich-dot"></div><span>Profil de l'entrepreneur</span>
                    </div>
                    <div class="ir"><span class="il">Nom complet</span><span
                            class="iv">{{ $entrepreneur->nom }} {{ $entrepreneur->prenom }}</span></div>
                    <div class="ir"><span class="il">Email</span><span
                            class="iv">{{ $entrepreneur->email }}</span></div>
                    <div class="ir"><span class="il">Projet</span><span
                            class="iv">{{ $entrepreneur->projet?->nom_du_projet ?? 'Non spécifié' }}</span></div>
                    <div class="ir"><span class="il">Inscription</span><span
                            class="iv">{{ $entrepreneur->created_at->format('d/m/Y à H:i') }}</span></div>
                </div>
                <div class="notice">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="#3B82F6"
                        style="flex-shrink:0;margin-top:1px">
                        <path fill-rule="evenodd"
                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                            clip-rule="evenodd" />
                    </svg>
                    <p>Ce compte est actuellement <strong>en attente de validation</strong>. Rendez-vous sur votre
                        tableau de bord pour gérer cette inscription.</p>
                </div>
                <div class="cta"><a href="{{ route('filament.saes.resources.entrepreneurs.view', ['record' => $entrepreneur]) }}" class="btn">Consulter le profil entrepreneur →</a></div>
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
