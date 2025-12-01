#!/bin/bash

# Script de Setup - Plataforma de Citas Médicas

echo "=========================================="
echo "Plataforma de Citas Médicas"
echo "Setup Inicial"
echo "=========================================="
echo ""

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Check if .env exists
if [ ! -f .env ]; then
    echo -e "${YELLOW}Creando archivo .env...${NC}"
    cp .env.example .env
    echo -e "${GREEN}✓ .env creado${NC}"
else
    echo -e "${GREEN}✓ .env existe${NC}"
fi

echo ""
echo -e "${YELLOW}Generando APP_KEY...${NC}"
php artisan key:generate
echo -e "${GREEN}✓ APP_KEY generada${NC}"

echo ""
echo -e "${YELLOW}Instalando dependencias PHP...${NC}"
composer install
echo -e "${GREEN}✓ Dependencias PHP instaladas${NC}"

echo ""
echo -e "${YELLOW}Instalando dependencias Node.js...${NC}"
npm install
echo -e "${GREEN}✓ Dependencias Node.js instaladas${NC}"

echo ""
echo -e "${YELLOW}Ejecutando migraciones...${NC}"
php artisan migrate
echo -e "${GREEN}✓ Migraciones completadas${NC}"

echo ""
echo -e "${YELLOW}Ejecutando seeders...${NC}"
php artisan db:seed
echo -e "${GREEN}✓ Seeders completados${NC}"

echo ""
echo -e "${YELLOW}Compilando assets...${NC}"
npm run build
echo -e "${GREEN}✓ Assets compilados${NC}"

echo ""
echo -e "${GREEN}=========================================="
echo "✓ Setup completado exitosamente!"
echo "=========================================="
echo ""
echo "Próximos pasos:"
echo ""
echo "1. Configurar variables de entorno en .env:"
echo "   - Database credentials"
echo "   - Email credentials (Mailtrap)"
echo ""
echo "2. Iniciar servidor de desarrollo:"
echo "   php artisan serve"
echo ""
echo "3. En otra terminal, iniciar compilador de assets:"
echo "   npm run dev"
echo ""
echo "4. Acceder a: http://localhost:8000"
echo ""
echo "Credenciales de prueba:"
echo "  Email: admin@medicinainterna.local"
echo "  Password: password (cambiar en producción)"
echo "=========================================="
echo -e "${NC}"
