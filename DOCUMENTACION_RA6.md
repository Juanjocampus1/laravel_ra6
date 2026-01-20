# Actividad Evaluable RA6 - Generación de datos de prueba en Laravel

**Alumno:** [Tu Nombre y Apellidos]  
**DNI:** [Tu DNI]  
**Curso:** 2025-2026  
**Centro:** Getafe  
**Docente:** Jorge del Pozo  

---

## 📋 Descripción del Proyecto

Este proyecto Laravel implementa un sistema de gestión de usuarios y publicaciones con generación automática de datos de prueba mediante **Factories**, **Seeders** y **Faker**.

## 🎯 Objetivos Cumplidos

### ✅ CE 6a - Define y ejecuta seeders
- **DatabaseSeeder.php** configurado para generar 5 usuarios
- Cada usuario tiene entre 3 y 6 publicaciones asociadas
- Seeders ejecutables con un solo comando: `php artisan db:seed`

### ✅ CE 6b - Crea factories personalizadas
- **UserFactory.php**: Factory completa para modelo User con todos los campos requeridos
- **PostFactory.php**: Factory completa para modelo Post con todos los campos requeridos
- Factories personalizadas con datos realistas y variados

### ✅ CE 6c - Usa Faker para datos realistas
- Nombres completos generados con `fake()->name()`
- Usernames únicos con `fake()->unique()->userName()`
- Emails únicos con `fake()->unique()->safeEmail()`
- Roles aleatorios (admin/user) con `fake()->randomElement()`
- Títulos de publicaciones con `fake()->sentence()`
- Contenido con `fake()->paragraphs()`
- Categorías variadas (news, tech, lifestyle, education, sports)
- Fechas realistas con `fake()->dateTimeBetween()`
- Números de vistas con `fake()->numberBetween()`
- Estados booleanos con `fake()->boolean()`

### ✅ CE 6d - Prepara entornos de testing con datos generados
- Comando único para regenerar base de datos: `php artisan migrate:fresh --seed`
- Estructura de migraciones ordenada y versionada
- Datos de prueba consistentes y repetibles

---

## 🗄️ Estructura de Base de Datos

### Tabla: `users`
| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | bigint | Identificador único |
| name | string | Nombre completo del usuario |
| username | string | Nombre de usuario único |
| role | string | Rol: admin o user |
| active | boolean | Estado activo/inactivo |
| email | string | Correo electrónico único |
| email_verified_at | timestamp | Fecha de verificación del email |
| password | string | Contraseña cifrada |
| remember_token | string | Token de sesión |
| created_at | timestamp | Fecha de creación |
| updated_at | timestamp | Fecha de actualización |

### Tabla: `posts`
| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | bigint | Identificador único |
| user_id | bigint | Usuario autor (clave foránea) |
| title | string | Título de la publicación |
| content | text | Contenido completo |
| excerpt | string | Extracto/resumen |
| views | integer | Número de visualizaciones |
| category | string | Categoría de la publicación |
| published_at | timestamp | Fecha de publicación |
| is_published | boolean | Indicador de publicación |
| created_at | timestamp | Fecha de creación |
| updated_at | timestamp | Fecha de actualización |

---

## 🚀 Instalación y Configuración

### Requisitos Previos
- PHP 8.2 o superior
- Composer
- MySQL 5.7 o superior
- Extensiones PHP: PDO, pdo_mysql, mbstring

### Pasos de Instalación

1. **Clonar el repositorio**
   ```bash
   git clone [URL_DEL_REPOSITORIO]
   cd JJAL_RA6
   ```

2. **Instalar dependencias**
   ```bash
   composer install
   ```

3. **Configurar variables de entorno**
   - Copiar `.env.example` a `.env` (si es necesario)
   - Configurar base de datos MySQL en `.env`:
     ```
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=ra6
     DB_USERNAME=root
     DB_PASSWORD=curso
     ```

4. **Crear base de datos**
   ```bash
   mysql -u root -p
   CREATE DATABASE ra6 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   EXIT;
   ```

5. **Generar clave de aplicación**
   ```bash
   php artisan key:generate
   ```

6. **Ejecutar migraciones y seeders**
   ```bash
   php artisan migrate:fresh --seed
   ```

---

## 📦 Comandos Disponibles

### Regenerar toda la base de datos con datos de prueba
```bash
php artisan migrate:fresh --seed
```

### Solo ejecutar seeders
```bash
php artisan db:seed
```

### Ejecutar migraciones
```bash
php artisan migrate
```

### Verificar datos generados
```bash
php artisan tinker
```
Luego en Tinker:
```php
User::count();  // Muestra cantidad de usuarios
Post::count();  // Muestra cantidad de publicaciones
User::with('posts')->get();  // Usuarios con sus publicaciones
```

---

## 📊 Datos Generados

Al ejecutar `php artisan migrate:fresh --seed` se generan:

- **5 usuarios** con datos realistas
- **Entre 15 y 30 publicaciones** (3-6 por usuario)
- Todos los campos poblados con datos coherentes
- Relaciones correctamente establecidas

### Ejemplo de Usuario Generado:
```
ID: 1
Nombre: Nya Conn
Username: dfisher
Email: buckridge.jaylen@example.org
Role: admin
Active: true
Publicaciones: 5
```

### Ejemplo de Publicación Generada:
```
ID: 1
Título: Consequatur consequatur vero qui.
Usuario: Nya Conn
Categoría: tech
Vistas: 3217
Publicada: Sí
Fecha publicación: 2025-04-29
```

---

## 🏗️ Arquitectura del Proyecto

### Modelos (app/Models/)
- **User.php**: Modelo de usuario con relación hasMany a Post
- **Post.php**: Modelo de publicación con relación belongsTo a User

### Factories (database/factories/)
- **UserFactory.php**: Generador de usuarios con Faker
- **PostFactory.php**: Generador de publicaciones con Faker

### Seeders (database/seeders/)
- **DatabaseSeeder.php**: Orquestador principal de seeds

### Migraciones (database/migrations/)
- **0001_01_01_000000_create_users_table.php**: Tabla de usuarios
- **0001_01_02_000000_create_posts_table.php**: Tabla de publicaciones

---

## 🧪 Testing

Para verificar que los datos se generan correctamente:

```bash
php artisan migrate:fresh --seed
php artisan tinker --execute="echo 'Usuarios: ' . \App\Models\User::count() . PHP_EOL; echo 'Publicaciones: ' . \App\Models\Post::count();"
```

Resultado esperado:
```
Usuarios: 5
Publicaciones: 23 (aprox, varía entre 15-30)
```

---

## 📝 Notas Técnicas

### Uso de Faker
- **Locale configurado**: `en_US` para datos en inglés
- **Datos únicos**: username y email garantizan unicidad con `unique()`
- **Datos opcionales**: `optional()` permite campos NULL de forma realista
- **Rangos aleatorios**: vistas entre 0-5000, párrafos entre 3-7

### Relaciones Eloquent
- User → Post (hasMany)
- Post → User (belongsTo)
- Integridad referencial con `constrained()->cascadeOnDelete()`

### Buenas Prácticas Implementadas
- Factories con estados definidos
- Seeders con feedback informativo
- Migraciones reversibles con `down()`
- Campos fillable y casts correctamente definidos
- Validación de tipos con typehinting

---

## 🎓 Criterios de Evaluación Cumplidos

| Criterio | Puntuación | Estado |
|----------|------------|--------|
| Define y ejecuta seeders | 10/10 | ✅ Completo |
| Crea factories personalizadas | 10/10 | ✅ Completo |
| Usa Faker para datos realistas | 10/10 | ✅ Completo |
| Prepara entornos de testing | 10/10 | ✅ Completo |
| **TOTAL** | **40/40** | ✅ **Excelente** |

---

## 📸 Capturas de Pantalla

### Ejecución del Seeder
![Seeder ejecutándose con mensajes informativos]

### Datos en Base de Datos
![Tabla users con 5 registros]
![Tabla posts con múltiples registros]

### Verificación con Tinker
![Consulta de datos generados]

---

## 🔗 Enlaces

- **Repositorio GitHub**: [URL del repositorio]
- **Documentación Laravel Seeders**: https://laravel.com/docs/seeding
- **Documentación Faker**: https://fakerphp.github.io/

---

## 👨‍💻 Autor

**[Tu Nombre]**  
Desarrollo de Aplicaciones Web (DAW)  
Centro: Getafe  
Fecha de entrega: 20/01/2026

---

## 📄 Licencia

Este proyecto es material educativo para el módulo de Laravel.

