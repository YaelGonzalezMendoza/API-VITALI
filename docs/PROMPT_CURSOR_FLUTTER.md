# Prompt para Cursor (proyecto Flutter – app Vitali)

Copia y pega este bloque en el chat de Cursor cuando trabajes en el proyecto **Flutter** para que la app se conecte bien con la API Laravel Vitali.

---

```
El backend de esta app es la API Laravel Vitali. Necesito que Flutter y la API queden bien conectados y con buen funcionamiento. Resumen de la API:

**Base URL:** http://127.0.0.1:8000/api (o la que use el .env del backend en desarrollo).

**Autenticación:** Bearer token. Cabecera: `Authorization: Bearer <token>`. El token se obtiene en login o register y debe guardarse y enviarse en todas las peticiones que requieran autenticación.

**Login:** POST /api/login con body: `correo_electronico` y `password` (el campo es correo_electronico, no email). Respuesta: `{ "token", "user", "message", "token_type": "Bearer" }`.

**Registro:** POST /api/register. Campos obligatorios: id_rol, nombre, apellido_paterno, correo_electronico, password, password_confirmation, fecha_nacimiento. Si el usuario se registra como **médico** (id_rol = id del rol Médico), es **obligatorio** enviar **id_especialidad** (elegida al registrarse). Opcionales para médico: cedula_profesional, nombre_clinica. Antes del registro, hay que cargar GET /api/roles y GET /api/especialidades para mostrar el selector de especialidad cuando el rol sea médico.

**Recuperación de contraseña:** POST /api/forgot-password con correo_electronico; la API envía un código de 4 dígitos por correo. POST /api/reset-password con correo_electronico, codigo (4 dígitos), password y password_confirmation.

**Listado de médicos:** GET /api/medicos (público). La respuesta es `{ "data": [...], "medicos": [...] }`. En Flutter usar response['data'] o response['medicos'] para la lista; ambos tienen el mismo contenido. Cada médico trae usuario y especialidad anidados.

**Rutas protegidas (requieren token):** GET /api/me, PUT /api/user, POST /api/logout, GET/POST/PUT/DELETE /api/usuarios, POST/PUT/DELETE /api/medicos, y el resto de recursos (citas, recetas, etc.). Todas con cabecera Authorization: Bearer <token>.

Ajusta el cliente HTTP de Flutter para:
1. Usar correo_electronico en login y donde la API lo pida.
2. En registro de médico, pedir y enviar id_especialidad (y opcionalmente cedula_profesional, nombre_clinica).
3. Para la pantalla de Gestión de Médicos, usar GET /api/medicos y leer la lista de response['data'] o response['medicos'].
4. Enviar siempre el token Bearer en las rutas protegidas y manejar 401 (cerrar sesión o pedir login de nuevo).
```

---

Puedes pegar solo el bloque entre las líneas de ``` si lo prefieres.
