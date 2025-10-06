# Proyecto Laravel 11 con Docker Compose

Este proyecto Laravel 11 está configurado para ejecutarse en un entorno **Docker Compose** con tres servicios:

- **Servidor web** con PHP/Nginx (imagen personalizada)  
- **Base de datos** MySQL  
- **Node.js** para compilación de assets  

Al levantar los contenedores, **Composer y npm se instalan automáticamente**. Solo es necesario construir la imagen personalizada del servidor antes de levantar los servicios.

---

## Requisitos previos
- [Docker](https://www.docker.com/get-started)  
- [Docker Compose](https://docs.docker.com/compose/install/)  

## Clonar el proyecto
```bash
git clone <URL_DEL_REPOSITORIO>
cd <NOMBRE_DEL_PROYECTO>
```

## Creamos imagen personalizada
```bash
docker build -t nginx-php8.2 .
```

## Levantar servicios
```bash
docker compose up
```

## Conexión DB
Conectarse al servidor DB y crear una base de datos

## Configurar variables de entorno
```bash
cp .env.example .env
```

Especificamos los datos de conexión en el .env

```bash
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=estados
DB_USERNAME=
DB_PASSWORD=
```

Especificamos el token copomex api

```bash
TOKEN_COPOMEX=
```

## Ejecutamos migracion 

```bash
docker exec estados-web php artisan migrate
```

## Inicialización

```bash
http://localhost:8010/
```

![alt text](<Captura de pantalla 2025-10-06 a la(s) 1.33.17 p.m..png>)

![alt text](<Captura de pantalla 2025-10-06 a la(s) 1.33.35 p.m..png>)