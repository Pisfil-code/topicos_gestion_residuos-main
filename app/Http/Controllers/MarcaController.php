<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MarcaController extends Controller
{
    public function index()
    {
        $marcas = Marca::all();
        return view("marca.index", compact("marcas"));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),
            [
                "marca" => "required|string|max:255|unique:marcas",
                "logo" => "nullable|image|mimes:jpeg,png,jpg,svg|max:2048",
                "descripcion" => "nullable|string|max:1000",
            ],
            [
                "marca.required" => "El campo marca es obligatorio.",
                "marca.max" => "El campo marca no debe exceder los 255 caracteres.",
                "marca.unique" => "La marca ya existe.",
                "logo.image" => "El archivo debe ser una imagen.",
                "logo.mimes" => "El logo debe ser un archivo de tipo: jpeg, png, jpg, svg.",
                "logo.max" => "El logo no debe exceder los 2048 kilobytes.",
                "descripcion.max" => "El campo descripción no debe exceder los 1000 caracteres.",
            ]
        );

        if ($validator->fails()) {
            return response()->json(["errors" => $validator->errors()], 422);
        }

        $data = $request->all();
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $marca = Marca::create($data);

        return response()->json([
            "success" => "Marca creada correctamente.",
            "marca" => $marca,
        ]);
    }

    public function show(Marca $marca)
    {
        return response()->json($marca);
    }

    public function update(Request $request, Marca $marca)
    {
        $validator = Validator::make($request->all(),
            [
                "marca" =>
                "required|string|max:255|unique:marcas,marca," . $marca->id,
                "logo" => "nullable|image|mimes:jpeg,png,jpg,svg|max:2048",
                "descripcion" => "nullable|string|max:1000",
            ],
            [
                "marca.required" => "El campo marca es obligatorio.",
                "marca.max" => "El campo marca no debe exceder los 255 caracteres.",
                "marca.unique" => "La marca ya existe.",
                "logo.image" => "El archivo debe ser una imagen.",
                "logo.mimes" => "El logo debe ser un archivo de tipo: jpeg, png, jpg, svg.",
                "logo.max" => "El logo no debe exceder los 2048 kilobytes.",
                "descripcion.max" => "El campo descripción no debe exceder los 1000 caracteres.",
            ]
        );

        if ($validator->fails()) {
            return response()->json(["errors" => $validator->errors()], 422);
        }

        $data = $request->all();
        if ($request->hasFile('logo')) {
            if ($marca->logo) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($marca->logo);
            }
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $marca->update($data);

        return response()->json([
            "success" => "Marca actualizada correctamente.",
            "marca" => $marca,
        ]);
    }

    public function destroy(Marca $marca)
    {
        $marca->delete();
        return response()->json([
            "success" => "Marca eliminada correctamente.",
        ]);
    }
}
