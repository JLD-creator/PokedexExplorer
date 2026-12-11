
# 🔴 PokedexExplorer

**PokedexExplorer** es una aplicación web inspirada en la Pokédex del universo Pokémon. Su objetivo es ofrecer una plataforma donde consultar información de Pokémon, explorar sus características y descubrir sus relaciones y posibilidades de combate.

El proyecto está desarrollado con Laravel, PHP, PostgreSQL y Bootstrap 5.

> 🚧 Proyecto en desarrollo.

## ✨ Características previstas

- [x] Estructura inicial del proyecto.
- [x] Configuración de Laravel y PostgreSQL.
- [x] Diseño inicial con Bootstrap 5.
- [x] Modelos y relaciones principales de la base de datos.
- [x] Importación de datos desde PokéAPI.
- [x] Pokédex completa con buscador y filtros.
- [x] Fichas individuales de Pokémon.
- [x] Estadísticas, tipos y habilidades.
- [x] Movimientos y métodos de aprendizaje.
- [x] Árboles y condiciones de evolución.
- [x] Tabla de efectividad entre tipos.
- [ ] Registro e inicio de sesión.
- [ ] Favoritos y equipos personalizados.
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

Clona el repositorio:

```bash
git clone https://github.com/TU_USUARIO/PokedexExplorer.git
```

Accede al proyecto:

```bash
cd PokedexExplorer
```

Instala las dependencias de PHP:

```bash
composer install
```

Instala las dependencias frontend:

```bash
npm install
```

Crea el archivo de configuración:

```bash
cp .env.example .env
```

Genera la clave de Laravel:

```bash
php artisan key:generate
```

Configura las credenciales de PostgreSQL en el archivo `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=pokedex_explorer
DB_USERNAME=postgres
DB_PASSWORD=TU_CONTRASEÑA
```

Ejecuta las migraciones:

```bash
php artisan migrate
```

## ▶️ Ejecutar el proyecto

Inicia el servidor de Laravel:

```bash
php artisan serve
```

En otra terminal, inicia Vite:

```bash
npm run dev
```

Abre la aplicación en:

http://127.0.0.1:8000

## 📁 Estructura del proyecto

```text
PokedexExplorer/
├── app/
│   ├── Http/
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

Los datos de Pokémon se obtendrán de [PokéAPI](https://pokeapi.co/).

La intención es importar y almacenar los datos necesarios en PostgreSQL para que la aplicación pueda consultarlos desde su propia base de datos.

Documentación: https://pokeapi.co/docs/v2

## 📌 Estado del proyecto

Actualmente se encuentra en una fase inicial de desarrollo.

La estructura de Laravel, la conexión con PostgreSQL, las migraciones y los modelos principales están preparados.

## 🔒 Licencia y derechos de autor

Copyright (c) 2026 JLD-creator. Todos los derechos reservados.

PokedexExplorer es un proyecto propietario. Su código fuente y los
materiales originales desarrollados para este proyecto están protegidos
por derechos de autor.

No se permite copiar, modificar, distribuir ni utilizar comercialmente
este proyecto sin autorización previa y por escrito de su autor.

La publicación de este repositorio en GitHub no concede permisos
de reutilización del código.

Pokémon y todos sus nombres, personajes, imágenes y elementos
relacionados pertenecen a sus respectivos propietarios.

## 👨‍💻 Autor: JLD-creator

Desarrollado como proyecto personal de aprendizaje y desarrollo web.

---

⭐ Si te interesa el proyecto, puedes seguir su evolución en este repositorio.
