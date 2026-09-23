# Importación en Enterprise Architect

## Archivo de prueba

- `casos-uso-score-enterprise-architect.xmi`

El archivo contiene actores, casos de uso, asociaciones, generalizaciones, relaciones `include` y coordenadas de presentación del diagrama de score. Sigue la estructura XMI 1.1/UML 1.3 exportada por Enterprise Architect 2.5: el lienzo se representa mediante `UML:Diagram` y cada nodo y conector mediante `UML:DiagramElement`.

## Pasos sugeridos

1. Abrir o crear un proyecto en Enterprise Architect.
2. Seleccionar el paquete raíz donde se desea importar el modelo.
3. Utilizar la opción **Import Package from XMI** del área de intercambio de modelos.
4. Seleccionar `casos-uso-score-enterprise-architect.xmi`.
5. Abrir el paquete **Score financiero del socio**.
6. Revisar el diagrama **ORCODOM - Casos de uso del score financiero**.

No se debe importar como un archivo UML genérico ni abrir directamente desde el explorador de archivos. La operación correcta es importar el paquete XMI dentro de un proyecto de Enterprise Architect.

## Resultado esperado

- Siete actores.
- Trece casos de uso.
- Dos generalizaciones de actores.
- Doce asociaciones entre actores y casos de uso.
- Seis relaciones de inclusión.
- Un diagrama de casos de uso editable.

## Limitación de la prueba

El XMI se valida localmente como XML y por integridad de referencias. La importación visual definitiva debe comprobarse en la versión de Enterprise Architect utilizada por el equipo.

## Regeneración

El XMI se genera de forma reproducible con:

```bash
python3 diagrams/score/generar-xmi-enterprise-architect.py
```

El generador conserva el formato de intercambio observado en un XMI funcional exportado por Enterprise Architect. Si se cambia el contenido del diagrama PlantUML, deben reflejarse los mismos cambios en las listas de nodos y conectores del generador antes de regenerar el XMI.

PlantUML continúa siendo la fuente principal mantenida en el repositorio. El archivo XMI funciona como formato de intercambio para Enterprise Architect.