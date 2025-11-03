# Arkive Notifier (Laravel + Docker)

Microservicio de **notificación** que recibe un webhook y actualiza el estado de un documento en SQL Server.
Forma parte del proyecto **Arkive** y se comunica con la misma base de datos utilizada por la API .NET.

##  Stack
- **PHP 8.2** (FPM)
- **Laravel 11**
- **SQL Server** (Driver ODBC 18 + ext `pdo_sqlsrv` y `sqlsrv`)
- **Nginx** como proxy web
- **Docker Compose** para orquestación

##  Estructura del repositorio
```
arkive-notifier/
├─ .docker/
│  └─ php/
│     └─ Dockerfile
├─ dotfiles/
│  └─ nginx/
│     └─ default.conf
├─ app/                
│  ├─ .env.example     
│  └─ (resto del proyecto)
└─ docker-compose.yml
```



##  Puesta en marcha

### 1) Prerrequisitos
- **Docker Desktop** (Windows/macOS) o **Docker Engine** + **docker compose**
- Puerto **8085** libre en tu máquina

### 2) Clonar el repo y preparar variables
```bash
git clone https://github.com/holman25/arkive-notifier.git
cd arkive-notifier

cp app/.env.example app/.env
Modifique el .env creado en el apartado DB con las variables que tenga en su maquina
```

### 3) Levantar servicios
```bash
docker compose up -d --build
docker compose exec app composer install
```

### 4) Configurar Laravel dentro del contenedor
```bash
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
docker compose exec app php artisan config:clear
```

### 5) Verificación rápida
- Health check: <http://localhost:8085/api/health>
- Webhook:
  ```bash
  curl -X POST "http://localhost:8085/api/webhook/validar-documento"     -H "Content-Type: application/json"     -d '{"documentoId":1,"nuevoEstado":"Validado"}'
  ```

Deberías obtener una respuesta JSON con `ok: true` y `rowsAffected` ≥ 1.

---

---

##  Endpoints relevantes

- `GET /api/health` — estado básico del servicio.
- `POST /api/webhook/validar-documento` — payload esperado:
  ```json
  {
    "documentoId": 123,
    "nuevoEstado": "Validado"
  }
  ```

Estados permitidos: `Registrado`, `Pendiente`, `Validado`, `Archivado`.

---

##  Comandos útiles

```bash
docker compose exec app bash

docker compose exec app php artisan cache:clear
docker compose exec app php artisan config:clear
docker compose exec app php artisan route:clear

docker compose exec app php artisan route:list
```

---

##  Problemas comunes

**`Login timeout expired` con SQL Server**  
→ Verifica host/puerto/credenciales en `app/.env`. En Windows, usar `DB_HOST=host.docker.internal`. Asegúrate que SQL Server acepte TCP/IP en el puerto que tengas asignado.

**`Permission denied` en `storage/framework`**  
→ Ejecuta dentro del contenedor:
```bash
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rw storage bootstrap/cache
```


## ✨ Autor

**Holman Alba**  
 Software Developer 
 Contacto: holman.alba@repremundo.com.co  
 GitHub: [holman25](https://github.com/holman25)

---

##  Licencia

Este proyecto se distribuye bajo la licencia **MIT**.  
Puedes usarlo, modificarlo y adaptarlo libremente citando al autor original.

---