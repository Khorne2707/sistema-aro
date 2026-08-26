# Sistema ARO — contexto para trabajar en este repo

Este archivo se carga automáticamente en cualquier sesión de Claude Code abierta en este
repo. Su objetivo es que una sesión nueva entienda el estado real y las decisiones ya
tomadas sin que el usuario (Jonathan) tenga que volver a explicar todo. Está vivo:
actualízalo cuando algo aquí deje de ser cierto.

## Qué es esto

SaaS B2B de pago para negocios (CRM + IA + mensajería). Producto **separado** del sitio
de marketing estático de ARO Automatización de Negocios (`../Proyecto_completo/`, no
tocar). Jonathan está haciendo un piloto en su propio negocio de bienes raíces antes de
vender a clientes externos — por eso varias decisiones (registro cerrado, Chatwoot
pausado) son intencionales, no descuidos.

Documentación más larga y para no-técnicos en `../documentacion/` (fuera de este repo,
sube esos PDFs a mano si cambian — ver `docs/pdf-sources/` abajo). Léela para contexto de
producto/negocio; este archivo es la referencia técnica rápida.

## Stack y dónde vive cada cosa

- PHP 8.4 + Laravel 13 + Livewire 3 + Jetstream 5 (Teams + roles) + Fortify + Cashier/Stripe.
- Local: MySQL 9.6 standalone (Homebrew) vía Laravel Herd, `http://sistema-aro.test`.
  `export PATH="$HOME/Library/Application Support/Herd/bin":$PATH` antes de cualquier
  `php`/`artisan` en una terminal nueva.
- Producción: Railway. Servicio `sistema-aro-web` (Nixpacks) + `sistema-aro-db` (MySQL
  8.0). Deploy manual: `git push origin main` luego
  `railway up --service sistema-aro-web --detach`. El `startCommand` en `railway.json` ya
  corre `migrate --force`, `storage:link`, `config:cache`, `route:cache` — no hace falta
  hacerlo a mano.
- Chatwoot (mensajería unificada) corre como servicios separados en Railway
  (`chatwoot-web`/`chatwoot-db`/`chatwoot-redis`/`chatwoot-sidekiq`) — **reactivados el 26 de
  agosto de 2026**, tras pasar Railway a plan de pago. Estuvieron offline desde el 20 de
  agosto por el límite de servicios del plan gratuito al intentar agregar el worker de
  Sidekiq; los volúmenes (`chatwoot-web-volume`, `chatwoot-db-volume`) nunca se borraron, así
  que no se perdió nada al reactivar. Los 4 servicios corren de la imagen
  `chatwoot/chatwoot:latest`; `chatwoot-sidekiq` es el mismo Docker image que `chatwoot-web`
  pero con `startCommand` distinto (`bundle exec sidekiq -C config/sidekiq.yml`, seteado vía
  `railway api` → mutación `serviceInstanceUpdate`, ya que la CLI no expone esa opción
  directamente) y variables referenciadas desde `chatwoot-web` (`${{chatwoot-web.VAR}}`) en
  vez de copiadas a mano — si `chatwoot-web` rota una credencial, `chatwoot-sidekiq` la sigue
  automáticamente. El código que los consume (`ChatwootService`, `ChatwootWebhookController`)
  ya estaba listo y probado con datos simulados desde antes de la pausa — "simulados" porque
  el flujo real de aprovisionamiento (botón "Activar" en Mensajes) nunca había corrido de
  verdad contra un Chatwoot en producción hasta esta reactivación, y salieron dos bugs reales
  al probarlo por primera vez:
  1. **`CHATWOOT_URL`/`CHATWOOT_PLATFORM_API_TOKEN` nunca existieron en Railway para
     `sistema-aro-web`** — solo en el `.env` local (con un token que ni siquiera era válido:
     `PlatformApp.all` en la base de Chatwoot estaba vacío). Se creó un Platform App real
     (`bin/rails runner` vía `railway ssh --service chatwoot-web`) y se cargó su token.
  2. `CHATWOOT_URL` debe ser la **URL pública** (`https://chatwoot-web-production-9258.up.railway.app`),
     no el dominio privado (`chatwoot-web.railway.internal`) — Chatwoot tiene `FORCE_SSL=true`,
     y la red privada de Railway no hace TLS, así que cualquier llamada por HTTP interno cae en
     un loop de redirección 308 → error SSL. Nada de "usa la red privada, es más rápido" aquí.
  3. `ChatwootService::createAgentUser()` generaba la contraseña con `str()->random(24)` (solo
     alfanumérico) — Chatwoot exige al menos un carácter especial y rechazaba la creación del
     usuario agente siempre. Cambiado a `Str::password(24)` (mismo generador que ya usan
     `CreateCompany`/`CreateUserForm` para contraseñas reales de usuarios).
  Verificado de punta a punta vía `railway ssh --service sistema-aro-web -- php artisan
  tinker`: `ChatwootService::provisionForTeam()` + `generateSsoLink()` + el link de SSO
  resultante cargando con 200 — antes de pedirle a Jonathan que lo probara desde el navegador.
  Para reactivar un servicio de Railway completamente caído (todos sus deployments
  `REMOVED`, no solo "offline"): `railway redeploy --service <nombre> --from-source -y` — el
  `redeploy` normal falla con "No deployment found" si no hay un deployment previo vivo del
  cual partir.

## Decisiones de arquitectura que no son obvias leyendo el código

- **`Team` es el tenant y el facturable**, no `User`
  (`Cashier::useCustomerModel(Team::class)`). Cada empresa cliente = una fila en `teams`.
- **`App\Traits\BelongsToTeam`** pone un global scope + auto-fill de `team_id` basado en
  `Auth::user()->currentTeam`. Esto es un *no-op* fuera de una request autenticada (jobs,
  comandos artisan, el webhook de Chatwoot) — en esos sitios siempre hay que pasar
  `team_id` explícito, nunca asumir el scope. Verificado en vivo que el aislamiento entre
  empresas funciona (no solo por inspección de código).
- **Todo corre con `dispatchSync()`**, no `dispatch()` normal — no hay queue worker
  levantado (`QUEUE_CONNECTION=database` pero sin worker). Si algo cambia a `dispatch()`
  sin levantar un worker, se queda atorado para siempre sin ejecutarse.
- **El envío real de WhatsApp está simulado.** `WhatsAppMessageService::sendText()`
  siempre resuelve a `simulado` — no hay canal real conectado. Los mensajes automáticos
  se generan y se registran (marcados "(Simulado)" en el historial del contacto) pero no
  salen de verdad. Esto cambia solo cuando `channelReady()` se conecte a un canal real.
- **Registro público desactivado a propósito** (`Features::registration()` comentado en
  `config/fortify.php`) mientras dura el piloto/venta directa. Onboarding real:
  - Empresa nueva → solo `is_admin` (y con 2FA activo) puede crear una vía "Crear Empresa
    Nueva" (`App\Livewire\Admin\CreateCompany`), que reutiliza la acción `CreateTeam` de
    Jetstream para que se disparen los listeners de setup (pipeline, empleados digitales
    por defecto).
  - Usuario nuevo dentro de una empresa existente → el owner usa "Crear Cuenta Nueva"
    (`App\Livewire\Teams\CreateUserForm`) en Configuración de la Empresa. El formulario
    nativo de Jetstream "Agregar Miembro" sigue ahí pero solo sirve para gente que **ya
    tiene cuenta** en el sistema (otro caso de uso, no lo elimines).
  - El login tiene un enlace de WhatsApp ("¿Tu empresa todavía no tiene cuenta?") para que
    prospectos pidan acceso, ya que no hay self-service.
- **Los 4 "Empleados Digitales"** (`task_type` en `digital_employees`) son
  `draft_message_template`, `draft_proposal`, `draft_campaign_copy`, `auto_reply_chat` —
  cada uno resuelto a una clase en `app/DigitalEmployees/Tasks/` dentro del job
  `ExecuteDigitalEmployeeTask`. El chatbot (`auto_reply_chat`) escala a un humano
  respondiendo exactamente el texto `NECESITA_HUMANO`; cuando un agente humano responde
  de verdad vía Chatwoot, `ChatwootWebhookController` pausa las automatizaciones de ese
  contacto (`contacts.automation_paused_at`).
- **Gotcha de Blade:** un placeholder literal como `{{nombre}}` en un `.blade.php` debe
  escribirse `@{{nombre}}` (prefijo `@`), nunca `{{ '{{nombre}}' }}` — esto último rompe
  el compilador de Blade (hace match no-greedy del primer `}}`).
- **`.env` nunca se sube a git** (confirmado limpio en todo el historial). Variables de
  producción se manejan con `railway variables --service sistema-aro-web`.

## Seguridad (revisión hecha el 22 de agosto de 2026 — ver `documentacion/` para detalle)

- Aislamiento entre empresas verificado en vivo (ver arriba).
- Contraseñas: mínimo 10 caracteres + mayúsculas + minúsculas + números
  (`Password::defaults()` en `AppServiceProvider`). Límite de intentos de login: 5/min
  (Fortify, sin modificar).
- 2FA (TOTP/Google Authenticator) y llaves de acceso (WebAuthn — Touch ID/Face ID/llave
  física, vía `laravel/passkeys` + npm `@laravel/passkeys`) disponibles para cualquier
  usuario desde su Perfil. **Obligatorio solo para `is_admin`** —
  `EnsureUserIsAdmin` exige `two_factor_confirmed_at` no nulo antes de dejar pasar al
  panel de admin.
- Webhook de Chatwoot (`/webhooks/chatwoot/{team}`) exige `?secret=` comparado con
  `CHATWOOT_WEBHOOK_SECRET` (`hash_equals`) + rate limit 120/min. Antes de esto no
  verificaba nada — si tocas ese controller, no quites esta verificación.
- `SecurityHeaders` middleware agrega CSP conservadora (sin restringir
  `script-src`/`style-src` a propósito: varias vistas usan `onchange="@this.call(...)"`
  inline que una CSP estricta rompería) + headers estándar (X-Frame-Options, HSTS, etc.).
- `is_admin` en `User` nunca está en `$fillable` — no hay forma de auto-otorgárselo desde
  un formulario.

## Correo real (Resend) — conectado el 24 de agosto de 2026

`MAIL_MAILER=resend` (antes `log` — nada salía de verdad). Llave en `RESEND_API_KEY`
(local `.env` y `railway variables --service sistema-aro-web`), leída por
`config('services.resend.key')`, ya wireado por el framework — no hace falta tocar
`config/mail.php`/`config/services.php`.

- **`MAIL_FROM_ADDRESS=onboarding@resend.dev`** es el remitente de pruebas de Resend, y
  **solo puede mandar correos a la cuenta con la que Jonathan se registró en Resend**
  (`jmarteaga2707@gmail.com`) — a cualquier otro destinatario, Resend lo rechaza con un
  error claro ("You can only send testing emails to your own email address..."). Esto es
  intencional de Resend, no un bug. Para mandarle correos a clientes reales, Jonathan
  tiene que verificar un dominio propio en Resend (Domains → Add Domain + registros DNS)
  y entonces cambiar `MAIL_FROM_ADDRESS` a una dirección de ese dominio — nada más cambia.
- `App\Mail\WelcomeNewAccount` es el correo de bienvenida: usuario/contraseña generados +
  el manual adjunto (`resources/documents/manual-de-usuario.pdf` — SÍ está en git, a
  diferencia de los PDFs de `../documentacion/`, porque este se adjunta en producción en
  tiempo de ejecución). Se dispara desde `CreateUserForm::createUser()` y
  `CreateCompany::createCompany()`, envuelto en try/catch — si el envío falla (dominio no
  verificado, lo que sea), la cuenta se crea igual y la pantalla muestra `$emailSent` para
  avisar que hay que compartir la contraseña a mano. Nunca lo deshagas: es la única red de
  seguridad contra el error real que ya pasó una vez (se creó una cuenta, no se guardó la
  contraseña, hubo que borrar todo y cancelar la suscripción de Stripe a mano).
- Al probar envíos localmente, usa un email real verificado (la cuenta de Resend) o revisa
  `storage/logs/laravel.log` para el motivo exacto del rechazo — no asumas que un
  `emailSent = false` es un bug del código antes de mirar el log.

## Meta Ads (Lead Ads) — conectado el 26 de agosto de 2026

Cuando alguien llena un formulario instantáneo de un anuncio de Facebook/Instagram, Meta
manda un webhook global (no por team — Meta solo permite un callback URL por App) a
`POST /webhooks/meta-leads` (`App\Http\Controllers\MetaLeadsWebhookController`, mismo
patrón que `ChatwootWebhookController`). El controller identifica el `Team` dueño del lead
por `meta_page_id` (columna en `teams`, viene del ID de Página de Facebook que cada team
conecta en `/crm/meta-ads`), llama al Graph API con el `meta_page_access_token` del team
(columna cifrada, cast `encrypted` en `Team`) para traer los datos completos del lead, y
crea el `Contact` (dispara `ContactCreated` normalmente — SIN `withoutEvents`, a propósito:
a diferencia de un contacto que ya escribió por Chatwoot, un lead de Meta Ads sí debe
disparar las plantillas de bienvenida `contact_created`) + un `Deal` en la primera etapa del
pipeline del team + una `Activity` tipo nota con cualquier pregunta extra del formulario
(presupuesto, zona de interés, etc.).

- Seguridad del webhook de leads: la verificación GET usa `META_WEBHOOK_VERIFY_TOKEN`
  (inventado por nosotros, ya generado y en `.env`/Railway — este sí sigue siendo variable
  de entorno); el POST real se valida con `X-Hub-Signature-256` (HMAC-SHA256 contra el App
  Secret) — sin firma válida, 403. La ruta está excluida de CSRF en `bootstrap/app.php`
  (`preventRequestForgery except`), igual que Chatwoot/Stripe.

**El App ID y App Secret de Meta NO viven en `.env`/Railway — viven en la tabla
`platform_settings`** (`App\Models\PlatformSetting`, columna `value` cifrada con cast
`encrypted`, `get($key)`/`set($key, $value)` estáticos), cargados desde
`/admin/configuracion` (Livewire `App\Livewire\Admin\PlatformSettings`, detrás del
middleware `admin`). Se decidió así a propósito: son credenciales que Jonathan necesita
poder pegar él mismo dentro del sistema, sin tener que compartirlas por fuera (chat, correo,
etc.) cada vez que las regenere. Es la única configuración de servidor que funciona así por
ahora — todo lo demás (Resend, Chatwoot, Stripe) sigue en variables de entorno. Si se agregan
más integraciones con el mismo requisito, `platform_settings` ya es el lugar para eso.
`MetaOAuthController` y `MetaLeadsWebhookController` leen de ahí con
`PlatformSetting::get('meta_app_id')` / `PlatformSetting::get('meta_app_secret')` — no con
`config('services.meta.*')`.

**Conexión de cada Página: OAuth ("Conectar con Facebook"), no token pegado a mano.**
Cada team se conecta desde `/crm/meta-ads` con un botón que lo manda a
`App\Http\Controllers\MetaOAuthController@redirect` → diálogo de Facebook Login → vuelve a
`@callback`. Ahí se canjea el `code` por un user token de larga duración (dos llamadas a
`/oauth/access_token`: primero el canje normal, luego `grant_type=fb_exchange_token`), se
listan las Páginas que administra (`/me/accounts`, cada una ya trae su propio Page Access
Token — al venir de un user token de larga duración, ese Page Access Token no expira
mientras la persona no revoque el acceso ni cambie contraseña), y si administra más de una
se le muestra un selector (`crm/meta-ads-choose-page.blade.php`) antes de guardar. Al
guardar, además se llama automáticamente a
`POST /{page-id}/subscribed_apps?subscribed_fields=leadgen` con el Page Access Token — sin
este paso el Page nunca manda el webhook aunque la App sí esté suscrita a nivel global, es
el error más fácil de pasar por alto en esta integración.
Protección CSRF del propio flujo OAuth: `state` aleatorio guardado en sesión en `redirect()`
y comparado con `hash_equals`-equivalente (`!==`) en `callback()` antes de tocar nada.

- **Nada de esto funciona todavía en producción** porque `platform_settings` no tiene
  `meta_app_id`/`meta_app_secret` cargados — la App de Meta for Developers todavía no
  existe. Falta que Jonathan: (1) cree la App en developers.facebook.com, tipo "Negocios",
  con los productos "Facebook Login" + "Webhooks"; (2) en Webhooks, use la URL y el verify
  token que muestra `/crm/meta-ads` y suscriba el campo `leadgen`; (3) en Facebook Login →
  Configuración, agregue la URL de redirección OAuth que también muestra esa pantalla; (4)
  pegue el App ID y App Secret él mismo en `/admin/configuracion` — ya no hace falta
  compartirlos por chat ni tocar `.env`/Railway para esto.
- **Modelo de negocio real: clientes que llegan con su propio Meta Business ya armado** (no
  es un piloto con el negocio de Jonathan) — por eso se construyó OAuth desde el principio
  en vez del campo de "pega tu token" (ese approach sí se implementó primero pero se
  reemplazó por completo). Mientras la App de Meta esté en modo desarrollo, solo pueden
  completar el flujo de OAuth las cuentas de Facebook agregadas como Admin/Desarrollador/
  Tester en Roles de la App — así se puede probar con la Página real de una empresa cliente
  sin esperar la revisión de Meta. La revisión (`leads_retrieval` en Advanced Access) +
  verificación de negocio en Meta Business Manager solo hace falta cuando se quiera que
  cualquier empresa se conecte sola, sin que Jonathan la agregue como tester primero.
- No hace falta ningún dominio nuevo para esto (a diferencia de Resend) — el callback URL
  usa el dominio que ya tiene la app en Railway.

## Roles de equipo: Gerente vs. Colaborador — conectado el 26 de agosto de 2026

Jetstream trae dos roles por team: `admin` (mostrado como "Gerente") y `editor` (mostrado
como "Colaborador") — ver `app/Providers/JetstreamServiceProvider.php`. Hasta esta fecha
eran solo una etiqueta sin efecto real; ahora sí restringen algo, vía una nueva ability
`TeamPolicy::manage()`: `$user->ownsTeam($team) || $user->hasTeamPermission($team, 'delete')`
— el dueño del team SIEMPRE pasa, un Gerente pasa porque su rol tiene el permiso `delete`
definido en Jetstream, un Colaborador nunca pasa (su rol no incluye `delete`).

**Qué requiere ser Gerente (o dueño):**
- Eliminar registros: `Contacts::delete()`, `Companies::delete()`, `Campaigns::delete()`,
  `MessageTemplates::delete()`.
- Cualquier mutación en Mensajes Automáticos (`MessageTemplates::save()`/`toggleActive()`,
  no solo `delete()`) y en Empleados Digitales (`DigitalEmployees::save()`/`toggleActive()`)
  — son configuración que afecta a todo el equipo, no solo el trabajo de una persona.
- Conectar/desconectar Meta Ads (`MetaOAuthController`, `MetaAdsSettings`) — reemplazó el
  chequeo anterior de `Gate::authorize('update', $team)` (que seguía siendo solo-dueño; ese
  ability sigue existiendo tal cual para lo que sí debe ser exclusivo del dueño, como
  cambiar el nombre del team vía `UpdateTeamName`).
- Ver Reportes (`Reports::mount()`, `ReportPdfController::show()`) — a petición explícita de
  Jonathan, no es algo que se infiera del resto del patrón.

**Qué NO requiere ser Gerente** (cualquier miembro del team puede hacerlo — el día a día):
crear/editar contactos, negocios, propuestas, actividades/seguimientos, cambiar de etapa un
negocio, cambiar el estado de seguimiento de un contacto, crear campañas (solo eliminarlas
es de Gerente).

Cada gate está duplicado en dos capas — el método del componente Livewire (la barrera real)
Y el botón/link en el Blade correspondiente (`@can('manage', ...)`, para que un Colaborador
ni siquiera vea el botón que le daría 403) — si agregas una acción nueva a cualquiera de
estas pantallas, replica ambas capas o quedará un botón visible que truena al usarlo.

**`TeamPolicy::create()` ya NO regresa `true` a secas** (era el default de Jetstream: cualquier
usuario logueado podía autoservirse una empresa nueva desde "Crear Nueva Empresa" en el
dropdown de equipo). Ahora solo el administrador de la plataforma puede crear empresas — pero
el chequeo mira `Auth::user()?->is_admin` (quien de verdad dispara la request), NO el `$user`
que recibe el método como parámetro. Motivo: `App\Actions\Jetstream\CreateTeam::create()` —
usado tanto por el "Crear Nueva Empresa" de autoservicio como por
`App\Livewire\Admin\CreateCompany` (la pantalla en la que Jonathan da de alta clientes) —
llama `Gate::forUser($owner)->authorize('create', ...)` con `$owner` siendo el usuario NUEVO
recién creado para el cliente, no Jonathan. Si el policy hubiera evaluado `$user->is_admin`,
Jonathan jamás habría podido dar de alta una empresa nueva (el owner nuevo nunca es admin).
Verificado con ambos casos por separado antes de desplegar.

## Pendientes reales (no inventes que ya están resueltos)

- Chatwoot ya reactivado (ver sección de arriba) — falta conectar los canales de verdad
  desde el propio dashboard de Chatwoot: WhatsApp (Embedded Signup con Coexistencia, viable
  en México) e Instagram/Messenger (riesgo de rechazo en revisión de Meta para self-hosted,
  documentado en `documentacion/`).
- Envío real de WhatsApp desde plantillas — sigue simulado, depende de lo anterior.
- Stripe en modo test — falta activar cuenta real antes de cobrar de verdad.
- Correo real conectado (Resend) pero limitado al remitente de pruebas hasta que se
  verifique un dominio propio — ver sección de arriba.
- Meta Ads (Lead Ads) conectado en código pero inactivo hasta que exista la App de Meta y
  Jonathan pegue el App ID/App Secret reales en `/admin/configuracion` — ver sección de
  arriba.
- Sin queue worker real, sin pruebas automatizadas (Pest instalado, sin usar), sin cron
  real en Railway (bloqueado por el plan gratuito — hay un middleware
  `CheckRecurringMessages` como workaround), sin monitoreo de errores, sin respaldos
  automáticos de BD.
- El Plan Financiero (`documentacion/Plan Financiero ARO.pdf`) tiene supuestos de costo
  de infraestructura basados en un VPS genérico que nunca se usó (se desplegó en Railway
  en su lugar) — no confíes en esos números sin confirmar con Jonathan el costo real
  actual de Railway antes de citarlos.

## Documentación de negocio (PDFs)

`../documentacion/*.pdf` — guía de uso, documentación técnica y plan financiero, pensados
para gente no técnica. Las fuentes HTML (mismo contenido, editables) están en
`docs/pdf-sources/` en este repo. Para regenerar un PDF tras editar el HTML:

```
"/Applications/Google Chrome.app/Contents/MacOS/Google Chrome" \
  --headless --disable-gpu --no-sandbox --no-pdf-header-footer \
  --print-to-pdf="nombre.pdf" "file:///ruta/al/archivo.html"
```

(La flag correcta para quitar el header/footer del navegador es `--no-pdf-header-footer`,
no `--print-to-pdf-no-header` — esa última no existe y falla silenciosamente.) Verifica
visualmente con `pdftoppm -png -r 80 archivo.pdf preview` antes de darlo por bueno —
`break-inside: avoid-page` en un `<table>` grande puede dejar huecos en blanco enormes si
la tabla no cabe en lo que queda de página; se resolvió quitándolo de `table` y dejando
`break-after: avoid-page` en los encabezados.

**`Sistema ARO - Manual de Usuario.docx/.pdf`** es distinto a los otros tres — es un
documento formal (Word real, no HTML con estética de producto SaaS) pensado para
mandarse a usuarios nuevos junto con sus credenciales. Se genera con
`docs/pdf-sources/manual-usuario/build_manual.py` (python-docx, requiere
`pip3 install --user python-docx`), no con HTML/Chrome. Para regenerar:

```
python3 docs/pdf-sources/manual-usuario/build_manual.py
soffice --headless --convert-to pdf "Sistema ARO - Manual de Usuario.docx"
```

(`soffice` es LibreOffice — `brew install --cask libreoffice` si no está.) Usarlo también
para el PDF, no Chrome, así el .docx y el .pdf son fieles entre sí. Este documento
**no debe llevar la contraseña de nadie** — es genérico y reutilizable para cualquier
usuario nuevo; las credenciales van en el cuerpo del correo/mensaje que lo acompaña, no
en el documento. Si agregas tablas largas, dale `w:cantSplit` + `w:tblHeader` a las filas
(ver el helper `add_table` en el script) para que no se corten feo entre páginas.

Después de copiar el PDF final a `../documentacion/`, esa carpeta **no está bajo git**
(es hermana de este repo, no está adentro) — si quieres que quede versionada, tendría que
moverse dentro de este repo o iniciarse como su propio repo; pregúntale a Jonathan antes
de mover archivos de esa carpeta.
