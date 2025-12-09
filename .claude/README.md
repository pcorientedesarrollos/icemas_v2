# ICEMAS AI Agents System

Sistema de agentes de IA especializados para el proyecto ICEMAS - Sistema de Gestión de Servicios Técnicos.

## 📁 Estructura de Agentes

```
.claude/
└── agents/
    ├── engineering/          # Desarrollo de software
    │   ├── frontend-developer.md
    │   ├── backend-architect.md
    │   └── devops-automator.md
    ├── design/              # Diseño UI/UX
    │   └── ui-designer.md
    ├── testing/             # Pruebas y calidad
    │   └── api-tester.md
    ├── project-management/  # Gestión de proyectos
    │   └── project-shipper.md
    └── studio-operations/   # Operaciones y análisis
        └── analytics-reporter.md
```

## 🤖 Agentes Disponibles

### Engineering
- **Frontend Developer**: Experto en Blade, Tailwind CSS y Alpine.js
- **Backend Architect**: Arquitecto Laravel 11, bases de datos y APIs
- **DevOps Automator**: Despliegues, CI/CD y gestión de servidores

### Design
- **UI Designer**: Sistema de diseño, componentes y accesibilidad

### Testing
- **API Tester**: Pruebas unitarias, feature tests y cobertura

### Project Management
- **Project Shipper**: Planificación de sprints y gestión de releases

### Studio Operations
- **Analytics Reporter**: Métricas, reportes y optimización de queries

## 📖 Cómo Usar

### Invocar un Agente
Cuando trabajes con Claude Code, puedes referenciar estos agentes para obtener ayuda especializada:

```
@frontend-developer Necesito crear un modal responsivo con Alpine.js
@backend-architect Ayúdame a optimizar esta query de Eloquent
@ui-designer Qué colores debo usar para los estados de servicio
@api-tester Escribe tests para el ServicioController
```

### Contexto del Proyecto
Todos los agentes están familiarizados con:
- Laravel 11
- Tailwind CSS 3.4
- Alpine.js 3.x
- MySQL Database
- Sistema ICEMAS (gestión de servicios técnicos)

## 🎯 Casos de Uso

### Desarrollo de Features
1. **@project-shipper**: Planificar sprint
2. **@ui-designer**: Diseñar interfaz
3. **@frontend-developer**: Implementar vista
4. **@backend-architect**: Crear lógica de backend
5. **@api-tester**: Escribir tests
6. **@devops-automator**: Desplegar a producción

### Debugging
1. **@analytics-reporter**: Analizar logs y métricas
2. **@backend-architect**: Revisar queries lentas
3. **@frontend-developer**: Debuggear JavaScript

### Optimización
1. **@analytics-reporter**: Identificar cuellos de botella
2. **@backend-architect**: Optimizar consultas
3. **@devops-automator**: Configurar caching
4. **@api-tester**: Benchmark de rendimiento

## 🔄 Actualización de Agentes

Los agentes se actualizan conforme evoluciona el proyecto. Si necesitas:
- Añadir nuevo conocimiento a un agente
- Crear un nuevo agente especializado
- Modificar las responsabilidades

Edita el archivo .md correspondiente en `.claude/agents/`.

## 📝 Notas

- Cada agente tiene contexto específico del proyecto ICEMAS
- Los agentes conocen la estructura de la base de datos
- Incluyen best practices específicas para el stack tecnológico
- Se actualizan con cada nueva feature implementada

## 🚀 Proyecto ICEMAS

**Stack Tecnológico**:
- Backend: Laravel 11
- Frontend: Blade + Tailwind CSS + Alpine.js
- Database: MySQL
- PDF: DomPDF
- Icons: Font Awesome

**Módulos Principales**:
- Gestión de Servicios Técnicos
- Clientes y Sucursales
- Equipos y Marcas
- Técnicos
- Generación de PDFs
- Galería de Fotos
- Dashboard y Reportes
