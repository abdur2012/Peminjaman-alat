# 🎨 CSS Design System Documentation

## Overview
Aplikasi menggunakan custom CSS yang terintegrasi dengan Bootstrap 5.3 untuk menciptakan desain yang modern, konsisten, dan elegant.

---

## 📐 Color System

### Primary Colors
```css
--primary: #3498db;       /* Biru cerah - Main accent */
--secondary: #2c3e50;     /* Abu-abu gelap - Secondary accent */
```

### Status Colors
```css
--success: #27ae60;       /* Hijau - Success, Approved, Completed */
--warning: #f39c12;       /* Oranye - Pending, Caution, In Review */
--danger: #e74c3c;        /* Merah - Error, Danger, Overdue */
--info: #1abc9c;          /* Teal - Information, Active */
```

### Gray Scale
```css
--light: #ecf0f1;         /* Light Gray - Backgrounds */
--dark: #2c3e50;          /* Dark Gray - Text, Borders */
--muted: #7f8c8d;         /* Muted Gray - Secondary text */
```

### Usage
- Use `var(--primary)` untuk primary actions dan highlights
- Use `var(--success)` untuk positive feedback
- Use `var(--danger)` untuk errors dan warnings
- Use `var(--info)` untuk information displays

---

## 🎯 Component Styling

### 1. Stat-Cards
```html
<div class="stat-card">
  <div class="stat-card-icon">
    <i class="fas fa-icon"></i>
  </div>
  <div class="stat-value">123</div>
  <div class="stat-label">Label</div>
</div>
```

**Features:**
- Gradient background
- Icon container dengan rounded background
- Responsive sizing
- Hover effects dengan slight scale

**Variants:**
- `.stat-card` - Default (Primary blue gradient)
- `.stat-card.warning` - Orange gradient
- `.stat-card.danger` - Red gradient
- `.stat-card.success` - Green gradient
- `.stat-card.info` - Teal gradient

---

### 2. Badges
```html
<span class="badge badge-primary">Primary</span>
<span class="badge badge-success">Success</span>
<span class="badge badge-danger">Danger</span>
```

**Styling:**
- Color-coded backgrounds
- Rounded corners (border-radius: 9999px)
- Padding: 6px 12px
- Font size: 0.85rem
- Font weight: 600

---

### 3. Tables
```html
<table class="table table-hover">
  <thead>...</thead>
  <tbody>...</tbody>
</table>
```

**Features:**
- Striped rows (odd rows lighter background)
- Hover effects (light highlight on row hover)
- Border between rows
- Responsive scrolling pada mobile
- Icons support dalam columns

---

### 4. Cards
```html
<div class="card">
  <div class="card-header">Header</div>
  <div class="card-body">Content</div>
  <div class="card-footer">Footer</div>
</div>
```

**Styling:**
- Border: 1px solid light gray
- Border-radius: 8px
- Shadow: subtle drop shadow
- Background: white
- Padding: 20px (body)

---

### 5. Forms
```html
<form>
  <div class="mb-3">
    <label class="form-label">Label</label>
    <input class="form-control" type="text">
  </div>
</form>
```

**Styling:**
- Input focus: blue border + shadow
- Validation: error border + message
- Labels: semibold, margin bottom
- Help text: muted color, small font

---

### 6. Buttons
```html
<button class="btn btn-primary">Primary</button>
<button class="btn btn-secondary">Secondary</button>
<button class="btn btn-outline-primary">Outline</button>
```

**Sizes:**
- `.btn-sm` - Small buttons
- `.btn` - Normal buttons (default)
- `.btn-lg` - Large buttons

**Variants:**
- `.btn-primary` - Primary color background
- `.btn-secondary` - Secondary color background
- `.btn-success` - Success color background
- `.btn-danger` - Danger color background
- `.btn-outline-*` - Outline variants

---

## 🖼️ Layout Components

### Page Header
```html
<div class="page-header">
  <h2>Title</h2>
  <p class="text-muted">Description</p>
  <button class="btn btn-primary">Action</button>
</div>
```

**Styling:**
- Large heading (h2)
- Muted description text
- Spacing between sections

### Navbar
```css
/* Top navigation bar */
.navbar {
  background: linear-gradient(135deg, var(--primary), var(--info));
  border-bottom: 3px solid var(--primary);
  padding: 1rem 2rem;
}
```

### Sidebar
```css
/* Left navigation sidebar */
.sidebar {
  background: var(--dark);
  padding: 2rem 0;
  height: 100vh;
  position: fixed;
}
```

**Features:**
- Dark background untuk contrast
- Profile section dengan avatar
- Grouped navigation items
- Active state indicators
- Icons untuk setiap menu item

---

## 🎬 Animations & Transitions

### Smooth Transitions
```css
transition: all 0.3s ease;
transition: background-color 0.2s ease;
transition: transform 0.3s ease;
```

### Hover Effects
- Buttons: slight color change + scale
- Cards: elevation dengan shadow
- Tables: row background highlight
- Links: color change + underline

### Examples
```css
.btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.card:hover {
  box-shadow: 0 8px 16px rgba(0,0,0,0.1);
}

.table tbody tr:hover {
  background-color: rgba(52, 152, 219, 0.05);
}
```

---

## 📐 Spacing System

### Margins & Padding
```css
.mb-1 { margin-bottom: 0.5rem; }  /* 8px */
.mb-2 { margin-bottom: 1rem; }    /* 16px */
.mb-3 { margin-bottom: 1.5rem; }  /* 24px */
.mb-4 { margin-bottom: 2rem; }    /* 32px */
.mb-5 { margin-bottom: 3rem; }    /* 48px */

.p-1  { padding: 0.5rem; }
.p-2  { padding: 1rem; }
.p-3  { padding: 1.5rem; }
.p-4  { padding: 2rem; }
```

### Usage
- Use margin untuk spacing between blocks
- Use padding untuk spacing inside elements
- Use gap untuk flexbox spacing

---

## 🔤 Typography

### Font Family
```css
font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
```

### Font Sizes
```css
h1 { font-size: 2.5rem; }  /* Page titles */
h2 { font-size: 2rem; }    /* Section titles */
h3 { font-size: 1.5rem; }  /* Subsection titles */
h4 { font-size: 1.25rem; } /* Minor titles */
h5 { font-size: 1.1rem; }  /* Card headers */
h6 { font-size: 1rem; }    /* Small headers */

body { font-size: 1rem; }
small { font-size: 0.875rem; }
```

### Font Weights
```css
font-weight: 400;  /* Regular - Body text */
font-weight: 600;  /* Semibold - Labels, headers */
font-weight: 700;  /* Bold - Emphasis, strong text */
```

---

## 🎨 Gradient Backgrounds

### Primary Gradient
```css
background: linear-gradient(135deg, var(--primary), var(--info));
/* Biru cerah → Teal */
```

### Status Gradients
```css
/* Success */
background: linear-gradient(135deg, var(--success), #1e8449);

/* Warning */
background: linear-gradient(135deg, var(--warning), #d68910);

/* Danger */
background: linear-gradient(135deg, var(--danger), #c0392b);
```

### Usage
- Stat-cards menggunakan color-specific gradients
- Navbar menggunakan primary gradient
- Headers menggunakan subtle gradients

---

## 🔘 Border Radius

### Consistency
```css
/* Small components */
.badge { border-radius: 9999px; }  /* Fully rounded */

/* Regular components */
.card { border-radius: 8px; }
.btn { border-radius: 6px; }
.input { border-radius: 6px; }

/* Large areas */
.stat-card { border-radius: 12px; }
```

---

## 🌓 Dark Mode Ready

Aplikasi siap untuk dark mode dengan CSS variables:
```css
/* Light mode (default) */
--bg-primary: white;
--text-primary: #2c3e50;
--border-color: #ecf0f1;

/* Dark mode (future) */
--bg-primary: #1a1a1a;
--text-primary: #ecf0f1;
--border-color: #333;
```

---

## 📱 Responsive Breakpoints

### Bootstrap Breakpoints
```css
/* Extra small (<576px) - Mobile phones */
@media (max-width: 575.98px) { ... }

/* Small (≥576px) - Landscape phones */
@media (min-width: 576px) { ... }

/* Medium (≥768px) - Tablets */
@media (min-width: 768px) { ... }

/* Large (≥992px) - Desktops */
@media (min-width: 992px) { ... }

/* Extra large (≥1200px) - Large desktops */
@media (min-width: 1200px) { ... }
```

### Mobile-First Approach
- Design untuk mobile first
- Add complexity dengan larger screens
- Use grid classes: `col-sm-6`, `col-md-4`, `col-lg-3`

---

## 🎯 Best Practices

### Do's ✅
- Use CSS variables untuk colors
- Keep consistent spacing
- Use semantic HTML
- Mobile-first responsive design
- Optimize images dan assets
- Use icons from FontAwesome
- Keep loading times fast
- Test on actual devices

### Don'ts ❌
- Don't hardcode colors
- Don't use inconsistent spacing
- Don't ignore mobile devices
- Don't overuse animations
- Don't have poor contrast
- Don't use too many fonts
- Don't forget accessibility
- Don't ignore error states

---

## 🔧 Customization Guide

### Change Primary Color
```css
/* In app.blade.php CSS section */
--primary: #your-color-hex;
```

### Add New Badge Type
```css
.badge-custom {
  background-color: #color;
  color: white;
}
```

### Create Custom Stat-Card
```css
.stat-card.custom {
  background: linear-gradient(135deg, #color1, #color2);
}
```

### Add New Animation
```css
@keyframes slideIn {
  from { transform: translateX(-20px); opacity: 0; }
  to { transform: translateX(0); opacity: 1; }
}

.element { animation: slideIn 0.3s ease; }
```

---

## 📊 Performance Tips

1. **CSS Optimization**
   - Use CSS variables untuk reusability
   - Minimize CSS selectors nesting
   - Combine related styles

2. **Asset Loading**
   - Load CSS before HTML content
   - Load JavaScript asynchronously
   - Optimize images (use modern formats)

3. **Rendering Performance**
   - Use transform untuk animations (GPU accelerated)
   - Avoid forcing synchronous layouts
   - Use CSS containment untuk large lists

---

## 🎓 Learning Resources

- Bootstrap Documentation: https://getbootstrap.com
- FontAwesome Icons: https://fontawesome.com
- Google Fonts: https://fonts.google.com
- CSS Tricks: https://css-tricks.com

---

**Version:** 1.0
**Last Updated:** January 2026
**Status:** ✅ Complete & Documented
