<?php

    namespace App\Http\Controllers;

    use App\Models\Producto;
    use Illuminate\Http\Request;

    class ProductoController extends Controller{
        public function index(){
            $productos = Producto::orderBy('codigo', 'asc')->get();
            return view('productos.index', compact('productos'));
        }

        public function create(){
            return view('productos.create');
        }

        public function store(Request $request){
            $request->validate([
                'codigo'    => 'required|string|max:50|unique:productos,codigo',
                'nombre'    => 'required|string|max:150',
                'categoria' => 'required|string|max:100',
                'precio'    => 'required|numeric|min:0.01',
                'stock'     => 'required|integer|min:0',
                'estado'    => 'required|in:Activo,Inactivo',
            ], [
                'codigo.unique' => 'El código ingresado ya pertenece a otro producto.',
                'precio.min'    => 'El precio debe ser mayor a 0.',
                'stock.min'     => 'El stock no puede ser negativo.',
            ]);

            Producto::create($request->all());

            return redirect()->route('productos.index')
                ->with('success', 'Producto registrado correctamente.');
        }

        public function edit(Producto $producto){
            return view('productos.edit', compact('producto'));
        }

        public function update(Request $request, Producto $producto){
            $request->validate([
                'codigo'    => 'required|string|max:50|unique:productos,codigo,' . $producto->id,
                'nombre'    => 'required|string|max:150',
                'categoria' => 'required|string|max:100',
                'precio'    => 'required|numeric|min:0.01',
                'stock'     => 'required|integer|min:0',
                'estado'    => 'required|in:Activo,Inactivo',
            ], [
                'codigo.unique' => 'El código ingresado ya pertenece a otro producto.',
                'precio.min'    => 'El precio debe ser mayor a 0.',
                'stock.min'     => 'El stock no puede ser negativo.',
            ]);

            $producto->update($request->all());

            return redirect()->route('productos.index')
                ->with('success', 'Producto actualizado correctamente.');
        }

        public function destroy(Producto $producto){
            $producto->delete();

            return redirect()->route('productos.index')
                ->with('success', 'Producto eliminado correctamente.');
        }
    }
?>