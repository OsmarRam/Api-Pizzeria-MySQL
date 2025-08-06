<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoriasRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoriasController extends Controller
{
    public function index()
    {
        $datos=Category::all();
        return response()->json([
            "datos"=> $datos,
        ],200
    );
    }

    public function store(CategoriasRequest $request)
    {
        $datoscategorias = $request->all();
        $imagen = $request->file('foto');
        if ($imagen && $imagen->isValid()) {
            $rutaCarpeta = 'storage/uploads';
            $nombreImagen = $imagen->getClientOriginalName();
            $request->file('foto')->move($rutaCarpeta, $nombreImagen);
            $datoscategorias['foto'] = $nombreImagen;
        }

        $categoria = Category::create($datoscategorias);

        return response()->json([
            "categoria"=> $categoria,
        ],200
        );
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $categoria = Category::where('id', '=', $id)->first();
        return response()->json([
            "categoria"=> $categoria,
        ],200
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $categoria = Category::findOrFail($id);
        return view('categoria.edit', compact('categoria'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {
        try {
            $categoria = Category::where('id', '=', $id)->first();

            if (!$categoria) {
                return response()->json(['message' => 'categoria no encontrado.'], 404);
            }

            $validatedData = $request->validate([
                'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp,avif|max:2048',
                'nombre' => 'required|string|max:100',
            ]);

            if ($request->foto)
                $categoria->foto = $request->foto;

            if ($request->nombre)
                $categoria->nombre = $request->nombre;
            
            if ($request->hasFile('foto')) {
                $imagen = $request->file('foto');
                $rutaCarpeta = 'storage/uploads';
                $nombreImagen = $imagen->getClientOriginalName();
                $request->file('foto')->move($rutaCarpeta, $nombreImagen);
                $categoria->foto = $nombreImagen;
            }

            $categoria->save();

            return response()->json(['categoria' => $categoria, 'message' => 'categoria actualizado correctamente.'], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => 'Ocurrió un error al actualizar el categoria. '.$e->getMessage(),
            ], 500);
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Category::where('id','=',$id)->delete();
        return response()->json(['message' => 'categoria borrado correctamente.'], 200);
    }
}
