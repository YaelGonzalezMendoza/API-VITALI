# API Vitali – Documentación para integración con Flutter

Base URL (desarrollo): `http://127.0.0.1:8000/api` (o la URL donde corra tu Laravel).

## Autenticación

- **Tipo:** Bearer token en cabecera.
- **Cabecera:** `Authorization: Bearer <token>`.
- El token se obtiene en **login** o **register** y debe guardarse (p. ej. en almacenamiento seguro) y enviarse en todas las rutas protegidas.

---

## Rutas públicas (sin token)

### Login
- **POST** `/api/login`
- Body (JSON): `correo_electronico`, `password`.
- Respuesta 200: `{ "message", "token", "user", "token_type": "Bearer" }`.
- El campo de correo en la API es **`correo_electronico`** (no `email`).

### Registro
- **POST** `/api/register`
- Body (JSON):
  - Obligatorios: `id_rol`, `nombre`, `apellido_paterno`, `correo_electronico`, `password`, `password_confirmation`, `fecha_nacimiento`.
  - Opcionales: `apellido_materno`, `curp`, `estado`.
  - **Si el usuario se registra como médico** (`id_rol` = id del rol "Médico"): obligatorio **`especialidad_texto`** (texto libre que escribe el médico, ej. "Cardiología", "Medicina general"). Opcionales: `id_especialidad` (catálogo), `cedula_profesional`, `nombre_clinica`.
- Respuesta 201: `{ "message", "token", "user", "token_type": "Bearer" }`.
- El usuario médico queda con registro en `medicos` y la especialidad que escribió.

### Recuperar contraseña (código 4 dígitos)
- **POST** `/api/forgot-password`  
  Body: `correo_electronico` (o `email`).  
  Respuesta: `{ "message": "Código enviado a tu correo." }`.
- **POST** `/api/reset-password`  
  Body: `correo_electronico` (o `email`), `codigo` (o `code` o `token` — 4 dígitos), `password`, `password_confirmation`.

### Listados públicos (sin token)
- **GET** `/api/medicos` → `{ "data": [...], "medicos": [...] }` (usar `data` o `medicos`).
- **GET** `/api/medicos/{id}` → un médico con `usuario`, `especialidad` (catálogo, si existe) y `especialidad_mostrable` (texto a mostrar: lo que escribió el médico o el nombre del catálogo).
- **GET** `/api/roles` → lista de roles.
- **GET** `/api/especialidades` → lista de especialidades (opcional; el médico puede escribir su especialidad en texto libre).
- **GET** `/api/catalogo-medicamentos` y `/api/catalogo-medicamentos/{id}`.

---

## Rutas protegidas (requieren `Authorization: Bearer <token>`)

- **GET** `/api/me` → usuario actual con `user` (incluye `rol`, `paciente`, `medico` si aplica).
- **PUT** `/api/user` → actualizar perfil: `nombre`, `apellido_paterno`, `apellido_materno`, `fecha_de_nacimiento`, `curp`, `correo_electronico`.
- **POST** `/api/logout`.
- **GET** `/api/usuarios` → lista usuarios. Opcional: `?id_rol=X` para filtrar por rol. Opcional: `?paginate=1&per_page=15`. Incluye `medico` y `medico.especialidad`.
- **GET/POST/PUT/DELETE** `/api/usuarios/{id}`.
- **POST/PUT/DELETE** `/api/medicos` (crear/actualizar/eliminar médico; listar es público).
- **GET/POST** `/api/citas`, etc. (resto de recursos según rutas definidas).

---

## Formato de respuestas

- **Lista de médicos:** `GET /api/medicos` devuelve `{ "data": [...], "medicos": [...] }`. Usar en Flutter `response['data']` o `response['medicos']` (mismo contenido).
- **Errores:** cuerpo con `message` y a veces `errors` (objeto con campos y mensajes).
- **Login/Register:** el usuario viene en `user`; puede incluir `medico` y `medico.especialidad` si es médico.

---

## Registro de médico en Flutter

1. Obtener roles: **GET** `/api/roles`.
2. En la pantalla de registro, si el usuario elige rol "Médico", mostrar un **campo de texto** para que escriba su especialidad (obligatorio). Opcionalmente: cédula profesional y nombre clínica. El catálogo de especialidades (`GET /api/especialidades`) es opcional.
3. **POST** `/api/register` con: datos de usuario + **`especialidad_texto`** (obligatorio si es médico), y opcionalmente `id_especialidad`, `cedula_profesional`, `nombre_clinica`.
4. Guardar `token` y `user`; el `user` puede traer `medico` con `especialidad_texto` y `especialidad_mostrable` (texto a mostrar).

---

## Códigos HTTP

- 200: OK  
- 201: Creado  
- 204: Sin contenido (p. ej. DELETE)  
- 400: Petición incorrecta  
- 401: No autenticado (falta o token inválido)  
- 403: Prohibido (p. ej. cuenta inactiva)  
- 404: No encontrado  
- 422: Error de validación (`errors` en el cuerpo)  
- 500: Error del servidor  
