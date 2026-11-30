# ecomerce_jr - API REST

API REST desarrollada con **Laravel** para gestionar productos, usuarios y pedidos de una tienda en línea.

## Descripción

La API permite:

- Registrar usuarios.
- Iniciar sesión y obtener un token de autenticación.
- Consultar productos.
- Crear, actualizar y eliminar productos.
- Crear pedidos.
- Consultar pedidos.
- Registrar los productos incluidos en un pedido.
- Validar los datos recibidos mediante `FormRequest`.
- Proteger determinadas rutas mediante `auth:sanctum`.

## Tecnologías utilizadas

- **PHP 8.2+**
- **Laravel 12**
- **Laravel Sanctum 4**
- **MySQL**
- **Composer**
- **Node.js / npm**
- **Postman** para realizar pruebas de los endpoints.

## Estructura principal

```text
ecomerce_jr/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Requests/
│   └── Models/
├── database/
│   └── migrations/
├── routes/
│   └── api.php
├── public/
├── resources/
├── tests/
├── composer.json
└── README.md
```

### Controladores

- `AuthController` → registro e inicio de sesión.
- `ProductController` → operaciones sobre productos.
- `OrderController` → creación y consulta de pedidos.
- `OrderItemController` → registro de detalles de los pedidos.

### Modelos

- `User`
- `Product`
- `Order`
- `OrderItem`

## Base de datos

La aplicación utiliza MySQL y contiene las principales tablas:

- `users`
- `products`
- `orders`
- `order_items`
- `personal_access_tokens`

### Relaciones principales

```text
User
  │
  └── hasMany ──> Order
                       │
                       └── hasMany ──> OrderItem
                                           │
                                           └── belongsTo ──> Product
```

Un usuario puede tener varios pedidos.

Un pedido puede tener varios detalles (`order_items`).

Cada detalle de pedido está relacionado con un producto.

## Autenticación

La API utiliza **Laravel Sanctum** para proteger las rutas que requieren autenticación.

Primero se debe registrar un usuario y posteriormente iniciar sesión:

```http
POST /api/register
POST /api/login
```

El endpoint de login devuelve un token que debe utilizarse para acceder a las rutas protegidas.

En Postman se puede enviar el token mediante:

```text
Authorization: Bearer TU_TOKEN
```

## Endpoints

La URL base utilizada durante el desarrollo local es:

```text
http://127.0.0.1:8000/api
```

### Autenticación

| Método | Endpoint | Autenticación | Descripción |
|---|---|---|---|
| POST | `/register` | No | Registra un nuevo usuario |
| POST | `/login` | No | Inicia sesión y genera un token |

### Productos

| Método | Endpoint | Autenticación | Descripción |
|---|---|---|---|
| GET | `/products` | No | Consulta todos los productos |
| POST | `/products` | Sí | Crea un producto |
| PUT | `/products/{id}` | Sí | Actualiza un producto |
| DELETE | `/products/{id}` | Sí | Elimina un producto |

### Pedidos

| Método | Endpoint | Autenticación | Descripción |
|---|---|---|---|
| POST | `/orders` | Sí | Crea un pedido |
| GET | `/orders` | Sí | Consulta los pedidos |

### Detalles de pedido

| Método | Endpoint | Autenticación | Descripción |
|---|---|---|---|
| POST | `/order-items` | Sí | Registra un detalle de pedido |

## Validaciones

Para los productos se utilizan:

- `StoreProductRequest`
- `UpdateProductRequest`

Estas clases validan, entre otros datos:

- Nombre obligatorio y de tipo texto.
- Descripción obligatoria.
- Precio numérico y mayor o igual a 0.
- Stock entero y mayor o igual a 0.

Para los pedidos se utiliza:

- `StoreOrderRequest`

Se valida que:

- `user_id` sea obligatorio y exista en la tabla `users`.
- `total_amount` sea numérico y mayor o igual a 0.
- `status` sea obligatorio.

## Instalación

### 1. Clonar el repositorio

```bash
git clone URL_DEL_REPOSITORIO
cd ecomerce_jr
```

### 2. Instalar dependencias de PHP

```bash
composer install
```

### 3. Configurar el archivo `.env`

Crear una copia de `.env.example` llamada `.env`.

En Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Configurar las credenciales de la base de datos. Por ejemplo:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecomerce_jr
DB_USERNAME=root
DB_PASSWORD=
```

> No se debe subir el archivo `.env` al repositorio, ya que puede contener información privada. El proyecto incluye `.env.example` como plantilla.

### 4. Generar la clave de la aplicación

```bash
php artisan key:generate
```

### 5. Ejecutar las migraciones

```bash
php artisan migrate
```

Esto crea las tablas necesarias en la base de datos configurada.

### 6. Iniciar el servidor

```bash
php artisan serve
```

La API estará disponible normalmente en:

```text
http://127.0.0.1:8000
```

Y sus endpoints en:

```text
http://127.0.0.1:8000/api
```

## Pruebas con Postman

Los endpoints pueden probarse utilizando **Postman**.

Orden recomendado para probar la API:

1. Registrar un usuario con `POST /api/register`.
2. Iniciar sesión con `POST /api/login`.
3. Copiar el token recibido.
4. Utilizar el token como `Bearer Token` en las rutas protegidas.
5. Consultar productos con `GET /api/products`.
6. Crear productos con `POST /api/products`.
7. Actualizar o eliminar productos.
8. Crear pedidos.
9. Consultar pedidos.
10. Registrar detalles de los pedidos.

## Ejemplo de creación de producto

```http
POST /api/products
```

Body JSON:

```json
{
    "name": "Producto de ejemplo",
    "description": "Descripción del producto",
    "price": 25.50,
    "stock": 10
}
```

## Ejemplo de creación de pedido

```http
POST /api/orders
```

Body JSON:

```json
{
    "user_id": 1,
    "total_amount": 51.00,
    "status": "pending"
}
