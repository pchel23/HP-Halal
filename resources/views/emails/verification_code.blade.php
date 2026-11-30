<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Подтверждение почты</title>
</head>
<body style="margin: 0; padding: 20px; background-color: #f4f4f4; font-family: Arial, sans-serif;">
    <div style="max-width: 500px; margin: 0 auto; background-color: #ffffff; border-radius: 15px; overflow: hidden; border: 2px solid #9e2a2b;">
        <div style="background-color: #9e2a2b; color: #ffffff; padding: 20px; text-align: center;">
            <h2 style="margin: 0; font-size: 20px;">HP Halal — Подтверждение почты</h2>
        </div>
        <div style="padding: 25px; text-align: center; color: #333333;">
            <p style="font-size: 15px; margin-bottom: 15px;">
                Здравствуйте! Для завершения регистрации введите этот код на сайте:
            </p>
            <div style="display: inline-block; background-color: #fdf2f2; border: 2px dashed #9e2a2b; border-radius: 10px; padding: 12px 25px; font-size: 28px; font-weight: bold; letter-spacing: 6px; color: #9e2a2b; margin: 10px 0;">
                {{ $code }}
            </div>
            <p style="font-size: 13px; color: #777777; margin-top: 20px;">
                Код действителен в течение 10 минут.
            </p>
        </div>
    </div>
</body>
</html>
