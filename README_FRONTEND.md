# 📚 Sistema de Biblioteca - Frontend

## 🎯 Objetivo del Proyecto

Desarrollar el frontend del **Sistema de Gestión de Biblioteca** usando **React**, **TypeScript**, **Tailwind CSS** y **shadcn/ui**, complementando el backend Laravel existente (Laravel 12 + Breeze).

---

## 📋 Criterios de Evaluación (Junior)

- [x] CRUD y módulo de préstamos funcionales
- [x] Conexión estable entre frontend y backend
- [x] Correcto uso de HTML, CSS, JS/TS
- [x] Cumplimiento de requisitos funcionales mínimos
- [x] Inclusión de una métrica o estadística
- [x] Uso básico de Git con commits organizados

---

## 🚀 Plan de Trabajo - 3 Días de Desarrollo

### 📦 **FASE 1: Configuración del Proyecto**

- [ ] **1.1** Crear proyecto React con TypeScript

  - `npm create vite@latest biblioteca-frontend -- --template react-ts`
  - Configurar estructura base y dependencias iniciales

- [ ] **1.2** Instalar dependencias esenciales

  - React Router DOM
  - Axios
  - Zustand
  - Tailwind CSS + shadcn/ui
  - React Hook Form + Zod

- [ ] **1.3** Configurar React Router

  - Definir rutas públicas (Login, Register)
  - Definir rutas privadas (Dashboard, Libros, Préstamos)
  - Implementar protección de rutas

- [ ] **1.4** Configurar Tailwind CSS

  - Configurar `tailwind.config.js`
  - Importar estilos base en `main.tsx`

- [ ] **1.5** Configurar shadcn/ui

  - Inicializar CLI: `npx shadcn-ui init`
  - Agregar componentes base (Button, Card, Input, Modal)

- [ ] **1.6** Configurar herramientas de desarrollo
  - ESLint + Prettier
  - Husky para pre-commits
  - Scripts de formato y linting

### 🔐 **FASE 2: Autenticación (Laravel Breeze + Sesiones)**

- [ ] Configurar Axios con `withCredentials: true`
- [ ] Manejar CSRF Token (`/sanctum/csrf-cookie`)
- [ ] Implementar servicios de autenticación (login, registro, logout, forgot/reset password)
- [ ] Crear store de usuario con Zustand
- [ ] Proteger rutas y persistir sesión

### 📖 **FASE 3: CRUD de Libros**

- [ ] Crear `BookService` en `/src/api/books.ts`
- [ ] Definir `Book` en `/src/types/Book.ts`
- [ ] Crear hooks (`useBooks.ts`) para consumir API
- [ ] Crear componentes:
  - `BookList` → tabla paginada con filtros
  - `BookForm` → creación/edición con validación
  - `BookDetail` → vista individual
- [ ] Agregar modales de confirmación y feedback visual

### 📋 **FASE 4: Gestión de Préstamos**

- [ ] Crear `LoanService` en `/src/api/loans.ts`
- [ ] Definir `Loan` y `LoanDetail` en `/src/types/`
- [ ] Crear hooks (`useLoans.ts`)
- [ ] Componentes principales:
  - `LoanList` → lista de préstamos activos
  - `LoanForm` → nuevo préstamo
  - `LoanHistory` → historial
- [ ] Agregar lógica de selección múltiple de libros, validación y devoluciones

### 📊 **FASE 5: Dashboard de Estadísticas**

- [ ] Crear `StatisticsService` en `/src/api/statistics.ts`
- [ ] Implementar gráficas con **Recharts**
- [ ] Métricas sugeridas:
  - Libros más prestados
  - Usuarios con más préstamos
  - Préstamos activos vs vencidos
- [ ] Dashboard principal con filtros por fecha y cache de datos

### 🎨 **FASE 6: UI/UX y Diseño Responsive**

- [ ] Layout principal con sidebar y header
- [ ] Tema claro/oscuro
- [ ] Componentes reutilizables (Loader, Modal, EmptyState)
- [ ] Animaciones con Framer Motion
- [ ] Responsive design (mobile-first, breakpoints optimizados)

### 🧪 **FASE 7: Testing y Optimización**

- [ ] Testing unitario con Jest + RTL
- [ ] Testing de integración con Cypress
- [ ] Lazy loading y code splitting
- [ ] Optimización de rendimiento y build final

---

## 🛠️ Stack Tecnológico

| Categoría         | Tecnologías                               |
| ----------------- | ----------------------------------------- |
| **UI**            | React 18, TailwindCSS, shadcn/ui          |
| **Lógica**        | TypeScript, Zustand, React Hook Form, Zod |
| **Datos**         | Axios, React Query (opcional)             |
| **Gráficos**      | Recharts                                  |
| **Testing**       | Jest, React Testing Library, Cypress      |
| **Build Tool**    | Vite                                      |
| **Lint & Format** | ESLint, Prettier, Husky                   |

---

## 📁 Estructura del Proyecto

```bash
src/
├── api/            # Configuración de Axios y endpoints
│   ├── axiosClient.ts
│   ├── auth.ts
│   ├── books.ts
│   ├── loans.ts
│   └── statistics.ts
│
├── components/     # Componentes reutilizables (UI, Layout, Form, Chart)
│   ├── ui/
│   ├── layout/
│   ├── forms/
│   └── charts/
│
├── hooks/          # Hooks personalizados (useBooks, useLoans, useAuth)
│
├── pages/          # Páginas principales (Books, Loans, Dashboard, Login)
│
├── routes/         # Rutas principales de la aplicación
│
├── store/          # Estado global (Zustand)
│
├── types/          # Tipos e interfaces TypeScript
│
├── utils/          # Funciones auxiliares (formato, validación, helpers)
│
└── constants/      # Constantes globales
```

---

## 🔗 **Endpoints del Backend (Laravel Breeze)**

### Autenticación (Breeze)

- `POST /api/register` - Registro de usuario (name, email, password, password_confirmation)
- `POST /api/login` - Inicio de sesión (email, password, remember)
- `POST /api/logout` - Cerrar sesión
- `POST /api/forgot-password` - Solicitar reset de contraseña
- `POST /api/reset-password` - Resetear contraseña
- `GET /api/verify-email/{id}/{hash}` - Verificar email
- `POST /api/email/verification-notification` - Reenviar verificación

### Libros

- `GET /api/books` - Listar libros
- `POST /api/books` - Crear libro
- `GET /api/books/{id}` - Obtener libro
- `PUT /api/books/{id}` - Actualizar libro
- `DELETE /api/books/{id}` - Eliminar libro

### Préstamos

- `GET /api/loans` - Listar préstamos
- `POST /api/loans` - Crear préstamo
- `GET /api/loans/{id}` - Obtener préstamo
- `PUT /api/loans/{id}` - Actualizar préstamo
- `DELETE /api/loans/{id}` - Eliminar préstamo

### Estadísticas

- `GET /api/statistics/active-loans` - Préstamos activos
- `GET /api/statistics/top-books` - Libros más prestados
- `GET /api/statistics/top-users` - Usuarios con más préstamos
- `GET /api/statistics/overdue-loans` - Préstamos vencidos

---

## ⚠️ **Consideraciones Técnicas Laravel Breeze**

### **🔐 Autenticación basada en Sesiones**

- **No usa tokens JWT/Sanctum** - Breeze usa autenticación por sesiones
- **CSRF Protection** - Requiere manejo de tokens CSRF
- **Credentials: 'include'** - Axios debe enviar cookies de sesión
- **Same-origin policy** - Frontend y backend deben estar en el mismo dominio

### **📧 Verificación de Email**

- **Email verification** - Usuarios deben verificar su email
- **Rate limiting** - Protección contra spam (5 intentos por minuto)
- **Signed URLs** - URLs firmadas para verificación segura

### **🔒 Rate Limiting**

- **Login attempts** - Máximo 5 intentos por minuto
- **Password reset** - Limitado a 1 solicitud por minuto
- **Email verification** - Máximo 6 notificaciones por hora

### **🛡️ Seguridad**

- **Session regeneration** - Regenera ID de sesión en login/logout
- **Password confirmation** - Requiere confirmación en registro
- **Remember me** - Opción de mantener sesión activa

---

## 📈 **Métricas de Progreso**

### Completado: 0/7 Fases

- [ ] Fase 1: Configuración (0/6 tareas)
- [ ] Fase 2: Autenticación (0/5 tareas)
- [ ] Fase 3: CRUD Libros (0/5 tareas)
- [ ] Fase 4: Gestión Préstamos (0/5 tareas)
- [ ] Fase 5: Estadísticas (0/4 tareas)
- [ ] Fase 6: UI/UX (0/5 tareas)
- [ ] Fase 7: Testing (0/4 tareas)

### Tareas Totales: 0/34 completadas

---

## 🎯 **Objetivos Específicos por Funcionalidad**

### 📚 **CRUD de Libros**

- [ ] Listar libros con paginación y filtros
- [ ] Crear nuevo libro con validación
- [ ] Editar información de libros existentes
- [ ] Eliminar libros con confirmación
- [ ] Subir imagen de portada
- [ ] Búsqueda por título, autor o género
- [ ] Vista detallada del libro

### 📋 **Gestión de Préstamos**

- [ ] Crear préstamo seleccionando usuario y libros
- [ ] Listar préstamos activos y vencidos
- [ ] Procesar devolución de libros
- [ ] Historial completo de préstamos
- [ ] Validación de disponibilidad
- [ ] Notificaciones de vencimiento
- [ ] Generar reportes de préstamos

### 📊 **Estadísticas Propuestas**

- [ ] **Préstamos activos por mes** - Gráfico de líneas
- [ ] **Top 10 libros más prestados** - Gráfico de barras
- [ ] **Usuarios con más préstamos** - Tabla ranking
- [ ] **Préstamos vencidos** - Lista con días de retraso
- [ ] **Géneros más populares** - Gráfico circular
- [ ] **Tiempo promedio de préstamo** - Métrica numérica
- [ ] **Tasa de devolución tardía** - Porcentaje

---

## 🚀 **Comandos de Desarrollo**

```bash
# Instalar dependencias base
npm install

# Instalar dependencias esenciales para el proyecto
npm install react-router-dom axios @types/node

# Desarrollo
npm run dev

# Build de producción
npm run build

# Testing
npm run test
npm run test:e2e

# Linting
npm run lint
npm run lint:fix

# Formateo
npm run format
```

---

## 📝 **Notas de Desarrollo**

### Convenciones de Código

- Usar TypeScript estricto
- Componentes funcionales con hooks
- Nombres descriptivos para variables y funciones
- Comentarios en funciones complejas
- Estructura de carpetas consistente

### Buenas Prácticas

- Separación de responsabilidades
- Reutilización de componentes
- Manejo de errores consistente
- Loading states en todas las operaciones
- Validación tanto en frontend como backend

### Git Workflow

- Commits descriptivos y pequeños
- Branches por funcionalidad
- Pull requests para revisión
- Tags para releases

---

## 🎉 **Criterios de Éxito**

- [ ] ✅ Aplicación completamente funcional
- [ ] ✅ Diseño responsive y moderno
- [ ] ✅ Experiencia de usuario fluida
- [ ] ✅ Integración perfecta con backend
- [ ] ✅ Código limpio y bien documentado
- [ ] ✅ Testing coverage > 80%
- [ ] ✅ Performance optimizada
- [ ] ✅ Deploy exitoso

---

## 📅 **Cronograma de 3 Días**

| Día       | Horario    | Fases    | Objetivo Principal              |
| --------- | ---------- | -------- | ------------------------------- |
| **Día 1** | 8:00-17:00 | Fase 1-2 | Configuración + Autenticación   |
| **Día 2** | 8:00-17:00 | Fase 3-4 | CRUD Libros + Gestión Préstamos |
| **Día 3** | 8:00-17:00 | Fase 5-7 | Estadísticas + UI/UX + Testing  |

### **Día 1: Fundación**

- **Mañana**: Configuración del proyecto (Vite, Tailwind, shadcn/ui)
- **Tarde**: Sistema de autenticación con Laravel Breeze

### **Día 2: Funcionalidades Core**

- **Mañana**: CRUD completo de libros
- **Tarde**: Gestión de préstamos y devoluciones

### **Día 3: Pulimiento**

- **Mañana**: Dashboard de estadísticas y gráficos
- **Tarde**: UI/UX responsive + Testing + Deploy

---

**📅 Fecha de inicio:** [Fecha]  
**👨‍💻 Desarrollador:** [Nombre]  
**📧 Contacto:** [Email]

---

_Este README será actualizado conforme avance el desarrollo del proyecto._
