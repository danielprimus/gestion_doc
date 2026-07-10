import io
from PIL import Image, ImageEnhance
from pypdf import PdfReader, PdfWriter
from reportlab.pdfgen import canvas
from reportlab.lib.utils import ImageReader


def crear_marca_pdf(imagen_path, page_width, page_height):
    image = Image.open(imagen_path).convert("RGBA")

    alpha = image.getchannel("A")
    alpha = ImageEnhance.Brightness(alpha).enhance(0.25)
    image.putalpha(alpha)

    img_width, img_height = image.size
    max_width = page_width * 0.35
    scale = max_width / img_width

    new_width = img_width * scale
    new_height = img_height * scale

    x = (page_width - new_width) / 2
    y = (page_height - new_height) / 2

    packet = io.BytesIO()
    c = canvas.Canvas(packet, pagesize=(page_width, page_height))
    c.drawImage(
        ImageReader(image),
        x, y,
        width=new_width,
        height=new_height,
        mask="auto"
    )
    c.save()

    packet.seek(0)
    return packet


def aplicar_marca_agua(pdf_path, imagen_path, output_path):
    reader = PdfReader(pdf_path)
    writer = PdfWriter()

    for page in reader.pages:
        page_width = float(page.mediabox.width)
        page_height = float(page.mediabox.height)

        overlay = crear_marca_pdf(imagen_path, page_width, page_height)
        watermark_page = PdfReader(overlay).pages[0]

        page.merge_page(watermark_page, over=True)
        writer.add_page(page)

    with open(output_path, "wb") as f:
        writer.write(f)