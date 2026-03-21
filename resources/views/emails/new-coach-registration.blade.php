<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle inscription coach</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: #F0F4F8;
            color: #1A202C;
            -webkit-font-smoothing: antialiased;
        }

        .email-wrapper {
            background-color: #F0F4F8;
            padding: 48px 16px;
        }

        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #FFFFFF;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
        }

        /* Header */
        .email-header {
            background: linear-gradient(135deg, #0A2540 0%, #1A3A5C 60%, #1E4D7A 100%);
            padding: 40px 40px 36px;
            position: relative;
            overflow: hidden;
        }

        .email-header::before {
            content: '';
            position: absolute;
            top: -60px;
            right: -60px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255, 180, 0, 0.12);
        }

        .email-header::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -40px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.04);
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
            color: #FFFFFF;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .header-badge {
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

        .header-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #FFD166;
            display: inline-block;
        }

        .email-header h1 {
            font-size: 22px;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 1.3;
        }

        /* Body */
        .email-body {
            padding: 40px;
        }

        .greeting {
            font-size: 15px;
            color: #4A5568;
            margin-bottom: 12px;
        }

        .intro-text {
            font-size: 15px;
            color: #2D3748;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        /* Info card */
        .info-card {
            background: #F7F9FC;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 28px;
        }

        .info-card-header {
            background: #EBF0F7;
            padding: 14px 20px;
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-card-header-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #3B82F6;
        }

        .info-card-header span {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #4A6FA5;
        }

        .info-row {
            display: flex;
            align-items: flex-start;
            padding: 14px 20px;
            border-bottom: 1px solid #EDF2F7;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-size: 12px;
            font-weight: 600;
            color: #718096;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            width: 130px;
            flex-shrink: 0;
            padding-top: 1px;
        }

        .info-value {
            font-size: 14px;
            font-weight: 500;
            color: #1A202C;
            flex: 1;
        }

        /* Notice */
        .status-notice {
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

        .status-notice p {
            font-size: 14px;
            color: #1E40AF;
            line-height: 1.6;
        }

        /* CTA */
        .cta-section {
            text-align: center;
            margin-bottom: 8px;
        }

        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #0A2540, #1A3A5C);
            color: #FFFFFF !important;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 14px 32px;
            border-radius: 8px;
            letter-spacing: 0.02em;
        }

        /* Footer */
        .email-footer {
            background: #F7F9FC;
            border-top: 1px solid #E2E8F0;
            padding: 28px 40px;
            text-align: center;
        }

        .footer-logo {
            font-size: 13px;
            font-weight: 700;
            color: #4A6FA5;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .footer-divider {
            width: 40px;
            height: 2px;
            background: linear-gradient(90deg, #FFB400, #FF8C00);
            border-radius: 2px;
            margin: 12px auto;
        }

        .footer-text {
            font-size: 12px;
            color: #A0AEC0;
            line-height: 1.6;
        }

        @media (max-width: 480px) {
            .email-body {
                padding: 28px 20px;
            }

            .email-header {
                padding: 28px 20px;
            }

            .email-footer {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="email-wrapper">
        <div class="email-container">

            <!-- Header -->
            <div class="email-header">
                <div class="brand">
                    <div class="brand-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2L2 7L12 12L22 7L12 2Z" fill="white" />
                            <path d="M2 17L12 22L22 17" stroke="white" stroke-width="2" stroke-linecap="round" />
                            <path d="M2 12L12 17L22 12" stroke="white" stroke-width="2" stroke-linecap="round" />
                        </svg>
                    </div>
                    <span class="brand-name">HUB-AFRICA</span>
                </div>
                <div class="header-badge">Nouvelle inscription</div>
                <h1>Un nouveau coach a rejoint<br>votre structure</h1>
            </div>

            <!-- Body -->
            <div class="email-body">
                <p class="greeting">Bonjour,</p>
                <p class="intro-text">
                    Un nouveau coach vient de s'inscrire sur la plateforme en rejoignant votre structure
                    d'accompagnement.
                    Voici son profil :
                </p>

                <!-- Coach info -->
                <div class="info-card">
                    <div class="info-card-header">
                        <div class="info-card-header-dot"></div>
                        <span>Profil du coach</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Nom complet</span>
                        <span class="info-value">{{ $coach->name }} {{ $coach->prenom }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Adresse email</span>
                        <span class="info-value">{{ $coach->email }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Profession</span>
                        <span class="info-value">{{ $coach->profession }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Inscription</span>
                        <span class="info-value">{{ $coach->created_at->format('d/m/Y à H:i') }}</span>
                    </div>
                </div>

                <!-- Notice -->
                <div class="status-notice">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="#3B82F6"
                        style="flex-shrink:0;margin-top:1px">
                        <path fill-rule="evenodd"
                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                            clip-rule="evenodd" />
                    </svg>
                    <p>Ce compte est actuellement <strong>en attente de validation</strong>. Rendez-vous sur votre
                        tableau de bord pour l'approuver ou le refuser.</p>
                </div>

                <div class="cta-section">
                   <div class="cta"><a href="{{ route('filament.saes.resources.demande-coaches.edit', ['record' => $coach]) }}" class="btn">Consulter la demande du coach →</a></div>
                </div>
            </div>

            <!-- Footer -->
            <div class="email-footer">
                <div class="footer-logo">HUB-AFRICA</div>
                <div class="footer-divider"></div>
                <p class="footer-text">
                    Ceci est un message automatique — merci de ne pas répondre directement à cet email.<br>
                    © {{ date('Y') }} HUB-AFRICA. Tous droits réservés.
                </p>
            </div>

        </div>
    </div>
</body>

</html>
