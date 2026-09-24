#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
BUILD_DIR="$ROOT/.build"
DIST_DIR="$ROOT/dist"
MASTER="$BUILD_DIR/orcodom-trabajo-final.md"

for command_name in plantuml pandoc weasyprint; do
  if ! command -v "$command_name" >/dev/null 2>&1; then
    printf 'Falta la herramienta requerida: %s\n' "$command_name" >&2
    exit 1
  fi
done

mkdir -p "$BUILD_DIR" "$DIST_DIR"

plantuml -charset UTF-8 -tpng "$ROOT"/diagrams/general/*.puml "$ROOT"/diagrams/score/*.puml

documents=(
  "$ROOT/docs/documento-maestro.md"
  "$ROOT/docs/vision-del-producto.md"
  "$ROOT/docs/manifiesto-del-proyecto.md"
  "$ROOT/docs/plan-proyecto-sdlc.md"
  "$ROOT/docs/plan-ejecucion-implementacion.md"
  "$ROOT/docs/registro-decisiones-implementacion.md"
  "$ROOT/docs/implementacion-del-sistema.md"
  "$ROOT/docs/investigacion-simulada.md"
  "$ROOT/docs/analisis-del-sistema.md"
  "$ROOT/docs/especificacion-requisitos.md"
  "$ROOT/docs/especificacion-casos-uso.md"
  "$ROOT/docs/arquitectura-y-datos.md"
  "$ROOT/docs/prototipo-interfaz.md"
  "$ROOT/docs/score-socio.md"
  "$ROOT/docs/especificacion-score-socio.md"
  "$ROOT/docs/riesgos-seguridad-calidad.md"
  "$ROOT/docs/plan-pruebas.md"
  "$ROOT/docs/matriz-trazabilidad.md"
  "$ROOT/docs/glosario.md"
  "$ROOT/docs/referencia-idecoop-y-marco-regulatorio.md"
)

: > "$MASTER"
for document in "${documents[@]}"; do
  cat "$document" >> "$MASTER"
  printf '\n\n' >> "$MASTER"
done

pandoc "$MASTER" \
  --from=gfm+yaml_metadata_block \
  --standalone \
  --toc \
  --toc-depth=3 \
  --resource-path="$ROOT:$ROOT/docs:$BUILD_DIR" \
  --css="$ROOT/docs/pdf.css" \
  --pdf-engine=weasyprint \
  --output="$DIST_DIR/orcodom-trabajo-final.pdf"

printf 'Documento generado: %s\n' "$DIST_DIR/orcodom-trabajo-final.pdf"