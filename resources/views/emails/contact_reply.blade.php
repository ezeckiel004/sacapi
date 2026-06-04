<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Réponse de MV LUXURY</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #fcfbf9; padding: 20px; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 8px; border: 1px solid #eee;">
        <h2 style="color: #141414; text-transform: uppercase; letter-spacing: 2px;">MV LUXURY</h2>
        <p>Bonjour {{ $contact->name }},</p>
        
        <p>Suite à votre message concernant <strong>"{{ $contact->subject }}"</strong>, voici la réponse de notre service client :</p>
        
        <div style="background-color: #f9f9f9; padding: 20px; border-left: 4px solid #BF986B; margin: 20px 0; white-space: pre-line;">
            {{ $contact->reply }}
        </div>
        
        <p>Si vous avez d'autres questions, n'hésitez pas à nous recontacter.</p>
        
        <p style="margin-top: 40px; font-size: 12px; color: #888;">
            Cordialement,<br>
            <strong>L'équipe MV LUXURY</strong><br>
            contact@tawssilgo.com<br>
            +213 0558110267
        </p>
    </div>
</body>
</html>
