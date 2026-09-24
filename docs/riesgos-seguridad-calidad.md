# Riesgos, seguridad y calidad

## 1. Escala

Probabilidad e impacto: 1 bajo, 2 medio y 3 alto. Exposición = probabilidad por impacto. Los riesgos de 6 a 9 requieren tratamiento prioritario.

## 2. Registro de riesgos

| ID | Riesgo | P | I | Exp. | Tratamiento |
|---|---|---:|---:|---:|---|
| R-01 | Alcance mayor que la capacidad del semestre. | 3 | 3 | 9 | Profundizar solo socios, ahorros, préstamos y score. |
| R-02 | Supuestos incorrectos por ausencia de usuarios reales. | 3 | 2 | 6 | Declarar simulación y planificar validación posterior. |
| R-03 | Acceso accidental entre cooperativas. | 2 | 3 | 6 | Contexto de tenant en servidor, restricciones y pruebas negativas. |
| R-04 | Error de identidad fusiona personas distintas. | 2 | 3 | 6 | Coincidencias graduadas, revisión manual y separación auditable. |
| R-05 | Fórmula financiera o redondeo incorrecto. | 2 | 3 | 6 | Casos tabulados y cálculo independiente. |
| R-06 | Score usado como decisión automática. | 2 | 3 | 6 | Avisos, revisión humana, motivos y auditoría. |
| R-07 | Requisito normativo desactualizado. | 2 | 3 | 6 | Citar fuente y fecha; parametrizar; revisión profesional. |
| R-08 | Pérdida o exposición de documentos. | 2 | 3 | 6 | Cifrado, mínimo privilegio, retención y respaldo probado. |
| R-09 | Inconsistencia entre documentos y diagramas. | 2 | 2 | 4 | Identificadores estables, matriz y compilación automática. |
| R-10 | Dependencia de herramientas no disponibles. | 2 | 2 | 4 | Conservar fuentes abiertas y script reproducible. |
| R-11 | Datos reales usados en demostración. | 1 | 3 | 3 | Dataset ficticio y revisión antes de presentar. |
| R-12 | Calendario docente no confirmado. | 2 | 2 | 4 | Línea base ajustable y margen para integración. |

## 3. Objetivos de seguridad

| Objetivo | Aplicación |
|---|---|
| Confidencialidad | Aislamiento, permisos, cifrado y minimización. |
| Integridad | Transacciones, inmutabilidad, reversos y firmas de evidencia. |
| Disponibilidad | Respaldos, restauración y degradación controlada. |
| Autenticidad | Credenciales seguras, MFA y sesiones protegidas. |
| Trazabilidad | Auditoría de actor, finalidad, cambio y resultado. |

## 4. Amenazas y controles

| Amenaza | Control preventivo | Control de detección/respuesta |
|---|---|---|
| Suplantación | MFA, hash seguro, expiración y control de intentos. | Alertas y cierre de sesiones. |
| Acceso cruzado | Políticas por tenant y permiso en servidor. | Pruebas y log de denegaciones. |
| Alteración financiera | Operaciones atómicas, reversos, doble aprobación. | Conciliación y auditoría. |
| Divulgación por exportación | Autorización, mínimo de columnas y archivos protegidos. | Registro y revisión de exportaciones. |
| Archivo malicioso | Lista permitida, límites y análisis de contenido. | Cuarentena y alerta. |
| Abuso del score | Finalidad, relación vigente y mínima respuesta. | Historial visible y reclamación. |

## 5. Privacidad

- Recopilar solo datos necesarios para una finalidad documentada.
- Separar identidad global de expedientes de cada cooperativa.
- Ocultar documentos y transacciones de organizaciones ajenas.
- Definir retención por clase de información antes de producción.
- Permitir consulta y corrección por el titular.
- No utilizar atributos sensibles excluidos en el score.
- Eliminar datos reales de capturas, pruebas y presentaciones.

## 6. Atributos de calidad

| Atributo | Táctica | Evidencia académica |
|---|---|---|
| Usabilidad | Tareas por pasos, estados y mensajes concretos. | Recorrido cognitivo del prototipo. |
| Accesibilidad | Semántica, teclado, foco y contraste. | Inspección y prueba automatizada. |
| Mantenibilidad | Módulos y reglas configurables. | Componentes y decisiones documentadas. |
| Rendimiento | Índices, paginación y trabajo asíncrono. | Presupuesto de respuesta en RNF. |
| Testabilidad | Reloj y servicios externos sustituibles. | Casos deterministas con datos ficticios. |
| Auditabilidad | Eventos inmutables y correlación. | Consulta de auditor y pruebas de reverso. |

## 7. Revisión del riesgo

El registro se revisará al cerrar cada fase, ante cambios de alcance y antes de la entrega. Cada riesgo materializado se convierte en incidencia; cada riesgo aceptado debe registrar responsable y justificación.