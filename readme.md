# Tidelit Books App - Symfony + Vue

Aplicación para gestión y visualización de libros y reseñas, desarrollada con Symfony 6 en el backend y Vue 3 en el frontend.

## Requisitos

- PHP 8.1 o superior
- Composer
- MySQL 5.7+ o PostgreSQL 10+
- Node.js 16+
- npm o yarn

## Instalación

### Backend (Symfony)

1. Clonar el repositorio:
``bash
git clone https://github.com/fixbala/ApiSymfony.git
cd tidelit-books-app/backend



2. Instalar dependencias:

bash
composer install

3. Configurar base de datos:

bash
# Copiar y configurar el archivo .env
cp .env.example .env
# Editar .env y configurar DATABASE_URL

4. Crear base de datos y ejecutar migraciones:

bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate

5. Cargar datos de prueba:

bash
php bin/console doctrine:fixtures:load

6. Ejecutar el servidor:

bash
symfony server:start
El backend estará disponible en: http://localhost:8000

### Frontend (Vue)

1. Navegar al directorio del frontend:

bash
cd ../frontend

2. Instalar dependencias:

bash
npm install

3. Configurar variables de entorno (opcional):

bash
# Crear archivo .env.development si es necesario
cp .env.example .env.development

4. Ejecutar el servidor de desarrollo:

bash
npm run dev
El frontend estará disponible en: http://localhost:5173

## Pruebas

### Backend
bash
# Ejecutar tests PHPUnit
php bin/phpunit
### Frontend
bash
# Ejecutar tests con Vitest
npm run test