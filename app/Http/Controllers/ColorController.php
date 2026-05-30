<?php

namespace App\Http\Controllers;

use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;

class ColorController extends Controller
{
    private const RGB_REGEX = '/^(25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)\s*,\s*(25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)\s*,\s*(25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)$/';

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $colores = Color::all();

        if ($request->ajax()) {
            return DataTables::of($colores)
                ->addColumn('nombre', function ($color) {
                    return $color->nombre;
                })
                ->addColumn('rgb_code', function ($color) {
                    return $color->rgb_code;
                })
                ->addColumn('edit', function ($color) {
                    return '<button class="btn btn-sm btn-warning btn-editar" id="'.$color->id.'"><i class="fas fa-pen"></i></button>';
                })
                ->addColumn('delete', function ($color) {
                    return '<form action="'.route('colores.destroy', $color->id).'" method="POST" class="frmEliminar">'.method_field('DELETE').csrf_field().'
                                <button class="btn btn-sm btn-danger" type="submit"><i class="fas fa-trash-alt"></i></button>
                            </form>';
                })
                ->rawColumns(['edit', 'delete'])
                ->make(true);
        }

        return view('colores.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('colores.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('colores', 'nombre')->whereNull('deleted_at'),
            ],
            'rgb_code' => ['required', 'string', 'regex:'.self::RGB_REGEX],
        ], [
            'nombre.unique' => 'El nombre del color ya existe.',
            'rgb_code.required' => 'El código RGB es obligatorio.',
            'rgb_code.regex' => 'El código RGB debe tener el formato: R, G, B (por ejemplo: 230, 25, 75).',
        ]);

        try {
            $colorEliminado = Color::onlyTrashed()
                ->where('nombre', $request->nombre)
                ->first();

            if ($colorEliminado) {
                $colorEliminado->restore();
                $colorEliminado->update([
                    'nombre' => $request->nombre,
                    'rgb_code' => $request->rgb_code,
                    'descripcion' => $request->descripcion,
                ]);

                return response()->json(['message' => 'Color restaurado y actualizado correctamente'], 200);
            }

            Color::create([
                'nombre' => $request->nombre,
                'rgb_code' => $request->rgb_code,
                'descripcion' => $request->descripcion,
            ]);

            return response()->json(['message' => 'Color registrado correctamente'], 200);
        } catch (\Throwable $th) {
            Log::error($th);

            return response()->json(['message' => 'Error '.$th->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $color = Color::query()->findOrFail($id);

            return view('colores.edit', compact('color'));
        } catch (\Throwable $th) {
            Log::error($th);

            return response()->json(['message' => 'Error '.$th->getMessage()], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $color = Color::query()->findOrFail($id);

        $validated = $request->validate([
            'nombre' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('colores', 'nombre')->whereNull('deleted_at')->ignore($color->id),
            ],
            'rgb_code' => ['required', 'string', 'regex:'.self::RGB_REGEX],
        ], [
            'nombre.unique' => 'El nombre del color ya existe.',
            'rgb_code.required' => 'El código RGB es obligatorio.',
            'rgb_code.regex' => 'El código RGB debe tener el formato: R, G, B (por ejemplo: 230, 25, 75).',
        ]);

        try {
            $color->update([
                'nombre' => $validated['nombre'] ?? null,
                'rgb_code' => $validated['rgb_code'],
                'descripcion' => $request->descripcion,
            ]);

            return response()->json(['message' => 'Color actualizado correctamente'], 200);
        } catch (\Throwable $th) {
            Log::error($th);

            return response()->json(['message' => 'Error '.$th->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $color = Color::query()->findOrFail($id);

            $color->delete();

            return response()->json(['message' => 'Color eliminado correctamente'], 200);
        } catch (\Throwable $th) {
            Log::error($th);

            return response()->json(['message' => 'Error '.$th->getMessage()], 500);
        }
    }
}