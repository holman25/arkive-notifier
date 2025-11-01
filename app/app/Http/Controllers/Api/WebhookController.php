<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class WebhookController extends Controller
{
    public function validarDocumento(Request $request)
    {
        // 1) Validar entrada
        $data = $request->validate([
            'documentoId' => ['required','integer','min:1'],
            'nuevoEstado' => ['required','string', Rule::in(['Registrado','Pendiente','Validado','Archivado'])],
        ]);

        // 2) Buscar documento
        $doc = DB::table('Documentos')->where('Id', $data['documentoId'])->first();
        if (!$doc) {
            return response()->json(['ok' => false, 'message' => 'Documento no encontrado'], 404);
        }

        // 3) Actualizar estado
        $rows = DB::table('Documentos')
            ->where('Id', $data['documentoId'])
            ->update(['Estado' => $data['nuevoEstado']]);

        return response()->json([
            'ok' => true,
            'id' => (int)$data['documentoId'],
            'estadoAnterior' => $doc->Estado,
            'estadoNuevo' => $data['nuevoEstado'],
            'rowsAffected' => $rows,
        ]);
    }
}
