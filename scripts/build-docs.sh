#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
BUILD_DIR="$ROOT/.build"
DIST_DIR="$ROOT/dist"
MASTER="$BUILD_DIR/orcodom-trabajo-final.md"
RAW_PDF="$BUILD_DIR/orcodom-trabajo-final.raw.pdf"

for command_name in plantuml pandoc weasyprint python3; do
  if ! command -v "$command_name" >/dev/null 2>&1; then
    printf 'Falta la herramienta requerida: %s\n' "$command_name" >&2
    exit 1
  fi
done

if ! python3 -c 'import pypdf' >/dev/null 2>&1; then
  printf 'Falta pypdf: ejecuta python3 -m pip install -r scripts/requirements-docs.txt\n' >&2
  exit 1
fi

mkdir -p "$BUILD_DIR" "$DIST_DIR"

diagrams=(
  "$ROOT"/diagrams/general/*.puml "$ROOT"/diagrams/score/*.puml \
  "$ROOT"/diagrams/use-cases/*.puml "$ROOT"/diagrams/sequences/*.puml
)
plantuml -charset UTF-8 -failfast2 -tpng "${diagrams[@]}"
plantuml -charset UTF-8 -failfast2 -tsvg "${diagrams[@]}"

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
  "$ROOT/docs/diccionario-de-datos.md"
  "$ROOT/docs/prototipo-interfaz.md"
  "$ROOT/docs/score-socio.md"
  "$ROOT/docs/especificacion-score-socio.md"
  "$ROOT/docs/riesgos-seguridad-calidad.md"
  "$ROOT/docs/plan-pruebas.md"
  "$ROOT/docs/matriz-trazabilidad.md"
  "$ROOT/docs/glosario.md"
  "$ROOT/docs/referencia-idecoop-y-marco-regulatorio.md"
  "$ROOT/docs/anexo-diagramas-uml.md"
)

: > "$MASTER"
for document in "${documents[@]}"; do
  chapter="${document##*/}"
  if [[ "$chapter" = "documento-maestro.md" ]]; then
    cat "$document" >> "$MASTER"
  else
    awk -v id="${chapter%.md}" '
      !found && /^# / { $0 = $0 " {#" id "}"; found = 1 }
      { print }
      END { if (!found) exit 1 }
    ' "$document" >> "$MASTER"
  fi
  printf '\n\n' >> "$MASTER"
done

pandoc "$MASTER" \
  --from=gfm+yaml_metadata_block+implicit_figures+attributes \
  --standalone \
  --toc \
  --toc-depth=3 \
  --lua-filter="$ROOT/scripts/report-links.lua" \
  --resource-path="$ROOT:$ROOT/docs:$BUILD_DIR" \
  --css="$ROOT/docs/pdf.css" \
  --pdf-engine=weasyprint \
  --output="$RAW_PDF"

python3 "$ROOT/scripts/report-pdf-links.py" "$RAW_PDF" "$DIST_DIR/orcodom-trabajo-final.pdf"
printf 'Documento generado: %s\n' "$DIST_DIR/orcodom-trabajo-final.pdf"