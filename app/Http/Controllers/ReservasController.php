<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReservasController extends Controller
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
        return $this->sendResponse("success", 200, "Listado de reservas", Reserva::all());
    }

    public function show($id) {
        $reserva = Reserva::find($id);
        if (!$reserva) return $this->sendResponse("error", 404, "Reserva no encontrada");
        return $this->sendResponse("success", 200, "Reserva encontrada", $reserva);
    }

    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'sala_id' => 'required|exists:salas,id', 
            'usuario' => 'required|string|max:100',
            'fecha'   => 'required|date',
            'hora'    => 'required'
        ]);

        if ($validator->fails()) {
            return $this->sendResponse("error", 400, "Datos inválidos", $validator->errors());
        }

        $reserva = Reserva::create($request->all());
        return $this->sendResponse("success", 201, "Reserva creada correctamente", $reserva);
    }

    public function update(Request $request, $id) {
        $reserva = Reserva::find($id);
        if (!$reserva) return $this->sendResponse("error", 404, "Reserva no encontrada");

        $reserva->update($request->all());
        return $this->sendResponse("success", 200, "Reserva actualizada", $reserva);
    }

    public function destroy($id) {
        $reserva = Reserva::find($id);
        if (!$reserva) return $this->sendResponse("error", 404, "Reserva no encontrada");

        $reserva->delete();
        return $this->sendResponse("success", 200, "Reserva eliminada");
    }
}