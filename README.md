# Sistema de Gestión de Acceso y Bitácora Institucional

## 📋 Descripción
Sistema web institucional para gestión de accesos y auditoría mediante bitácora. Permite el registro de usuarios, autenticación segura y seguimiento detallado de todos los intentos de acceso al sistema.

## 🛠 Tecnologías
- **Frontend:** HTML5, CSS3, Bootstrap 5, Bootstrap Icons
- **Backend:** PHP (sin frameworks/Composer)
- **Base de Datos:** MariaDB (XAMPP)

## 📂 Estructura del Proyecto
```
├── api/                    → Backend PHP (APIs REST)
│   ├── login.php           → Autenticación de usuarios
│   ├── registro.php        → Registro de nuevos usuarios
│   ├── get_tipos.php       → Obtener tipos de usuario
│   ├── get_bitacora.php    → Obtener registros con paginación
│   ├── session.php         → Verificación de sesión
│   └── logout.php          → Cierre de sesión
├── config/
│   └── database.php        → Configuración de conexión a MariaDB
├── css/
│   └── style.css           → Estilos personalizados
├── sql/
│   └── gestion_accesos.sql → Script completo de la BD
├── index.html              → Pantalla de Login
├── registro.html           → Pantalla de Registro
└── dashboard.html          → Dashboard / Bitácora
```

## 🗄 Base de Datos
Base de datos: `gestion_accesos` — 3 tablas normalizadas en 3FN:
- **tipo_usuario** — Roles del sistema (Administrador, Operador, Invitado)
- **usuario** — Usuarios con correo único y contraseña hasheada (bcrypt)
- **bitacora** — Registro de cada intento de acceso con IP y estado

## 🚀 Instalación

### Requisitos
- XAMPP (Apache + MySQL/MariaDB)

### Pasos
1. Clonar el repositorio en `C:\xampp\htdocs\gestion_accesos\`
2. Iniciar **Apache** y **MySQL** desde XAMPP
3. Importar `sql/gestion_accesos.sql` en phpMyAdmin
4. Acceder a `http://localhost/gestion_accesos/index.html`

## 👤 Usuarios de Prueba
| Correo | Contraseña | Tipo |
|--------|------------|------|
| admin@sistema.com | admin123 | Administrador |
| operador@sistema.com | operador123 | Operador |

## ✨ Características
- ✅ Login con validación HTML5 y registro en bitácora
- ✅ Registro de usuarios con select dinámico
- ✅ Dashboard con estadísticas animadas
- ✅ Tabla paginada con badges de estado (Correcto/Fallido)
- ✅ Detección robusta de IP del cliente
- ✅ Contraseñas hasheadas con `password_hash()`
- ✅ Diseño responsivo (Bootstrap 5)
