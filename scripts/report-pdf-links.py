import argparse

from pypdf import PdfReader, PdfWriter
from pypdf.generic import ArrayObject, DictionaryObject, NameObject, RectangleObject


def write_report(source, output):
    original = PdfReader(source)
    pdf = PdfWriter(clone_from=original)
    pdf.pdf_header = original.pdf_header
    destinations = pdf.named_destinations
    for number, page in enumerate(pdf.pages, start=1):
        for reference in page.get("/Annots", []):
            link = reference.get_object()
            if link.get("/Subtype") != "/Link":
                continue

            # WeasyPrint can write link corners in top-left / bottom-right order.
            x0, y0, x1, y1 = link["/Rect"]
            link[NameObject("/Rect")] = RectangleObject(
                (min(x0, x1), min(y0, y1), max(x0, x1), max(y0, y1))
            )

            action = link.get("/A", DictionaryObject()).get_object()
            target = link.get("/Dest")
            if target is None and action.get("/S") == "/GoTo":
                target = action["/D"]
            if target is None:
                continue

            if not isinstance(target, ArrayObject):
                named = destinations.get(str(target))
                if named is None:
                    raise ValueError(f"Destino de PDF inexistente en la página {number}: {target}")
                target = named.dest_array

            # Use explicit page destinations for viewers that do not resolve named links.
            action[NameObject("/S")] = NameObject("/GoTo")
            action[NameObject("/D")] = target
            link[NameObject("/A")] = action
            link.pop("/Dest", None)

    pdf.write(output)


if __name__ == "__main__":
    parser = argparse.ArgumentParser(description="Normaliza los enlaces del informe para visores PDF.")
    parser.add_argument("source")
    parser.add_argument("output")
    args = parser.parse_args()
    write_report(args.source, args.output)
