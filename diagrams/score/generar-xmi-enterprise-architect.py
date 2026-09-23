#!/usr/bin/env python3
"""Genera el diagrama de casos de uso del score en XMI de Enterprise Architect."""

from __future__ import annotations

from dataclasses import dataclass
from datetime import datetime
from pathlib import Path
from xml.etree.ElementTree import Element, ElementTree, SubElement, indent, register_namespace


UML_NAMESPACE = "omg.org/UML1.3"
OUTPUT = Path(__file__).with_name("casos-uso-score-enterprise-architect.xmi")
PACKAGE_ID = "EAPK_5A7B9C10_1D2E_4F30_8A4B_5C6D7E8F9012"
MODEL_ID = "MX_EAID_5A7B9C10_1D2E_4F30_8A4B_5C6D7E8F9012"
DIAGRAM_ID = "EAID_D1000000_0000_4000_8000_000000000001"
CREATED = "2026-09-23 12:00:00"


@dataclass(frozen=True)
class Node:
    key: str
    name: str
    kind: str
    local_id: int
    geometry: str

    @property
    def xmi_id(self) -> str:
        return f"EAID_{self.key}"


@dataclass(frozen=True)
class Connector:
    key: str
    source: str
    target: str
    kind: str
    local_id: int

    @property
    def xmi_id(self) -> str:
        return f"EAID_{self.key}"


NODES = [
    Node("A1000000_0000_4000_8000_000000000001", "Socio", "Actor", 1, "Left=30;Top=120;Right=100;Bottom=215;"),
    Node("A1000000_0000_4000_8000_000000000002", "Empleado autorizado", "Actor", 2, "Left=30;Top=390;Right=115;Bottom=485;"),
    Node("A1000000_0000_4000_8000_000000000003", "Analista de crédito", "Actor", 3, "Left=30;Top=535;Right=115;Bottom=630;"),
    Node("A1000000_0000_4000_8000_000000000004", "Asesor del socio", "Actor", 4, "Left=30;Top=675;Right=115;Bottom=770;"),
    Node("A1000000_0000_4000_8000_000000000005", "Auditor", "Actor", 5, "Left=30;Top=820;Right=100;Bottom=915;"),
    Node("A1000000_0000_4000_8000_000000000006", "Administrador de la plataforma", "Actor", 6, "Left=30;Top=970;Right=130;Bottom=1065;"),
    Node("A1000000_0000_4000_8000_000000000007", "Entidad externa acreditada (fase futura)", "Actor", 7, "Left=1080;Top=850;Right=1190;Bottom=955;"),
    Node("B2000000_0000_4000_8000_000000000001", "Consultar score propio", "UseCase", 8, "Left=245;Top=90;Right=480;Bottom=160;"),
    Node("B2000000_0000_4000_8000_000000000002", "Ver factores y recomendaciones", "UseCase", 9, "Left=650;Top=100;Right=930;Bottom=175;"),
    Node("B2000000_0000_4000_8000_000000000003", "Solicitar corrección de datos", "UseCase", 10, "Left=245;Top=210;Right=480;Bottom=285;"),
    Node("B2000000_0000_4000_8000_000000000004", "Consultar score de un socio", "UseCase", 11, "Left=245;Top=390;Right=480;Bottom=465;"),
    Node("B2000000_0000_4000_8000_000000000005", "Usar score en evaluación de crédito", "UseCase", 12, "Left=650;Top=345;Right=930;Bottom=425;"),
    Node("B2000000_0000_4000_8000_000000000006", "Asesorar al socio", "UseCase", 13, "Left=650;Top=480;Right=930;Bottom=550;"),
    Node("B2000000_0000_4000_8000_000000000007", "Calcular o recalcular el score", "UseCase", 14, "Left=245;Top=630;Right=500;Bottom=705;"),
    Node("B2000000_0000_4000_8000_000000000008", "Consolidar indicadores autorizados", "UseCase", 15, "Left=650;Top=625;Right=930;Bottom=705;"),
    Node("B2000000_0000_4000_8000_000000000009", "Auditar consultas, cálculos y decisiones", "UseCase", 16, "Left=245;Top=800;Right=525;Bottom=880;"),
    Node("B2000000_0000_4000_8000_000000000010", "Gestionar versiones del modelo", "UseCase", 17, "Left=245;Top=980;Right=500;Bottom=1055;"),
    Node("B2000000_0000_4000_8000_000000000011", "Autorizar consulta externa", "UseCase", 18, "Left=650;Top=790;Right=930;Bottom=860;"),
    Node("B2000000_0000_4000_8000_000000000012", "Emitir certificado verificable", "UseCase", 19, "Left=650;Top=900;Right=930;Bottom=970;"),
    Node("B2000000_0000_4000_8000_000000000013", "Consultar score mediante API", "UseCase", 20, "Left=650;Top=1010;Right=930;Bottom=1080;"),
]

CONNECTORS = [
    Connector("C3000000_0000_4000_8000_000000000001", "A1000000_0000_4000_8000_000000000001", "B2000000_0000_4000_8000_000000000001", "Association", 1),
    Connector("C3000000_0000_4000_8000_000000000002", "A1000000_0000_4000_8000_000000000001", "B2000000_0000_4000_8000_000000000002", "Association", 2),
    Connector("C3000000_0000_4000_8000_000000000003", "A1000000_0000_4000_8000_000000000001", "B2000000_0000_4000_8000_000000000003", "Association", 3),
    Connector("C3000000_0000_4000_8000_000000000004", "A1000000_0000_4000_8000_000000000001", "B2000000_0000_4000_8000_000000000011", "Association", 4),
    Connector("C3000000_0000_4000_8000_000000000005", "A1000000_0000_4000_8000_000000000001", "B2000000_0000_4000_8000_000000000012", "Association", 5),
    Connector("C3000000_0000_4000_8000_000000000006", "A1000000_0000_4000_8000_000000000002", "B2000000_0000_4000_8000_000000000004", "Association", 6),
    Connector("C3000000_0000_4000_8000_000000000007", "A1000000_0000_4000_8000_000000000003", "B2000000_0000_4000_8000_000000000005", "Association", 7),
    Connector("C3000000_0000_4000_8000_000000000008", "A1000000_0000_4000_8000_000000000004", "B2000000_0000_4000_8000_000000000006", "Association", 8),
    Connector("C3000000_0000_4000_8000_000000000009", "A1000000_0000_4000_8000_000000000005", "B2000000_0000_4000_8000_000000000009", "Association", 9),
    Connector("C3000000_0000_4000_8000_000000000010", "A1000000_0000_4000_8000_000000000006", "B2000000_0000_4000_8000_000000000007", "Association", 10),
    Connector("C3000000_0000_4000_8000_000000000011", "A1000000_0000_4000_8000_000000000006", "B2000000_0000_4000_8000_000000000010", "Association", 11),
    Connector("C3000000_0000_4000_8000_000000000012", "A1000000_0000_4000_8000_000000000007", "B2000000_0000_4000_8000_000000000013", "Association", 12),
    Connector("C3000000_0000_4000_8000_000000000013", "A1000000_0000_4000_8000_000000000003", "A1000000_0000_4000_8000_000000000002", "Generalization", 13),
    Connector("C3000000_0000_4000_8000_000000000014", "A1000000_0000_4000_8000_000000000004", "A1000000_0000_4000_8000_000000000002", "Generalization", 14),
    Connector("C3000000_0000_4000_8000_000000000015", "B2000000_0000_4000_8000_000000000001", "B2000000_0000_4000_8000_000000000002", "Include", 15),
    Connector("C3000000_0000_4000_8000_000000000016", "B2000000_0000_4000_8000_000000000004", "B2000000_0000_4000_8000_000000000002", "Include", 16),
    Connector("C3000000_0000_4000_8000_000000000017", "B2000000_0000_4000_8000_000000000005", "B2000000_0000_4000_8000_000000000004", "Include", 17),
    Connector("C3000000_0000_4000_8000_000000000018", "B2000000_0000_4000_8000_000000000006", "B2000000_0000_4000_8000_000000000004", "Include", 18),
    Connector("C3000000_0000_4000_8000_000000000019", "B2000000_0000_4000_8000_000000000007", "B2000000_0000_4000_8000_000000000008", "Include", 19),
    Connector("C3000000_0000_4000_8000_000000000020", "B2000000_0000_4000_8000_000000000013", "B2000000_0000_4000_8000_000000000011", "Include", 20),
]


def tagged_values(parent: Element, values: dict[str, str]) -> None:
    container = SubElement(parent, f"{{{UML_NAMESPACE}}}ModelElement.taggedValue")
    for tag, value in values.items():
        SubElement(container, f"{{{UML_NAMESPACE}}}TaggedValue", {"tag": tag, "value": value})


def add_node(parent: Element, node: Node) -> None:
    element = SubElement(
        parent,
        f"{{{UML_NAMESPACE}}}{node.kind}",
        {
            "name": node.name,
            "xmi.id": node.xmi_id,
            "visibility": "public",
            "namespace": PACKAGE_ID,
            "isRoot": "false",
            "isLeaf": "false",
            "isAbstract": "false",
        },
    )
    tagged_values(
        element,
        {
            "isSpecification": "false",
            "ea_stype": node.kind,
            "ea_ntype": "0",
            "version": "1.0",
            "isActive": "false",
            "package": PACKAGE_ID,
            "date_created": CREATED,
            "date_modified": CREATED,
            "gentype": "<none>",
            "tagged": "0",
            "package_name": "Score financiero del socio",
            "phase": "1.0",
            "author": "Equipo ORCODOM",
            "complexity": "1",
            "status": "Proposed",
            "tpos": str(node.local_id),
            "ea_localid": str(node.local_id),
            "ea_eleType": "element",
            "style": "BackColor=-1;BorderColor=-1;BorderWidth=-1;FontColor=-1;VSwimLanes=1;HSwimLanes=1;BorderStyle=0;",
        },
    )


def association_end(parent: Element, node: Node, end: str, navigable: str) -> None:
    association_end_element = SubElement(
        parent,
        f"{{{UML_NAMESPACE}}}AssociationEnd",
        {
            "visibility": "public",
            "aggregation": "none",
            "isOrdered": "false",
            "targetScope": "instance",
            "changeable": "none",
            "isNavigable": navigable,
            "type": node.xmi_id,
        },
    )
    style_name = "sourcestyle" if end == "source" else "deststyle"
    tagged_values(
        association_end_element,
        {
            "containment": "Unspecified",
            style_name: f"Union=0;Derived=0;AllowDuplicates=0;Owned=0;Navigable={'Non-Navigable' if navigable == 'false' else 'Unspecified'};",
            "ea_end": end,
        },
    )


def add_connector(parent: Element, connector: Connector, nodes: dict[str, Node]) -> None:
    source = nodes[connector.source]
    target = nodes[connector.target]
    if connector.kind == "Generalization":
        element = SubElement(
            parent,
            f"{{{UML_NAMESPACE}}}Generalization",
            {
                "subtype": source.xmi_id,
                "supertype": target.xmi_id,
                "xmi.id": connector.xmi_id,
                "visibility": "public",
            },
        )
        tagged_values(
            element,
            {
                "style": "3",
                "ea_type": "Generalization",
                "direction": "Source -> Destination",
                "linemode": "3",
                "linecolor": "-1",
                "linewidth": "0",
                "seqno": "0",
                "headStyle": "0",
                "lineStyle": "0",
                "ea_localid": str(connector.local_id),
                "ea_sourceName": source.name,
                "ea_targetName": target.name,
                "ea_sourceType": source.kind,
                "ea_targetType": target.kind,
                "ea_sourceID": str(source.local_id),
                "ea_targetID": str(target.local_id),
                "virtualInheritance": "0",
            },
        )
        return

    element = SubElement(
        parent,
        f"{{{UML_NAMESPACE}}}Association",
        {
            "xmi.id": connector.xmi_id,
            "visibility": "public",
            "isRoot": "false",
            "isLeaf": "false",
            "isAbstract": "false",
        },
    )
    if connector.kind == "Include":
        stereotype_container = SubElement(element, f"{{{UML_NAMESPACE}}}ModelElement.stereotype")
        SubElement(stereotype_container, f"{{{UML_NAMESPACE}}}Stereotype", {"name": "include"})
    tagged_values(
        element,
        {
            "style": "3",
            "ea_type": "UseCase" if connector.kind == "Include" else "Association",
            "direction": "Source -> Destination" if connector.kind == "Include" else "Unspecified",
            "linemode": "3",
            "linecolor": "-1",
            "linewidth": "0",
            "seqno": "0",
            **({"subtype": "Includes", "stereotype": "include", "mb": "«include»"} if connector.kind == "Include" else {}),
            "headStyle": "0",
            "lineStyle": "0",
            "ea_localid": str(connector.local_id),
            "ea_sourceName": source.name,
            "ea_targetName": target.name,
            "ea_sourceType": source.kind,
            "ea_targetType": target.kind,
            "ea_sourceID": str(source.local_id),
            "ea_targetID": str(target.local_id),
            "virtualInheritance": "0",
        },
    )
    connection = SubElement(element, f"{{{UML_NAMESPACE}}}Association.connection")
    association_end(connection, source, "source", "false" if connector.kind == "Include" else "true")
    association_end(connection, target, "target", "true" if connector.kind == "Include" else "true")


def build_xmi() -> Element:
    register_namespace("UML", UML_NAMESPACE)
    root = Element("XMI", {"xmi.version": "1.1", "timestamp": CREATED})
    header = SubElement(root, "XMI.header")
    documentation = SubElement(header, "XMI.documentation")
    SubElement(documentation, "XMI.exporter").text = "Enterprise Architect"
    SubElement(documentation, "XMI.exporterVersion").text = "2.5"

    content = SubElement(root, "XMI.content")
    model = SubElement(content, f"{{{UML_NAMESPACE}}}Model", {"name": "EA Model", "xmi.id": MODEL_ID})
    model_owned = SubElement(model, f"{{{UML_NAMESPACE}}}Namespace.ownedElement")
    SubElement(
        model_owned,
        f"{{{UML_NAMESPACE}}}Class",
        {
            "name": "EARootClass",
            "xmi.id": "EAID_11111111_5487_4080_A7F4_41526CB0AA00",
            "isRoot": "true",
            "isLeaf": "false",
            "isAbstract": "false",
        },
    )
    package = SubElement(
        model_owned,
        f"{{{UML_NAMESPACE}}}Package",
        {
            "name": "Score financiero del socio",
            "xmi.id": PACKAGE_ID,
            "isRoot": "false",
            "isLeaf": "false",
            "isAbstract": "false",
            "visibility": "public",
        },
    )
    tagged_values(
        package,
        {
            "created": CREATED,
            "modified": CREATED,
            "iscontrolled": "FALSE",
            "version": "1.0",
            "isprotected": "FALSE",
            "usedtd": "FALSE",
            "logxml": "FALSE",
            "phase": "1.0",
            "status": "Proposed",
            "author": "Equipo ORCODOM",
            "complexity": "1",
            "ea_stype": "Public",
            "tpos": "1",
            "gentype": "Java",
        },
    )
    package_owned = SubElement(package, f"{{{UML_NAMESPACE}}}Namespace.ownedElement")
    for node in NODES:
        add_node(package_owned, node)

    nodes_by_key = {node.key: node for node in NODES}
    for connector in CONNECTORS:
        add_connector(package_owned, connector, nodes_by_key)

    diagram = SubElement(
        content,
        f"{{{UML_NAMESPACE}}}Diagram",
        {
            "name": "ORCODOM - Casos de uso del score financiero",
            "xmi.id": DIAGRAM_ID,
            "diagramType": "UseCaseDiagram",
            "owner": PACKAGE_ID,
            "toolName": "Enterprise Architect 2.5",
        },
    )
    tagged_values(
        diagram,
        {
            "documentation": "Diagrama de casos de uso del score financiero consolidado de ORCODOM.",
            "version": "1.0",
            "author": "Equipo ORCODOM",
            "created_date": CREATED,
            "modified_date": CREATED,
            "package": PACKAGE_ID,
            "type": "Use Case",
            "swimlanes": "locked=false;orientation=0;width=0;inbar=false;names=false;color=-1;bold=false;",
            "matrixitems": "locked=false;matrixactive=false;swimlanesactive=false;kanbanactive=false;width=1;clrLine=0;",
            "ea_localid": "1",
            "EAStyle": "ShowPrivate=1;ShowProtected=1;ShowPublic=1;HideRelationships=0;Locked=0;Border=1;PackageContents=1;Orientation=L;Zoom=85;ShowDetails=0;ShowTags=0;ShowIcons=1;ConnectorNotation=UML 2.1;ShowShape=1;",
            "styleex": "ExcludeRTF=0;HideQuals=0;AttPkg=1;SuppressFOC=1;MatrixActive=0;SwimlanesActive=0;KanbanActive=0;TConnectorNotation=UML 2.1;ShowNotes=0;",
        },
    )
    diagram_elements = SubElement(diagram, f"{{{UML_NAMESPACE}}}Diagram.element")
    for sequence, node in enumerate(NODES, start=1):
        SubElement(
            diagram_elements,
            f"{{{UML_NAMESPACE}}}DiagramElement",
            {
                "geometry": node.geometry,
                "subject": node.xmi_id,
                "seqno": str(sequence),
                "style": f"DUID={node.key[-8:]};",
            },
        )
    connector_geometry = "SX=0;SY=0;EX=0;EY=0;EDGE=2;$LLB=;LLT=;LMT=;LMB=;LRT=;LRB=;IRHS=;ILHS=;Path=;"
    for connector in CONNECTORS:
        SubElement(
            diagram_elements,
            f"{{{UML_NAMESPACE}}}DiagramElement",
            {
                "geometry": connector_geometry,
                "subject": connector.xmi_id,
                "style": f"Mode=3;EOID={connector.target[-8:]};SOID={connector.source[-8:]};Color=-1;LWidth=0;Hidden=0;",
            },
        )

    SubElement(root, "XMI.difference")
    extensions = SubElement(root, "XMI.extensions", {"xmi.extender": "Enterprise Architect 2.5"})
    SubElement(extensions, "EAModel.paramSub")
    return root


def main() -> None:
    root = build_xmi()
    indent(root, space="\t")
    tree = ElementTree(root)
    tree.write(OUTPUT, encoding="windows-1252", xml_declaration=True)
    print(f"Generado: {OUTPUT}")
    print(f"Nodos: {len(NODES)}; conectores: {len(CONNECTORS)}")


if __name__ == "__main__":
    main()