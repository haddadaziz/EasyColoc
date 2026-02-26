<!DOCTYPE html>
<html>
<head>
    <style>
        .button {
            background-color: #4f46e5;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 8px;
            display: inline-block;
            font-weight: bold;
        }
    </style>
</head>
<body style="font-family: sans-serif; line-height: 1.6; color: #333;">
    <h2>Bonjour !</h2>
    <p>Tu as été invité à rejoindre la colocation <strong>{{ $colocation->name }}</strong> sur ColocEasy.</p>
    <p>Pour accepter l'invitation et commencer à gérer les dépenses avec tes colocs, clique sur le bouton ci-dessous :</p>
    
    <div style="margin: 30px 0;">
        <a href="{{ $url }}" class="button">Rejoindre la colocation</a>
    </div>

    <p>Si tu n'as pas encore de compte, assure-toi d'en créer un avec cette adresse email avant de cliquer.</p>
    <p>À bientôt !</p>
</body>
</html>