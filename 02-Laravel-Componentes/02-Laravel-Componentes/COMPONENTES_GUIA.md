# Guía de Componentes Laravel - Referencia Rápida

## 📚 ¿Qué es un Componente?

Un componente es una pieza de código reutilizable que encapsula HTML, CSS y lógica Blade. Se ubica en:
```
resources/views/components/nombre-del-componente.blade.php
```

---

## ⚡ Pasos para Crear un Componente

### 1️⃣ **Crear el archivo**
Crea un nuevo archivo `.blade.php` en `resources/views/components/`

Ejemplo: `resources/views/components/mi-componente.blade.php`

### 2️⃣ **Definir propiedades (opcional)**
Al inicio, declara qué datos recibirá el componente:

```blade
@props(['titulo' => 'Valor por defecto', 'color' => 'blue'])
```

### 3️⃣ **Escribir el HTML**
Crea la estructura HTML/Blade del componente:

```blade
<div class="bg-{{ $color }}-100 p-4 rounded">
    <h2>{{ $titulo }}</h2>
    {{ $slot }}
</div>
```

### 4️⃣ **Usar en tus vistas**
En cualquier vista, usa el componente con `<x-` seguido del nombre:

```blade
<x-mi-componente titulo="Mi Título" color="red">
    Contenido aquí
</x-mi-componente>
```

---

## 📋 Componentes Creados

### 1. **x-button** - Botones
**Propiedades:**
- `type`: 'primary', 'secondary', 'success', 'danger', 'warning', 'outline'
- `size`: 'sm', 'md', 'lg'
- `text`: Texto del botón
- `href`: URL (si es un enlace)
- `disabled`: true/false

**Uso:**
```blade
<x-button type="primary" size="md" text="Click aquí" />
<x-button type="danger" size="lg" text="Eliminar" disabled />
<x-button type="outline" size="sm" text="Ver más" href="/ruta" />
```

---

### 2. **x-badge** - Etiquetas/Tags
**Propiedades:**
- `text`: Texto de la etiqueta
- `color`: 'blue', 'red', 'green', 'yellow', 'purple', 'pink'
- `size`: 'sm', 'md', 'lg'

**Uso:**
```blade
<x-badge text="Nuevo" color="blue" />
<x-badge text="Urgente" color="red" size="lg" />
```

---

### 3. **x-section** - Secciones con Título
**Propiedades:**
- `title`: Título de la sección (requerido)
- `subtitle`: Subtítulo opcional
- `slot`: Contenido dentro

**Uso:**
```blade
<x-section title="Configuración" subtitle="Ajusta tu perfil">
    Contenido aquí
</x-section>
```

---

### 4. **x-stat-card** - Tarjeta de Estadística
**Propiedades:**
- `title`: Título de la estadística
- `value`: El número o valor a mostrar
- `icon`: Emoji o icono
- `color`: 'blue', 'green', 'red', 'purple'

**Uso:**
```blade
<x-stat-card title="Usuarios" value="1,234" icon="👥" color="blue" />
```

---

### 5. **x-card** - Tarjeta de Contenido
**Propiedades:**
- `title`: Título
- `description`: Descripción
- `image`: URL de la imagen
- `buttonText`: Texto del botón

**Uso:**
```blade
<x-card 
    title="Título"
    description="Descripción"
    image="https://..."
    buttonText="Más">
    Contenido adicional (badges, etc)
</x-card>
```

---

### 6. **x-alert** - Alertas
**Propiedades:**
- `type`: 'success', 'danger', 'info'
- `message`: Título del mensaje
- `slot`: Contenido adicional

**Uso:**
```blade
<x-alert type="success" message="¡Éxito!">
    Contenido adicional
</x-alert>
```

---

### 7. **x-user-card** - Tarjeta de Usuario
**Propiedades:**
- `name`: Nombre del usuario
- `email`: Email del usuario

**Uso:**
```blade
<x-user-card name="Juan Pérez" email="juan@email.com" />
```

---

## 🎨 Concepto de Slots

`{{ $slot }}` es el contenido que pasas ENTRE las etiquetas del componente:

```blade
<!-- En tu vista -->
<x-alert type="success" message="Alerta">
    Este texto es el $slot
</x-alert>

<!-- En el componente alert.blade.php -->
<div>
    <p>{{ $message }}</p>
    <p>{{ $slot }}</p>  <!-- Aquí aparecerá "Este texto es el $slot" -->
</div>
```

---

## 🔄 Usando Componentes Dentro de Componentes

Puedes anidar componentes:

```blade
<x-section title="Usuarios">
    <x-user-card name="Juan" email="juan@email.com" />
    <x-user-card name="María" email="maria@email.com" />
</x-section>
```

---

## 💡 Consejos

1. **Nombres descriptivos**: Usa nombres que indiquen qué hace (`alert`, `button`, `stat-card`)
2. **Valores por defecto**: Siempre usa valores por defecto en `@props`
3. **Clases condicionales**: Usa lógica PHP para aplicar clases dinámicamente
4. **Reutiliza**: Crea componentes pequeños y combínalos para formar otros más grandes
5. **Documentación**: Comenta tu código en los componentes complejos

---

## 📝 Crear tu Primer Componente Nuevo

### Ejemplo: Componente "x-input"

**Archivo:** `resources/views/components/input.blade.php`

```blade
@props(['label' => '', 'type' => 'text', 'placeholder' => '', 'name' => '', 'required' => false])

<div class="mb-4">
    @if($label)
        <label class="block text-sm font-medium text-gray-700 mb-2">
            {{ $label }}
            @if($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif
    
    <input 
        type="{{ $type }}"
        name="{{ $name }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
    >
</div>
```

**Uso:**
```blade
<x-input label="Nombre" type="text" placeholder="Tu nombre" name="nombre" required />
<x-input label="Email" type="email" placeholder="tu@email.com" name="email" />
```

---

## 🚀 Próximas Ideas de Componentes

- `x-modal` - Ventana emergente
- `x-breadcrumb` - Ruta de navegación
- `x-tooltip` - Pista de información
- `x-pagination` - Paginación
- `x-dropdown` - Menú desplegable
- `x-tab` - Pestañas
- `x-spinner` - Indicador de carga
- `x-progress` - Barra de progreso

---

¡Ahora eres experto en componentes Laravel! 🎉
