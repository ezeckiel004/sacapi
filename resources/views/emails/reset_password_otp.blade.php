<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Réinitialisation de votre mot de passe</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #fcfbf9; padding: 20px; color: #333; text-align: center;">
    <div style="max-width: 500px; margin: 0 auto; background: #fff; padding: 40px; border-radius: 8px; border: 1px solid #eee;">
        <h2 style="color: #141414; text-transform: uppercase; letter-spacing: 2px;">MV LUXURY</h2>
        
        <p style="margin-top: 30px;">Vous avez demandé à réinitialiser votre mot de passe.</p>
        <p>Voici votre code de sécurité (OTP) à 4 chiffres :</p>
        
        <div style="background-color: #f9f9f9; padding: 20px; border: 2px dashed #BF986B; margin: 30px auto; font-size: 32px; font-weight: bold; letter-spacing: 10px; color: #141414; width: max-content;">
            {{ $otp }}
        </div>
        
        <p>Ce code est valide pendant quelques minutes. S'il n'a pas été demandé par vous, vous pouvez ignorer cet email.</p>
        
        <p style="margin-top: 40px; font-size: 12px; color: #888;">
            Cordialement,<br>
            <strong>L'équipe MV LUXURY</strong>
        </p>
    </div>
</body>
</html>
