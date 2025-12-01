# Script de Setup - Plataforma de Citas Médicas (Windows)

Write-Host "==========================================" -ForegroundColor Cyan
Write-Host "Plataforma de Citas Médicas" -ForegroundColor Cyan
Write-Host "Setup Inicial" -ForegroundColor Cyan
Write-Host "==========================================" -ForegroundColor Cyan
Write-Host ""

# Check if .env exists
if (-not (Test-Path ".env")) {
    Write-Host "Creando archivo .env..." -ForegroundColor Yellow
    Copy-Item ".env.example" ".env"
    Write-Host "✓ .env creado" -ForegroundColor Green
} else {
    Write-Host "✓ .env existe" -ForegroundColor Green
}

Write-Host ""
Write-Host "Generando APP_KEY..." -ForegroundColor Yellow
php artisan key:generate
Write-Host "✓ APP_KEY generada" -ForegroundColor Green

Write-Host ""
Write-Host "Instalando dependencias PHP..." -ForegroundColor Yellow
composer install
Write-Host "✓ Dependencias PHP instaladas" -ForegroundColor Green

Write-Host ""
Write-Host "Instalando dependencias Node.js..." -ForegroundColor Yellow
npm install
Write-Host "✓ Dependencias Node.js instaladas" -ForegroundColor Green

Write-Host ""
Write-Host "Ejecutando migraciones..." -ForegroundColor Yellow
php artisan migrate
Write-Host "✓ Migraciones completadas" -ForegroundColor Green

Write-Host ""
Write-Host "Ejecutando seeders..." -ForegroundColor Yellow
php artisan db:seed
Write-Host "✓ Seeders completados" -ForegroundColor Green

Write-Host ""
Write-Host "Compilando assets..." -ForegroundColor Yellow
npm run build
Write-Host "✓ Assets compilados" -ForegroundColor Green

Write-Host ""
Write-Host "==========================================" -ForegroundColor Green
Write-Host "✓ Setup completado exitosamente!" -ForegroundColor Green
Write-Host "==========================================" -ForegroundColor Green
Write-Host ""
Write-Host "Próximos pasos:" -ForegroundColor Yellow
Write-Host ""
Write-Host "1. Configurar variables de entorno en .env:"
Write-Host "   - Database credentials"
Write-Host "   - Email credentials (Mailtrap)"
Write-Host ""
Write-Host "2. Iniciar servidor de desarrollo:"
Write-Host "   php artisan serve"
Write-Host ""
Write-Host "3. En otra terminal, iniciar compilador de assets:"
Write-Host "   npm run dev"
Write-Host ""
Write-Host "4. Acceder a: http://localhost:8000"
Write-Host ""
Write-Host "Credenciales de prueba:" -ForegroundColor Cyan
Write-Host "  Email: admin@medicinainterna.local"
Write-Host "  Password: password (cambiar en producción)"
Write-Host "==========================================" -ForegroundColor Cyan
