# Configuración de Email para Recordatorios

## Paso 1: Instalar PHPMailer

Ejecuta en la terminal desde la raíz del proyecto:
```bash
composer require phpmailer/phpmailer
```

O descarga PHPMailer manualmente y colócalo en `vendor/phpmailer/phpmailer/`

## Paso 2: Configurar Credenciales de Gmail

### Opción A: Usar Gmail (Recomendado)

1. **Edita el archivo:** `config/mailer.php`

2. **Configura estos valores:**

```php
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'tu_email@gmail.com');  // Tu email de Gmail
define('MAIL_PASSWORD', 'tu_contraseña_app');    // Contraseña de aplicación (ver abajo)
define('MAIL_FROM_EMAIL', 'tu_email@gmail.com');
define('MAIL_FROM_NAME', 'Sistema de Biblioteca');
```

### Cómo obtener la Contraseña de Aplicación de Gmail:

1. Ve a tu cuenta de Google: https://myaccount.google.com/
2. Ve a "Seguridad"
3. Activa "Verificación en 2 pasos" (si no la tienes)
4. Ve a "Contraseñas de aplicaciones"
5. Selecciona "Correo" y "Otro (nombre personalizado)"
6. Escribe: "Sistema Biblioteca"
7. Google te dará una contraseña de 16 caracteres
8. **Copia esa contraseña** y pégala en `MAIL_PASSWORD`

### Opción B: Otros Proveedores

**Outlook/Hotmail:**
```php
define('MAIL_HOST', 'smtp-mail.outlook.com');
define('MAIL_PORT', 587);
```

**Yahoo:**
```php
define('MAIL_HOST', 'smtp.mail.yahoo.com');
define('MAIL_PORT', 587);
```

## Paso 3: Probar el Envío

1. Ve a: `http://localhost:8888/mi_biblioteca/public/enviar-recordatorios.php`
2. Verás los préstamos que requieren recordatorio
3. Haz clic en "Enviar Recordatorios"
4. Revisa el correo del usuario

## Nota Importante

El archivo `config/mailer.php` está en `.gitignore`, así que tus credenciales NO se subirán a GitHub.

