# BookManager

Aplicación web desarrollada en PHP 8 bajo el paradigma de Programación Orientada a Objetos (POO) y MySQL para la gestión de inventario de una librería (Tiendas y Títulos).

## Tecnologías y Arquitectura
- **Backend:** PHP 8.x (POO).
- **Base de Datos:** MySQL.
- **Capa de Datos:** PDO con Sentencias Preparadas.
- **Frontend:** Bootstrap 5 (vía CDN).
- **Servidor:** InfinityFree.

## Características Técnicas
- **Patrón Singleton:** Implementado en la clase `Database` para asegurar una única instancia de conexión PDO.
- **Encapsulamiento:** Uso de propiedades privadas (`private`) y métodos de acceso (Getters/Setters) en los modelos `Tienda` y `Titulo`.
- **Seguridad:** Prevención de inyección SQL mediante el uso exclusivo de `prepare()` y `execute()` en todas las consultas.
- **Relaciones:** Uso de llave foránea en la tabla `titulos` y carga dinámica de publicadores mediante un `<select>`.

## Estructura del Directorio
```text
bookmanager/
├── config/
│   └── database.php
├── models/
│   ├── Tienda.php
│   └── Titulo.php
├── views/
│   ├── tiendas/
│   └── titulos/
├── includes/
│   ├── header.php
│   └── footer.php
├── index.php
├── dblibreria.sql
```

# Requisitos
## Servidor web (Apache/Nginx).
- PHP 8.0 o superior (extensiones PDO y pdo_mysql habilitadas).
- MySQL 5.7 o superior.

## Instalación Local
- Clonar el repositorio en el directorio local del servidor web.
- Abrir phpMyAdmin y crear una base de datos vacía llamada dblibreria.
- Seleccionar la base de datos dblibreria en el menú lateral izquierdo de phpMyAdmin.
- Ir a la pestaña Importar y subir el archivo dblibreria.sql
- Acceder al sistema mediante el navegador.

## Autor
- Benson Ho Chen
- Sitio desplegado: https://milibreria-bhc.infinityfree.me/







