# API privada de Prospectos

URL base: `https://a2-prospectos-api-194221244861.us-central1.run.app`

El servicio requiere un token de identidad OIDC de Google en `Authorization: Bearer`, con la URL base como audiencia. Las respuestas exitosas de las tres rutas confirmadas son `application/json`. La raíz anuncia la versión `1`.

Este contrato se verificó con respuestas autenticadas del servicio desplegado. Incluye las rutas confirmadas, los 40 campos originales observados en 900 filas de la lista y en la consulta de detalle, y las reglas de negocio confirmadas en el código Python y SQL del servicio. Los cuatro campos de transacciones e ingresos y el componente `points_revenue` se comprobaron en una página de dos registros y en el detalle de `ciencias.unam.mx`. La API devolvió `404` en `/openapi.json`, `/docs` y `/redoc`. La cobertura de rutas y la nulabilidad declarada internamente quedan sujetas a confirmación con el código del servidor o un esquema oficial.

## Endpoints confirmados

| Método y ruta | Respuesta exitosa | Descripción |
| --- | --- | --- |
| `GET /` | `200` | Identidad, estado y versión del servicio. |
| `GET /prospects` | `200` | Página de prospectos con los 45 campos por registro. |
| `GET /prospects/{domain}` | `200` | Registro del prospecto correspondiente al dominio. Ejemplo: `/prospects/eeeisa.com.mx`. |

### `GET /`

Respuesta observada:

```json
{
  "service": "a2-prospectos-api",
  "status": "ok",
  "version": 1
}
```

| Campo | Tipo JSON | Significado |
| --- | --- | --- |
| `service` | string | Identificador del servicio. |
| `status` | string | Estado que reporta la raíz. En la prueba devolvió `ok`. |
| `version` | entero | Versión que anuncia la API. Es independiente de `research_version`. |

### `GET /prospects`

| Parámetro de consulta | Tipo | Valor por defecto | Valores verificados |
| --- | --- | --- | --- |
| `limit` | entero | `20` | De `1` a `100`, inclusive. |
| `offset` | entero | `0` | Desde `0`. Es la cantidad de registros que se saltan antes de devolver la página. |

La API aplica `ORDER BY score DESC, domain ASC`. A igual puntuación, ordena los prospectos por dominio ascendente.

`GET /prospects?limit=2&offset=0` devolvió dos registros. En ambos se verificaron `total_transactions`, `total_revenue_usd`, `pending_revenue_transactions` y los cinco campos de cada objeto en `purchases_by_product`. Para continuar, se usa `next_offset` como `offset` y se conserva el `limit` elegido.

| Campo | Tipo JSON | Significado |
| --- | --- | --- |
| `data` | array de objetos | Prospectos de la página. Cada objeto sigue la estructura de [Registro de prospecto](#registro-de-prospecto). Puede ser `[]`. |
| `has_more` | boolean | Indica si quedan registros después de la página. |
| `limit` | entero | Límite aplicado a la consulta. |
| `next_offset` | entero o `null` | Desplazamiento para continuar. Es `null` cuando `has_more` es `false`. |
| `offset` | entero | Desplazamiento aplicado a la consulta. |

Una consulta con `limit=1&offset=999999` devolvió `200` y este cuerpo:

```json
{
  "data": [],
  "has_more": false,
  "limit": 1,
  "next_offset": null,
  "offset": 999999
}
```

### `GET /prospects/{domain}`

`domain` es un argumento obligatorio de la ruta. Se envía el nombre de dominio, por ejemplo `eeeisa.com.mx`. En las pruebas, el servicio resolvió también `EEEISA.COM.MX` y `%20eeeisa.com.mx%20`, y devolvió `data.domain` como `eeeisa.com.mx`.

El cuerpo contiene un único campo `data`, de tipo objeto, con el [registro de prospecto](#registro-de-prospecto) completo. Un dominio ausente en los datos devuelve `404`.

### Errores JSON observados

| HTTP | Caso verificado | Cuerpo |
| --- | --- | --- |
| `400` | Paginación inválida. Se comprobó con `limit` igual a `0`, negativo, superior a `100` o no numérico, y con un `offset` negativo o no numérico. | `{"error":"Invalid pagination"}` |
| `404` | El dominio consultado no existe en los datos. | `{"error":"Company not found"}` |

## Registro de prospecto

La lista y el detalle comparten la estructura del registro. Las tablas indican qué campos admiten el valor JSON `null`. Un entero es un número JSON sin parte decimal en las respuestas verificadas.

### Identidad e investigación empresarial por IA

`company_summary` incorpora los perfiles investigados con `research_version` igual a `2`.

| Campo | Tipo JSON observado | Significado |
| --- | --- | --- |
| `domain` | string | Dominio con el que se identifica y consulta el prospecto. |
| `company_name` | string | Nombre mostrado de la organización. En registros sin investigación realizada también se observó el propio dominio como nombre. |
| `description` | string o `null` | Descripción empresarial generada exclusivamente a partir de la investigación en fuentes públicas. |
| `industry` | string o `null` | Industria o actividad económica identificada. |
| `website` | string o `null` | URL del sitio web identificado para la empresa. |
| `contact_name` | string o `null` | Nombre del contacto identificado en la investigación. |
| `contact_role` | string o `null` | Cargo o función del contacto identificado. |
| `email` | string o `null` | Dirección de contacto encontrada en la investigación. |
| `phone` | string o `null` | Teléfono de contacto encontrado, conservado como texto. |
| `investigated` | boolean | Indica si el registro tiene una investigación marcada como realizada. Los campos individuales de investigación pueden ser `null` aunque `investigated` sea `true`. |
| `investigated_at` | string de fecha y hora, o `null` | Momento registrado de la investigación. |
| `research_version` | entero o `null` | Versión de investigación asociada al registro. Se observó `2` en registros investigados. |

### URLs de las fuentes de investigación

Cada URL apunta a la fuente asociada al campo indicado. Se observaron URLs HTTPS y valores `null`. Por ejemplo, el detalle real de `eeeisa.com.mx` devolvió las siguientes fuentes.

| Campo | Tipo JSON observado | Dato respaldado | Valor devuelto para `eeeisa.com.mx` |
| --- | --- | --- | --- |
| `name_url` | string o `null` | `company_name` | `https://empleos.eeeisa.com/content/Aviso-de-Privacidad?locale=es_MX` |
| `description_url` | string o `null` | `description` | `https://www.eeeisa.com/` |
| `industry_url` | string o `null` | `industry` | `https://www.eeeisa.com/` |
| `website_url` | string o `null` | `website` | `https://www.eeeisa.com/` |
| `contact_name_url` | string o `null` | `contact_name` | `null` |
| `contact_role_url` | string o `null` | `contact_role` | `null` |
| `email_url` | string o `null` | `email` | `https://eeeisa.com/contacto` |
| `phone_url` | string o `null` | `phone` | `https://empleos.eeeisa.com/content/Contactanos?locale=es_MX` |

### Estudiantes, actividad y compras

| Campo | Tipo JSON observado | Significado |
| --- | --- | --- |
| `total_students` | entero o `null` | Total de estudiantes asociados al prospecto. |
| `active_students` | entero o `null` | Estudiantes con progreso real registrado en los últimos 30 días. |
| `last_enrollment_at` | string de fecha y hora, o `null` | Fecha y hora de la última inscripción registrada. |
| `last_progress_at` | string de fecha y hora, o `null` | Fecha y hora del último evento de progreso incorporado. Un `null` indica que la respuesta carece de una fecha disponible para este indicador, incluso si hay estudiantes o inscripciones. |
| `total_purchases` | entero o `null` | Cantidad de compras válidas, contadas por `sale_id` distinto. |
| `last_purchase_at` | string de fecha y hora, o `null` | Fecha y hora de la última compra registrada. Se observó `null` junto con `total_purchases: 0`. |
| `total_transactions` | entero | Total de transacciones del prospecto. |
| `total_revenue_usd` | string decimal o `null` | Ingresos netos del prospecto en USD. |
| `pending_revenue_transactions` | entero | Número de transacciones con ingresos pendientes. |
| `purchases_by_product` | array de objetos | Desglose de compras, transacciones e ingresos por producto. |

**El historial de progreso anterior a la activación de los webhooks es incompleto.** Los conteos distinguen `0`, un valor numérico registrado, de `null`, un dato no disponible en la respuesta.

Una compra válida corresponde a una venta pagada con importe positivo y al menos una transacción válida sin devolución ni contracargo. Las mensualidades de una misma venta cuentan juntas como una sola compra.

#### Campos de `purchases_by_product`

| Campo | Tipo JSON | Significado |
| --- | --- | --- |
| `product_name` | string | Nombre del producto. |
| `total_purchases` | entero | Total de compras del producto. |
| `total_transactions` | entero | Total de transacciones del producto. |
| `revenue_usd` | string decimal o `null` | Ingresos del producto en USD. |
| `pending_revenue_transactions` | entero | Número de transacciones del producto con ingresos pendientes. |

Los importes se conservan como cadenas decimales para mantener su precisión. `null` representa un importe sin valor disponible y `"0.00"` representa un importe de cero.

### Gmail

**La integración definitiva de las cuentas comerciales de Gmail está pendiente.** Los cinco campos de este grupo pueden ser `null`, incluso en empresas investigadas. En las respuestas verificadas, `eeeisa.com.mx` tenía los cinco en `null`. Un `null` indica que la API aún carece de un valor disponible para ese indicador. `email` y `email_url` pertenecen a la investigación empresarial y pueden estar poblados en ese mismo registro.

| Campo | Tipo JSON observado | Significado |
| --- | --- | --- |
| `connected_accounts` | entero o `null` | Número de cuentas conectadas que la integración reporta para el prospecto. |
| `total_messages` | entero o `null` | Total de mensajes de Gmail registrados para el prospecto. |
| `total_threads` | entero o `null` | Total de hilos de Gmail registrados para el prospecto. |
| `first_email_at` | string de fecha y hora, o `null` | Fecha y hora del primer correo registrado. |
| `last_email_at` | string de fecha y hora, o `null` | Fecha y hora del último correo registrado. |

Los mensajes entrantes se asocian al dominio del remitente. Los salientes se asocian a los dominios de los destinatarios y de las direcciones en CC. Cada hilo se identifica por la combinación de cuenta de Gmail y `thread_id`. El período de sincronización queda por confirmar.

### Puntuación

| Campo | Tipo JSON observado | Significado |
| --- | --- | --- |
| `score` | entero | Suma de los ocho componentes de puntuación, incluido `points_revenue`. |
| `points_students` | entero | 1 punto por estudiante. |
| `points_active_students` | entero | 2 puntos por estudiante activo. |
| `points_purchases` | entero | 3 puntos por compra válida. |
| `points_last_enrollment` | entero | Máximo de 20 puntos por la última inscripción. Pierde 1 punto por día de antigüedad. |
| `points_last_purchase` | entero | Máximo de 30 puntos por la última compra. Pierde 1 punto por día de antigüedad. |
| `points_last_email` | entero | Máximo de 30 puntos por el último correo registrado. Pierde 2 puntos por día de antigüedad. |
| `points_last_progress` | entero | Máximo de 20 puntos por el último evento de progreso. Pierde 1 punto por día de antigüedad. |
| `points_revenue` | entero | Puntos por ingresos que calcula el servicio. La fórmula de este componente está pendiente de confirmar. |
| `calculated_at` | string de fecha y hora | Momento del cálculo que acompaña las estadísticas y la puntuación del registro. |

Cada puntuación tiene un mínimo de `0`. Una fecha `null` aporta `0` puntos al componente correspondiente. Una fecha futura se trata como una antigüedad de `0` días.

Laravel y Vue deben usar directamente `score` y los ocho componentes `points_*` devueltos por la API como valores definitivos.

### Fechas y zona horaria

La API devuelve las fechas en UTC como strings ISO 8601 con desplazamiento `+00:00`. Algunas incluyen seis dígitos de fracción de segundo. Las fechas ausentes de los campos que lo admiten se representan con el literal JSON `null`. El servicio determina la antigüedad en días para la puntuación en la zona horaria `America/Cancun`.

| Campos | Formato observado | Ejemplo real |
| --- | --- | --- |
| `calculated_at`, `investigated_at` | `AAAA-MM-DDTHH:mm:ss.ffffff+00:00` | `2027-01-01T05:36:12.534475+00:00` |
| `last_enrollment_at`, `last_progress_at`, `last_purchase_at`, `first_email_at`, `last_email_at` | `AAAA-MM-DDTHH:mm:ss+00:00` | `2026-12-31T05:28:56+00:00` |

### Actualización

`company_summary` se reconstruye automáticamente cada 3 horas. `calculated_at` indica cuándo se realizó el cálculo de ese registro.

### Ejemplo completo de un registro

Este ejemplo parte de un registro observado en `data[]` de la lista y usa valores ilustrativos para los campos de transacciones, ingresos y puntos por ingresos. El `score` del ejemplo incluye esos puntos. En el endpoint de detalle, el objeto se coloca directamente en `data`.

```json
{
  "active_students": 0,
  "calculated_at": "2027-01-01T05:36:12.534475+00:00",
  "company_name": "fsimilares.com",
  "connected_accounts": null,
  "contact_name": null,
  "contact_name_url": null,
  "contact_role": null,
  "contact_role_url": null,
  "description": null,
  "description_url": null,
  "domain": "fsimilares.com",
  "email": null,
  "email_url": null,
  "first_email_at": null,
  "industry": null,
  "industry_url": null,
  "investigated": false,
  "investigated_at": null,
  "last_email_at": null,
  "last_enrollment_at": "2026-12-25T14:19:45+00:00",
  "last_progress_at": null,
  "last_purchase_at": "2026-12-25T14:19:44+00:00",
  "name_url": null,
  "phone": null,
  "phone_url": null,
  "pending_revenue_transactions": 0,
  "points_active_students": 0,
  "points_last_email": 0,
  "points_last_enrollment": 13,
  "points_last_progress": 0,
  "points_last_purchase": 23,
  "points_purchases": 3,
  "points_revenue": 5,
  "points_students": 2,
  "purchases_by_product": [
    {
      "product_name": "Curso de ejemplo",
      "total_purchases": 1,
      "total_transactions": 1,
      "revenue_usd": "125.50",
      "pending_revenue_transactions": 0
    }
  ],
  "research_version": null,
  "score": 46,
  "total_messages": null,
  "total_purchases": 1,
  "total_revenue_usd": "125.50",
  "total_students": 2,
  "total_threads": null,
  "total_transactions": 1,
  "website": null,
  "website_url": null
}
```
