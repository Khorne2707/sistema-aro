import docx
from docx import Document
from docx.shared import Pt, Cm, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH, WD_TAB_ALIGNMENT, WD_TAB_LEADER
from docx.enum.style import WD_STYLE_TYPE
from docx.oxml.ns import qn
from docx.oxml import OxmlElement

NAVY = RGBColor(0x0A, 0x0A, 0x0A)
ACCENT = RGBColor(0x4A, 0x54, 0xA8)
MUTED = RGBColor(0x55, 0x55, 0x55)
BODY_FONT = "Calibri"

doc = Document()

# ---- base styles ----
normal = doc.styles["Normal"]
normal.font.name = BODY_FONT
normal.font.size = Pt(11)
normal.font.color.rgb = RGBColor(0x1A, 0x1A, 0x1A)
normal.paragraph_format.space_after = Pt(8)
normal.paragraph_format.line_spacing = 1.25

for section in doc.sections:
    section.left_margin = Cm(2.2)
    section.right_margin = Cm(2.2)
    section.top_margin = Cm(2.0)
    section.bottom_margin = Cm(2.0)

h1 = doc.styles["Heading 1"]
h1.font.name = BODY_FONT
h1.font.size = Pt(15)
h1.font.bold = True
h1.font.color.rgb = NAVY
h1.paragraph_format.space_before = Pt(20)
h1.paragraph_format.space_after = Pt(8)

h2 = doc.styles["Heading 2"]
h2.font.name = BODY_FONT
h2.font.size = Pt(12.5)
h2.font.bold = True
h2.font.color.rgb = NAVY
h2.paragraph_format.space_before = Pt(12)
h2.paragraph_format.space_after = Pt(4)

# custom "Note" style
note_style = doc.styles.add_style("NoteBox", WD_STYLE_TYPE.PARAGRAPH)
note_style.base_style = doc.styles["Normal"]
note_style.font.size = Pt(10.5)
note_style.font.color.rgb = RGBColor(0x33, 0x33, 0x33)
note_style.paragraph_format.left_indent = Cm(0.4)
note_style.paragraph_format.space_before = Pt(6)
note_style.paragraph_format.space_after = Pt(10)


def add_left_border(paragraph, color="4A54A8", size=18):
    pPr = paragraph._p.get_or_add_pPr()
    pBdr = OxmlElement("w:pBdr")
    left = OxmlElement("w:left")
    left.set(qn("w:val"), "single")
    left.set(qn("w:sz"), str(size))
    left.set(qn("w:space"), "8")
    left.set(qn("w:color"), color)
    pBdr.append(left)
    pPr.append(pBdr)


def add_bottom_border(paragraph, color="0A0A0A", size=12):
    pPr = paragraph._p.get_or_add_pPr()
    pBdr = OxmlElement("w:pBdr")
    bottom = OxmlElement("w:bottom")
    bottom.set(qn("w:val"), "single")
    bottom.set(qn("w:sz"), str(size))
    bottom.set(qn("w:space"), "6")
    bottom.set(qn("w:color"), color)
    pBdr.append(bottom)
    pPr.append(pBdr)


def note(text):
    p = doc.add_paragraph(style="NoteBox")
    add_left_border(p)
    p.add_run(text)


def body(text, justify=True):
    p = doc.add_paragraph(text)
    if justify:
        p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
    return p


def bullet(text):
    doc.add_paragraph(text, style="List Bullet")


def numbered(text):
    doc.add_paragraph(text, style="List Number")


def add_table(rows, header=True):
    table = doc.add_table(rows=0, cols=len(rows[0]))
    table.style = "Light Grid Accent 1"
    for i, row in enumerate(rows):
        tr = table.add_row()
        cells = tr.cells
        for j, val in enumerate(row):
            cells[j].text = val
            for p in cells[j].paragraphs:
                for r in p.runs:
                    r.font.size = Pt(10)
                    r.font.bold = header and i == 0
        trPr = tr._tr.get_or_add_trPr()
        cant_split = OxmlElement("w:cantSplit")
        trPr.append(cant_split)
        if header and i == 0:
            tbl_header = OxmlElement("w:tblHeader")
            trPr.append(tbl_header)
    doc.add_paragraph()


# ================= COVER PAGE =================
for _ in range(4):
    doc.add_paragraph()

p = doc.add_paragraph()
p.alignment = WD_ALIGN_PARAGRAPH.CENTER
run = p.add_run("ARO AUTOMATIZACIÓN DE NEGOCIOS")
run.font.size = Pt(11)
run.font.bold = True
run.font.color.rgb = ACCENT
p.paragraph_format.space_after = Pt(30)

p = doc.add_paragraph()
p.alignment = WD_ALIGN_PARAGRAPH.CENTER
run = p.add_run("Sistema ARO")
run.font.size = Pt(32)
run.font.bold = True
run.font.color.rgb = NAVY
p.paragraph_format.space_after = Pt(4)

p = doc.add_paragraph()
p.alignment = WD_ALIGN_PARAGRAPH.CENTER
run = p.add_run("Manual de Usuario")
run.font.size = Pt(16)
run.font.color.rgb = MUTED
p.paragraph_format.space_after = Pt(40)

p = doc.add_paragraph()
p.alignment = WD_ALIGN_PARAGRAPH.CENTER
add_bottom_border(p, color="4A54A8", size=16)
p.paragraph_format.space_after = Pt(40)
run = p.add_run(" ")

p = doc.add_paragraph()
p.alignment = WD_ALIGN_PARAGRAPH.CENTER
run = p.add_run("Documento de referencia para clientes\nVersión 1.0 · Agosto de 2026")
run.font.size = Pt(10.5)
run.font.color.rgb = MUTED

doc.add_page_break()

# ================= TABLE OF CONTENTS =================
doc.add_heading("Índice", level=1)

toc_items = [
    "1. Bienvenida", "2. ¿Qué es Sistema ARO?", "3. Primeros pasos",
    "4. Empresas y Contactos", "5. Negocios", "6. Propuestas", "7. Campañas",
    "8. Mensajes Automáticos", "9. Empleados Digitales (Inteligencia Artificial)",
    "10. Bandeja de Mensajes", "11. Reportes", "12. Seguridad de tu cuenta",
    "13. Roles dentro de tu empresa", "14. Glosario", "15. Contacto y soporte",
]
for item in toc_items:
    p = doc.add_paragraph()
    p.paragraph_format.tab_stops.add_tab_stop(Cm(16.5), WD_TAB_ALIGNMENT.RIGHT, WD_TAB_LEADER.DOTS)
    p.add_run(item)

doc.add_page_break()

# ================= 1. BIENVENIDA =================
doc.add_heading("1. Bienvenida", level=1)
body(
    "Gracias por confiar en ARO Automatización de Negocios. Este manual te guía paso a paso por "
    "Sistema ARO, la plataforma donde organizarás a tus clientes, tus ventas y tus mensajes desde un "
    "solo lugar. Tus datos de acceso (usuario y contraseña) se te compartieron por separado, en un "
    "correo o mensaje dedicado — este documento es tu referencia para usar el sistema una vez que "
    "hayas iniciado sesión."
)

# ================= 2. QUE ES =================
doc.add_heading("2. ¿Qué es Sistema ARO?", level=1)
body(
    "Sistema ARO es una plataforma de suscripción para negocios. En un solo lugar, tu empresa puede "
    "organizar a sus clientes y prospectos, dar seguimiento a sus ventas, generar propuestas "
    "comerciales, planear campañas de anuncios, responder mensajes de redes sociales de forma "
    "automática, y usar asistentes de inteligencia artificial que ayudan con tareas repetitivas."
)

# ================= 3. PRIMEROS PASOS =================
doc.add_heading("3. Primeros pasos", level=1)
numbered("Entra a la dirección del sistema que se te compartió, con el usuario (tu correo) y la contraseña que recibiste.")
numbered("Por seguridad, te recomendamos activar la verificación en dos pasos o una llave de acceso desde tu Perfil apenas entres (ver sección 12).")
numbered("Si tu empresa apenas está empezando su prueba gratuita, tendrás 14 días para explorar el sistema antes de que se active el cobro.")
numbered("Si trabajas en equipo, quien administra tu empresa puede darle acceso a tus compañeros desde “Configuración de la Empresa”.")

# ================= 4. EMPRESAS Y CONTACTOS =================
doc.add_heading("4. Empresas y Contactos", level=1)
body(
    "Es el directorio central de con quién estás hablando. Empresas registra los negocios con los que "
    "trabajas (nombre, RFC, giro, notas) — es opcional, un contacto puede existir sin estar ligado a una "
    "empresa. Contactos registra a las personas específicas: nombre, correo, teléfono y de dónde llegaron."
)
body(
    "Cada contacto tiene un estado de seguimiento — Nuevo prospecto, Sin contestar, o En proceso de "
    "venta — que se cambia directamente desde la lista, sin necesidad de abrir su ficha. Cambiar el "
    "estado puede disparar automáticamente un mensaje configurado para ese momento (ver sección 8)."
)

# ================= 5. NEGOCIOS =================
doc.add_heading("5. Negocios", level=1)
body(
    "Cada oportunidad de venta se organiza en etapas, desde “Nuevo” hasta “Ganado” o "
    "“Perdido”. Tu empresa recibió automáticamente un flujo de seis etapas al registrarse: "
    "Nuevo, Contactado, Propuesta enviada, Negociación, Ganado, Perdido."
)
body(
    "Dentro de la ficha de cada contacto también puedes agendar seguimientos (llamadas, correos, "
    "mensajes de WhatsApp o notas) con fecha límite, y marcarlos como completados. Esto evita que un "
    "prospecto se quede sin atención."
)

# ================= 6. PROPUESTAS =================
doc.add_heading("6. Propuestas", level=1)
body(
    "Desde la ficha de un contacto puedes crear una propuesta comercial de dos formas: escribirla desde "
    "cero, o pedirle a la inteligencia artificial que genere un primer borrador a partir de una breve "
    "descripción de lo que quieres ofrecer. Cada propuesta se puede editar, marcar como enviada, "
    "aceptada o rechazada, y descargar como PDF con un diseño listo para enviar a tu cliente."
)

# ================= 7. CAMPAÑAS =================
doc.add_heading("7. Campañas", level=1)
body(
    "Un espacio para planear campañas de anuncios (WhatsApp, Meta, Google, u otro canal): nombre, "
    "objetivo, presupuesto, fechas, y el copy del anuncio, que también se puede redactar con "
    "inteligencia artificial."
)
note(
    "Este módulo es un planeador: no publica el anuncio directamente en Meta o Google Ads. Deja el "
    "copy y el plan listos para que tu equipo los use donde publique sus anuncios."
)

# ================= 8. MENSAJES AUTOMATICOS =================
doc.add_heading("8. Mensajes Automáticos", level=1)
body(
    "Plantillas de WhatsApp que se envían solas cuando ocurre un evento: en cuanto entra un contacto "
    "nuevo, o en cuanto un contacto cambia a un estado de seguimiento específico. Puedes configurar que "
    "un mensaje se repita cada cierta cantidad de días mientras el contacto siga en ese estado. El "
    "texto también se puede redactar con inteligencia artificial."
)

# ================= 9. EMPLEADOS DIGITALES =================
doc.add_heading("9. Empleados Digitales (Inteligencia Artificial)", level=1)
body("Son asistentes de inteligencia artificial dedicados a tareas específicas de tu negocio:")
add_table([
    ["Asistente", "Qué hace"],
    ["Redactor de Plantillas", "Genera el texto de un mensaje automático a partir de un objetivo breve."],
    ["Redactor de Propuestas", "Genera el primer borrador completo de una propuesta comercial."],
    ["Redactor de Anuncios", "Genera el copy de un anuncio para tus Campañas."],
    ["Chatbot Automático", "Responde mensajes entrantes imitando el tono real de tu equipo, y deja la conversación para que la tome una persona cuando no está seguro de la respuesta."],
])
body(
    "Desde la pantalla “Empleados Digitales” del menú puedes editar directamente las "
    "instrucciones de cada asistente — su tono, sus reglas, o cualquier información de tu negocio que "
    "siempre deba tener presente — y ver sus últimas respuestas generadas."
)

# ================= 10. BANDEJA =================
doc.add_heading("10. Bandeja de Mensajes", level=1)
body(
    "Un espacio para leer y responder, desde un solo lugar, los mensajes que lleguen por WhatsApp, "
    "Instagram o Facebook Messenger. Cuando llega un mensaje nuevo sin responder, aparece un aviso "
    "visible en el menú de navegación."
)

# ================= 11. REPORTES =================
doc.add_heading("11. Reportes", level=1)
body(
    "Una pantalla de números clave para tomar decisiones: negocios abiertos, ganados o perdidos y su "
    "valor; seguimientos pendientes o vencidos; propuestas enviadas y su tasa de aceptación; y tareas "
    "ejecutadas por los Empleados Digitales. Se puede exportar a PDF."
)

# ================= 12. SEGURIDAD =================
doc.add_heading("12. Seguridad de tu cuenta", level=1)
body("Desde tu Perfil puedes activar dos capas adicionales de protección, sin costo:")
bullet("Verificación en dos pasos: usa Google Authenticator (o cualquier app similar) para pedir un código además de tu contraseña al iniciar sesión.")
bullet("Llaves de acceso: inicia sesión con Touch ID, Face ID, Windows Hello, o una llave de seguridad física, en vez de escribir tu contraseña.")
body("Te recomendamos activar al menos una de las dos.")

# ================= 13. ROLES =================
doc.add_heading("13. Roles dentro de tu empresa", level=1)
add_table([
    ["Rol", "Puede hacer"],
    ["Propietario", "Controla la suscripción, crea cuentas nuevas para su equipo, y puede quitar miembros."],
    ["Miembros", "Ven y usan la misma información que el propietario."],
])

# ================= 14. GLOSARIO =================
doc.add_heading("14. Glosario", level=1)
add_table([
    ["Término", "Significado"],
    ["Empresa", "El espacio privado de tu negocio dentro del sistema."],
    ["Prueba gratuita", "Los primeros 14 días después de registrarte, sin costo."],
    ["Empleado Digital", "Un asistente de inteligencia artificial configurado para una tarea específica."],
    ["Pipeline", "El flujo de etapas por las que pasa una venta."],
    ["Estado de seguimiento", "La etiqueta (Nuevo prospecto, Sin contestar, En proceso de venta) que dispara los mensajes automáticos de un contacto."],
    ["Llave de acceso", "Forma de iniciar sesión sin contraseña, usando Touch ID, Face ID, Windows Hello o una llave física."],
])

# ================= 15. CONTACTO =================
doc.add_heading("15. Contacto y soporte", level=1)
body(
    "Si tienes dudas sobre el uso del sistema, o encuentras algo que no funciona como esperabas, "
    "contáctanos directamente — estamos dando seguimiento cercano durante esta primera etapa de uso."
)

# footer note
p = doc.add_paragraph()
p.paragraph_format.space_before = Pt(24)
run = p.add_run(
    "Sistema ARO · ARO Automatización de Negocios · Este documento es de uso interno para clientes de "
    "Sistema ARO. Versión 1.0, agosto de 2026."
)
run.font.size = Pt(8.5)
run.font.color.rgb = MUTED

doc.save("Sistema ARO - Manual de Usuario.docx")
print("OK")
