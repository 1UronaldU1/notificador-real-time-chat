# Módulo PHP - Envío de Eventos al Chat en Tiempo Real

## Descripción

Este módulo simula un backend desarrollado en PHP capaz de enviar eventos y notificaciones a un servidor Node.js mediante peticiones HTTP POST.

El objetivo es demostrar la integración entre un ecosistema PHP tradicional y un servicio de tiempo real implementado con Socket.IO.

---

## Requisitos

Antes de ejecutar este módulo debe tener:

* PHP 8 o superior.
* Laragon, XAMPP o cualquier servidor local con soporte PHP.
* El servidor Node.js ejecutándose en:

```text
http://localhost:3000
```

---

## Instalación

### 1. Copiar el archivo

Ubique el archivo:

```text
notificador.php
```

dentro de una carpeta accesible por su servidor PHP.

Ejemplo con Laragon:

```text
C:\laragon\www\notificador\
```

---

### 2. Verificar que Node.js esté ejecutándose

Desde el proyecto principal ejecute:

```bash
docker compose up --build
```

o, alternativamente:

```bash
npm install
npm start
```

Verifique que el chat esté disponible en:

```text
http://localhost:3000
```

---

### 3. Ejecutar el notificador

Abra en el navegador:

```text
http://localhost/notificador/notificador.php
```

---

## Funcionamiento

El archivo PHP genera una petición HTTP POST hacia el endpoint:

```text
POST http://localhost:3000/notify
```

enviando un payload JSON similar al siguiente:

```json
{
    "titulo": "Conexion servidor",
    "mensaje": "Server Status: ok - 14:30"
}
```

El servidor Node.js recibe el evento y lo retransmite inmediatamente a todos los clientes conectados mediante Socket.IO.

---

## Flujo de comunicación

```text
PHP (notificador.php)
            │
            │ HTTP POST
            ▼
Node.js (/notify)
            │
            │ Socket.IO
            ▼
Clientes conectados
```

---

## Resultado esperado

Al ejecutar `notificador.php`, todos los clientes conectados al chat visualizarán una nueva notificación en tiempo real sin necesidad de recargar la página.
