# Diccionario de datos de ORCODOM

Este diccionario documenta el **esquema físico `public` de PostgreSQL 17**, verificado por consulta de solo lectura al catálogo de la instancia local el 1 de diciembre de 2026, con las migraciones aplicadas hasta `2026_12_02_000001_create_membership_departures`. Los nombres y tipos corresponden a la base implementada y no al modelo conceptual. No se incluyen registros, credenciales ni datos de socios.

**Convenciones.** `varchar(n)` equivale a `character varying(n)` y `timestamp(0)` significa *sin zona horaria* y sin fracciones de segundo. `Secuencia` representa `nextval()` de la secuencia de esa columna. En **Nulo**, «Sí» indica que PostgreSQL admite `NULL`; no implica que la aplicación acepte omitir el campo. «—» significa que no hay un valor predeterminado declarado. **PK**: clave primaria; **FK**: clave foránea; **UQ**: unicidad. Las FK referencian `id` salvo indicación distinta. Para borrados, **CASCADE** elimina registros dependientes y **SET NULL** conserva el registro y anula la FK; sin sufijo se aplica `NO ACTION`. Los índices de PK y UQ son implícitos; se enumeran aparte los índices no únicos.

**En este capítulo:** [Identidad, acceso y membresía](#identidad-acceso-y-membresía) · [Ahorros](#ahorros) · [Crédito y cobros](#crédito-y-cobros) · [Score, documentos y auditoría](#score-financiero-documentos-y-auditoría) · [Tablas técnicas](#tablas-técnicas-de-laravel) · [Cómo interpretar las reglas](#cómo-interpretar-las-reglas).

## Identidad, acceso y membresía

### `cooperatives` — cooperativas

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `bigint` | No | Secuencia | PK | Identificador de la cooperativa. |
| `name` | `varchar(255)` | No | — | — | Nombre visible. |
| `slug` | `varchar(255)` | No | — | UQ | Identificador textual único. |
| `registration_number` | `varchar(255)` | Sí | — | — | Número de registro, si se informa. |
| `status` | `varchar(255)` | No | `'active'` | — | Estado de la organización. |
| `settings` | `json` | Sí | — | — | Configuración adicional. |
| `created_at` | `timestamp(0)` | Sí | — | — | Fecha y hora de creación. |
| `updated_at` | `timestamp(0)` | Sí | — | — | Fecha y hora de última actualización. |

### `people` — identidad compartida

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `bigint` | No | Secuencia | PK | Identificador de la persona en la plataforma. |
| `document_type` | `varchar(255)` | No | `'cedula'` | — | Tipo de documento de identidad. |
| `document_number` | `varchar(255)` | No | — | UQ | Número de documento único en la plataforma. |
| `first_name` | `varchar(255)` | No | — | — | Nombres. |
| `last_name` | `varchar(255)` | No | — | — | Apellidos. |
| `email` | `varchar(255)` | Sí | — | — | Correo de contacto, independiente del acceso. |
| `phone` | `varchar(255)` | Sí | — | — | Teléfono de contacto. |
| `birth_date` | `date` | Sí | — | — | Fecha de nacimiento. |
| `address` | `varchar(255)` | Sí | — | — | Dirección. |
| `monthly_income` | `numeric(14,2)` | No | `0` | — | Ingreso mensual declarado. |
| `created_at` | `timestamp(0)` | Sí | — | — | Creación de la ficha. |
| `updated_at` | `timestamp(0)` | Sí | — | — | Última edición de la ficha. |
| `score_sharing_authorized_at` | `timestamp(0)` | Sí | — | — | Inicio del consentimiento para consolidar el score; nulo si no está autorizado. |

### `users` — cuentas de acceso

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `bigint` | No | Secuencia | PK | Identificador de la cuenta. |
| `name` | `varchar(255)` | No | — | — | Nombre visible. |
| `email` | `varchar(255)` | No | — | UQ | Correo de inicio de sesión. |
| `email_verified_at` | `timestamp(0)` | Sí | — | — | Marca de verificación del correo, si está registrada. |
| `password` | `varchar(255)` | No | — | — | Hash de la contraseña. |
| `remember_token` | `varchar(100)` | Sí | — | — | Token del mecanismo «Recordar este dispositivo». |
| `created_at` | `timestamp(0)` | Sí | — | — | Creación de la cuenta. |
| `updated_at` | `timestamp(0)` | Sí | — | — | Última actualización. |
| `cooperative_id` | `bigint` | Sí | — | FK `cooperatives`, SET NULL | Cooperativa de una cuenta local; el administrador de plataforma no requiere una. |
| `role` | `varchar(255)` | No | `'member'` | — | Rol autorizado de la cuenta. |
| `theme` | `varchar(255)` | Sí | — | — | Preferencia visual del usuario. |
| `active` | `boolean` | No | `true` | — | Indica si la cuenta puede autenticarse. |
| `person_id` | `bigint` | Sí | — | FK `people`, SET NULL | Persona vinculada, cuando corresponde. |

### `memberships` — relación persona–cooperativa

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `bigint` | No | Secuencia | PK | Identificador de la membresía. |
| `cooperative_id` | `bigint` | No | — | FK `cooperatives`, CASCADE | Cooperativa a la que pertenece. |
| `person_id` | `bigint` | No | — | FK `people`, CASCADE | Persona afiliada o solicitante. |
| `member_number` | `varchar(255)` | No | — | — | Número de socio dentro de la cooperativa. |
| `status` | `varchar(255)` | No | `'pending'` | — | Estado de afiliación: pendiente, activa, rechazada, suspendida o desvinculada. |
| `joined_at` | `date` | Sí | — | — | Fecha de ingreso por aprobación. |
| `decision_reason` | `text` | Sí | — | — | Motivo de la última decisión de estado registrada. |
| `created_at` | `timestamp(0)` | Sí | — | — | Creación de la membresía. |
| `updated_at` | `timestamp(0)` | Sí | — | — | Última actualización. |

**UQ compuestas:** `(cooperative_id, person_id)` y `(cooperative_id, member_number)`.

### `membership_departures` — solicitudes de desvinculación

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `bigint` | No | Secuencia | PK | Identificador de la solicitud. |
| `cooperative_id` | `bigint` | No | — | FK `cooperatives` | Cooperativa en la que se solicita la baja. |
| `membership_id` | `bigint` | No | — | FK `memberships` | Membresía que se solicita desvincular. |
| `user_id` | `bigint` | No | — | FK `users` | Socio que envió la solicitud. |
| `resolved_by` | `bigint` | Sí | — | FK `users`, SET NULL | Administrador que tomó la decisión. |
| `status` | `varchar(255)` | No | `'pending'` | — | `pending`, `approved` o `rejected` en la aplicación. |
| `reason` | `text` | No | — | — | Motivo presentado por el socio. |
| `resolution` | `text` | Sí | — | — | Motivo de la decisión administrativa. |
| `resolved_at` | `timestamp(0)` | Sí | — | — | Fecha y hora de la decisión. |
| `created_at` | `timestamp(0)` | Sí | — | — | Registro de la solicitud. |
| `updated_at` | `timestamp(0)` | Sí | — | — | Última actualización. |

**Índice:** `(membership_id, status)`. No es único: la aplicación impide dos solicitudes pendientes para una misma membresía al bloquearla en la transacción. También verifica saldos de ahorro, préstamos y solicitudes de crédito antes de autorizar la baja.

### `member_correction_requests` — solicitudes de corrección

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `bigint` | No | Secuencia | PK | Identificador de la solicitud. |
| `cooperative_id` | `bigint` | No | — | FK `cooperatives` | Cooperativa que revisa la solicitud. |
| `membership_id` | `bigint` | No | — | FK `memberships` | Membresía a la que se refiere. |
| `user_id` | `bigint` | No | — | FK `users` | Usuario solicitante. |
| `resolved_by` | `bigint` | Sí | — | FK `users`, SET NULL | Usuario que resolvió el caso. |
| `kind` | `varchar(255)` | No | — | — | `profile` (datos personales) o `score`. |
| `description` | `text` | No | — | — | Datos o resultado que se pide corregir. |
| `status` | `varchar(255)` | No | `'pending'` | — | Estado de revisión. |
| `resolution` | `text` | Sí | — | — | Explicación de la decisión. |
| `resolved_at` | `timestamp(0)` | Sí | — | — | Fecha y hora de resolución. |
| `created_at` | `timestamp(0)` | Sí | — | — | Creación de la solicitud. |
| `updated_at` | `timestamp(0)` | Sí | — | — | Última actualización. |

### `membership_notes` — notas internas de la ficha

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `bigint` | No | Secuencia | PK | Identificador de la nota. |
| `cooperative_id` | `bigint` | No | — | FK `cooperatives`, CASCADE | Cooperativa propietaria de la nota. |
| `membership_id` | `bigint` | No | — | FK `memberships`, CASCADE | Ficha a la que pertenece. |
| `user_id` | `bigint` | Sí | — | FK `users`, SET NULL | Autor de la nota, si se conserva el usuario. |
| `body` | `text` | No | — | — | Contenido interno que no se muestra al socio. |
| `created_at` | `timestamp(0)` | Sí | — | — | Fecha y hora de creación. |
| `updated_at` | `timestamp(0)` | Sí | — | — | Última actualización. |

**Índice:** `(membership_id, id)`.

## Ahorros

### `savings_accounts` — cuentas de ahorro

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `bigint` | No | Secuencia | PK | Identificador de la cuenta. |
| `cooperative_id` | `bigint` | No | — | FK `cooperatives`, CASCADE | Cooperativa de la cuenta. |
| `membership_id` | `bigint` | No | — | FK `memberships`, CASCADE | Titular local de la cuenta. |
| `account_number` | `varchar(255)` | No | — | — | Número visible de la cuenta. |
| `product_name` | `varchar(255)` | No | `'Ahorro ordinario'` | — | Nombre del producto de ahorro; no es una FK. |
| `currency` | `varchar(3)` | No | `'DOP'` | — | Código de moneda. |
| `balance` | `numeric(14,2)` | No | `0` | — | Saldo actual actualizado por las operaciones. |
| `status` | `varchar(255)` | No | `'active'` | — | Estado de la cuenta; los movimientos ordinarios requieren que esté activa. |
| `created_at` | `timestamp(0)` | Sí | — | — | Fecha y hora de apertura. |
| `updated_at` | `timestamp(0)` | Sí | — | — | Última actualización, incluido el saldo. |

**UQ compuesta:** `(cooperative_id, account_number)`.

### `savings_transactions` — depósitos, retiros y reversos

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `bigint` | No | Secuencia | PK | Identificador del movimiento. |
| `cooperative_id` | `bigint` | No | — | FK `cooperatives`, CASCADE | Cooperativa del movimiento. |
| `savings_account_id` | `bigint` | No | — | FK `savings_accounts`, CASCADE | Cuenta afectada. |
| `user_id` | `bigint` | No | — | FK `users` | Usuario que registró la operación. |
| `reversal_of_id` | `bigint` | Sí | — | FK `savings_transactions`, SET NULL | Movimiento original que se compensa. |
| `reference` | `uuid` | No | — | UQ | Referencia del comprobante. |
| `type` | `varchar(255)` | No | — | — | `deposit`, `withdrawal` o `reversal`. |
| `amount` | `numeric(14,2)` | No | — | — | Importe del movimiento; el tipo determina su efecto. |
| `balance_after` | `numeric(14,2)` | No | — | — | Saldo inmediatamente posterior. |
| `description` | `text` | Sí | — | — | Concepto o motivo, según el tipo. |
| `effective_at` | `timestamp(0)` | No | — | — | Fecha y hora efectiva de la operación. |
| `created_at` | `timestamp(0)` | Sí | — | — | Fecha y hora de registro. |
| `updated_at` | `timestamp(0)` | Sí | — | — | Marca técnica de última actualización. |
| `submission_key` | `uuid` | Sí | — | — | Clave de envío usada para no aplicar dos veces el mismo formulario. |

**UQ compuesta:** `(savings_account_id, submission_key)`. Se permiten claves nulas. La aplicación impide un segundo reverso del mismo movimiento; `reversal_of_id` no tiene UQ.

## Crédito y cobros

### `loan_products` — productos de préstamo

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `bigint` | No | Secuencia | PK | Identificador del producto. |
| `cooperative_id` | `bigint` | No | — | FK `cooperatives`, CASCADE | Cooperativa que administra el producto. |
| `name` | `varchar(255)` | No | — | — | Nombre del producto. |
| `annual_rate` | `numeric(7,4)` | No | — | — | Tasa de interés anual en porcentaje. |
| `late_rate` | `numeric(7,4)` | No | `0` | — | Tasa de mora almacenada; no implica cobro automático. |
| `minimum_amount` | `numeric(14,2)` | No | — | — | Importe mínimo permitido. |
| `maximum_amount` | `numeric(14,2)` | No | — | — | Importe máximo permitido. |
| `minimum_term_months` | `smallint` | No | `3` | — | Plazo mínimo en meses. |
| `maximum_term_months` | `smallint` | No | `60` | — | Plazo máximo en meses. |
| `active` | `boolean` | No | `true` | — | Disponibilidad para nuevas solicitudes. |
| `created_at` | `timestamp(0)` | Sí | — | — | Creación del producto. |
| `updated_at` | `timestamp(0)` | Sí | — | — | Última edición. |
| `version` | `integer` | No | `1` | — | Versión vigente de la configuración. |
| `required_documents` | `json` | Sí | — | — | Tipos de documentos exigidos. |

### `loan_applications` — solicitudes y decisiones de crédito

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `bigint` | No | Secuencia | PK | Identificador de la solicitud. |
| `cooperative_id` | `bigint` | No | — | FK `cooperatives`, CASCADE | Cooperativa que tramita el préstamo. |
| `membership_id` | `bigint` | No | — | FK `memberships`, CASCADE | Membresía solicitante. |
| `loan_product_id` | `bigint` | No | — | FK `loan_products` | Producto seleccionado. |
| `decided_by` | `bigint` | Sí | — | FK `users`, SET NULL | Responsable de la decisión. |
| `amount` | `numeric(14,2)` | No | — | — | Importe solicitado. |
| `term_months` | `smallint` | No | — | — | Plazo solicitado en meses. |
| `purpose` | `text` | No | — | — | Finalidad declarada. |
| `status` | `varchar(255)` | No | `'submitted'` | — | Estado del trámite; véase el flujo bajo la tabla. |
| `score_snapshot` | `smallint` | Sí | — | — | Puntaje conservado al enviar, si estaba disponible. |
| `recommendation` | `text` | Sí | — | — | Orientación para revisión humana. |
| `decision_reason` | `text` | Sí | — | — | Motivo de la decisión. |
| `decided_at` | `timestamp(0)` | Sí | — | — | Fecha y hora de decisión. |
| `created_at` | `timestamp(0)` | Sí | — | — | Fecha y hora de creación. |
| `updated_at` | `timestamp(0)` | Sí | — | — | Última actualización. |
| `product_terms` | `json` | Sí | — | — | Condiciones congeladas: versión, nombre, tasa, límites, plazo y documentos. |
| `score_calculation_id` | `bigint` | Sí | — | FK `score_calculations`, SET NULL | Resultado de score asociado a la solicitud. |
| `assessed_by` | `bigint` | Sí | — | FK `users`, SET NULL | Oficial que evaluó el expediente. |
| `assessment` | `text` | Sí | — | — | Evaluación escrita. |
| `assessed_at` | `timestamp(0)` | Sí | — | — | Fecha y hora de evaluación. |
| `disbursed_by` | `bigint` | Sí | — | FK `users`, SET NULL | Cajero que confirmó el desembolso. |

**Estados de la aplicación:** `submitted`, `assessed`, `returned`, `approved`, `rejected`, `disbursed` y `cancelled`. La evaluación se guarda en esta tabla; no existe una tabla separada de evaluaciones.

### `loans` — préstamos desembolsados

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `bigint` | No | Secuencia | PK | Identificador del préstamo. |
| `cooperative_id` | `bigint` | No | — | FK `cooperatives`, CASCADE | Cooperativa del préstamo. |
| `loan_application_id` | `bigint` | No | — | FK `loan_applications`, CASCADE; UQ | Solicitud de origen; puede generar como máximo un préstamo. |
| `loan_number` | `varchar(255)` | No | — | — | Número visible del préstamo. |
| `principal` | `numeric(14,2)` | No | — | — | Capital originalmente desembolsado. |
| `annual_rate` | `numeric(7,4)` | No | — | — | Tasa anual aplicada al préstamo. |
| `outstanding_balance` | `numeric(14,2)` | No | — | — | Capital pendiente al momento de la consulta. |
| `status` | `varchar(255)` | No | `'active'` | — | `active` o `paid` en la aplicación. |
| `disbursed_at` | `date` | No | — | — | Fecha de desembolso. |
| `created_at` | `timestamp(0)` | Sí | — | — | Fecha y hora de registro. |
| `updated_at` | `timestamp(0)` | Sí | — | — | Última actualización. |

**UQ compuesta:** `(cooperative_id, loan_number)`.

### `installments` — cuotas de los préstamos

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `bigint` | No | Secuencia | PK | Identificador de la cuota. |
| `cooperative_id` | `bigint` | No | — | FK `cooperatives`, CASCADE | Cooperativa de la cuota. |
| `loan_id` | `bigint` | No | — | FK `loans`, CASCADE | Préstamo al que pertenece. |
| `number` | `smallint` | No | — | — | Posición de la cuota en el calendario. |
| `due_date` | `date` | No | — | — | Fecha de vencimiento. |
| `principal_due` | `numeric(14,2)` | No | — | — | Capital programado. |
| `interest_due` | `numeric(14,2)` | No | — | — | Interés programado. |
| `amount_paid` | `numeric(14,2)` | No | `0` | — | Importe acumulado aplicado a la cuota. |
| `status` | `varchar(255)` | No | `'pending'` | — | Estado de pago: pendiente, parcial o pagada. |
| `created_at` | `timestamp(0)` | Sí | — | — | Creación de la cuota. |
| `updated_at` | `timestamp(0)` | Sí | — | — | Última actualización. |

**UQ compuesta:** `(loan_id, number)`.

### `payments` — pagos de cuotas y abonos a capital

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `bigint` | No | Secuencia | PK | Identificador del pago. |
| `cooperative_id` | `bigint` | No | — | FK `cooperatives`, CASCADE | Cooperativa que registró el pago. |
| `loan_id` | `bigint` | No | — | FK `loans`, CASCADE | Préstamo al que se aplicó. |
| `user_id` | `bigint` | No | — | FK `users` | Usuario que registró el cobro. |
| `reference` | `uuid` | No | — | UQ | Referencia única para el comprobante. |
| `amount` | `numeric(14,2)` | No | — | — | Importe efectivamente cobrado. |
| `principal_applied` | `numeric(14,2)` | No | — | — | Parte aplicada a capital, incluido el excedente cuando corresponde. |
| `interest_applied` | `numeric(14,2)` | No | — | — | Parte aplicada a intereses. |
| `paid_at` | `timestamp(0)` | No | — | — | Fecha y hora efectiva del pago. |
| `created_at` | `timestamp(0)` | Sí | — | — | Fecha y hora de registro. |
| `updated_at` | `timestamp(0)` | Sí | — | — | Marca técnica de última actualización. |
| `mode` | `varchar(255)` | No | `'installments'` | — | `installments`, `shorten_term` o `reduce_payment`. |
| `extra_principal` | `numeric(14,2)` | No | `0` | — | Excedente aplicado directamente a capital futuro. |
| `submission_key` | `uuid` | Sí | — | — | Clave para evitar duplicados por reenvío. |
| `before_payment` | `json` | Sí | — | — | Instantánea de saldo, estado y cuotas antes del pago para permitir reverso. |

**UQ compuesta:** `(loan_id, submission_key)`. Se permiten claves nulas.

### `loan_payment_reversals` — reversos de pagos

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `bigint` | No | Secuencia | PK | Identificador del reverso. |
| `cooperative_id` | `bigint` | No | — | FK `cooperatives` | Cooperativa de la operación. |
| `payment_id` | `bigint` | No | — | FK `payments`; UQ | Pago original; solo admite un reverso. |
| `user_id` | `bigint` | No | — | FK `users` | Administrador que lo registró. |
| `reference` | `uuid` | No | — | UQ | Referencia única del reverso. |
| `reason` | `text` | No | — | — | Motivo de la corrección. |
| `created_at` | `timestamp(0)` | Sí | — | — | Fecha y hora de registro del reverso. |
| `updated_at` | `timestamp(0)` | Sí | — | — | Marca técnica de última actualización. |

## Score financiero, documentos y auditoría

### `score_versions` — configuración versionada del score

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `bigint` | No | Secuencia | PK | Identificador de la versión. |
| `name` | `varchar(255)` | No | — | — | Nombre del modelo. |
| `version` | `varchar(255)` | No | — | UQ | Etiqueta única de versión. |
| `weights` | `json` | No | — | — | Pesos por factor. |
| `thresholds` | `json` | No | — | — | Umbrales de clasificación. |
| `active` | `boolean` | No | `false` | — | Indica si la versión está habilitada. |
| `effective_at` | `timestamp(0)` | No | — | — | Inicio de vigencia. |
| `created_at` | `timestamp(0)` | Sí | — | — | Registro de la versión. |
| `updated_at` | `timestamp(0)` | Sí | — | — | Última actualización. |

### `score_calculations` — resultados conservados

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `bigint` | No | Secuencia | PK | Identificador del cálculo. |
| `person_id` | `bigint` | No | — | FK `people`, CASCADE | Persona evaluada. |
| `score_version_id` | `bigint` | No | — | FK `score_versions` | Versión de reglas aplicada. |
| `score` | `smallint` | Sí | — | — | Puntaje; puede faltar por historial insuficiente. |
| `category` | `varchar(255)` | No | — | — | Categoría del resultado. |
| `confidence` | `numeric(5,2)` | No | — | — | Nivel de confianza calculado. |
| `factors` | `json` | No | — | — | Resultado de los factores explicativos. |
| `input_snapshot` | `json` | No | — | — | Instantánea de indicadores usados en el cálculo. |
| `calculated_at` | `timestamp(0)` | No | — | — | Fecha y hora del cálculo. |
| `created_at` | `timestamp(0)` | Sí | — | — | Fecha y hora de registro. |
| `updated_at` | `timestamp(0)` | Sí | — | — | Marca técnica de última actualización. |
| `cooperative_id` | `bigint` | Sí | — | FK `cooperatives`, SET NULL | Cooperativa del cálculo local cuando corresponde. |
| `consolidated` | `boolean` | No | `false` | — | Distingue resultados consolidados de locales. |

**Índice:** `(person_id, cooperative_id, consolidated, calculated_at)`.

### `documents` — metadatos de archivos privados

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `bigint` | No | Secuencia | PK | Identificador del documento. |
| `cooperative_id` | `bigint` | No | — | FK `cooperatives`, CASCADE | Cooperativa propietaria. |
| `membership_id` | `bigint` | Sí | — | FK `memberships`, SET NULL | Membresía con la que se relaciona. |
| `loan_application_id` | `bigint` | Sí | — | FK `loan_applications`, SET NULL | Solicitud de crédito asociada, si existe. |
| `uploaded_by` | `bigint` | No | — | FK `users` | Usuario que cargó el archivo. |
| `type` | `varchar(255)` | No | — | — | Categoría: identificación, ingresos, garantía u otro. |
| `name` | `varchar(255)` | No | — | — | Nombre original del archivo. |
| `path` | `varchar(255)` | No | — | — | Ruta relativa en el almacenamiento privado, no URL pública. |
| `mime_type` | `varchar(255)` | No | — | — | Tipo MIME registrado. |
| `size` | `bigint` | No | — | — | Tamaño del archivo en bytes. |
| `created_at` | `timestamp(0)` | Sí | — | — | Fecha y hora de carga. |
| `updated_at` | `timestamp(0)` | Sí | — | — | Última actualización de los metadatos. |

### `audit_events` — bitácora

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `bigint` | No | Secuencia | PK | Identificador del evento. |
| `cooperative_id` | `bigint` | Sí | — | FK `cooperatives`, SET NULL | Cooperativa asociada cuando aplica. |
| `user_id` | `bigint` | Sí | — | FK `users`, SET NULL | Actor del evento cuando se conoce. |
| `action` | `varchar(255)` | No | — | — | Código de acción auditada. |
| `auditable_type` | `varchar(255)` | No | — | — | Clase o tipo del objeto o proceso registrado. |
| `auditable_id` | `bigint` | Sí | — | — | Identificador del objeto si aplica; referencia polimórfica sin FK. |
| `result` | `varchar(255)` | No | `'success'` | — | Resultado registrado. |
| `purpose` | `varchar(255)` | Sí | — | — | Finalidad indicada para la acción. |
| `metadata` | `json` | Sí | — | — | Evidencia adicional específica del evento. |
| `ip_address` | `varchar(45)` | Sí | — | — | Dirección IP registrada, si está disponible. |
| `created_at` | `timestamp(0)` | Sí | — | — | Fecha y hora del evento registrado. |
| `updated_at` | `timestamp(0)` | Sí | — | — | Marca técnica de última actualización. |

**Índice:** `(cooperative_id, created_at)`.

## Tablas técnicas de Laravel

Las siguientes tablas sostienen sesiones, recuperación de acceso, caché, colas y control de migraciones. Sus registros operativos no se deben incluir en capturas o exportaciones para la defensa. Las marcas de tiempo enteras representan segundos Unix.

### `sessions` — sesiones

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `varchar(255)` | No | — | PK | Identificador de sesión. |
| `user_id` | `bigint` | Sí | — | — | Usuario autenticado, si existe; no es FK. |
| `ip_address` | `varchar(45)` | Sí | — | — | IP asociada a la sesión. |
| `user_agent` | `text` | Sí | — | — | Identificador del cliente HTTP. |
| `payload` | `text` | No | — | — | Datos serializados de la sesión. |
| `last_activity` | `integer` | No | — | — | Última actividad. |

**Índices:** `(user_id)` y `(last_activity)`.

### `password_reset_tokens` — enlaces de acceso de un solo uso

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `email` | `varchar(255)` | No | — | PK | Correo destinatario; no es FK. |
| `token` | `varchar(255)` | No | — | — | Hash del token de configuración o recuperación. |
| `created_at` | `timestamp(0)` | Sí | — | — | Emisión del token. |

### `cache` — valores de caché

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `key` | `varchar(255)` | No | — | PK | Identificador del valor. |
| `value` | `text` | No | — | — | Dato almacenado por Laravel. |
| `expiration` | `integer` | No | — | — | Vencimiento del valor. |

**Índice:** `(expiration)`.

### `cache_locks` — bloqueos de caché

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `key` | `varchar(255)` | No | — | PK | Identificador del bloqueo. |
| `owner` | `varchar(255)` | No | — | — | Identificador del propietario del bloqueo. |
| `expiration` | `integer` | No | — | — | Vencimiento del bloqueo. |

**Índice:** `(expiration)`.

### `jobs` — trabajos en cola

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `bigint` | No | Secuencia | PK | Identificador del trabajo. |
| `queue` | `varchar(255)` | No | — | — | Nombre de la cola. |
| `payload` | `text` | No | — | — | Datos serializados del trabajo. |
| `attempts` | `smallint` | No | — | — | Número de intentos. |
| `reserved_at` | `integer` | Sí | — | — | Momento de reserva, si se asignó. |
| `available_at` | `integer` | No | — | — | Momento a partir del cual se puede ejecutar. |
| `created_at` | `integer` | No | — | — | Creación del trabajo. |

**Índice:** `(queue)`.

### `job_batches` — lotes de trabajos

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `varchar(255)` | No | — | PK | Identificador del lote. |
| `name` | `varchar(255)` | No | — | — | Nombre visible del lote. |
| `total_jobs` | `integer` | No | — | — | Total de trabajos. |
| `pending_jobs` | `integer` | No | — | — | Trabajos pendientes. |
| `failed_jobs` | `integer` | No | — | — | Trabajos fallidos. |
| `failed_job_ids` | `text` | No | — | — | Lista de identificadores fallidos. |
| `options` | `text` | Sí | — | — | Opciones internas del lote. |
| `cancelled_at` | `integer` | Sí | — | — | Momento de cancelación. |
| `created_at` | `integer` | No | — | — | Creación del lote. |
| `finished_at` | `integer` | Sí | — | — | Momento de finalización. |

### `failed_jobs` — trabajos fallidos

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `bigint` | No | Secuencia | PK | Identificador interno del registro. |
| `uuid` | `varchar(255)` | No | — | UQ | Identificador textual único del trabajo. |
| `connection` | `text` | No | — | — | Conexión de la cola. |
| `queue` | `text` | No | — | — | Cola de origen. |
| `payload` | `text` | No | — | — | Datos serializados del trabajo. |
| `exception` | `text` | No | — | — | Información sobre el fallo. |
| `failed_at` | `timestamp(0)` | No | `CURRENT_TIMESTAMP` | — | Fecha y hora del fallo. |

### `migrations` — historial de cambios de esquema

| Campo | Tipo PostgreSQL | Nulo | Predeterminado | Clave | Significado |
|---|---|---|---|---|---|
| `id` | `integer` | No | Secuencia | PK | Identificador del registro de migración. |
| `migration` | `varchar(255)` | No | — | — | Nombre de la migración aplicada. |
| `batch` | `integer` | No | — | — | Número del lote de ejecución. |

## Cómo interpretar las reglas

- **Aislamiento:** `people` representa la identidad global y `memberships` la relación local. Las FK garantizan que exista la fila referenciada; no garantizan por sí solas que dos referencias pertenezcan a la misma cooperativa. La autorización y el alcance por cooperativa se aplican en Laravel.
- **Integridad de operaciones:** las UQ cubren, entre otras, el préstamo único por solicitud y las claves de reenvío por cuenta o préstamo. Los saldos no negativos, la elegibilidad de un reverso y la segregación de funciones se aplican en los servicios de la aplicación, no como restricciones `CHECK` en PostgreSQL.
- **Evolución:** las [migraciones](../application/database/migrations/) son la fuente del esquema; los [seeders](../application/database/seeders/) cargan datos de demostración y no definen sus columnas. Después de un cambio de migración, se deben contrastar tipos y restricciones con el catálogo antes de actualizar este capítulo.
