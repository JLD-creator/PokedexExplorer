# 🔴 PokedexExplorer

**PokedexExplorer** es una aplicación web inspirada en la Pokédex del universo Pokémon. Su objetivo es ofrecer una plataforma donde consultar información de Pokémon, explorar sus características, descubrir sus evoluciones y conocer sus posibilidades de combate.

El proyecto está desarrollado con Laravel, PHP, PostgreSQL y Bootstrap 5, utilizando PokéAPI como fuente principal de datos.

> 🚧 Proyecto en desarrollo activo.

## ✨ Características

- [x] Estructura inicial del proyecto.
- [x] Configuración de Laravel y PostgreSQL.
- [x] Diseño inicial con Bootstrap 5.
- [x] Modelos y relaciones principales de la base de datos.
- [x] Importación de datos desde PokéAPI.
- [x] Pokédex con buscador y filtros.
- [x] Fichas individuales de Pokémon.
- [x] Visualización de estadísticas, tipos y habilidades.
- [x] Descripciones de habilidades en español.
- [x] Información de movimientos y métodos de aprendizaje.
- [x] Árboles y condiciones de evolución.
- [x] Tabla de efectividad entre tipos.
- [x] Registro e inicio de sesión de usuarios.
- [x] Gestión del perfil personal.
- [x] Sistema de Pokémon favoritos.
- [x] Creación y gestión de colecciones personales.
- [x] Posibilidad de compartir colecciones públicamente.
- [x] Creación y gestión de equipos Pokémon personalizados.
- [x] Límite de 6 Pokémon por equipo.
- [x] Panel personal con resumen de favoritos, colecciones y equipos.
- [x] Comprobaciones de seguridad y protección CSRF.
- [ ] Panel de administración.

## 🛠️ Tecnologías

| Tecnología | Uso |
|---|---|
| PHP 8.4 | Lenguaje backend |
| Laravel 13 | Framework backend |
| PostgreSQL | Base de datos |
| HTML5 | Estructura web |
| CSS3 | Estilos |
| JavaScript | Interactividad |
| Bootstrap 5 | Diseño responsive |
| Vite | Herramienta frontend |
| PokéAPI | Fuente de datos Pokémon |

## 📋 Requisitos

Para ejecutar el proyecto necesitas:

- PHP 8.4 o superior.
- Composer.
- Node.js y npm.
- PostgreSQL.
- Git.

## ⚙️ Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/JLD-creator/PokedexExplorer.git
```

### 2. Acceder al proyecto

```bash
cd PokedexExplorer
```

### 3. Instalar las dependencias de PHP

```bash
composer install
```

### 4. Instalar las dependencias frontend

```bash
npm install
```

### 5. Crear el archivo de configuración

```bash
cp .env.example .env
```

En Windows PowerShell también puedes utilizar:

```powershell
Copy-Item .env.example .env
```

### 6. Generar la clave de Laravel

```bash
php artisan key:generate
```

### 7. Configurar PostgreSQL

Configura las credenciales de conexión en el archivo `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=pokedex_explorer
DB_USERNAME=postgres
DB_PASSWORD=TU_CONTRASEÑA
```

Asegúrate de crear previamente la base de datos `pokedex_explorer` en PostgreSQL.

### 8. Ejecutar las migraciones

```bash
php artisan migrate
```

> Nota: La importación de datos de Pokémon debe realizarse mediante los procesos de importación y seeders correspondientes del proyecto, si todavía no se han ejecutado. Las migraciones por sí solas crean la estructura de la base de datos, pero no importan automáticamente todos los datos de PokéAPI.

## ▶️ Ejecutar el proyecto

Inicia el servidor de Laravel:

```bash
php artisan serve
```

En otra terminal, inicia Vite:

```bash
npm run dev
```

Abre la aplicación en el navegador:

http://127.0.0.1:8000

## 📁 Estructura del proyecto

```text
PokedexExplorer/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   ├── Models/
│   └── Services/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md
```

## 🌐 Fuente de datos

Los datos de Pokémon proceden principalmente de [PokéAPI](https://pokeapi.co/).

La aplicación importa y almacena la información necesaria en PostgreSQL para que pueda consultarse desde su propia base de datos, reduciendo la dependencia de peticiones externas durante el uso habitual.

La información incluye Pokémon, tipos, habilidades, movimientos, evoluciones y otros datos relacionados.

Documentación oficial: https://pokeapi.co/docs/v2

## 📌 Estado del proyecto

PokedexExplorer se encuentra en desarrollo activo.

La aplicación dispone de una Pokédex funcional con información detallada de Pokémon, incluyendo estadísticas, tipos, habilidades, movimientos y evoluciones. También cuenta con descripciones de habilidades en español y una tabla de efectividad entre tipos para facilitar la consulta de información relacionada con los combates.

Además, se ha completado la implementación de funcionalidades de usuario:

- Registro e inicio de sesión.
- Gestión del perfil personal.
- Sistema de favoritos.
- Creación y gestión de colecciones personales, con opción de hacerlas públicas.
- Creación y gestión de equipos Pokémon de hasta 6 integrantes.
- Panel personal con resumen de la actividad del usuario.

La Fase 7, dedicada a las funcionalidades de usuario, seguridad y comprobaciones, está completada.

La siguiente etapa pendiente es el desarrollo del panel de administración.

## 🔒 Licencia y derechos de autor

Copyright (c) 2026 JLD-creator. Todos los derechos reservados.

PokedexExplorer es un proyecto propietario. Su código fuente y los materiales originales desarrollados para este proyecto están protegidos por derechos de autor.

No se permite copiar, modificar, distribuir ni utilizar comercialmente este proyecto sin autorización previa y por escrito de su autor.

La publicación de este repositorio en GitHub no concede permisos de reutilización del código.

Pokémon y todos sus nombres, personajes, imágenes y elementos relacionados pertenecen a sus respectivos propietarios.

## 👨‍💻 Autor

**JLD-creator**

Desarrollado como proyecto personal de aprendizaje y desarrollo web.

---

⭐ Si te interesa el proyecto, puedes seguir su evolución en este repositorio:

https://github.com/JLD-creator/PokedexExplorer