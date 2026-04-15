<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Sistema de Gestión de Competencias (SGC) - ICESI

Este proyecto es una aplicación web desarrollada en **Laravel 11** para la gestión de matrices de aprendizaje, competencias y objetivos académicos.

## 🛠️ Requisitos Previos

Antes de comenzar, asegúrate de tener instalado en tu equipo:
* **Laragon** (Recomendado: incluye PHP 8.2+, Composer y MySQL).
* **Node.js & NPM** (Para la gestión de activos y compilación de Tailwind CSS).

---

## 🚀 Instalación y Configuración Local

Sigue estos pasos para levantar el proyecto en tu entorno de desarrollo:

### 1. Preparación del Proyecto
Clona el repositorio o descarga el código en tu carpeta de servidor local (ej. `C:\laragon\www\sgc-icesi`) y ejecuta los siguientes comandos en la terminal para instalar las dependencias:

bash
composer install
npm install

### 2. Consgtrucción del Proyecto

# Ejecuta en consola
npm run build
npm run dev - este comando debe quedar corriendo en PowerShell donde se este ejecuntando el proyecto.


### 3. Consgtrucción del Proyecto

# Ejecuta en consola
php artisan serve - este comando debe quedar corriendo en el IDE donde se este ejecuentando el proyecto, tanto el paso anterior como este deben estra corriendo para que el proyecto funcione.
