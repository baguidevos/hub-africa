<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email de test — HUB-AFRICA</title>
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
            background: rgba(168, 85, 247, 0.2);
            border: 1px solid rgba(168, 85, 247, 0.4);
            color: #D8B4FE;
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
            background: #D8B4FE;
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
            text-align: center;
        }

        .emoji {
            font-size: 48px;
            margin-bottom: 20px;
            display: block;
        }

        .msg {
            font-size: 18px;
            font-weight: 700;
            color: #1A202C;
            margin-bottom: 12px;
        }

        .sub {
            font-size: 15px;
            color: #4A5568;
            line-height: 1.7;
        }

        .divider {
            height: 1px;
            background: #EDF2F7;
            margin: 28px 0;
        }

        .status-ok {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #F0FDF4;
            border: 1px solid #BBF7D0;
            border-radius: 100px;
            padding: 8px 16px;
        }

        .dot-green {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #22C55E;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.2);
        }

        .status-ok span {
            font-size: 13px;
            font-weight: 600;
            color: #15803D;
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
                <div class="hbadge">Test</div>
                <h1>Email de test</h1>
            </div>
            <div class="eb">
                <span class="emoji">🎉</span>
                <p class="msg">Mailpit fonctionne correctement !</p>
                <p class="sub">Votre configuration d'envoi d'emails est opérationnelle. Cet email confirme que le
                    serveur SMTP de développement est bien en marche.</p>
                <div class="divider"></div>
                <div class="status-ok">
                    <div class="dot-green"></div>
                    <span>Service email — Opérationnel</span>
                </div>
            </div>
            <div class="ef">
                <div class="flogo">HUB-AFRICA</div>
                <div class="fdiv"></div>
                <p class="ft">Ceci est un email de test généré automatiquement.<br>© {{ date('Y') }} HUB-AFRICA.
                    Tous droits réservés.</p>
            </div>
        </div>
    </div>
</body>

</html>
