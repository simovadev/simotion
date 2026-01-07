<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau message de contact</title>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body style="margin: 0; padding: 0; background-color: #0a0a0a; font-family: 'JetBrains Mono', 'Consolas', monospace;">

    <!-- Container principal -->
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #0a0a0a; min-height: 100vh;">
        <tr>
            <td align="center" style="padding: 40px 20px;">

                <!-- Email wrapper avec les glows -->
                <table width="600" cellpadding="0" cellspacing="0" border="0" style="position: relative;">

                    <!-- Glow orange en haut à droite -->
                    <tr>
                        <td style="height: 0; position: relative;">
                            <div style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(255,85,0,0.15) 0%, transparent 70%); pointer-events: none;"></div>
                        </td>
                    </tr>

                    <!-- Main card -->
                    <tr>
                        <td>
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #111; border: 1px solid rgba(255,255,255,0.05); border-radius: 12px; overflow: hidden;">

                                <!-- HEADER / NAV -->
                                <tr>
                                    <td style="padding: 24px 32px; border-bottom: 1px solid rgba(255,255,255,0.05); background: rgba(255,255,255,0.02);">
                                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <!-- Logo -->
                                                <td>
                                                    <span style="font-family: 'JetBrains Mono', monospace; font-size: 18px; font-weight: 700;">
                                                        <span style="color: #ffffff;">Simova</span><span style="color: #ff4d00;">.</span><span style="color: #888888;">dev</span><span style="color: #ff4d00;">_</span>
                                                    </span>
                                                </td>
                                                <!-- Badge notification -->
                                                <td align="right">
                                                    <span style="display: inline-block; background: rgba(255,77,0,0.15); color: #ff4d00; font-size: 11px; font-weight: 600; padding: 6px 12px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        Notification
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <!-- BANNER avec gradient -->
                                <tr>
                                    <td style="background: linear-gradient(135deg, #569cd6 0%, #ff4d00 70%, #ff6a2a 100%); padding: 32px; position: relative;">
                                        <!-- Symbole de code en fond -->
                                        <div style="position: absolute; top: 10px; right: 20px; font-family: 'JetBrains Mono', monospace; font-size: 80px; color: rgba(255,255,255,0.08); font-weight: 700; line-height: 1;">{</div>

                                        <p style="margin: 0 0 8px 0; font-size: 12px; color: rgba(255,255,255,0.7); text-transform: uppercase; letter-spacing: 1.5px; font-weight: 500;">Nouveau message</p>
                                        <p style="margin: 0; font-size: 24px; font-weight: 700; color: #ffffff;">{{ $formData['name'] }}</p>
                                        <p style="margin: 8px 0 0 0; font-size: 13px; color: rgba(255,255,255,0.6);">{{ date('d/m/Y à H:i') }}</p>
                                    </td>
                                </tr>

                                <!-- CONTENT -->
                                <tr>
                                    <td style="padding: 32px; position: relative;">

                                        <!-- Symboles de code en background -->
                                        <div style="position: absolute; bottom: 20px; right: 20px; font-family: 'JetBrains Mono', monospace; font-size: 100px; color: rgba(255,85,0,0.04); font-weight: 700; line-height: 1;">&lt;/&gt;</div>
                                        <div style="position: absolute; top: 40px; left: 15px; font-family: 'JetBrains Mono', monospace; font-size: 50px; color: rgba(86,156,214,0.05); font-weight: 700; line-height: 1;">=&gt;</div>

                                        <!-- Badge catégorie -->
                                        <table cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 24px;">
                                            <tr>
                                                <td>
                                                    <span style="display: inline-block; background: rgba(86,156,214,0.1); border: 1px solid rgba(86,156,214,0.2); color: #569cd6; font-size: 11px; font-weight: 600; padding: 6px 14px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                        @switch($formData['subject'])
                                                            @case('projet') Nouveau Projet @break
                                                            @case('devis') Demande de Devis @break
                                                            @case('collaboration') Collaboration @break
                                                            @default Contact @break
                                                        @endswitch
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>

                                        <!-- Infos contact -->
                                        <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 24px; background: rgba(255,255,255,0.02); border-radius: 8px; overflow: hidden;">
                                            <!-- Email -->
                                            <tr>
                                                <td style="padding: 14px 16px; border-left: 3px solid #ff4d00;">
                                                    <p style="margin: 0 0 4px 0; font-size: 11px; color: #666666; text-transform: uppercase; letter-spacing: 0.5px;">Email</p>
                                                    <a href="mailto:{{ $formData['email'] }}" style="color: #ff4d00; text-decoration: none; font-size: 14px; font-weight: 500;">{{ $formData['email'] }}</a>
                                                </td>
                                            </tr>
                                            <tr><td style="height: 1px; background: rgba(255,255,255,0.05);"></td></tr>

                                            <!-- Téléphone -->
                                            @if(!empty($formData['phone']))
                                            <tr>
                                                <td style="padding: 14px 16px; border-left: 3px solid #569cd6;">
                                                    <p style="margin: 0 0 4px 0; font-size: 11px; color: #666666; text-transform: uppercase; letter-spacing: 0.5px;">Téléphone</p>
                                                    <a href="tel:{{ $formData['phone'] }}" style="color: #569cd6; text-decoration: none; font-size: 14px; font-weight: 500;">{{ $formData['phone'] }}</a>
                                                </td>
                                            </tr>
                                            <tr><td style="height: 1px; background: rgba(255,255,255,0.05);"></td></tr>
                                            @endif

                                            <!-- Sujet -->
                                            <tr>
                                                <td style="padding: 14px 16px; border-left: 3px solid #ff4d00;">
                                                    <p style="margin: 0 0 4px 0; font-size: 11px; color: #666666; text-transform: uppercase; letter-spacing: 0.5px;">Sujet</p>
                                                    <p style="margin: 0; color: #e5e5e5; font-size: 14px; font-weight: 500;">
                                                        @switch($formData['subject'])
                                                            @case('projet') Nouveau Projet @break
                                                            @case('devis') Demande de Devis @break
                                                            @case('collaboration') Proposition de Collaboration @break
                                                            @default Autre @break
                                                        @endswitch
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>

                                        <!-- Message -->
                                        <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 28px;">
                                            <tr>
                                                <td>
                                                    <p style="margin: 0 0 12px 0; font-size: 11px; color: #666666; text-transform: uppercase; letter-spacing: 0.5px;">Message</p>
                                                    <div style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); border-left: 3px solid #569cd6; padding: 20px; border-radius: 0 8px 8px 0;">
                                                        <p style="margin: 0; font-size: 14px; color: #d4d4d4; line-height: 1.7; white-space: pre-wrap;">{{ $formData['message'] }}</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>

                                        <!-- Boutons actions -->
                                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td style="padding-right: 8px; width: 50%;">
                                                    <a href="mailto:{{ $formData['email'] }}?subject=Re: {{ urlencode($formData['subject']) }}" style="display: block; background: #ff4d00; color: #ffffff; text-decoration: none; padding: 14px 20px; border-radius: 8px; font-size: 13px; font-weight: 600; text-align: center;">
                                                        Répondre →
                                                    </a>
                                                </td>
                                                <td style="padding-left: 8px; width: 50%;">
                                                    @if(!empty($formData['phone']))
                                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $formData['phone']) }}" style="display: block; background: rgba(37,211,102,0.1); border: 1px solid rgba(37,211,102,0.3); color: #25d366; text-decoration: none; padding: 14px 20px; border-radius: 8px; font-size: 13px; font-weight: 600; text-align: center;">
                                                        WhatsApp
                                                    </a>
                                                    @else
                                                    <a href="https://wa.me/33783820167" style="display: block; background: rgba(37,211,102,0.1); border: 1px solid rgba(37,211,102,0.3); color: #25d366; text-decoration: none; padding: 14px 20px; border-radius: 8px; font-size: 13px; font-weight: 600; text-align: center;">
                                                        WhatsApp
                                                    </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>

                                    </td>
                                </tr>

                                <!-- FOOTER -->
                                <tr>
                                    <td style="padding: 20px 32px; border-top: 1px solid rgba(255,255,255,0.05); background: rgba(0,0,0,0.2); text-align: center;">
                                        <p style="margin: 0 0 6px 0; font-family: 'JetBrains Mono', monospace; font-size: 14px;">
                                            <span style="color: #ffffff;">Simova</span><span style="color: #ff4d00;">.</span><span style="color: #666666;">dev</span><span style="color: #ff4d00;">_</span>
                                        </p>
                                        <p style="margin: 0; font-size: 11px; color: #444444;">© {{ date('Y') }} · Notification automatique</p>
                                    </td>
                                </tr>

                            </table>
                        </td>
                    </tr>

                    <!-- Glow bleu en bas à gauche -->
                    <tr>
                        <td style="height: 0; position: relative;">
                            <div style="position: absolute; bottom: -100px; left: -50px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(86,156,214,0.12) 0%, transparent 70%); pointer-events: none;"></div>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
