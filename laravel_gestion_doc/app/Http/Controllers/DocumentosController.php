<?php

namespace App\Http\Controllers;
use App\Models\Documentos;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

use Illuminate\Http\Request;

class DocumentosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $documentos = Documentos::where('user_id', auth()->id())->latest()->paginate(5);
       return view('documentos.index', compact('documentos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {  
        
        return view('documentos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      
        $validado = $request->validate([
            'nombre'    => ['required', 'string', 'max:100'],
            'documento' => ['required', 'file', 'mimes:pdf', 'max:20480'],
            'imagen'    => ['required', 'file', 'mimes:png,jpg,jpeg', 'max:5120'],
        ]);

        $pdf    = $request->file('documento');
        $imagen = $request->file('imagen');

        $pdfCurl = new \CURLFile(
            $pdf->getRealPath(),
            $pdf->getMimeType(),
            $pdf->getClientOriginalName()
        );
        $imagenCurl = new \CURLFile(
            $imagen->getRealPath(),
            $imagen->getMimeType(),
            $imagen->getClientOriginalName()
        );

    
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'http://api_watermark:8000/watermark');
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, [
            'pdf_file'        => $pdfCurl,
            'watermark_image' => $imagenCurl,
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);

        $respuesta = curl_exec($ch);
        $httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $errorCurl = curl_error($ch);
        curl_close($ch);

        // si se cae
        if ($respuesta === false) {
            Log::error('Servicio de marca de agua no disponible', ['error' => $errorCurl]);
            return back()
                ->with('error', 'El servicio de marca de agua no está disponible. Intente más tarde.')
                ->withInput();
        }

        // (400, 415, 422, 500...)
        if ($httpCode !== 200) {
            Log::error('El servicio de marca de agua falló', [
                'status' => $httpCode,
                'body'   => $respuesta,
            ]);
            return back()
                ->with('error', 'No se pudo procesar el documento. Verifique los archivos.')
                ->withInput();
        }

  
        $nombreArchivo = $pdf->getClientOriginalName();
        $ruta = 'documentos/' . uniqid() . '_' . $nombreArchivo;

        try{
            DB::beginTransaction();
        
            Storage::disk('local')->put($ruta, $respuesta);

            $docuemntoNuevo = new Documentos();
            $docuemntoNuevo->user_id = auth()->id();
            $docuemntoNuevo->nombre =   $validado['nombre'];
            $docuemntoNuevo->nombre_archivo = $nombreArchivo;
            $docuemntoNuevo->ruta_archivo = $ruta;
            $docuemntoNuevo->tamano =  Storage::disk('local')->size($ruta);
            $docuemntoNuevo->estado = 'Procesado';
            $docuemntoNuevo->save();

            DB::commit();

            Log::info('Documento marcado y registrado', [
                'usuario' => $request->user()->id,
                'nombre'  => $validado['nombre'],
            ]);
            
        }catch(\Throwable $e){

            DB::rollBack();
            Storage::disk('local')->delete($ruta);
            Log::error('Error al guardar el documento', ['error' => $e->getMessage()]);
            return back()
                ->with('error', 'No se pudo guardar el documento.')
                ->withInput();
        }



                return redirect()
                    ->route('documentos.index')
                    ->with('success', 'Documento registrado correctamente.');
  
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        ////try catch DB rollaback
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{

            $documento = Documentos::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

            Storage::disk('local')->delete($documento->ruta_archivo);

            $documento->delete();

            return redirect()->route('documentos.index')
            ->with('success', 'Documento eliminado correctamente.');

        }catch(\Throwable  $e){
           Log::error('Error al eliminar el documento', [
                'id'    => $id,
                'error' => $e->getMessage(),
            ]);
            return back()->with('error', 'No se pudo eliminar el documento.');
        }
    }

    public function descargar($id)
    {
        // firstOrFail fuera de try: si no es del usuario o no existe, 404 limpio
        $documento = Documentos::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if (! Storage::disk('local')->exists($documento->ruta_archivo)) {
            return back()->with('error', 'El archivo no se encuentra disponible.');
        }

        return Storage::disk('local')->download(
            $documento->ruta_archivo,
            $documento->nombre_archivo
        );
    }
}
