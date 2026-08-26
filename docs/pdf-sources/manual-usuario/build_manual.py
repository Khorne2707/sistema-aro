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


def _base_list_number_num_id():
    for style in doc.styles.element.findall(qn("w:style")):
        if style.get(qn("w:styleId")) == "ListNumber":
            num_id_el = style.find(qn("w:pPr")).find(qn("w:numPr")).find(qn("w:numId"))
            return num_id_el.get(qn("w:val"))
    return None


def _abstract_num_id_for(num_id):
    for num in doc.part.numbering_part.element.findall(qn("w:num")):
        if num.get(qn("w:numId")) == str(num_id):
            return num.find(qn("w:abstractNumId")).get(qn("w:val"))
    return None


_num_id_counter = {}


def _new_restarted_num_id():
    numbering_elem = doc.part.numbering_part.element
    if "next" not in _num_id_counter:
        existing = [int(n.get(qn("w:numId"))) for n in numbering_elem.findall(qn("w:num"))]
        _num_id_counter["next"] = max(existing) + 1
    new_id = _num_id_counter["next"]
    _num_id_counter["next"] += 1

    abstract_id = _abstract_num_id_for(_base_list_number_num_id())

    new_num = OxmlElement("w:num")
    new_num.set(qn("w:numId"), str(new_id))
    abstract_num_id_el = OxmlElement("w:abstractNumId")
    abstract_num_id_el.set(qn("w:val"), abstract_id)
    new_num.append(abstract_num_id_el)
    lvl_override = OxmlElement("w:lvlOverride")
    lvl_override.set(qn("w:ilvl"), "0")
    start_override = OxmlElement("w:startOverride")
    start_override.set(qn("w:val"), "1")
    lvl_override.append(start_override)
    new_num.append(lvl_override)
    numbering_elem.append(new_num)
    return new_id


def numbered_list(items):
    """A standalone numbered list that always restarts at 1, independent of any
    other numbered list elsewhere in the document (Word's 'List Number' style
    otherwise shares one continuous counter for the whole document)."""
    num_id = _new_restarted_num_id()
    for text in items:
        p = doc.add_paragraph(text, style="List Number")
        pPr = p._p.get_or_add_pPr()
        numPr = OxmlElement("w:numPr")
        ilvl = OxmlElement("w:ilvl")
        ilvl.set(qn("w:val"), "0")
        numId_el = OxmlElement("w:numId")
        numId_el.set(qn("w:val"), str(num_id))
        numPr.append(ilvl)
        numPr.append(numId_el)
        pPr.append(numPr)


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
run = p.add_run("Documento de referencia para clientes\nVersión 1.2 · Agosto de 2026")
run.font.size = Pt(10.5)
run.font.color.rgb = MUTED

doc.add_page_break()

# ================= TABLE OF CONTENTS =================
doc.add_heading("Índice", level=1)

toc_items = [
    "1. Bienvenida", "2. ¿Qué es Sistema ARO?", "3. Primeros pasos",
    "4. Empresas y Contactos", "5. Negocios", "6. Propuestas", "7. Campañas",
    "8. Meta Ads (Lead Ads)", "9. Mensajes Automáticos",
    "10. Empleados Digitales (Inteligencia Artificial)",
    "11. Bandeja de Mensajes", "12. Reportes", "13. Seguridad de tu cuenta",
    "14. Roles dentro de tu empresa", "15. Glosario", "16. Contacto y soporte",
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
numbered_list([
    "Entra a la dirección del sistema que se te compartió, con el usuario (tu correo) y la contraseña que recibiste.",
    "Por seguridad, te recomendamos activar la verificación en dos pasos o una llave de acceso desde tu Perfil apenas entres (ver sección 13).",
    "Si tu empresa apenas está empezando su prueba gratuita, tendrás 14 días para explorar el sistema antes de que se active el cobro.",
    "Si trabajas en equipo, quien administra tu empresa puede darle acceso a tus compañeros desde “Configuración de la Empresa”.",
])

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
    "estado puede disparar automáticamente un mensaje configurado para ese momento (ver sección 9)."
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

# ================= 8. META ADS (LEAD ADS) =================
doc.add_heading("8. Meta Ads (Lead Ads)", level=1)
body(
    "Si generas anuncios de “cliente potencial” (formularios instantáneos) en Facebook o Instagram, "
    "Sistema ARO puede recibir esos leads automáticamente en cuanto alguien llena el formulario: se "
    "crean como Contacto nuevo, entran a tu Pipeline de Negocios, y si tienes un Mensaje Automático "
    "configurado para “contacto nuevo”, le llega solo. Cualquier pregunta adicional del formulario "
    "(presupuesto, zona de interés, etc.) queda guardada como nota en la ficha del contacto."
)
numbered_list([
    "Entra a “Meta Ads” en el menú y da clic en “Conectar con Facebook”.",
    "Inicia sesión con la cuenta de Facebook que administra la Página de tu negocio y autoriza el acceso.",
    "Si esa cuenta administra más de una Página, elige la que quieres conectar a Sistema ARO.",
])
note(
    "Conectar tu Página es un paso único. A partir de ahí, cualquier lead que llegue por un formulario "
    "de esa Página entra solo al sistema, sin que nadie lo tenga que copiar a mano. Solo el Propietario "
    "o un Gerente pueden conectarla (ver sección 14)."
)

# ================= 9. MENSAJES AUTOMATICOS =================
doc.add_heading("9. Mensajes Automáticos", level=1)
body(
    "Plantillas de WhatsApp que se envían solas cuando ocurre un evento: en cuanto entra un contacto "
    "nuevo, o en cuanto un contacto cambia a un estado de seguimiento específico. Puedes configurar que "
    "un mensaje se repita cada cierta cantidad de días mientras el contacto siga en ese estado. El "
    "texto también se puede redactar con inteligencia artificial. Crear, editar y pausar plantillas es "
    "cosa del Propietario o un Gerente (ver sección 14) — cualquier persona del equipo puede ver cuáles "
    "están activas."
)

# ================= 10. EMPLEADOS DIGITALES =================
doc.add_heading("10. Empleados Digitales (Inteligencia Artificial)", level=1)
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
    "siempre deba tener presente — y ver sus últimas respuestas generadas. Editar sus instrucciones es "
    "cosa del Propietario o un Gerente (ver sección 14)."
)

# ================= 11. BANDEJA =================
doc.add_heading("11. Bandeja de Mensajes", level=1)
body(
    "Un espacio para leer y responder, desde un solo lugar, los mensajes que lleguen por WhatsApp, "
    "Instagram o Facebook Messenger. Cuando llega un mensaje nuevo sin responder, aparece un aviso "
    "visible en el menú de navegación."
)

# ================= 12. REPORTES =================
doc.add_heading("12. Reportes", level=1)
body(
    "Una pantalla de números clave para tomar decisiones: negocios abiertos, ganados o perdidos y su "
    "valor; seguimientos pendientes o vencidos; propuestas enviadas y su tasa de aceptación; y tareas "
    "ejecutadas por los Empleados Digitales. Se puede exportar a PDF. Solo el Propietario o un Gerente "
    "pueden ver esta pantalla (ver sección 14)."
)

# ================= 13. SEGURIDAD =================
doc.add_heading("13. Seguridad de tu cuenta", level=1)
body("Desde tu Perfil puedes activar dos capas adicionales de protección, sin costo:")
bullet("Verificación en dos pasos: usa Google Authenticator (o cualquier app similar) para pedir un código además de tu contraseña al iniciar sesión.")
bullet("Llaves de acceso: inicia sesión con Touch ID, Face ID, Windows Hello, o una llave de seguridad física, en vez de escribir tu contraseña.")
body("Te recomendamos activar al menos una de las dos.")

# ================= 14. ROLES =================
doc.add_heading("14. Roles dentro de tu empresa", level=1)
body(
    "Al crear la cuenta de cada persona de tu equipo, eliges si es Gerente o Colaborador — el "
    "rol de Propietario es automático para quien dio de alta la empresa. Los tres pueden usar "
    "el sistema día a día por igual; la diferencia está en quién puede tocar configuración que "
    "afecta a todo el equipo."
)
add_table([
    ["Rol", "Puede hacer"],
    ["Propietario", "Controla la suscripción, crea cuentas nuevas para su equipo, y puede quitar miembros. Además, todo lo que puede hacer un Gerente."],
    ["Gerente", "Ve y trabaja contactos, negocios y propuestas igual que cualquiera, y además puede eliminar registros, editar los Mensajes Automáticos y los Empleados Digitales, conectar Meta Ads, y ver Reportes."],
    ["Colaborador", "Ve y trabaja contactos, negocios, propuestas y seguimientos del día a día, pero no puede eliminar registros ni tocar la configuración que afecta a todo el equipo (Mensajes Automáticos, Empleados Digitales, Meta Ads, Reportes)."],
])

# ================= 15. GLOSARIO =================
doc.add_heading("15. Glosario", level=1)
add_table([
    ["Término", "Significado"],
    ["Empresa", "El espacio privado de tu negocio dentro del sistema."],
    ["Prueba gratuita", "Los primeros 14 días después de registrarte, sin costo."],
    ["Empleado Digital", "Un asistente de inteligencia artificial configurado para una tarea específica."],
    ["Pipeline", "El flujo de etapas por las que pasa una venta."],
    ["Estado de seguimiento", "La etiqueta (Nuevo prospecto, Sin contestar, En proceso de venta) que dispara los mensajes automáticos de un contacto."],
    ["Llave de acceso", "Forma de iniciar sesión sin contraseña, usando Touch ID, Face ID, Windows Hello o una llave física."],
    ["Lead Ads", "Anuncios de Facebook o Instagram con formulario instantáneo integrado; sus respuestas pueden llegar solas a Sistema ARO."],
])

# ================= 16. CONTACTO =================
doc.add_heading("16. Contacto y soporte", level=1)
body(
    "Si tienes dudas sobre el uso del sistema, o encuentras algo que no funciona como esperabas, "
    "contáctanos directamente — estamos dando seguimiento cercano durante esta primera etapa de uso."
)

# footer note
p = doc.add_paragraph()
p.paragraph_format.space_before = Pt(24)
run = p.add_run(
    "Sistema ARO · ARO Automatización de Negocios · Este documento es de uso interno para clientes de "
    "Sistema ARO. Versión 1.2, agosto de 2026."
)
run.font.size = Pt(8.5)
run.font.color.rgb = MUTED

doc.save("Sistema ARO - Manual de Usuario.docx")
print("OK")
