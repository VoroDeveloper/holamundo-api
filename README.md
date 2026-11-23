# Hola Mundo API

API REST ligera desarrollada en **PHP 8.1+ puro** (sin frameworks) que devuelve el saludo **`Hola mundo`** en múltiples idiomas y formatos tipográficos en formato JSON.

Para cada idioma, devuelve el saludo en los siguientes formatos:

| Formato | Resultado |
| :--- | :--- |
| Original | `Hola mundo` |
| minúsculas | `hola mundo` |
| Tipo Título | `Hola Mundo` |
| MAYÚSCULAS | `HOLA MUNDO` |

#### Idiomas soportados

| Código | Idioma | Saludo base |
| :--- | :--- | :--- |
| `es` | Español | Hola mundo |
| `ca` | Català | Hola món |
| `eu` | Euskara | Kaixo mundua |
| `gl` | Galego | Ola mundo |
| `va` | Valencià | Hola món |
| `de` | Deutsch | Hallo Welt |
| `en` | English | Hello world |
| `fr` | Français | Bonjour le monde |
| `it` | Italiano | Ciao mondo |
| `pt` | Português | Olá mundo |

Diseñada siguiendo estándares HTTP modernos: arquitectura Front Controller, autoloading PSR-4, cabeceras CORS, gestión semántica de códigos de estado (`200`, `204`, `404`, `405` con cabecera `Allow`) y respuestas de error estructuradas.

[![Run in Postman](https://img.shields.io/badge/Run_in_Postman-VoroDeveloper_APIs-FF6C37?logo=postman)](https://www.postman.com/vorodev/vorodeveloper-apis)

---

🌐 **Demo en producción:**

- [https://vorodev.com/api/holamundo](https://vorodev.com/api/holamundo)
- [https://vorodev.com/api/holamundo/idiomas](https://vorodev.com/api/holamundo/idiomas)
- [https://vorodev.com/api/holamundo/es](https://vorodev.com/api/holamundo/es)

---

## Requisitos

- **PHP** 8.1 o superior
- **Extensión PHP** `mbstring` (necesaria para transformaciones UTF-8 con tildes)
- **Composer 2** (para generar el autoload PSR-4; la API no requiere dependencias de terceros en producción)
- **PHPUnit 10.5** (dependencia de desarrollo, se instala con Composer para ejecutar las pruebas)
- **Apache** con `mod_rewrite` activado (para despliegue en producción)

---

## Instalación y ejecución local

1. Clona el repositorio y genera el autoloader desde la raíz del proyecto:

```bash
cd holamundo-api
composer install
```

2. Inicia el servidor integrado de PHP apuntando a `public/`:

```bash
php -S 127.0.0.1:8000 -t public public/index.php
```

> **Nota:** Pasar `public/index.php` como router permite que el servidor embebido redirija al Front Controller todas las rutas que no correspondan a archivos estáticos existentes.

3. Prueba la API desde otra terminal:

```bash
curl -i http://127.0.0.1:8000/es
```

---

## Pruebas

Las pruebas unitarias verifican el servicio de saludos: idiomas admitidos y no admitidos, normalización de códigos, lista de idiomas y transformaciones de texto con caracteres acentuados.

Instala las dependencias de desarrollo desde la raíz del proyecto y ejecuta PHPUnit:

```bash
composer install
./vendor/bin/phpunit --configuration phpunit.xml
```

La suite se ejecuta manualmente y no requiere iniciar el servidor HTTP. PHPUnit es una dependencia de desarrollo; no es necesaria para ejecutar la API en producción.

---

## Despliegue en producción

Desde la raíz del proyecto, ejecuta el script para preparar una copia de producción en la carpeta hermana `holamundo-api-prod`:

```bash
./build-production.sh
```

El script requiere Composer y PHPUnit instalado en el proyecto. Primero ejecuta la suite de pruebas y, si alguna falla, se detiene sin crear la copia de producción. Si todas pasan, prepara los elementos de ejecución: `public/` (API y documentación pública), `src/`, `stats.php`, `vendor/` generado con dependencias de producción, `composer.json` y `composer.lock`. No se copian README, pruebas, cachés, logs locales, configuración IDE, archivos `.env`, `LICENSE` ni `NOTICE`. Si la carpeta de destino ya existe, el script se detiene sin sobrescribirla.

Al desplegar, puedes elegir entre dos opciones:

1. **Subir también `vendor/`:** copia el paquete generado al servidor. En ese caso Composer no necesita estar instalado allí.

2. **Generar `vendor/` en el servidor:** no subas la carpeta `vendor/`, pero sube `composer.json` y `composer.lock`. Desde el directorio del proyecto en el servidor, ejecuta `composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist`.

En ambos casos, conserva la estructura de directorios que espera el despliegue. El servidor debe poder crear el directorio `logs/` y escribir en él para registrar peticiones; los logs existentes no se copian ni se eliminan del servidor.

---

## Endpoints

**URL Base:**

- **Local:** `http://127.0.0.1:8000`

- **Producción:** [https://vorodev.com/api/holamundo](https://vorodev.com/api/holamundo)


### 1. Información general de la API

```http
GET /
```

**Ejemplo**

  - **Local:** `http://127.0.0.1:8000`

  - **Producción:** `GET` [https://vorodev.com/api/holamundo](https://vorodev.com/api/holamundo)

Devuelve información general del servicio, las rutas disponibles y la lista de idiomas y lenguas cooficiales soportados.


#### Ejemplo de petición

```http
GET https://vorodev.com/api/holamundo
```

#### Respuesta `200 OK`

```json
{
  "servicio": "Hola Mundo API",
  "endpoints": {
    "informacionApi": "/",
    "listadoIdiomas": "/idiomas",
    "obtenerSaludo": "/{codigoIdioma}"
  },
  "idiomasDisponibles": [
    { "codigo": "es", "idioma": "Español" },
    { "codigo": "ca", "idioma": "Català" },
    { "codigo": "eu", "idioma": "Euskara" },
    { "codigo": "gl", "idioma": "Galego" },
    { "codigo": "va", "idioma": "Valencià" },
    { "codigo": "de", "idioma": "Deutsch" },
    { "codigo": "en", "idioma": "English" },
    { "codigo": "fr", "idioma": "Français" },
    { "codigo": "it", "idioma": "Italiano" },
    { "codigo": "pt", "idioma": "Português" }
  ]
}
```

---

### 2. Listar idiomas disponibles

```http
GET /idiomas
```

**Ejemplo**

  - **Local:** `GET http://127.0.0.1:8000/idiomas`

  - **Producción:** `GET` [https://vorodev.com/api/holamundo/idiomas](https://vorodev.com/api/holamundo/idiomas)

Devuelve el total y el catálogo completo de códigos e idiomas soportados por la API.


#### Ejemplo de petición

```http
GET https://vorodev.com/api/holamundo/idiomas
```

#### Respuesta `200 OK`

```json
{
  "total": 10,
  "idiomas": [
    { "codigo": "es", "idioma": "Español" },
    { "codigo": "ca", "idioma": "Català" },
    { "codigo": "eu", "idioma": "Euskara" },
    { "codigo": "gl", "idioma": "Galego" },
    { "codigo": "va", "idioma": "Valencià" },
    { "codigo": "de", "idioma": "Deutsch" },
    { "codigo": "en", "idioma": "English" },
    { "codigo": "fr", "idioma": "Français" },
    { "codigo": "it", "idioma": "Italiano" },
    { "codigo": "pt", "idioma": "Português" }
  ]
}
```

---

### 3. Obtener saludo por idioma

```http
GET /{codigoIdioma}
```

**Ejemplo**

  - **Local:** `GET http://127.0.0.1:8000/es`

  - **Producción:** `GET` [https://vorodev.com/api/holamundo/es](https://vorodev.com/api/holamundo/es)

Devuelve el saludo en distintos formatos en el idioma indicado.

`{codigoIdioma}` es **insensibles a mayúsculas/minúsculas** (*case-insensitive*).


#### Ejemplo de petición

```http
GET https://vorodev.com/api/holamundo/es
```

#### Respuesta `200 OK`

```json
{
  "codigo": "es",
  "idioma": "Español",
  "saludo": {
    "original": "Hola mundo",
    "minusculas": "hola mundo",
    "titulo": "Hola Mundo",
    "mayusculas": "HOLA MUNDO"
  }
}
```

---

## Documentación interactiva (Scalar / OpenAPI)

La API cuenta con una especificación **OpenAPI 3.1** y una interfaz visual interactiva impulsada por **Scalar** (con selector de temas y modo claro/oscuro) para explorar los endpoints y ejecutar pruebas en directo desde el navegador:

- **Local**

  - **Interfaz interactiva:** `http://127.0.0.1:8000/docs/index.html`

  - **Contrato OpenAPI:** `http://127.0.0.1:8000/docs/openapi.yaml`


- **Produccion**

  - **Interfaz interactiva:** [https://vorodev.com/api/holamundo/docs](https://vorodev.com/api/holamundo/docs)

  - **Contrato OpenAPI:** [https://vorodev.com/api/holamundo/docs/openapi.yaml](https://vorodev.com/api/holamundo/docs/openapi.yaml)


En producción, publica `public/docs/index.html`, `public/docs/styles.css` y `public/docs/openapi.yaml` en el mismo directorio público que sirve la API bajo `/api/holamundo`. La interfaz Scalar carga el contrato mediante la ruta relativa `./openapi.yaml`, por lo que estos archivos deben permanecer juntos.

---

## Manejo de errores

Todas las respuestas de error devuelven `Content-Type: application/json; charset=utf-8` con una estructura uniforme:

| Código HTTP | Tipo de error | Descripción |
| :--- | :--- | :--- |
| `404 Not Found` | `IDIOMA_NO_SOPORTADO` | El código solicitado no existe. Incluye `idiomasDisponibles` en `detalles` |
| `404 Not Found` | `ENDPOINT_NO_ENCONTRADO` | La ruta solicitada no está definida en el router |
| `405 Method Not Allowed` | `METODO_NO_PERMITIDO` | Se utilizó un método distinto de `GET`. Incluye la cabecera `Allow: GET` |
| `500 Internal Server Error` | `ERROR_INTERNO_DEL_SERVIDOR` | Error inesperado controlado por el manejador global de excepciones |


#### Ejemplo de respuesta `404 Not Found` (`IDIOMA_NO_SOPORTADO`)

```json
{
  "error": {
    "tipo": "IDIOMA_NO_SOPORTADO",
    "mensaje": "Código de idioma 'xx' no soportado.",
    "detalles": {
      "idiomasDisponibles": [
        { "codigo": "es", "idioma": "Español" },
        { "codigo": "ca", "idioma": "Català" },
        { "codigo": "eu", "idioma": "Euskara" },
        { "codigo": "gl", "idioma": "Galego" },
        { "codigo": "va", "idioma": "Valencià" },
        { "codigo": "de", "idioma": "Deutsch" },
        { "codigo": "en", "idioma": "English" },
        { "codigo": "fr", "idioma": "Français" },
        { "codigo": "it", "idioma": "Italiano" },
        { "codigo": "pt", "idioma": "Português" }
      ]
    }
  }
}
```

---

## CORS

La API admite peticiones desde cualquier origen (`Access-Control-Allow-Origin: *`) para los métodos `GET` y `OPTIONS`, permitiendo la cabecera `Content-Type`. Las peticiones *preflight* `OPTIONS` responden con `204 No Content`.

---

## Estructura del proyecto

```text
holamundo-api/
├── public/                # Único directorio expuesto públicamente en la web
│   ├── docs/
│   │   ├── index.html     # Interfaz visual interactiva (Scalar API Reference)
│   │   ├── styles.css     # Estilos del selector de temas de la documentación
│   │   └── openapi.yaml   # Especificación OpenAPI 3.1
│   ├── .htaccess          # Reglas de reescritura y codificación UTF-8 para Apache
│   ├── index.php          # Front controller y registro de rutas
│   └── favicon.ico
├── src/
│   ├── Config/
│   │   └── languages.php  # Diccionario de códigos de idioma, nombres y saludos base
│   ├── Controllers/
│   │   └── HelloWorldController.php
│   ├── Http/
│   │   ├── JsonResponse.php
│   │   └── Router.php
│   └── Services/
│       ├── GreetingService.php
│       └── RequestLoggerService.php
├── vendor/                # Autoloader generado por Composer (ignorado en Git)
├── logs/                  # Logs Mensuales anonimizados de las peticiones. Ficheros YYYYMM.jsonl (ignorado in Git)
├── .gitignore
├── composer.json
├── composer.lock
├── LICENSE                # Apache 2.0 License
├── NOTICE                 # Attribution notice file
├── README.md
├── stats.php              # CLI script para ver las estadíticas de uso mensuales
└── build-production.sh    # Script para preparar una copia para produccion
```

---

## Registro de Peticiones y Estadísticas de Uso

Las respuestas de la API se registran automáticamente a través de `RequestLoggerService` en archivos mensuales en formato JSON Lines (`logs/YYYYMM.jsonl`) dentro del directorio raíz privado (fuera de `public/`).

- **Privacidad ante todo (Cumplimiento RGPD):** Las direcciones IP de los clientes se anonimizan de forma irreversible antes de guardarse en disco (enmascarando el último byte en IPv4 y los últimos 10 bytes en IPv6).

- **Sin bloqueo:** Cualquier error de escritura en disco se captura de forma silenciosa para no interrumpir nunca las respuestas de la API.


### Consultar Informes de Uso (CLI)

Puedes generar un informe resumen con el total de peticiones, IPs anonimizadas únicas, reparto de códigos HTTP y los endpoints más solicitados ejecutando `stats.php` desde la terminal:

```bash
# Ver informe del mes actual
php stats.php

# Ver informe de un mes concreto (YYYYMM)
php stats.php 202611
```

---

## Links

- **Repositorio:** [https://github.com/vorodeveloper/holamundo-api](https://github.com/vorodeveloper/holamundo-api)

- **API en producción:** [https://vorodev.com/api/holamundo](https://vorodev.com/api/holamundo)

- **Documentación interactiva:** [https://vorodev.com/api/holamundo/docs/](https://vorodev.com/api/holamundo/docs/)

- **Colección en Postman:** [https://www.postman.com/vorodev/vorodeveloper-apis](https://www.postman.com/vorodev/vorodeveloper-apis)

---

## Changelog

Todos los cambios notables de este proyecto se documentan siguiendo el formato [Keep a Changelog](https://keepachangelog.com) y [Semantic Versioning](https://semver.org).

### v1.0.0 - 2026-11-22

#### Añadido
- Lanzamiento inicial de la API REST en PHP 8.1+ puro con autoloading PSR-4
- Endpoint `GET /` con información general del servicio y endpoints disponibles
- Endpoint `GET /idiomas` para consultar el catálogo completo de idiomas soportados
- Endpoint `GET /{codigoIdioma}` con soporte para 10 idiomas (`es`, `ca`, `eu`, `gl`, `va`, `de`, `en`, `fr`, `it`, `pt`) y objeto `saludo` con variantes (`original`, `minusculas`, `titulo`, `mayusculas`)
- Gestión estándar de errores HTTP (`404` y `405` con cabecera `Allow: GET`) y soporte CORS (`OPTIONS`)
- Documentación interactiva OpenAPI 3.1 impulsada por **Scalar** en `/docs/` con selector de temas y modo claro/oscuro
- Suite de pruebas unitarias con PHPUnit 10.5 para `GreetingService`, ejecutable manualmente
- Script `build-production.sh` que ejecuta las pruebas y, si pasan, prepara una copia de producción con dependencias optimizadas y sin archivos de desarrollo


---

## Autor

**VoroDeveloper**
*Full-Stack Developer*

[![GitHub](https://img.shields.io/badge/GitHub-vorodeveloper-373839?style=flat-square&logo=github&logoColor=white)](https://github.com/vorodeveloper)
[![Email](https://img.shields.io/badge/Email-contact@vorodeveloper.com-3A3B3C?style=flat-square&logo=gmail&logoColor=white)](mailto:contact@vorodeveloper.com)
[![Website](https://img.shields.io/badge/Website-vorodeveloper.com-3D3E3F?style=flat-square&logo=google-chrome&logoColor=white)](https://vorodeveloper.com)

---

## Contribuciones

¡Las contribuciones, sugerencias y mejoras son muy bienvenidas!

Si quieres reportar un error, proponer una nueva funcionalidad o ayudar a ampliar `Hola Mundo API` con nuevos idiomas y saludos, puedes participar de varias formas:

- **Proponer un idioma:** Abre un [Issue](https://github.com/vorodeveloper/holamundo-api/issues) indicando el código del idioma, el nombre nativo y el saludo base.

- **Enviar un Pull Request:** Haz un *fork* del repositorio, añade el nuevo código de idioma, su nombre nativo y el saludo base en `src/Config/idiomas.php`, y abre un *Pull Request*.

- **Compartir sugerencias:** Si utilizas esta API en alguno de tus proyectos o tienes ideas para mejorarla, cuéntanoslo a través de los GitHub [Issues](https://github.com/vorodeveloper/holamundo-api/issues) o escribiendo a [apidev@vorodeveloper.com](mailto:apidev@vorodeveloper.com).

---

## Atribución y Términos de Uso

- **Código Fuente:** Licenciado bajo **Apache License 2.0**. Si redistribuyes o modificas este código, debes conservar los avisos originales de `copyright`, `licencia` y el archivo `NOTICE` (`Powered by VoroDeveloper - https://vorodeveloper.com`).

- **API Pública Alojada (`vorodev.com`):** El uso de la API es gratuito para proyectos personales y comerciales. Si integras nuestros endpoints para ser utilizados en una web o aplicación pública, es necesario incluir una atribución visible a [VoroDeveloper](https://vorodeveloper.com) en los créditos, pie de página o sección "Acerca de" de tu aplicación (por ejemplo, *"Powered by VoroDeveloper"*).

- **Privacidad y Registros:** Se registran métricas básicas y anonimizadas de las peticiones (incluyendo direcciones IP enmascaradas, endpoints solicitados y códigos de estado HTTP) únicamente con fines de monitorización del servicio, estadísticas de uso y prevención de abusos.

---

## License

Apache-2.0 © 2026 [VoroDeveloper](https://github.com/VoroDeveloper)

This project is licensed under the **Apache License 2.0**. See the [LICENSE](LICENSE) and [NOTICE](NOTICE) files for details.

---

*Última modificación: Noviembre 2026*
