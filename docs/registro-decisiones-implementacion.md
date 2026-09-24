# Registro de decisiones para la implementación

## 1. Información del documento

| Campo | Valor |
|---|---|
| Proyecto | ORCODOM |
| Fecha de decisión | 23 de septiembre de 2026 |
| Estado | Aprobado como línea base de implementación |
| Participantes | Equipo del proyecto |
| Alcance | MVP académico codificado y funcional |

Este registro conserva las decisiones aclaradas antes de comenzar la implementación. Cuando exista una diferencia con una respuesta anterior del cuestionario inicial, prevalece este documento por ser posterior y específico para la construcción del sistema.

## 2. Alcance y entrega

| Tema | Decisión |
|---|---|
| Nivel de entrega | MVP completo con socios, ahorros, préstamos, score, pagos, roles, auditoría y reportes básicos |
| Modalidad | Sistema funcional local y versión pública |
| Fecha objetivo | Mediados de noviembre de 2026; fecha exacta aún no confirmada |
| Línea base funcional | Requisitos, casos de uso, score y demás documentos actuales son obligatorios; toda desviación se gestionará como cambio |
| Datos | Datos ficticios precargados mediante seeders reproducibles |
| Integraciones externas | Simuladas; no se manejará dinero real ni se conectarán bancos o pasarelas reales |

La implementación integral será realizada de forma asistida por GitHub Copilot dentro del repositorio, por lo que la disponibilidad semanal del equipo no se utilizará como estimación directa de la velocidad de codificación. El equipo conservará la responsabilidad de revisar decisiones, validar los flujos, evaluar los resultados y aprobar el entregable académico. La duración real se determinará por la ejecución y las validaciones necesarias, sin imponer una división artificial del desarrollo por horas humanas.

## 3. Arquitectura y tecnologías

| Tema | Decisión |
|---|---|
| Backend | Laravel |
| Interfaz | Blade y Livewire |
| Base de datos | PostgreSQL |
| Estilo | Monolito modular web |
| Tenencia múltiple | Multiempresa real desde el MVP |
| Aislamiento | Base compartida con `cooperativa_id` como identificador de tenant en los datos operativos |
| Desarrollo local | Contenedores Docker y comandos reproducibles |
| Despliegue público | VPS propio con Docker; infraestructura y dominio todavía no disponibles |
| Configuración regional | Pesos dominicanos (DOP), formatos de República Dominicana y zona horaria `America/Santo_Domingo` |
| Archivos | Almacenamiento local privado, protegido por autorización |
| Respaldo | Copia diaria automatizada de PostgreSQL con restauración documentada |

El despliegue local con Docker es obligatorio. El despliegue público queda condicionado a que el equipo disponga oportunamente del VPS, acceso SSH, dominio y configuración DNS.

## 4. Experiencia de usuario y dirección visual

| Tema | Decisión |
|---|---|
| Pantalla inicial | Dashboard adaptado al rol y a la cooperativa activa |
| Calidad percibida | Interfaz profesional, agradable, competitiva y consistente en todo el sistema |
| Temas | Modos claro y oscuro disponibles en todas las pantallas autenticadas |
| Preferencia | Respeto inicial de la preferencia del sistema y selección persistente del usuario |
| Dirección de diseño | Experiencia inspirada en principios de claridad, jerarquía, precisión, simplicidad y atención al detalle asociados con productos digitales de alta calidad |
| Accesibilidad | Contraste WCAG 2.1 AA, foco visible, teclado y reducción de movimiento |

La referencia a los estándares de Apple expresa una aspiración de calidad de interacción y acabado. ORCODOM conservará identidad visual propia: no copiará pantallas, activos, marcas, iconos propietarios ni recursos protegidos de Apple, y no sugerirá relación o aprobación por parte de esa empresa.

Los dashboards priorizarán indicadores, alertas, tareas pendientes y accesos frecuentes según el rol. No serán portadas decorativas ni mostrarán información ajena a los permisos del usuario.

## 5. Identidad, acceso y roles

| Tema | Decisión |
|---|---|
| Autenticación | Correo electrónico y contraseña |
| Alta de cooperativas | Exclusiva del administrador de plataforma |
| Administrador de plataforma | Crea cooperativas y sus administradores iniciales |
| Administrador de cooperativa | Gestiona configuración, usuarios y operaciones de su organización |
| Oficial de crédito | Evalúa solicitudes y administra el proceso crediticio |
| Cajero | Registra depósitos, retiros y pagos |
| Socio | Accede al autoservicio de sus productos y datos autorizados |
| Auditor | Consulta operaciones y bitácoras sin modificarlas |

Los permisos se aplicarán en el backend y en la interfaz. El contexto de cooperativa se derivará de la sesión y no de un valor libre enviado por el navegador. Las pruebas deberán demostrar que no existe acceso cruzado entre cooperativas.

## 6. Portal del socio

El portal del socio incluirá en el MVP:

- Consulta de balances e historial de ahorros.
- Consulta de préstamos, cuotas, pagos y saldo pendiente.
- Creación y seguimiento de solicitudes de préstamo.
- Consulta del score, categoría y explicación autorizada.
- Descarga de documentos habilitados.
- Actualización controlada de los datos permitidos de su perfil.

## 7. Productos y reglas financieras

| Tema | Decisión |
|---|---|
| Producto inicial de ahorro | Un producto de ahorro ordinario configurable |
| Producto inicial de préstamo | Un préstamo personal configurable |
| Reglas financieras | Académicas, documentadas, configurables y versionadas |
| Uso del score | Recomienda una decisión, pero no aprueba ni rechaza automáticamente |
| Decisión crediticia | El oficial de crédito decide y registra su justificación |
| Trazabilidad | Se conserva la versión de reglas y los factores usados en cada evaluación |

Las tasas, límites y demás valores iniciales procederán de la especificación vigente y de datos ficticios. No se presentarán como políticas reales de una cooperativa.

## 8. Documentos del MVP

El sistema generará inicialmente:

1. Estado de cuenta de ahorro.
2. Calendario de cuotas del préstamo.

Los comprobantes de operaciones y la evaluación de score en PDF quedan como ampliaciones posteriores. La información correspondiente continuará disponible en pantalla y en la auditoría del sistema.

## 9. Organización del trabajo

GitHub Copilot implementará el sistema completo mediante incrementos verticales dentro de una misma línea técnica, incluyendo modelos de datos, reglas, autorización, interfaz, pruebas y documentación. El equipo del proyecto revisará los incrementos, aclarará decisiones de negocio, realizará la validación funcional y aceptará o solicitará correcciones. La integración será continua para mantener el sistema ejecutable durante toda la construcción.

Aunque se espera avanzar con rapidez y puede ser posible completar la construcción en una sesión extensa, el criterio de cierre será el cumplimiento verificable de los requisitos y las pruebas, no el número de sesiones empleadas.

## 10. Dudas aclaradas y asuntos pendientes

### Decisiones cerradas

- El sistema sí será multiempresa desde la primera entrega funcional.
- No se construirá un frontend separado ni una API pública como arquitectura principal del MVP.
- El score será explicable y consultivo, con decisión humana obligatoria.
- Se utilizarán datos simulados e integraciones externas simuladas.
- El sistema funcionará localmente aunque la infraestructura pública no esté disponible.
- Los documentos actuales constituyen la línea base controlada de requisitos.
- Cada rol iniciará en un dashboard útil y el sistema ofrecerá temas claro y oscuro.
- GitHub Copilot realizará la implementación integral; el equipo se concentrará en revisión, validación y aceptación.

### Pendientes externos

- Confirmar la fecha exacta de entrega, sección y profesor.
- Adquirir o asignar el VPS y el dominio.
- Proporcionar acceso SSH y configurar DNS antes del despliegue público.
- Definir quiénes del equipo aprobarán cada recorrido funcional y la evidencia final de pruebas.

## 11. Criterio de cambio

Cualquier modificación de estas decisiones deberá registrar fecha, motivo, impacto en requisitos, datos, pruebas, documentación y calendario. El [plan de ejecución](plan-ejecucion-implementacion.md) y la [matriz de trazabilidad](matriz-trazabilidad.md) deberán actualizarse cuando el cambio afecte el alcance aprobado.