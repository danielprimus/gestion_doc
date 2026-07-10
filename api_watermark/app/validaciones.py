import os

def validar_pdf(pdf_file):
    if not pdf_file:
        return "Falta pdf_file"

    nombre = (pdf_file.filename or "").lower()
    ext = os.path.splitext(nombre)[1]

    if ext != ".pdf":
        return "El archivo debe ser PDF"

    return None

def validar_imagen(watermark_image):
    if not watermark_image:
        return "Falta watermark_image"

    nombre = (watermark_image.filename or "").lower()
    ext = os.path.splitext(nombre)[1]

    if ext not in [".png", ".jpg", ".jpeg"]:
        return "La imagen debe ser PNG, JPG o JPEG"

    return None
