<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use App\Models\Modelo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;

class ModeloController extends Controller
{
    private function generateCodigo(string $nombre): string
    {
        $parts = preg_split('/\s+/', trim($nombre)) ?: [];
        $firstWord = strtolower(substr($parts[0] ?? '', 0, 3));
        $secondWord = strtoupper($parts[1] ?? ($parts[0] ?? ''));

        return $secondWord.'-'.$firstWord;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $modelos = Modelo::with('marca')->get();

        if ($request->ajax()) {
            return DataTables::of($modelos)
                ->addColumn('nombre', function ($modelo) {
                    return $modelo->nombre;
                })
                ->addColumn('codigo', function ($modelo) {
                    return $modelo->codigo;
                })
                ->addColumn('marca', function ($modelo) {
                    return optional($modelo->marca)->marca ?? 'Sin marca';
                })
                ->addColumn('descripcion', function ($modelo) {
                    return $modelo->descripcion;
                })
                ->addColumn('created_at', function ($modelo) {
                    return $modelo->created_at ? $modelo->created_at->format('d/m/Y H:i') : '';
                })
                ->addColumn('updated_at', function ($modelo) {
                    return $modelo->updated_at ? $modelo->updated_at->format('d/m/Y H:i') : '';
                })
                ->addColumn('edit', function ($modelo) {
                    return '<button class="btn btn-sm btn-warning btn-editar" id="'.$modelo->id.'"><i class="fas fa-pen"></i></button>';
                })
                ->addColumn('delete', function ($modelo) {
                    return '<form action="'.route('modelos.destroy', $modelo->id).'" method="POST" class="frmEliminar">'.method_field('DELETE').csrf_field().'
                                <button class="btn btn-sm btn-danger" type="submit"><i class="fas fa-trash-alt"></i></button>
                            </form>';
                })
                ->rawColumns(['edit', 'delete'])
                ->make(true);
        }

        return view('modelos.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $marcas = Marca::orderBy('marca')->get();

        return view('modelos.create', compact('marcas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('modelos', 'nombre')->whereNull('deleted_at'),
            ],
            'marca_id' => ['required', 'exists:marcas,id'],
            'descripcion' => ['nullable', 'string'],
        ], [
            'nombre.required' => 'El campo nombre es obligatorio.',
            'nombre.unique' => 'El modelo ya existe.',
            'marca_id.required' => 'La marca es obligatoria.',
            'marca_id.exists' => 'La marca seleccionada no es válida.',
        ]);

        try {
            $validated['codigo'] = $this->generateCodigo($validated['nombre']);

            Modelo::create($validated);

            return response()->json(['message' => 'Modelo registrado correctamente'], 200);
        } catch (\Throwable $th) {
            Log::error($th);

            return response()->json(['message' => 'Error '.$th->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(Modelo::with('marca')->findOrFail($id));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $modelo = Modelo::query()->findOrFail($id);
            $marcas = Marca::orderBy('marca')->get();

            return view('modelos.edit', compact('modelo', 'marcas'));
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
        $modelo = Modelo::query()->findOrFail($id);

        $validated = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('modelos', 'nombre')->whereNull('deleted_at')->ignore($modelo->id),
            ],
            'marca_id' => ['required', 'exists:marcas,id'],
            'descripcion' => ['nullable', 'string'],
        ], [
            'nombre.required' => 'El campo nombre es obligatorio.',
            'nombre.unique' => 'El modelo ya existe.',
            'marca_id.required' => 'La marca es obligatoria.',
            'marca_id.exists' => 'La marca seleccionada no es válida.',
        ]);

        try {
            $validated['codigo'] = $this->generateCodigo($validated['nombre']);

            $modelo->update($validated);

            return response()->json(['message' => 'Modelo actualizado correctamente'], 200);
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
            $modelo = Modelo::query()->findOrFail($id);

            $modelo->delete();

            return response()->json(['message' => 'Modelo eliminado correctamente'], 200);
        } catch (\Throwable $th) {
            Log::error($th);

            return response()->json(['message' => 'Error '.$th->getMessage()], 500);
        }
    }
}
