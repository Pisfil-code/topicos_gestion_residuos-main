<?php

namespace App\Http\Controllers;

use App\Models\TipoVehiculo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class TipoVehiculoController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $tiposVehiculo = TipoVehiculo::query();
            
            return DataTables::of($tiposVehiculo)
                ->addColumn('acciones', function($tipo) {
                    return '<div class="d-flex justify-content-center">
                                <button class="btn btn-warning btn-sm btn-editar mx-1" data-id="'.$tipo->id.'">
                                    <i class="fas fa-edit"></i> 
                                </button>
                                <button class="btn btn-danger btn-sm btn-eliminar mx-1" data-id="'.$tipo->id.'">
                                    <i class="fas fa-trash"></i> 
                                </button>
                            </div>';
                })
                ->rawColumns(['acciones'])
                ->make(true);
        }
        
        return view("tipovehiculo.index");
    }

    public function create()
    {
        return view("tipovehiculo.create");
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),
            [
                "tipo_vehiculo" => "required|string|max:255|unique:tipos_vehiculo",
                "abreviatura" => "required|string|max:50|unique:tipos_vehiculo",
                "descripcion" => "nullable|string|max:1000",
            ],
            [
                "tipo_vehiculo.required" => "El campo tipo de vehículo es obligatorio.",
                "tipo_vehiculo.max" => "El campo tipo de vehículo no debe exceder los 255 caracteres.",
                "tipo_vehiculo.unique" => "El tipo de vehículo ya existe.",
                "abreviatura.required" => "El campo abreviatura es obligatorio.",
                "abreviatura.max" => "La abreviatura no debe exceder los 50 caracteres.",
                "abreviatura.unique" => "La abreviatura ya existe.",
                "descripcion.max" => "El campo descripción no debe exceder los 1000 caracteres.",
            ]
        );

        if ($validator->fails()) {
            return response()->json(["errors" => $validator->errors()], 422);
        }

        $tipoVehiculo = TipoVehiculo::create($request->all());

        return response()->json([
            "success" => "Tipo de vehículo creado correctamente.",
            "tipoVehiculo" => $tipoVehiculo,
        ]);
    }

    public function show($id)
    {
        $tipoVehiculo = TipoVehiculo::findOrFail($id);
        return response()->json($tipoVehiculo);
    }

    public function edit($id)
    {
        // Este método debe existir y retornar la vista
        return view("tipovehiculo.edit");
    }

    public function update(Request $request, $id)
    {
        $tipoVehiculo = TipoVehiculo::findOrFail($id);
        
        $validator = Validator::make($request->all(),
            [
                "tipo_vehiculo" => "required|string|max:255|unique:tipos_vehiculo,tipo_vehiculo," . $id,
                "abreviatura" => "required|string|max:50|unique:tipos_vehiculo,abreviatura," . $id,
                "descripcion" => "nullable|string|max:1000",
            ],
            [
                "tipo_vehiculo.required" => "El campo tipo de vehículo es obligatorio.",
                "tipo_vehiculo.max" => "El campo tipo de vehículo no debe exceder los 255 caracteres.",
                "tipo_vehiculo.unique" => "El tipo de vehículo ya existe.",
                "abreviatura.required" => "El campo abreviatura es obligatorio.",
                "abreviatura.max" => "La abreviatura no debe exceder los 50 caracteres.",
                "abreviatura.unique" => "La abreviatura ya existe.",
                "descripcion.max" => "El campo descripción no debe exceder los 1000 caracteres.",
            ]
        );

        if ($validator->fails()) {
            return response()->json(["errors" => $validator->errors()], 422);
        }

        $tipoVehiculo->update($request->all());

        return response()->json([
            "success" => "Tipo de vehículo actualizado correctamente.",
            "tipoVehiculo" => $tipoVehiculo,
        ]);
    }

    public function destroy($id)
    {
        $tipoVehiculo = TipoVehiculo::findOrFail($id);
        
        $tipoVehiculo->forceDelete();
        
        return response()->json([
            "success" => "Tipo de vehículo eliminado correctamente.",
        ]);
    }
}