# Instrucciones de Instalación

## Requisitos
- PHP 8.2 o superior
- MySQL 5.7 o superior
- Composer (opcional, para instalar dependencias)

## Instalación de Dependencias

### Opción 1: Usando Composer (Recomendado)

1. Instala Composer si no lo tienes: https://getcomposer.org/

2. En la raíz del proyecto, ejecuta:
```bash
composer install
```

Esto instalará:
- FPDF (para generación de PDFs)
- PHPMailer (para envío de correos)

### Opción 2: Instalación Manual de FPDF

Si no tienes Composer, puedes descargar FPDF manualmente:

1. Descarga FPDF desde: http://www.fpdf.org/
2. Extrae el archivo `fpdf.php`
3. Colócalo en: `libs/fpdf/fpdf.php`

## Configuración

1. **Base de Datos:**
   - Edita `config/database.php` con tus credenciales de MySQL
   - Ejecuta el script `sql/database.sql` en phpMyAdmin
   - (Opcional) Ejecuta `sql/datos_prueba.sql` para datos de ejemplo

2. **Correo Electrónico (Opcional):**
   - Edita `config/mailer.php` con tus credenciales de SMTP
   - Para Gmail, necesitas una "Contraseña de aplicación"

## Uso

1. Inicia MAMP (Apache y MySQL)
2. Accede a: `http://localhost:8888/mi_biblioteca/public/login.php`
3. Usuario: `admin@biblioteca.com`
4. Password: `admin123`

## Notas

- El archivo `config/database.php` está en `.gitignore` por seguridad
- Copia `config/database.example.php` como `config/database.php` si es necesario

