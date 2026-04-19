# Arquitectura del Módulo de Usuarios

## Separación de Responsabilidades - MVC

Este documento describe cómo se divide el código entre PHP (Vista y Controlador) y JavaScript (Lógica de presentación).

### Estructura de Archivos

```
app/views/dashboard/pages/usuarios.php         → VISTA (Estructura HTML estática)
app/views/components/tables/usuario-row.php    → COMPONENTES (Helpers PHP para filas)
public/assets/js/usuariosTemplates.js          → TEMPLATES JS (Generadores de HTML)
public/assets/js/usuarios.js                   → LÓGICA (Gestión y eventos)
app/views/layouts/footer.php                   → CARGA DE SCRIPTS
```

---

## Responsabilidades por Archivo

### 1. **usuarios.php** (VISTA ESTÁTICA)
**Propósito:** Define la estructura base del módulo

**Contiene:**
- Header y titulo de la página
- Tarjetas de estadísticas (contadores)
- Filtros de búsqueda
- Tabla HTML con `<thead>` y `<tbody id="tablaUsuariosBody">`
- Modales vacíos (estructura básica)

**NO contiene:**
- Lógica de JavaScript
- Datos dinámicos (se llenan desde JS)
- Inyección de HTML desde JS

### 2. **usuario-row.php** (COMPONENTES PHP)
**Propósito:** Funciones helper para renderizar filas

**Exporta funciones:**
- `render_usuario_row($usuario)` - Genera una fila de tabla
- `render_usuario_empty_state($mensaje)` - Estado vacío
- `render_usuario_error_state($mensaje)` - Estado de error

**Ventajas:**
- Reutilizable si necesitas renderizar desde PHP
- Escape de HTML seguro
- Fácil de mantener

> **Nota:** Este archivo es más una referencia. La lógica real de renderizado está en `usuariosTemplates.js`

### 3. **usuariosTemplates.js** (TEMPLATES JAVASCRIPT)
**Propósito:** Centraliza toda la generación de HTML desde JavaScript

**Exporta objeto `usuariosTemplates` con métodos:**
```javascript
usuariosTemplates.usuarioRow(usuario)           // Fila de tabla
usuariosTemplates.emptyState(mensaje)           // Estado vacío
usuariosTemplates.errorState(mensaje)           // Estado de error
usuariosTemplates.usuarioInfo(usuario)          // Modal de información
```

**Características:**
- Escape automático de HTML con `escapeHtml()`
- HTML limpio y formateado
- Separado de la lógica de página
- Fácil de actualizar estilos

### 4. **usuarios.js** (LÓGICA / CONTROLADOR)
**Propósito:** Gestión de datos, eventos y coordinación

**Responsabilidades:**
- Cargar datos desde API
- Manejar eventos de usuario
- Validar formularios
- Llamar a API para CRUD
- **USAR `usuariosTemplates` para renderizar HTML**

**NO contiene:**
- Generación de HTML (usa templates)
- Estilos inline
- Strings HTML enormes

---

## Flujo de Datos

```
┌─────────────────────────────────────────────────────┐
│        USUARIO INTERACTÚA CON PÁGINA               │
└────────────────────────┬────────────────────────────┘
                         │
                         ▼
            ┌────────────────────────┐
            │   usuarios.js          │
            │  (EVENT LISTENER)      │
            └────────────┬───────────┘
                         │
                         ▼
        ┌─────────────────────────────────┐
        │   API.crearUsuario()            │
        │   API.cargarUsuarios()          │
        └────────────┬────────────────────┘
                     │
                     ▼
         ┌──────────────────────────┐
         │   BACKEND PROCESA        │
         │   DATOS Y RETORNA        │
         └────────────┬─────────────┘
                      │
                      ▼
        ┌─────────────────────────────────┐
        │   usuariosTemplates.js          │
        │   (GENERA HTML CON DATOS)       │
        └────────────┬────────────────────┘
                     │
                     ▼
            ┌────────────────────────┐
            │   DOM (Actualización)  │
            │   innerHTML = HTML     │
            └────────────────────────┘
```

---

## Ejemplos de Uso

### Cargar y mostrar usuarios

```javascript
// usuarios.js
async cargarUsuarios() {
    const response = await api.listarUsuarios();
    this.state.usuariosData = response.data;
    this.mostrarUsuarios(response.data);
}

// Renderizar tabla
mostrarUsuarios(usuarios) {
    const tbody = document.getElementById('tablaUsuariosBody');
    tbody.innerHTML = usuarios
        .map(usuario => usuariosTemplates.usuarioRow(usuario))
        .join('');
}
```

### Mostrar información del usuario

```javascript
// usuarios.js
async verUsuario(usuarioID) {
    const response = await api.obtenerUsuario(usuarioID);
    const usuario = response.data;
    
    Swal.fire({
        html: usuariosTemplates.usuarioInfo(usuario)
    });
}
```

### Agregar nuevo usuario

```javascript
// usuarios.js
async guardarUsuario(e) {
    e.preventDefault();
    const datos = {
        nombreUsuario: document.getElementById('nombreUsuario').value,
        // ... más datos
    };
    
    const response = await api.crearUsuario(datos);
    if (response.success) {
        await this.cargarUsuarios(); // Recarga la tabla
    }
}
```

---

## Principios de Diseño

### ✅ CORRECTO

```javascript
// Usar templates
const html = usuariosTemplates.usuarioRow(usuario);
tbody.innerHTML = html;
```

### ❌ INCORRECTO

```javascript
// NO inyectar HTML directamente
tbody.innerHTML = `<tr><td>${usuario.Nombre}</td></tr>`;
```

### ✅ CORRECTO

```javascript
// Escapar texto para seguridad
escapeHtml(usuario.Nombre)  // Previene XSS
```

### ❌ INCORRECTO

```javascript
// NO confiar en datos del usuario
${usuario.Nombre}  // ¡Vulnerable a XSS!
```

---

## Mantenimiento y Extensiones

### Si necesitas cambiar el HTML de una fila:
1. Edita solo `usuariosTemplates.js` → método `usuarioRow()`
2. No toques `usuarios.js`
3. Los cambios se aplican automáticamente

### Si necesitas agregar una nueva columna:
1. Actualiza `usuarios.php` → añade `<th>` en la tabla
2. Actualiza `usuariosTemplates.js` → añade `<td>` en la fila
3. Si necesitas datos nuevos, actualiza la API

### Si necesitas cambiar la lógica de carga:
1. Solo edita `usuarios.js`
2. No toques templates ni PHP
3. Los templates seguirán funcionando

---

## Checkpoints de Calidad

- [ ] **No hay strings HTML** en `usuarios.js` (excepto en templates)
- [ ] **Todos los HTML** están en `usuariosTemplates.js`
- [ ] **Vista estática** en `usuarios.php`
- [ ] **Escape de HTML** con `escapeHtml()`
- [ ] **Comentarios** explicando el flujo de datos

---

## Referencias

- [OWASP: Cross-Site Scripting (XSS)](https://owasp.org/www-community/attacks/xss/)
- [MDN: HTML Escaping](https://developer.mozilla.org/en-US/docs/Glossary/percent-encoding)
- [MVC Pattern](https://developer.mozilla.org/en-US/docs/Glossary/MVC)
