# Diagramas de ORCODOM

PlantUML es la fuente editable. `bash scripts/build-docs.sh` regenera los SVG para el PDF maestro y los PNG para la presentación. El informe usa SVG para conservar como texto buscable los rótulos de los diagramas. **Cuerpo** incluye el capítulo de casos de uso y el de score; **anexo** remite al [anexo UML](../docs/anexo-diagramas-uml.md).

La [presentación PDF de diagramas](../dist/orcodom-presentacion-diagramas.pdf) reúne las figuras con su resumen, notas para exponer e índice navegable. Regenera solo ese PDF con `node scripts/build-diagram-presentation.mjs` desde la raíz, con PlantUML, WeasyPrint y las dependencias Python del informe. Los textos de exposición están en [guion-diagramas.json](../docs/guion-diagramas.json).

## Casos de uso

| ID | Fuente y contenido | Ubicación |
|---|---|---|
| UC-D01 | [Mapa general](general/casos-uso-general.puml) | Cuerpo |
| UC-D02 | [Administración de cooperativas](use-cases/uc-d02-cooperativas.puml) | Anexo |
| UC-D03 | [Acceso, usuarios y permisos](use-cases/uc-d03-acceso.puml) | Anexo |
| UC-D04 | [Afiliación y ficha del socio](use-cases/uc-d04-socios.puml) | Cuerpo |
| UC-D05 | [Desvinculación del socio](use-cases/uc-d05-desvinculacion.puml) | Cuerpo |
| UC-D06 | [Expediente documental](use-cases/uc-d06-documentos.puml) | Anexo |
| UC-D07 | [Ahorros y Caja](use-cases/uc-d07-ahorros.puml) | Cuerpo |
| UC-D08 | [Productos y originación de crédito](use-cases/uc-d08-originacion.puml) | Cuerpo |
| UC-D09 | [Cobros y administración de préstamos](use-cases/uc-d09-cobros.puml) | Cuerpo |
| UC-D10 | [Score financiero y consentimiento](score/casos-uso-score.puml) | Cuerpo |
| UC-D11 | [Reportes de cartera y cuadre de Caja](use-cases/uc-d11-reportes.puml) | Cuerpo |
| UC-D12 | [Auditoría y trazabilidad](use-cases/uc-d12-auditoria.puml) | Anexo |

## Secuencias

| ID | Fuente y contenido | Ubicación |
|---|---|---|
| S01 | [Alta de cooperativa y administrador](sequences/s01-crear-cooperativa.puml) | Anexo |
| S02 | [Invitar y activar acceso](sequences/s02-invitar-activar.puml) | Anexo |
| S03 | [Iniciar sesión y abrir el panel](sequences/s03-iniciar-sesion.puml) | Anexo |
| S04 | [Recuperar acceso](sequences/s04-recuperar-acceso.puml) | Anexo |
| S05 | [Cambiar rol o desactivar cuenta](sequences/s05-rol-y-desactivacion.puml) | Anexo |
| S06 | [Registrar y decidir afiliación](sequences/s06-afiliacion.puml) | Cuerpo |
| S07 | [Suspender o reactivar membresía](sequences/s07-suspender-reactivar.puml) | Anexo |
| S08 | [Corregir datos personales](sequences/s08-corregir-ficha.puml) | Anexo |
| S09 | [Solicitar y decidir desvinculación](sequences/s09-desvinculacion.puml) | Cuerpo |
| S10 | [Cargar documento](sequences/s10-cargar-documento.puml) | Anexo |
| S11 | [Descargar documento protegido](sequences/s11-descargar-documento.puml) | Anexo |
| S12 | [Abrir ahorro ordinario](sequences/s12-abrir-ahorro.puml) | Anexo |
| S13 | [Registrar depósito](sequences/s13-deposito.puml) | Anexo |
| S14 | [Registrar retiro](sequences/s14-retiro.puml) | Cuerpo |
| S15 | [Reversar movimiento de ahorro](sequences/s15-reverso-ahorro.puml) | Cuerpo |
| S16 | [Configurar y versionar un producto](sequences/s16-producto-versionado.puml) | Anexo |
| S17 | [Simular cuota](sequences/s17-simular-cuota.puml) | Anexo |
| S18 | [Solicitar, evaluar y decidir préstamo](general/secuencia-solicitud-prestamo.puml) | Cuerpo |
| S19 | [Cancelar solicitud de crédito por baja](sequences/s19-cancelar-por-baja.puml) | Anexo |
| S20 | [Desembolsar y crear cuotas](sequences/s20-desembolso.puml) | Cuerpo |
| S21 | [Pagar cuotas](sequences/s21-pagar-cuotas.puml) | Cuerpo |
| S22 | [Abonar a capital y recalcular](sequences/s22-abono-capital.puml) | Cuerpo |
| S23 | [Liquidar anticipadamente](sequences/s23-liquidacion-anticipada.puml) | Anexo |
| S24 | [Reversar último pago elegible](sequences/s24-reverso-pago.puml) | Cuerpo |
| S25 | [Calcular score local o consolidado](sequences/s25-calcular-score.puml) | Cuerpo |
| S26 | [Cambiar consentimiento de score](sequences/s26-consentimiento-score.puml) | Cuerpo |
| S27 | [Resolver corrección del score](sequences/s27-corregir-score.puml) | Anexo |
| S28 | [Consultar y exportar cartera](sequences/s28-reporte-cartera.puml) | Anexo |
| S29 | [Consultar y exportar cuadre de Caja](sequences/s29-cuadre-caja.puml) | Cuerpo |
| S30 | [Rastrear una operación en auditoría](sequences/s30-auditoria.puml) | Anexo |

## Modelos complementarios conservados

- [Estados implementados de la solicitud de crédito](general/estados-solicitud-prestamo.puml).
- [Contexto](general/contexto-sistema.puml) y [flujo de datos](general/dfd-nivel-1.puml): modelos de análisis, no inventario de integraciones activas.
- [Modelo entidad–relación físico](general/modelo-er.puml) ([SVG ampliable](general/modelo-er.svg)): 19 tablas de negocio de PostgreSQL. Las columnas e índices completos están en el [diccionario de datos](../docs/diccionario-de-datos.md).
- [Componentes](general/componentes.puml), [clases de dominio](general/clases-dominio.puml) y [despliegue propuesto](general/despliegue.puml): vistas de diseño académico.
- [Clases conceptuales del score](score/clases-score.puml).

Las actividades antiguas de afiliación, ahorros, préstamos y score se retiraron porque sus pasos ya no coincidían con la aplicación; se sustituyeron por las secuencias de esos módulos. El antiguo XMI de score no representa UC-D10. Para editar el modelo mantenido, usa la fuente PlantUML.
