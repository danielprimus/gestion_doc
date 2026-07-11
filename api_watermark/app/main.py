import os
import tempfile
from flask import Blueprint, request, jsonify, send_file, current_app
from .validaciones import validar_pdf, validar_imagen
from .marca_agua import aplicar_marca_agua

main_bp = Blueprint("main", __name__)

@main_bp.get("/")
def home():
    return {"ok": True, "mensaje": "API activa"}

@main_bp.post("/watermark")
def watermark():
    pdf_file = request.files.get("pdf_file")
    watermark_image = request.files.get("watermark_image")

    error = validar_pdf(pdf_file) or validar_imagen(watermark_image)
    if error:
        return jsonify({"ok": False, "error": error}), 400

    with tempfile.TemporaryDirectory() as tmpdir:
        pdf_path = os.path.join(tmpdir, "input.pdf")
        img_path = os.path.join(tmpdir, "watermark.png")
        out_path = os.path.join(tmpdir, "output.pdf")

        pdf_file.save(pdf_path)
        watermark_image.save(img_path)

        # Un PDF corrupto hace que pypdf lance excepcion.
        try:
            aplicar_marca_agua(pdf_path, img_path, out_path)
        except Exception:
            current_app.logger.exception("Fallo al aplicar la marca de agua")
            return jsonify({
                "ok": False,
                "error": "No se pudo procesar el PDF. Verifique que no este danado ni protegido."
            }), 422

        return send_file(
            out_path,
            as_attachment=True,
            download_name="pdf_con_marca_agua.pdf",
            mimetype="application/pdf"
        )
    

@main_bp.get("/health")
def health():
    return {"status": "ok"}