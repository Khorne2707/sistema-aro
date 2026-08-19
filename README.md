# Sistema ARO

SaaS B2B multi-tenant para automatización de negocios: CRM, generación de propuestas asistida por IA, empleados digitales, bandeja de mensajes unificada y reportes — construido para **ARO Automatización de Negocios**.

Cada empresa que se suscribe (`Team`) opera en un espacio completamente aislado del resto de los clientes, con su propio pipeline de ventas, contactos, propuestas y agentes de IA.

## Stack

- **Backend:** PHP 8.4 · Laravel 13
- **Interfaz:** Livewire 3 (Jetstream, stack Livewire con Teams)
- **Base de datos:** MySQL / MariaDB
- **Pagos:** Laravel Cashier + Stripe (suscripciones con período de prueba, facturable a nivel `Team`)
- **IA:** API de Claude (Anthropic) — agentes de tarea específica ("Empleados Digitales")
- **Mensajería unificada:** integración con [Chatwoot](https://www.chatwoot.com/) (self-hosted) vía su Platform API
- **PDF:** `barryvdh/laravel-dompdf`
- **Idioma:** 100% en español, incluyendo las traducciones del framework (`laravel-lang/lang`)

## Módulos

| Módulo | Descripción |
|---|---|
| **Autenticación y Suscripción** | Registro, equipos como tenant, período de prueba de 14 días, checkout con Stripe, middleware que bloquea el dashboard sin suscripción activa. |
| **CRM** | Empresas, contactos, pipeline de ventas por etapas configurables, seguimientos con fecha de vencimiento. |
| **Propuestas** | Creación manual o asistida por IA, edición de contenido, exportación a PDF, estados (borrador/enviada/aceptada/rechazada). |
| **Empleados Digitales** | Agentes de IA de tarea específica (redactar seguimientos, redactar propuestas) sobre un patrón extensible de `task_type` → handler. |
| **Bandeja de Mensajes** | Provisión automática de una cuenta de Chatwoot por empresa, con acceso de un solo clic (SSO) y espejo local de conversaciones. |
| **Reportes** | Métricas agregadas sobre negocios, seguimientos, propuestas y ejecuciones de IA — sin tablas adicionales, calculado en tiempo real. |

## Arquitectura multi-tenant

Cada tabla de dominio incluye una columna `team_id` y usa el trait `App\Traits\BelongsToTeam`, que aplica un *global scope* automático (filtra por el equipo del usuario autenticado) y rellena `team_id` al crear registros. El aislamiento entre clientes fue verificado explícitamente: un equipo no puede leer, ni acceder por ID, a los datos de otro.

## Desarrollo local

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install && npm run build
```

Requiere una base de datos MySQL/MariaDB local y, para las integraciones completas, llaves de Stripe (modo test) y de la API de Anthropic — ver `.env.example` para las variables necesarias.

## Estado del proyecto

Las seis fases funcionales del producto están construidas y probadas manualmente de extremo a extremo. Pendientes antes de producción: conectar la API de Anthropic con una llave real, conectar canales de WhatsApp/Instagram/Messenger en Chatwoot (trámite por cliente), y desplegar a un servidor real. Detalle completo en la documentación técnica interna del proyecto.
