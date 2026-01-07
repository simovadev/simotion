<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message bien reçu</title>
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
                                    <td style="padding: 24px 32px; border-bottom: 1px solid rgba(255,255,255,0.05); background: rgba(255,255,255,0.02); text-align: center; position: relative;">
                                        <!-- Symboles de fond -->
                                        <div style="position: absolute; top: 50%; left: 20px; transform: translateY(-50%); font-family: 'JetBrains Mono', monospace; font-size: 40px; color: rgba(255,85,0,0.06); font-weight: 700;">{</div>
                                        <div style="position: absolute; top: 50%; right: 20px; transform: translateY(-50%); font-family: 'JetBrains Mono', monospace; font-size: 40px; color: rgba(86,156,214,0.06); font-weight: 700;">}</div>

                                        <!-- Logo -->
                                        <span style="font-family: 'JetBrains Mono', monospace; font-size: 20px; font-weight: 700;">
                                            <span style="color: #ffffff;">Simova</span><span style="color: #ff4d00;">.</span><span style="color: #888888;">dev</span><span style="color: #ff4d00;">_</span>
                                        </span>
                                    </td>
                                </tr>

                                <!-- SUCCESS BANNER avec gradient -->
                                <tr>
                                    <td style="background: linear-gradient(135deg, #569cd6 0%, #ff4d00 70%, #ff6a2a 100%); padding: 40px 32px; text-align: center; position: relative;">
                                        <!-- Symbole de code en fond -->
                                        <div style="position: absolute; top: 15px; right: 25px; font-family: 'JetBrains Mono', monospace; font-size: 70px; color: rgba(255,255,255,0.08); font-weight: 700; line-height: 1;">✓</div>

                                        <p style="margin: 0 0 8px 0; font-size: 28px; font-weight: 700; color: #ffffff;">Message bien reçu !</p>
                                        <p style="margin: 0; font-size: 14px; color: rgba(255,255,255,0.8);">Merci de m'avoir contacté</p>
                                    </td>
                                </tr>

                                <!-- CONTENT -->
                                <tr>
                                    <td style="padding: 32px; position: relative;">

                                        <!-- Symboles de code en background -->
                                        <div style="position: absolute; bottom: 30px; right: 20px; font-family: 'JetBrains Mono', monospace; font-size: 90px; color: rgba(255,85,0,0.04); font-weight: 700; line-height: 1;">&lt;/&gt;</div>
                                        <div style="position: absolute; top: 50px; left: 10px; font-family: 'JetBrains Mono', monospace; font-size: 45px; color: rgba(86,156,214,0.05); font-weight: 700; line-height: 1;">=&gt;</div>

                                        <!-- Greeting -->
                                        <p style="margin: 0 0 20px 0; font-size: 16px; color: #e5e5e5; line-height: 1.6;">
                                            Bonjour <strong style="color: #ff4d00;">{{ $formData['name'] }}</strong>,
                                        </p>

                                        <p style="margin: 0 0 28px 0; font-size: 14px; color: #888888; line-height: 1.7;">
                                            J'ai bien reçu votre message concernant <strong style="color: #e5e5e5;">
                                            @switch($formData['subject'])
                                                @case('projet') votre nouveau projet @break
                                                @case('devis') votre demande de devis @break
                                                @case('collaboration') votre proposition de collaboration @break
                                                @default votre demande @break
                                            @endswitch
                                            </strong>. Je prends le temps de l'étudier attentivement.
                                        </p>

                                        <!-- Délai de réponse -->
                                        <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 28px;">
                                            <tr>
                                                <td style="background: rgba(86,156,214,0.08); border-left: 3px solid #569cd6; padding: 20px; border-radius: 0 8px 8px 0;">
                                                    <p style="margin: 0 0 8px 0; font-size: 13px; font-weight: 600; color: #569cd6;">Délai de réponse</p>
                                                    <p style="margin: 0; font-size: 14px; color: #888888; line-height: 1.6;">
                                                        Je m'engage à vous répondre sous <strong style="color: #e5e5e5;">24 heures</strong>.<br>
                                                        Urgent ? WhatsApp : <strong style="color: #ff4d00;">+33 7 83 82 01 67</strong>
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>

                                        <!-- Récapitulatif -->
                                        <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 28px;">
                                            <tr>
                                                <td>
                                                    <p style="margin: 0 0 12px 0; font-size: 11px; color: #666666; text-transform: uppercase; letter-spacing: 0.5px;">Récapitulatif</p>
                                                    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); border-radius: 8px; overflow: hidden;">
                                                        <!-- Sujet -->
                                                        <tr>
                                                            <td style="padding: 14px 16px; border-bottom: 1px solid rgba(255,255,255,0.05);">
                                                                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                                                    <tr>
                                                                        <td style="color: #666666; font-size: 13px;">Sujet</td>
                                                                        <td align="right" style="color: #e5e5e5; font-size: 13px;">
                                                                            @switch($formData['subject'])
                                                                                @case('projet') Nouveau Projet @break
                                                                                @case('devis') Demande de Devis @break
                                                                                @case('collaboration') Collaboration @break
                                                                                @default Autre @break
                                                                            @endswitch
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                        <!-- Email -->
                                                        <tr>
                                                            <td style="padding: 14px 16px; border-bottom: 1px solid rgba(255,255,255,0.05);">
                                                                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                                                    <tr>
                                                                        <td style="color: #666666; font-size: 13px;">Email</td>
                                                                        <td align="right" style="color: #ff4d00; font-size: 13px;">{{ $formData['email'] }}</td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                        <!-- Téléphone -->
                                                        @if(!empty($formData['phone']))
                                                        <tr>
                                                            <td style="padding: 14px 16px; border-bottom: 1px solid rgba(255,255,255,0.05);">
                                                                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                                                    <tr>
                                                                        <td style="color: #666666; font-size: 13px;">Téléphone</td>
                                                                        <td align="right" style="color: #569cd6; font-size: 13px;">{{ $formData['phone'] }}</td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                        @endif
                                                        <!-- Message -->
                                                        <tr>
                                                            <td style="padding: 16px;">
                                                                <p style="margin: 0 0 8px 0; color: #666666; font-size: 12px;">Votre message :</p>
                                                                <p style="margin: 0; color: #888888; font-size: 13px; line-height: 1.6; white-space: pre-wrap;">{{ $formData['message'] }}</p>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>

                                        <!-- CTA -->
                                        <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 28px;">
                                            <tr>
                                                <td align="center">
                                                    <p style="margin: 0 0 16px 0; color: #666666; font-size: 13px;">En attendant, découvrez mes projets</p>
                                                    <a href="https://simova.dev/projets" style="display: inline-block; background: #ff4d00; color: #ffffff; text-decoration: none; padding: 14px 32px; border-radius: 8px; font-size: 14px; font-weight: 600;">
                                                        Voir mes réalisations →
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>

                                        <!-- Signature -->
                                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); border-left: 3px solid #ff4d00; padding: 20px; border-radius: 0 8px 8px 0;">
                                                    <p style="margin: 0 0 4px 0; color: #ffffff; font-size: 15px; font-weight: 600;">Soufiane Simmou</p>
                                                    <p style="margin: 0 0 12px 0; color: #666666; font-size: 12px;">Développeur Web Full-Stack</p>
                                                    <p style="margin: 0;">
                                                        <a href="mailto:simova.dev@gmail.com" style="color: #ff4d00; text-decoration: none; font-size: 12px;">simova.dev@gmail.com</a>
                                                        <span style="color: #333333; margin: 0 8px;">|</span>
                                                        <a href="tel:+33783820167" style="color: #569cd6; text-decoration: none; font-size: 12px;">+33 7 83 82 01 67</a>
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>

                                    </td>
                                </tr>

                                <!-- SOCIAL -->
                                <tr>
                                    <td style="padding: 24px 32px; border-top: 1px solid rgba(255,255,255,0.05); text-align: center;">
                                        <p style="margin: 0 0 16px 0; color: #555555; font-size: 12px;">Suivez-moi</p>
                                        <table cellpadding="0" cellspacing="0" border="0" style="margin: 0 auto;">
                                            <tr>
                                                <td style="padding: 0 6px;">
                                                    <a href="https://linkedin.com/in/soufiane-simmou" style="display: inline-block; width: 36px; height: 36px; background: rgba(255,77,0,0.1); border: 1px solid rgba(255,255,255,0.05); border-radius: 8px; text-align: center; line-height: 36px; text-decoration: none; color: #ff4d00; font-size: 12px; font-weight: bold;">in</a>
                                                </td>
                                                <td style="padding: 0 6px;">
                                                    <a href="https://tiktok.com/@simova.dev" style="display: inline-block; width: 36px; height: 36px; background: rgba(86,156,214,0.1); border: 1px solid rgba(255,255,255,0.05); border-radius: 8px; text-align: center; line-height: 36px; text-decoration: none; color: #569cd6; font-size: 11px; font-weight: bold;">TT</a>
                                                </td>
                                                <td style="padding: 0 6px;">
                                                    <a href="https://instagram.com/simova.dev" style="display: inline-block; width: 36px; height: 36px; background: rgba(255,77,0,0.1); border: 1px solid rgba(255,255,255,0.05); border-radius: 8px; text-align: center; line-height: 36px; text-decoration: none; color: #ff4d00; font-size: 11px; font-weight: bold;">IG</a>
                                                </td>
                                                <td style="padding: 0 6px;">
                                                    <a href="https://github.com/simova.dev" style="display: inline-block; width: 36px; height: 36px; background: rgba(86,156,214,0.1); border: 1px solid rgba(255,255,255,0.05); border-radius: 8px; text-align: center; line-height: 36px; text-decoration: none; color: #569cd6; font-size: 11px; font-weight: bold;">GH</a>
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
                                        <p style="margin: 0; font-size: 10px; color: #444444;">© {{ date('Y') }} · Email de confirmation automatique</p>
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
