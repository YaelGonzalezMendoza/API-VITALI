<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Código de recuperación</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 500px; margin: 0 auto; padding: 20px;">
    <h2 style="color: #2563eb;">Recuperar contraseña</h2>
    <p>Hola,</p>
    <p>Has solicitado restablecer tu contraseña en Vitali. Usa el siguiente código:</p>
    <p style="font-size: 24px; font-weight: bold; letter-spacing: 6px; background: #f3f4f6; padding: 16px; text-align: center; border-radius: 8px;">
        {{ $code }}
    </p>
    <p>El código expira en 15 minutos.</p>
    <p>Si no solicitaste esto, ignora este correo.</p>
    <p style="margin-top: 24px; color: #6b7280; font-size: 14px;">— Vitali</p>
</body>
</html>
