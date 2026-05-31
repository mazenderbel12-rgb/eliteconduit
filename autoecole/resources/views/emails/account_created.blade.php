<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Bienvenue chez Élite Conduite</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #334155;
            background-color: #f8fafc;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .header {
            background-color: #1e293b;
            color: #ffffff;
            padding: 40px 20px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }

        .content {
            padding: 40px;
        }

        .welcome-text {
            font-size: 18px;
            margin-bottom: 24px;
        }

        .credentials-box {
            background-color: #f1f5f9;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 32px;
            border: 1px solid #e2e8f0;
        }

        .credential-item {
            margin-bottom: 12px;
        }

        .label {
            font-weight: 600;
            color: #64748b;
            display: block;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .value {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
        }

        .footer {
            padding: 24px;
            text-align: center;
            font-size: 14px;
            color: #94a3b8;
            border-top: 1px solid #f1f5f9;
        }

        .button {
            display: inline-block;
            background-color: #eb984e;
            color: #ffffff !important;
            padding: 12px 32px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 700;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Bienvenue chez Élite Conduite</h1>
        </div>
        <div class="content">
            <p class="welcome-text">Bonjour <strong>{{ $user->Prenom }} {{ $user->Nom }}</strong>,</p>
            <p>Votre compte a été créé avec succès par l'administrateur. Voici vos informations de connexion pour
                accéder à l'application :</p>

            <div class="credentials-box">
                <div class="credential-item">
                    <span class="label">Identifiant (Login)</span>
                    <span class="value">{{ $user->Login }}</span>
                </div>
                <div class="credential-item">
                    <span class="label">Mot de passe</span>
                    <span class="value">{{ $rawPassword }}</span>
                </div>
            </div>

            <p>Nous vous recommandons de changer votre mot de passe dans votre profile.</p>

            <p>À très bientôt sur la route !</p>

        </div>
        <div class="footer">
            &copy; {{ date('Y') }} Élite Conduite. Tous droits réservés.
        </div>
    </div>
</body>

</html>