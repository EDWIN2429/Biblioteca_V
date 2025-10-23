# 📚 Sistema de Biblioteca - Backend API (Laravel)

## 🎯 Objetivo del Proyecto

Desarrollar y optimizar el backend API de un sistema de gestión de biblioteca usando **Laravel 12**, **Sanctum**, **Pest Testing** y **Laravel Breeze**, proporcionando endpoints robustos para el frontend React.

## 📋 Criterios de Evaluación (Junior)

- [x] API REST funcional con CRUD completo
- [x] Autenticación con Laravel Sanctum
- [x] Validación de datos con Form Requests
- [x] Manejo de errores consistente
- [x] Endpoints de estadísticas funcionales
- [x] Testing con Pest PHP
- [x] Documentación de API clara

---

## 🚀 Plan de Trabajo - 3 Días de Desarrollo

### 📅 **DÍA 1: Configuración y Optimización Base**

#### 🌅 **MAÑANA: Configuración del Entorno**

- [ ] **1.1** Verificar instalación y dependencias

  - [ ] Verificar PHP 8.2+ y Composer
  - [ ] Verificar Laravel 12 y Sanctum
  - [ ] Configurar `.env` para desarrollo
  - [ ] Verificar conexión a base de datos SQLite

- [ ] **1.2** Optimizar configuración de Sanctum
  - [ ] Configurar CORS para frontend
  - [ ] Configurar middleware de Sanctum
  - [ ] Verificar tokens de API
  - [ ] Configurar rate limiting

#### 🌞 **TARDE: Mejorar Modelos y Controladores**

- [ ] **2.1** Optimizar modelo Book

  - [ ] Agregar scopes para consultas frecuentes
  - [ ] Implementar mutators/accessors
  - [ ] Agregar validaciones en modelo
  - [ ] Optimizar relaciones con LoanDetails

- [ ] **2.2** Optimizar modelo Loan

  - [ ] Agregar scopes por estado
  - [ ] Implementar lógica de vencimiento
  - [ ] Agregar métodos helper
  - [ ] Optimizar relaciones

- [ ] **2.3** Mejorar BookController
  - [ ] Agregar filtros y búsqueda
  - [ ] Implementar paginación avanzada
  - [ ] Agregar validación de disponibilidad
  - [ ] Mejorar manejo de errores

### 📅 **DÍA 2: Funcionalidades Avanzadas**

#### 🌅 **MAÑANA: Gestión de Préstamos**

- [ ] **3.1** Optimizar LoanController

  - [ ] Implementar lógica de préstamo
  - [ ] Agregar validación de fechas
  - [ ] Implementar devolución automática
  - [ ] Agregar filtros por estado

- [ ] **3.2** Mejorar Form Requests
  - [ ] Agregar reglas personalizadas
  - [ ] Implementar validación de disponibilidad
  - [ ] Agregar mensajes personalizados
  - [ ] Validar fechas de préstamo

#### 🌞 **TARDE: Sistema de Búsqueda y Disponibilidad**

- [ ] **4.1** Sistema de búsqueda avanzada

  - [ ] Búsqueda por título, autor, género
  - [ ] Filtros combinados
  - [ ] Búsqueda con paginación
  - [ ] Endpoint de búsqueda optimizado

- [ ] **4.2** Gestión de disponibilidad
  - [ ] Actualizar copias disponibles automáticamente
  - [ ] Validar disponibilidad en préstamos
  - [ ] Endpoint para verificar disponibilidad
  - [ ] Lógica de reservas

### 📅 **DÍA 3: Estadísticas, Seguridad y Testing**

#### 🌅 **MAÑANA: Estadísticas y Métricas**

- [ ] **5.1** Expandir StatisticsController

  - [ ] Estadísticas por período
  - [ ] Métricas de rendimiento
  - [ ] Estadísticas de géneros
  - [ ] Tiempo promedio de préstamo

- [ ] **5.2** Agregar endpoints adicionales
  - [ ] Préstamos por mes
  - [ ] Libros más populares por género
  - [ ] Usuarios más activos
  - [ ] Métricas de devolución tardía

#### 🌞 **TARDE: Seguridad y Testing**

- [ ] **6.1** Middleware personalizado

  - [ ] Middleware de verificación de disponibilidad
  - [ ] Middleware de validación de fechas
  - [ ] Middleware de rate limiting personalizado
  - [ ] Middleware de logging de actividades

- [ ] **6.2** Testing con Pest

  - [ ] Tests para todos los endpoints
  - [ ] Tests de autenticación
  - [ ] Tests de validación
  - [ ] Tests de estadísticas

- [ ] **6.3** Documentación
  - [ ] Documentar todos los endpoints
  - [ ] Ejemplos de requests/responses
  - [ ] Códigos de error
  - [ ] Guía de autenticación

---

## 🛠️ **Stack Tecnológico**

### Backend

- **Laravel 12** - Framework PHP
- **Laravel Sanctum** - Autenticación API
- **Laravel Breeze** - Autenticación web
- **SQLite** - Base de datos
- **Pest PHP** - Testing framework
- **Laravel Pint** - Code formatting

### Herramientas de Desarrollo

- **Composer** - Gestión de dependencias
- **Artisan** - CLI de Laravel
- **Tinker** - REPL de Laravel
- **Sail** - Entorno Docker (opcional)

---

## 📁 **Estructura del Proyecto**

```
Api/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/           # Controladores API
│   │   ├── Middleware/        # Middleware personalizado
│   │   └── Requests/          # Form Requests
│   ├── Models/                # Modelos Eloquent
│   └── Providers/             # Service Providers
├── database/
│   ├── migrations/            # Migraciones
│   ├── seeders/              # Seeders
│   └── database.sqlite       # Base de datos
├── routes/
│   └── api.php               # Rutas API
├── tests/                    # Tests con Pest
└── config/                   # Configuraciones
```

---

## 🔗 **Endpoints del API**

### Autenticación (Sanctum)

- `POST /api/register` - Registro de usuario
- `POST /api/login` - Inicio de sesión
- `POST /api/logout` - Cerrar sesión
- `GET /api/user` - Usuario autenticado

### Libros

- `GET /api/books` - Listar libros (con filtros)
- `POST /api/books` - Crear libro
- `GET /api/books/{id}` - Obtener libro
- `PUT /api/books/{id}` - Actualizar libro
- `DELETE /api/books/{id}` - Eliminar libro
- `GET /api/books/search` - Búsqueda avanzada

### Préstamos

- `GET /api/loans` - Listar préstamos (con filtros)
- `POST /api/loans` - Crear préstamo
- `GET /api/loans/{id}` - Obtener préstamo
- `PUT /api/loans/{id}` - Actualizar préstamo
- `DELETE /api/loans/{id}` - Eliminar préstamo
- `POST /api/loans/{id}/return` - Devolver préstamo

### Estadísticas

- `GET /api/statistics/active-loans` - Préstamos activos
- `GET /api/statistics/top-books` - Libros más prestados
- `GET /api/statistics/top-users` - Usuarios con más préstamos
- `GET /api/statistics/overdue-loans` - Préstamos vencidos
- `GET /api/statistics/monthly-loans` - Préstamos por mes
- `GET /api/statistics/genre-stats` - Estadísticas por género

---

## ⚠️ **Consideraciones Técnicas**

### **🔐 Autenticación con Sanctum**

- **Tokens de API** - Para autenticación de API
- **CORS configurado** - Para comunicación con frontend
- **Rate limiting** - Protección contra abuso
- **Middleware de autenticación** - En todas las rutas protegidas

### **📊 Optimización de Consultas**

- **Eager loading** - Para evitar N+1 queries
- **Paginación** - Para listados grandes
- **Índices de base de datos** - Para consultas rápidas
- **Caching** - Para estadísticas frecuentes

### **🛡️ Seguridad**

- **Validación de datos** - Con Form Requests
- **Sanitización** - De inputs del usuario
- **Protección CSRF** - Para requests web
- **Rate limiting** - Por endpoint

---

## 📈 **Métricas de Progreso**

### Completado: 0/3 Días

- [ ] Día 1: Configuración y Optimización Base (0/3 tareas)
- [ ] Día 2: Funcionalidades Avanzadas (0/4 tareas)
- [ ] Día 3: Estadísticas, Seguridad y Testing (0/3 tareas)

### Tareas Totales: 0/10 completadas

---

## 🎯 **Objetivos Específicos por Funcionalidad**

### 📚 **CRUD de Libros Optimizado**

- [ ] Listado con filtros avanzados
- [ ] Búsqueda por múltiples campos
- [ ] Validación de disponibilidad
- [ ] Manejo de imágenes de portada
- [ ] Paginación eficiente

### 📋 **Gestión de Préstamos Avanzada**

- [ ] Creación con validaciones complejas
- [ ] Devolución automática
- [ ] Cálculo de fechas de vencimiento
- [ ] Notificaciones de vencimiento
- [ ] Historial completo

### 📊 **Estadísticas Completas**

- [ ] Métricas en tiempo real
- [ ] Gráficos de tendencias
- [ ] Análisis de comportamiento
- [ ] Reportes exportables
- [ ] Dashboard de métricas

---

## 🚀 **Comandos de Desarrollo**

```bash
# Instalar dependencias
composer install

# Configurar entorno
cp .env.example .env
php artisan key:generate

# Migrar base de datos
php artisan migrate

# Ejecutar tests
php artisan test

# Formatear código
./vendor/bin/pint

# Servidor de desarrollo
php artisan serve

# Tinker para pruebas
php artisan tinker

# Limpiar cache
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

---

## 📝 **Notas de Desarrollo**

### Convenciones de Código

- Usar PSR-12 para formato
- Nombres descriptivos para métodos
- Comentarios en funciones complejas
- Estructura de respuestas consistente
- Manejo de errores uniforme

### Buenas Prácticas

- Separación de responsabilidades
- Validación en múltiples capas
- Manejo de errores consistente
- Logging de actividades importantes
- Testing de casos edge

### Git Workflow

- Commits descriptivos y pequeños
- Branches por funcionalidad
- Pull requests para revisión
- Tags para releases

---

## 🎉 **Criterios de Éxito**

- [ ] ✅ API completamente funcional
- [ ] ✅ Autenticación robusta
- [ ] ✅ Validaciones completas
- [ ] ✅ Testing coverage > 90%
- [ ] ✅ Documentación clara
- [ ] ✅ Performance optimizada
- [ ] ✅ Seguridad implementada
- [ ] ✅ Integración perfecta con frontend

---

## 📅 **Cronograma de 3 Días**

| Día       | Horario    | Objetivo Principal                | Tareas Clave                        |
| --------- | ---------- | --------------------------------- | ----------------------------------- |
| **Día 1** | 8:00-17:00 | Configuración y Optimización Base | Sanctum, Modelos, Controladores     |
| **Día 2** | 8:00-17:00 | Funcionalidades Avanzadas         | Préstamos, Búsqueda, Disponibilidad |
| **Día 3** | 8:00-17:00 | Estadísticas y Testing            | Métricas, Seguridad, Documentación  |

### **Día 1: Fundación**

- **Mañana**: Configuración del entorno y Sanctum
- **Tarde**: Optimización de modelos y controladores base

### **Día 2: Funcionalidades Core**

- **Mañana**: Gestión avanzada de préstamos
- **Tarde**: Sistema de búsqueda y disponibilidad

### **Día 3: Pulimiento**

- **Mañana**: Estadísticas y métricas avanzadas
- **Tarde**: Seguridad, testing y documentación

---

**📅 Fecha de inicio:** [Fecha]  
**👨‍💻 Desarrollador:** [Nombre]  
**📧 Contacto:** [Email]

---

_Este README será actualizado conforme avance el desarrollo del proyecto._
