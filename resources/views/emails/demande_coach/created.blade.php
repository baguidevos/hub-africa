<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle proposition d'accompagnement</title>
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

        /* ── Header ── */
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
            background: rgba(16, 185, 129, 0.2);
            border: 1px solid rgba(16, 185, 129, 0.4);
            color: #6EE7B7;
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
            background: #6EE7B7;
            display: inline-block;
        }

        .email-header h1 {
            font-size: 22px;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 1.3;
        }

        /* ── Body ── */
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

        /* ── Actors Card ── */
        .actors-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 28px;
        }

        .actor-card {
            background: #F7F9FC;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 18px;
        }

        .actor-card-label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .actor-card-label .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .dot-coach { background: #3B82F6; }
        .dot-entrepreneur { background: #10B981; }

        .label-coach { color: #3B82F6; }
        .label-entrepreneur { color: #10B981; }

        .actor-name {
            font-size: 15px;
            font-weight: 600;
            color: #1A202C;
            line-height: 1.3;
        }

        /* ── Message Block ── */
        .message-block {
            background: #FFFBEB;
            border: 1px solid #FDE68A;
            border-left: 4px solid #F59E0B;
            border-radius: 8px;
            padding: 18px 20px;
            margin-bottom: 18px;
        }

        .message-block-header {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 10px;
        }

        .message-block-header svg {
            color: #D97706;
            flex-shrink: 0;
        }

        .message-block-header span {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #92400E;
        }

        .message-text {
            font-size: 14px;
            color: #78350F;
            line-height: 1.7;
            white-space: pre-line;
        }

        /* ── Programme Block ── */
        .programme-block {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #F0FDF4;
            border: 1px solid #BBF7D0;
            border-radius: 8px;
            padding: 16px 18px;
            margin-bottom: 28px;
        }

        .programme-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #10B981, #059669);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .programme-block-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #065F46;
            margin-bottom: 3px;
        }

        .programme-name {
            font-size: 14px;
            font-weight: 600;
            color: #064E3B;
        }

        /* ── CTA ── */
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

        /* ── Footer ── */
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

        .footer-text {
            font-size: 12px;
            color: #A0AEC0;
            line-height: 1.6;
        }

        .footer-divider {
            width: 40px;
            height: 2px;
            background: linear-gradient(90deg, #FFB400, #FF8C00);
            border-radius: 2px;
            margin: 12px auto;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .email-body { padding: 28px 20px; }
            .email-header { padding: 28px 20px; }
            .actors-grid { grid-template-columns: 1fr; }
            .email-footer { padding: 20px; }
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
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2L2 7L12 12L22 7L12 2Z" fill="white"/>
                            <path d="M2 17L12 22L22 17" stroke="white" stroke-width="2" stroke-linecap="round"/>
                            <path d="M2 12L12 17L22 12" stroke="white" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <span class="brand-name">HUB-AFRICA</span>
                </div>
                <div class="header-badge">Proposition d'accompagnement</div>
                <h1>Un coach souhaite accompagner<br>un entrepreneur</h1>
            </div>

            <!-- Body -->
            <div class="email-body">
                <p class="greeting">Bonjour,</p>
                <p class="intro-text">
                    Une nouvelle demande d'accompagnement vient d'être soumise sur la plateforme.
                    Voici le récapitulatif de la proposition :
                </p>

                <!-- Actors -->
                <div class="actors-grid">
                    <div class="actor-card">
                        <div class="actor-card-label">
                            <span class="dot dot-coach"></span>
                            <span class="label-coach">Coach</span>
                        </div>
                        <div class="actor-name">{{ $demande->coach->getFilamentName() }}</div>
                    </div>
                    <div class="actor-card">
                        <div class="actor-card-label">
                            <span class="dot dot-entrepreneur"></span>
                            <span class="label-entrepreneur">Entrepreneur</span>
                        </div>
                        <div class="actor-name">{{ $demande->entrepreneur->getFilamentName() }}</div>
                    </div>
                </div>

                <!-- Coach message -->
                <div class="message-block">
                    <div class="message-block-header">
                        <svg width="14" height="14" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zM7 8H5v2h2V8zm2 0h2v2H9V8zm6 0h-2v2h2V8z" clip-rule="evenodd"/>
                        </svg>
                        <span>Message du coach</span>
                    </div>
                    <p class="message-text">{{ $demande->message_coach }}</p>
                </div>

                <!-- Programme (conditionnel) -->
                @if ($demande->programmeAccompagnement)
                <div class="programme-block">
                    <div class="programme-icon">
                        <svg width="18" height="18" viewBox="0 0 20 20" fill="white">
                            <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="programme-block-label">Programme suggéré</div>
                        <div class="programme-name">{{ $demande->programmeAccompagnement->nom_programme }}</div>
                    </div>
                </div>
                @endif

                <!-- CTA -->
                <div class="cta-section">
                    <a href="{{ route('filament.saes.resources.demande-accompagnements.edit', ['record' => $demande]) }}" class="cta-button">Consulter la demande dans le SAE →</a>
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