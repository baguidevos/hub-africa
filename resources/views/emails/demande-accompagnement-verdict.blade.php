<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verdict de votre demande d'accompagnement</title>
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

        .email-header h1 {
            font-size: 22px;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 1.3;
        }

        .email-header p {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.65);
            margin-top: 8px;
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

        .intro-text strong {
            color: #1A202C;
            font-weight: 600;
        }

        /* Info card */
        .info-card {
            background: #F7F9FC;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 24px;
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

        /* Decision badge */
        .decision-section {
            margin-bottom: 24px;
        }

        .decision-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #718096;
            margin-bottom: 10px;
        }

        .badge-accepted {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 10px 18px;
            border-radius: 100px;
            background: #F0FDF4;
            border: 1px solid #BBF7D0;
            color: #15803D;
            font-size: 14px;
            font-weight: 600;
        }

        .badge-refused {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 10px 18px;
            border-radius: 100px;
            background: #FFF1F2;
            border: 1px solid #FECDD3;
            color: #BE123C;
            font-size: 14px;
            font-weight: 600;
        }

        .badge-dot-green {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #22C55E;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.2);
        }

        .badge-dot-red {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #F43F5E;
            box-shadow: 0 0 0 3px rgba(244, 63, 94, 0.2);
        }

        /* Feedback block */
        .feedback-block {
            background: #F7F9FC;
            border: 1px solid #E2E8F0;
            border-left: 4px solid #3B82F6;
            border-radius: 8px;
            padding: 18px 20px;
            margin-bottom: 20px;
        }

        .feedback-block-header {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 10px;
        }

        .feedback-block-header span {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #1E40AF;
        }

        .feedback-text {
            font-size: 14px;
            color: #2D3748;
            line-height: 1.7;
        }

        .actions-block {
            background: #FFFBEB;
            border: 1px solid #FDE68A;
            border-left: 4px solid #F59E0B;
            border-radius: 8px;
            padding: 18px 20px;
            margin-bottom: 28px;
        }

        .actions-block-header {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 10px;
        }

        .actions-block-header span {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #92400E;
        }

        .actions-text {
            font-size: 14px;
            color: #78350F;
            line-height: 1.7;
        }

        .divider {
            height: 1px;
            background: #EDF2F7;
            margin: 24px 0;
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
                <h1>Verdict de votre demande<br>d'accompagnement</h1>
                <p>Votre dossier a été examiné par le responsable.</p>
            </div>

            <!-- Body -->
            <div class="email-body">
                <p class="greeting">Bonjour {{ $demandeAccompagnement->entrepreneur->prenom }},</p>
                <p class="intro-text">
                    Le responsable de la SAE <strong>{{ $demandeAccompagnement->sae->nom_sae }}</strong> a rendu une
                    décision
                    concernant votre demande d'accompagnement pour le programme
                    <strong>{{ $demandeAccompagnement->programmeAccompagnement?->nom_du_programme ?? 'N/A' }}</strong>.
                </p>

                <!-- Info -->
                <div class="info-card">
                    <div class="info-card-header">
                        <div class="info-card-header-dot"></div>
                        <span>Résumé de la demande</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">SAE</span>
                        <span class="info-value">{{ $demandeAccompagnement->sae->nom_sae }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Programme</span>
                        <span
                            class="info-value">{{ $demandeAccompagnement->programmeAccompagnement?->nom_du_programme ?? 'N/A' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Date</span>
                        <span class="info-value">{{ now()->format('d/m/Y') }}</span>
                    </div>
                </div>

                <!-- Decision -->
                <div class="decision-section">
                    <p class="decision-label">Décision du responsable</p>
                    @if ($demandeAccompagnement->statut_demande == \App\Enums\StatutDemandeEnum::Accepte->value)
                        <span class="badge-accepted">
                            <span class="badge-dot-green"></span>
                            Demande acceptée
                        </span>
                    @else
                        <span class="badge-refused">
                            <span class="badge-dot-red"></span>
                            Demande refusée
                        </span>
                    @endif
                </div>

                @if ($demandeAccompagnement->notation && $demandeAccompagnement->notation->feedback)
                    <div class="divider"></div>
                    <div class="feedback-block">
                        <div class="feedback-block-header">
                            <svg width="14" height="14" viewBox="0 0 20 20" fill="#3B82F6">
                                <path fill-rule="evenodd"
                                    d="M18 13V5a2 2 0 00-2-2H4a2 2 0 00-2 2v8a2 2 0 002 2h3l3 3 3-3h3a2 2 0 002-2z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>Feedback du responsable</span>
                        </div>
                        <div class="feedback-text">{!! $demandeAccompagnement->notation->feedback !!}</div>
                    </div>
                @endif

                @if ($demandeAccompagnement->notation && $demandeAccompagnement->notation->actions_correctives)
                    <div class="actions-block">
                        <div class="actions-block-header">
                            <svg width="14" height="14" viewBox="0 0 20 20" fill="#D97706">
                                <path fill-rule="evenodd"
                                    d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>Points d'amélioration suggérés</span>
                        </div>
                        <div class="actions-text">{!! $demandeAccompagnement->notation->actions_correctives !!}</div>
                    </div>
                @endif

                <div class="divider"></div>

                <div class="cta-section">
                   <div class="cta"><a href="{{ route('filament.entrepreneur.resources.demande-accompagnements.index') }}" class="btn">Consulter ma demande sur la plateforme →</a></div>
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
