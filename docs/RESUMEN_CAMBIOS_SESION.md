# Resumen de cambios – Sesión (Vitali API Laravel)

Documento de referencia con todo lo que se modificó o creó para no perder nada al retomar el proyecto.

---

## 1. Recuperación de contraseña (código 4 dígitos)

- **`app/Http/Controllers/Api/PasswordResetController.php`**
  - Flujo por **código de 4 dígitos** (no enlace): `forgotPassword` genera código, lo guarda en `password_reset_codes`, envía correo; `resetPassword` valida código + correo + nueva contraseña.
  - Usa tabla **`password_reset_codes`** con columnas: `correo_electronico`, `code`, `expires_at`, `created_at`, `updated_at`.
  - Acepta `codigo`, `code` o `token` en el reset.
- **`app/Mail/PasswordResetCodeMail.php`** (nuevo): Mailable que envía el código por correo.
- **`resources/views/emails/password-reset-code.blade.php`** (nuevo): Vista del correo con variable `$code`.
- **Tabla en BD:** `password_reset_codes` (el usuario ya la tenía con esa estructura).

---

## 2. Listado de médicos (Gestión de Médicos)

- **`app/Http/Controllers/Api/MedicoController.php`**
  - `index()`: Devuelve `{ "data": [...], "medicos": [...] }` para que Flutter use `response['data']` o `response['medicos']`.
  - Consulta explícita con `orderBy('id')` y `with(['usuario', 'especialidad'])`.
- **`app/Services/UsuarioService.php`**
  - `getAll($idRol)` y `getPaginated($perPage, $idRol)`: cargan `medico` y `medico.especialidad`; filtro opcional por `id_rol`.
- **`app/Http/Controllers/Api/UsuarioController.php`**
  - `index()`: acepta query `id_rol` y lo pasa al servicio.
- **Ruta de diagnóstico (opcional):** `GET /api/medicos-debug` en `routes/api.php` – devuelve `total_registros`, `data` y `medicos` para depurar.
- **Importante:** La pantalla “Gestión de Médicos” lee de la tabla **`medicos`**. Si un usuario tiene rol Médico pero no tiene fila en `medicos`, no aparece. Script para crear esa fila: **`database/insertar_medico_para_usuarios_existentes.sql`**.

---

## 3. Registro de médico con especialidad al registrarse

- **`app/Http/Requests/Auth/RegisterRequest.php`**
  - Para rol Médico: **`especialidad_texto`** obligatorio (texto libre). **`id_especialidad`** opcional. Opcionales: `cedula_profesional`, `nombre_clinica`.
- **`app/Services/AuthService.php`**
  - Al registrar usuario con rol Médico: crea fila en **`medicos`** con `id_especialidad` (opcional), `especialidad_texto`, `cedula_profesional`, `nombre_clinica`, `verificado`.
  - Métodos auxiliares: `isRolPaciente()`, `isRolMedico()`.
- Respuesta de registro incluye `user` con `medico` y `medico.especialidad` cargados.

---

## 4. Especialidad en texto libre (sin depender del catálogo)

- **Base de datos:** Ejecutar **`database/agregar_especialidad_texto_medicos.sql`**:
  - Añade columna **`especialidad_texto`** (VARCHAR 255, NULL) en `medicos`.
  - **`id_especialidad`** pasa a NULL (opcional).
- **`app/Models/Medico.php`**
  - `fillable`: añadido `especialidad_texto`.
  - `$appends = ['especialidad_mostrable']`.
  - Accessor **`getEspecialidadMostrableAttribute()`**: devuelve `especialidad_texto` si tiene valor, si no el nombre de la relación `especialidad` (catálogo).
- **`app/Http/Controllers/Api/MedicoController.php`**
  - `store` y `update`: aceptan **`especialidad_texto`** (nullable) e **`id_especialidad`** (nullable).
- **`app/Http/Requests/Auth/RegisterRequest.php`**: ya ajustado para `especialidad_texto` obligatorio si médico.
- **`app/Services/AuthService.php`**: ya guarda `especialidad_texto` e `id_especialidad` opcional al crear médico.

---

## 5. Documentación y prompt para Flutter

- **`docs/API_VITALI_PARA_FLUTTER.md`**: Documentación de la API (auth, rutas, registro médico, formato de respuestas, `especialidad_texto` y `especialidad_mostrable`).
- **`docs/PROMPT_CURSOR_FLUTTER.md`**: Prompt para copiar y pegar en Cursor (proyecto Flutter) para alinear conexión con la API.

---

## 6. Archivos SQL en `database/`

- **`create_password_reset_tokens.sql`**: Crear tabla `password_reset_tokens` (por si se usa otro flujo).
- **`create_password_reset_codes.sql`**: Referencia tabla `password_reset_codes` (el usuario ya la tenía).
- **`insertar_medico_para_usuarios_existentes.sql`**: INSERT en `medicos` para usuarios con rol Médico que no tengan fila en `medicos`.
- **`agregar_especialidad_texto_medicos.sql`**: Añadir `especialidad_texto` y hacer `id_especialidad` nullable.

---

## 7. Rutas relevantes (`routes/api.php`)

- Públicas: `login`, `register`, `forgot-password`, `reset-password`, `GET medicos`, `GET medicos/{medico}`, `medicos-debug`, `roles`, `especialidades`, etc.
- Protegidas (Bearer): `me`, `user`, `logout`, `usuarios`, `medicos` (POST/PUT/DELETE), citas, recetas, etc.

---

---

## 8. Avances de hoy (recetas y detalles de receta)

### POST /api/recetas (crear receta)
- **`app/Models/Receta.php`**: `$fillable` solo con columnas que existen en la tabla: `id_paciente`, `id_medico`, `diagnostico`, `observaciones`, `fecha_emision`. Se quitó `indicaciones_generales`.
- **`app/Http/Controllers/Api/RecetaController.php`**:
  - `store()`: valida y guarda `id_paciente`/`paciente_id`, `id_medico`/`medico_id`, **`diagnostico`** (obligatorio, max 150), `observaciones`, `fecha_emision`. No usa `indicaciones_generales`.
  - `update()`: solo `diagnostico`, `observaciones`, `fecha_emision`.
- Tabla `recetas`: debe tener al menos `id_paciente`, `id_medico`, `diagnostico`, `observaciones`, `fecha_emision` (sin `indicaciones_generales`).

### POST /api/recetas/{id}/detalles (detalles de receta / medicamentos)
- **`app/Models/DetalleReceta.php`**: `$fillable` incluye `medicamento_nombre`, `dosis`, `frecuencia`, `duracion`, `indicaciones`; `id_medicamento` opcional. Accessor **`nombre_medicamento`** (texto guardado o nombre del catálogo).
- **`app/Http/Controllers/Api/DetalleRecetaController.php`**:
  - `store()`: acepta **`medicamento`** (texto, nombre libre), **`dosis`**, **`frecuencia`**, **`duracion`**, **`indicaciones`** (opcionales), e **`id_medicamento`** (opcional). Exige `id_medicamento` **o** `medicamento`. Guarda el nombre en columna **`medicamento_nombre`**.
  - `update()`: también permite actualizar `medicamento` y `id_medicamento`.
- **Base de datos tabla `detalles_receta`:** debe tener las columnas: `medicamento_nombre`, `dosis`, `frecuencia`, `duracion`, `indicaciones`, y `id_medicamento` nullable. Si faltan, ejecutar **`database/completar_columnas_detalles_receta.sql`**.

### SQL para detalles de receta
- **`database/completar_columnas_detalles_receta.sql`**: Añade `medicamento_nombre`, hace `id_medicamento` nullable, y añade `dosis`, `frecuencia`, `duracion`, `indicaciones` si no existen. Ejecutar en MySQL (vitali) las sentencias que apliquen; si alguna da "Duplicate column", omitirla.
- **`database/add_medicamento_detalles_receta.sql`**: Alternativa solo para `medicamento_nombre` e `id_medicamento` nullable.

### Cómo prender servidores
1. **Laravel:** `cd "d:\TAREAS 5 CUATRIMESTRE\PROYECTO DE INTEGRADORA VITALI\api_vitali\vitali-api"` → `php artisan serve` (queda en http://127.0.0.1:8000).
2. **Flutter:** en la carpeta del proyecto Flutter → `flutter run -d chrome` (o el dispositivo que uses).
3. **ngrok:** primero Laravel encendido, luego en otra terminal: **`D:\ngrok-v3-stable-windows-amd64\ngrok.exe http 8000`** (ngrok no está en el PATH). La URL que muestra en "Forwarding" (https://….ngrok-free.app) es la que se usa en Flutter como base de la API.

---

## Recordatorio para mañana

1. **BD:** En `vitali` tener ejecutado **`agregar_especialidad_texto_medicos.sql`** y **`completar_columnas_detalles_receta.sql`** (o las sentencias que falten para `detalles_receta`).
2. **Flutter:** Registro de médico envía **`especialidad_texto`**; listado de médicos usa **`especialidad_mostrable`**. Para recetas: body con `diagnostico`; para detalles, body con `medicamento`, `dosis`, `frecuencia`, `duracion`, `indicaciones` (sin exigir `id_medicamento`).
3. **Servidores:** Laravel → ngrok (ruta completa) → Flutter. Usar la URL de ngrok en la app si probás desde otro dispositivo.
4. Hacer **commit en git** cuando convenga para no perder nada.
