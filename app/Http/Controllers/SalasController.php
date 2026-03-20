<?php

namespace App\Http\Controllers;

use App\Models\Sala; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SalasController extends Controller
{
    private function sendResponse($status, $code, $message, $data = null) {
        return response()->json([
            "status" => $status,
            "code" => $code,
            "message" => $message,
            "data" => $data
        ], $code);
    }

    public function index() {
        $salas = Sala::all(); 
        return $this->sendResponse("success", 200, "Listado de salas", $salas);
    }

    public function show($id) {
        $sala = Sala::find($id);
        if (!$sala) {
            return $this->sendResponse("error", 404, "Sala no encontrada");
        }
        return $this->sendResponse("success", 200, "Sala encontrada", $sala);
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'nombre'    => 'required|string|max:100',
            'capacidad' => 'required|integer|min:1',
            'ubicacion' => 'nullable|string|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json([
                "status" => "error",
                "code" => 400,
                "message" => "Error de validación",
                "data" => $validator->errors()
            ], 400);
        }

        $sala = Sala::create($request->all());
        return response()->json([
            "status" => "success",
            "code" => 201,
            "message" => "Sala creada correctamente",
            "data" => $sala
        ], 201);
    }

    public function update(Request $request, $id) {
        $sala = Sala::find($id);
        if (!$sala) return $this->sendResponse("error", 404, "Sala no encontrada");

        $sala->update($request->all());
        return $this->sendResponse("success", 200, "Sala actualizada", $sala);
    }

    public function destroy($id) {
        $sala = Sala::find($id);
        if (!$sala) return $this->sendResponse("error", 404, "Sala no encontrada");

        $sala->delete();
        return $this->sendResponse("success", 200, "Sala eliminada");
    }
}