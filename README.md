# Gestión deportiva: API

Backend Laravel para administrar equipos, jugadores y goles. La interfaz web está en el repositorio `frontend_examen` y consume esta API en `/api`.

## Requisitos

- PHP 8.1 o superior y Composer
- MySQL/MariaDB o SQLite
- Node.js y npm para compilar los recursos Laravel
- Credenciales de Cloudinary para subir y eliminar fotos

## Puesta en marcha

1. Copia `.env.example` a `.env` y configura la base de datos.
2. Para usar fotos, configura `CLOUDINARY_CLOUD_NAME`, `CLOUDINARY_API_KEY` y `CLOUDINARY_API_SECRET`. El folder predeterminado es `gestion-deportiva/jugadores`.
3. Instala dependencias, genera la clave, crea las tablas y carga datos de demostración:

   ```bash
   composer install
   php artisan key:generate
   php artisan migrate
   php artisan db:seed
   ```

4. Compila los recursos y ejecuta el backend:

   ```bash
   npm install
   npm run build
   php artisan serve --host=127.0.0.1 --port=8002
   ```

## Modelo de datos

- `equipos` tiene muchos `jugadores`.
- `jugadores` pertenece a un equipo y tiene muchos `goles`.
- No se puede borrar un equipo con jugadores ni un jugador con goles.
- Las fotos aceptan JPG, PNG o WebP hasta 5 MB. Se almacenan en Cloudinary y la base de datos guarda su URL e identificador.
- Al reemplazar o quitar una foto, se actualizan la base de datos y Cloudinary.

## API

Todas las rutas devuelven JSON.

| Método | Ruta | Acción |
| --- | --- | --- |
| GET, POST | `/api/equipos` | Listar y crear equipos |
| GET, PUT/PATCH, DELETE | `/api/equipos/{id}` | Consultar, actualizar y eliminar un equipo |
| GET, POST | `/api/jugadores` | Listar y crear jugadores |
| GET, PUT/PATCH, DELETE | `/api/jugadores/{id}` | Consultar, actualizar y eliminar un jugador |
| DELETE | `/api/jugadores/{id}/foto` | Eliminar la foto del jugador |
| GET, POST | `/api/goles` | Listar y registrar goles |
| GET, PUT/PATCH, DELETE | `/api/goles/{id}` | Consultar, actualizar y eliminar un gol |

Para subir o reemplazar una foto, envía `foto` como archivo en una solicitud `multipart/form-data`. La interfaz usa `POST` con `_method=PUT` al actualizar.

## Pruebas

```bash
php artisan test
```

Las pruebas usan SQLite en memoria y no escriben en la base de datos configurada en `.env`.
