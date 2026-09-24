# Prototipo de interfaz

## 1. Propósito y alcance

La maqueta navegable representa los recorridos esenciales del incremento sin conectarse a un backend. Todos los nombres, montos, números y resultados son ficticios. Su propósito es validar jerarquía de información, navegación, estados y explicaciones antes de implementar.

Se abre desde [prototype/index.html](../prototype/index.html) y contiene vistas de inicio, socios, ahorros, préstamos, score y auditoría.

## 2. Principios aplicados

- Contenido exclusivamente en español.
- Navegación estable y acciones primarias identificables.
- Estados expresados mediante texto, no únicamente color.
- Distinción entre saldo total y disponible.
- Avisos visibles sobre simulación, segregación y uso del score.
- Tablas desplazables y paneles de una columna en pantallas estrechas.
- Botones con iconos reconocibles y nombres accesibles.

## 3. Tablero operativo

El inicio resume socios, ahorros, cartera y cuotas vencidas. También presenta solicitudes y tareas pendientes para favorecer recorridos frecuentes sin convertir la pantalla en un informe exhaustivo.

![Prototipo del tablero de ORCODOM](images/prototipo-inicio.png)

## 4. Score financiero

La vista muestra puntuación, categoría, confianza, versión, fecha, factores positivos y aspectos por mejorar. Incluye acceso a reclamación y aclara que el resultado no determina por sí solo una aprobación.

![Prototipo de consulta del score](images/prototipo-score.png)

## 5. Adaptación móvil

En pantallas estrechas, el menú se abre desde un botón y los indicadores, perfiles y paneles pasan a una columna. Las tablas conservan desplazamiento local para no ampliar el documento completo.

![Prototipo móvil con navegación abierta](images/prototipo-movil.png)

## 6. Interacciones representadas

| Vista | Acciones disponibles en maqueta | Casos de uso relacionados |
|---|---|---|
| Inicio | Consultar indicadores y generar reporte simulado | CU-15 |
| Socios | Buscar, filtrar, abrir expediente e iniciar afiliación | CU-02, CU-03 |
| Ahorros | Consultar saldo y registrar operación simulada | CU-04 a CU-07 |
| Préstamos | Buscar, revisar expediente y abrir simulador | CU-08 a CU-12 |
| Score | Consultar factores, expediente local y reclamar | CU-13, CU-14 |
| Auditoría | Revisar eventos y preparar exportación | CU-15 |

## 7. Validación ejecutada

Se verificó la carga mediante navegador real, navegación hacia score, apertura y cierre del menú móvil, disposición de una columna y ausencia de desbordamiento horizontal. Las comprobaciones se realizaron en un viewport de escritorio y en el ancho móvil efectivo del navegador integrado, incluyendo un caso estrecho de 260 píxeles.

## 8. Límites

- Los botones de operación muestran confirmaciones, pero no persisten información.
- No se validaron tiempos de tarea con participantes reales.
- Las tipografías e iconos se cargan desde proveedores públicos y requerirían empaquetado local para un entorno sin conexión.
- Las pantallas de captura paso a paso se detallarán durante implementación a partir de los casos de uso.