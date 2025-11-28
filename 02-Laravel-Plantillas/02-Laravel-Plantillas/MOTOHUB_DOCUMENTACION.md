# 🏍️ MotoHub - Documentación del Proyecto

## 📝 Descripción General

MotoHub es una aplicación web moderna desarrollada con **Laravel 12** y **Tailwind CSS** dedicada a la comunidad de motociclistas. La plataforma ofrece un catálogo de motos, servicios de mantenimiento, comunidad interactiva y mucho más.

**Tema:** Motos, motociclismo y comunidad de amantes de las dos ruedas.

---

## 🎨 Cambios de Diseño Realizados

### Color Scheme
- **Primario:** Naranja (`#ff6b00`, `#ff8c00`) - Representa velocidad y pasión
- **Secundario:** Gris oscuro (`#1a1a1a`, `#2d2d2d`) - Fondo moderno y elegante
- **Acentos:** Blanco y naranja para botones y CTA

### Componentes Visuales
- Navbar sticky con logo de MotoHub y enlaces de navegación
- Cards con hover effects y sombras de naranja
- Gradientes lineales en secciones destacadas
- Iconos de Font Awesome (motos, usuarios, herramientas, etc.)
- Footer con 4 columnas de información

---

## 📄 Plantillas (Vistas) Creadas

### 1. **layouts/app.blade.php** (Layout Principal)
- Navbar responsive con menú sticky
- Contenido flexible con `@yield('content')`
- Footer con enlaces e información
- Integración de Font Awesome CDN
- Estilos personalizados CSS

**Rutas accesibles desde aquí:**
- Inicio
- Catálogo
- Servicios
- Comunidad
- Contacto

### 2. **home.blade.php** (Página de Inicio)
**Contenido:**
- Sección hero con CTA (botones llamada a acción)
- 3 cards de estadísticas (motos, miembros, comunidades)
- 3 motos destacadas con especificaciones
- 4 categorías de motos (Deportivas, Cruisers, Adventure, Scooters)

**Características:**
- Información de ejemplo sobre motos reales
- Especificaciones técnicas simuladas
- Enlaces a detalles de cada moto

### 3. **catalogo.blade.php** (Catálogo de Motos)
**Contenido:**
- Filtros de búsqueda (Marca, Tipo, Precio)
- Grid de 8 motos de ejemplo
- Tarjetas individuales con especificaciones (HP, Velocidad, Aceleración, Cilindrada)
- Paginación simulada
- Badges de estado (DESTACADA, HIPERBIKE, PREMIUM)

**Motos incluidas:**
1. Yamaha YZF-R1
2. Kawasaki Ninja H2
3. Harley-Davidson Road King
4. Honda CB500F
5. BMW R 1250 GS
6. Ducati Panigale V4
7. KTM 390 Duke
8. Vespa Primavera

### 4. **moto.blade.php** (Detalles de Moto Individual)
**Contenido:**
- Breadcrumb de navegación
- Galería de imágenes (thumbnails)
- Información de precio y CTA
- Especificaciones técnicas en 4 secciones:
  - Motor
  - Rendimiento
  - Chasis y Suspensión
  - Frenos y Seguridad
- 3 características destacadas
- Opiniones/Testimonios de usuarios

**Ejemplo:** Yamaha YZF-R1 con 200 HP y 299 km/h

### 5. **servicios.blade.php** (Servicios y Mantenimiento)
**Contenido:**
- 4 servicios principales:
  - Mantenimiento General (desde $89)
  - Reparación Especializada
  - Pintura y Estética (desde $150)
  - Blindaje y Accesorios
- 3 paquetes de suscripción:
  - Básico: $199 (anual)
  - Profesional: $449 (popular)
  - Premium: $899 (con garantía)
- Proceso en 4 pasos (Agendar, Inspeccionar, Servicio, Entrega)
- Testimonios de clientes con ratings
- CTA de contacto directo

### 6. **comunidad.blade.php** (Comunidad de Moteros)
**Contenido:**
- Búsqueda y filtros de miembros
- 8 perfiles de miembros ejemplo con:
  - Avatar personalizado
  - Rol/Especialidad
  - Ubicación
  - Followers y Posts
  - Botón Seguir
- 2 Próximos Eventos (con fechas y CTA)
- 3 Temas populares de Foros
- CTA para registro

### 7. **contacto.blade.php** (Página de Contacto)
**Contenido:**
- Información de contacto (teléfono, email, oficina, horario)
- Formulario de contacto completo:
  - Nombre, Email, Teléfono
  - Selector de Asunto
  - Textarea de mensaje
  - Checkbox de términos
- 6 Preguntas Frecuentes (FAQ)
- Enlaces a Redes Sociales (Facebook, Twitter, Instagram, YouTube)
- Mapa embebido de Google Maps

---

## 🔗 Rutas Web Disponibles

```php
Route::get('/')              // Home - Inicio
Route::get('/catalogo')      // Catálogo de motos
Route::get('/moto/{id}')     // Detalles de moto individual
Route::get('/servicios')     // Servicios y mantenimiento
Route::get('/comunidad')     // Comunidad de moteros
Route::get('/contacto')      // Página de contacto
```

---

## 📦 Dependencias

### Frontend
- **Tailwind CSS v4.0.0** - Estilos utilitarios
- **Font Awesome 6.5.1** - Iconografía

### Backend
- **Laravel v12.0** - Framework
- **Vite v7.0.7** - Build tool

---

## 🎯 Características del Diseño

### Responsivo
- Navegación colapsable en móviles
- Grillas adaptativas (md:grid-cols-2, lg:grid-cols-4)
- Imágenes y componentes escalables

### Interactivo
- Efectos hover en cards (translateY -8px)
- Transiciones suaves (transition-all)
- Shadows personalizadas con color naranja

### Accesibilidad
- Etiquetas semánticas HTML5
- Contraste de colores adecuado
- Estructura de navegación clara

---

## 📊 Ejemplo de Datos Incluidos

### Motos de Ejemplo
| Marca | Modelo | HP | Vel. Máx | 0-100 | Precio |
|-------|--------|----|---------|----|--------|
| Yamaha | YZF-R1 | 200 | 299 km/h | 2.7s | $18,500 |
| Kawasaki | Ninja H2 | 231 | 300 km/h | 2.5s | $28,000 |
| Harley-D | Road King | 117 | 180 km/h | 4.5s | $22,000 |
| Honda | CB500F | 67 | 210 km/h | 3.8s | $6,200 |

### Miembros de Ejemplo
- Carlos Mendoza (Admin) - Madrid
- Laura García (VIP) - Barcelona
- Javier López (Verificado) - Valencia
- Patricia Ruiz (Top Contributor) - Sevilla
- Y 4 miembros más...

### Servicios
- Mantenimiento: Cambio de aceite, inspección, ajustes
- Reparación: Motor, frenos, diagnóstico
- Estética: Pintura, restauración, cromado
- Accesorios: GPS, alarmas, LED

---

## 💻 Cómo Usar

### Instalación
```bash
cd c:\xampp\htdocs\02-Laravel-Plantillas\02-Laravel-Plantillas
composer install
npm install
```

### Desarrollo
```bash
npm run dev      # Inicia Vite
php artisan serve # Inicia servidor Laravel
```

### Acceso
- http://localhost:8000/              (Inicio)
- http://localhost:8000/catalogo      (Catálogo)
- http://localhost:8000/moto/1        (Detalles)
- http://localhost:8000/servicios     (Servicios)
- http://localhost:8000/comunidad     (Comunidad)
- http://localhost:8000/contacto      (Contacto)

---

## 🎨 Estructura CSS Personalizada

```css
body {
  background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
}

.moto-gradient {
  background: linear-gradient(135deg, #ff6b00 0%, #ff8c00 100%);
}

.moto-dark {
  background: linear-gradient(135deg, #0f0f0f 0%, #1a1a1a 100%);
}

.card-hover {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card-hover:hover {
  transform: translateY(-8px);
  box-shadow: 0 20px 40px rgba(255, 107, 0, 0.3);
}
```

---

## 🚀 Próximas Mejoras Sugeridas

1. **Backend dinámico** - Conectar base de datos con motos, servicios y usuarios
2. **Autenticación** - Sistema de login/registro para usuarios
3. **Carrito de compras** - Para adquirir motos o servicios
4. **API REST** - Para aplicaciones móviles
5. **Sistema de búsqueda** - Filtrado avanzado con AJAX
6. **Galeía dinámicas** - Lightbox para imágenes
7. **Blog** - Artículos sobre motos y mantenimiento
8. **Reservas** - Sistema de reserva de servicios

---

## 📱 Compatibilidad

- ✅ Desktop (1920px+)
- ✅ Tablet (768px - 1024px)
- ✅ Mobile (375px - 767px)
- ✅ Navegadores modernos (Chrome, Firefox, Safari, Edge)

---

## 📄 Licencia

MIT License - Libre para uso educativo y comercial.

---

**Creado:** 22 de Noviembre de 2025
**Versión:** 1.0
**Autor:** MotoHub Development Team

🏍️ **¡Bienvenido a MotoHub!** 🏍️
