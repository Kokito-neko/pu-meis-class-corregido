# 🧪 Docker Testing Lab  
### Unidad IV – Calidad, Validación y Verificación del Software

---

## 📘 Descripción

Este proyecto es un laboratorio práctico donde se integran:

- 🐳 Docker (contenedorización)
- 🧪 Testing automatizado (PHPUnit)
- 🔍 Detección y corrección de errores
- ⚙️ Buenas prácticas de desarrollo

El objetivo es que los estudiantes aprendan a validar software en un entorno real similar al de la industria.

---

## 🎯 Objetivos

- Ejecutar aplicaciones dentro de contenedores Docker  
- Aplicar pruebas unitarias automatizadas  
- Identificar errores en el código  
- Corregir fallos y validar resultados  

---

## 📦 Tecnologías utilizadas

- PHP 8.1  
- Apache  
- MySQL 5.7  
- Docker & Docker Compose  
- PHPUnit  

---

## ⚙️ Requisitos

Antes de ejecutar el proyecto debes tener instalado:

- Docker
- Docker Compose
- Git

Verificar:

```bash
docker --version
docker-compose --version
git --version

🚀 Instalación y ejecución
1️⃣ Clonar el repositorio
git clone https://github.com/TU-USUARIO/docker-testing-lab.git
cd docker-testing-lab

2️⃣ Levantar el entorno
docker-compose up -d --build

3️⃣ Acceder al contenedor
docker exec -it app_web bash

4️⃣ Instalar dependencias
composer install

5️⃣ Ejecutar pruebas
./vendor/bin/phpunit tests/



