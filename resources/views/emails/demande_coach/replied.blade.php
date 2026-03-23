<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réponse à votre proposition d'accompagnement</title>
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
            line-height: 1.5;
        }

        /* ── Body ── */
        .email-body {
            padding: 40px;
        }

        .greeting {
            font-size: 15px;
            color: #4A5568;
            margin-bottom: 10px;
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

        /* ── Status Badge ── */
        .status-section {
            margin-bottom: 24px;
        }

        .status-section-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #718096;
            margin-bottom: 10px;
        }


        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 10px 18px;
            border-radius: 100px;
            font-size: 14px;
            font-weight: 600;
        }

        .status-badge .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        /* Accepté */
        .status-badge--acceptee {
            background: #F0FDF4;
            border: 1px solid #BBF7D0;
            color: #15803D;
        }

        .status-badge--acceptee .status-dot {
            background: #22C55E;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.2);
        }

        /* Refusé */
        .status-badge--refusee {
            background: #FFF1F2;
            border: 1px solid #FECDD3;
            color: #BE123C;
        }

        .status-badge--refusee .status-dot {
            background: #F43F5E;
            box-shadow: 0 0 0 3px rgba(244, 63, 94, 0.2);
        }

        /* En attente */
        .status-badge--en_attente {
            background: #FFFBEB;
            border: 1px solid #FDE68A;
            color: #B45309;
        }

        .status-badge--en_attente .status-dot {
            background: #F59E0B;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2);
        }

        /* ── Divider ── */
        .divider {
            height: 1px;
            background: #EDF2F7;
            margin: 28px 0;
        }

        /* ── Comment Block ── */
        .comment-block {
            background: #F7F9FC;
            border: 1px solid #E2E8F0;
            border-left: 4px solid #3B82F6;
            border-radius: 8px;
            padding: 18px 20px;
            margin-bottom: 28px;
        }

        .comment-block-header {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 10px;
        }

        .comment-block-header svg {
            color: #3B82F6;
            flex-shrink: 0;
        }

        .comment-block-header span {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #1E40AF;
        }

        .comment-text {
            font-size: 14px;
            color: #2D3748;
            line-height: 1.7;
            white-space: pre-line;
        }

        /* ── Closing ── */
        .closing-text {
            font-size: 14px;
            color: #4A5568;
            line-height: 1.7;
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
                <h1>Mise à jour de votre<br>proposition d'accompagnement</h1>
                <p>Votre demande a été examinée par le responsable.</p>
            </div>

            <!-- Body -->
            <div class="email-body">
                <p class="greeting">Bonjour {{ $demande->coach->prenom }},</p>
                <p class="intro-text">
                    Votre proposition d'accompagner l'entrepreneur
                    <strong>{{ $demande->entrepreneur->getFilamentName() }}</strong>
                    vient d'être mise à jour. Voici le résultat de la décision :
                </p>

                <!-- Statut -->
                <div class="status-section">
                    <p class="status-section-label">Statut de la demande</p>
                    @switch($demande->statut)
                        @case('accepte')
                            <span class="status-badge status-badge--acceptee">
                                <span class="status-dot"></span>
                                {{ $demande->statut->getLabel() }}
                            </span>
                        @break

                        @case('refuse')
                            <span class="status-badge status-badge--refusee">
                                <span class="status-dot"></span>
                                {{ $demande->statut->getLabel() }}
                            </span>
                        @break

                        @default
                            <span class="status-badge status-badge--en_attente">
                                <span class="status-dot"></span>
                                {{ $demande->statut->getLabel() }}
                            </span>
                    @endswitch
                </div>

                @if ($demande->commentaire_responsable)
                    <div class="divider"></div>

                    <!-- Commentaire responsable -->
                    <div class="comment-block">
                        <div class="comment-block-header">
                            <svg width="14" height="14" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M18 13V5a2 2 0 00-2-2H4a2 2 0 00-2 2v8a2 2 0 002 2h3l3 3 3-3h3a2 2 0 002-2zM5 7a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1zm1 3a1 1 0 100 2h3a1 1 0 100-2H6z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>Commentaire du responsable</span>
                        </div>
                        <p class="comment-text">{{ $demande->commentaire_responsable }}</p>
                    </div>
                @endif

                <div class="divider"></div>

                <p class="closing-text">
                    Pour toute question, n'hésitez pas à vous rapprocher de votre responsable
                    ou à consulter votre espace personnel sur la plateforme en cliquant <a href="{{ route('filament.coachs.pages.coach-dashboard') }}">ici</a>.<br><br>
                    Cordialement,<br>
                    <strong>L'équipe HUB-AFRICA</strong>
                </p>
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
