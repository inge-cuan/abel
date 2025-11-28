# 🏍️ MotoHub - Plantillas de Ejemplo Minimalistas

## 📝 Descripción

Proyecto Laravel minimalista con Blade templates y Tailwind CSS que muestra 3 plantillas de ejemplo sobre motos.

## 🎨 Características

- **Minimalista:** Diseño limpio y simple
- **Responsive:** Funciona en todos los dispositivos
- **Rápido:** Una única ruta y vista
- **Tema:** Motos y motociclismo
- **Colores:** Blanco, gris y naranja

## 📄 Plantillas Incluidas

La página home muestra 3 tarjetas con información sobre:

### 1. 🏍️ Moto Deportiva
- **Modelo:** Yamaha YZF-R1
- **Potencia:** 200 HP
- **Velocidad:** 299 km/h
- **0-100 km/h:** 2.7 segundos

### 2. 👑 Moto Cruiser
- **Modelo:** Harley-Davidson Road King
- **Potencia:** 117 HP
- **Velocidad:** 180 km/h
- **Cilindrada:** 1746 cc

### 3. 🏔️ Moto Adventure
- **Modelo:** BMW R 1250 GS
- **Potencia:** 136 HP
- **Velocidad:** 220 km/h
- **Cilindrada:** 1254 cc

## 🗂️ Estructura

```
resources/views/
├── layouts/
│   └── app.blade.php       (Layout base minimalista)
└── home.blade.php          (3 plantillas de motos)

routes/
└── web.php                 (1 ruta única)
```

## 🚀 Cómo Ejecutar

### Opción 1: PHP artisan serve
```bash
cd c:\xampp\htdocs\02-Laravel-Plantillas\02-Laravel-Plantillas
php artisan serve
```
Accede a: `http://localhost:8000`

### Opción 2: XAMPP
- Inicia Apache en XAMPP
- Accede a: `http://localhost/02-Laravel-Plantillas/02-Laravel-Plantillas/public`

## 🛠️ Dependencias

- **Laravel:** v12.0
- **Tailwind CSS:** v4.0.0
- **PHP:** ^8.2

## 📱 Responsividad

La página es completamente responsive:
- ✅ Desktop (1920px+)
- ✅ Tablet (768px - 1024px)  
- ✅ Mobile (375px - 767px)

## 🎯 Rutas Disponibles

| Ruta | Descripción |
|------|-------------|
| `/` | Página con 3 plantillas de motos |

## 💡 Customización

Para agregar más plantillas, edita `resources/views/home.blade.php` y replica una de las tarjetas.

---

**Versión:** 1.0  
**Fecha:** 22 de Noviembre de 2025  
**Estado:** ✅ Completado
