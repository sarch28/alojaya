<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Propiedad;
use App\Models\ImagenPropiedad;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Servicio;

class PropiedadController extends Controller
{
    public function index(Request $request)
{
    $query = Propiedad::query();

    if ($request->filled('titulo')) {
        $query->where('titulo', 'like', '%' . $request->titulo . '%');
    }

    if ($request->filled('ubicacion')) {
        $query->where('ubicacion', 'like', '%' . $request->ubicacion . '%');
    }

    $propiedades = $query->orderBy('id', 'asc')->paginate(10)->appends($request->query());

    return view('admin.propiedades.index', compact('propiedades'));
}

    public function create()
{
    if (!Auth::check() || Auth::user()->tipo !== 'admin') {
        abort(403, 'Acceso denegado.');
    }

    $servicios = Servicio::all();
    return view('admin.propiedades.create', compact('servicios'));
}

    public function store(Request $request)
{
    if (!Auth::check() || Auth::user()->tipo !== 'admin') {
        abort(403, 'Acceso denegado.');
    }

    $request->validate([
        'titulo' => 'required',
        'descripcion' => 'required',
        'tipo' => 'required|string',
        'huespedes' => 'required|integer|min:1',
        'precio' => 'required|numeric',
        'ubicacion' => 'required',
        'imagen_principal' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        'imagenes.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        'servicios' => 'array|nullable'
    ]);

    // Subir imagen principal y guardar ruta
    $rutaImagen = $request->file('imagen_principal')->store('propiedades', 'public');

    // Crear la propiedad
    $propiedad = Propiedad::create([
        'titulo' => $request->titulo,
        'descripcion' => $request->descripcion,
        'tipo' => $request->tipo,
        'huespedes' => $request->huespedes,
        'precio' => $request->precio,
        'ubicacion' => $request->ubicacion,
        'imagen_principal' => $rutaImagen,
        'user_id' => Auth::id(),
        
    ]);
    if ($request->hasFile('imagenes')) {
    $imagenes = $request->file('imagenes');
    $maximo = 5;

    $countImagens = 0; // como es nueva propiedad no tiene imágenes todavía

    foreach ($imagenes as $imagen) {
        if ($countImagens >= $maximo) {
            break;
        }

        $url = $imagen->store('imagenes_propiedad', 'public');

        ImagenPropiedad::create([
            'propiedad_id' => $propiedad->id,
            'url' => $url,
        ]);

        $countImagens++;
    }
}

    // Asociar servicios si existen
    if ($request->has('servicios')) {
        $propiedad->servicios()->attach($request->servicios);
    }

    return redirect()->route('admin.propiedades.index')->with('success', 'Propiedad creada correctamente.');
    }

    public function edit($id)
    {
        if (!Auth::check() || Auth::user()->tipo !== 'admin') {
            abort(403, 'Acceso denegado.');
        }

        $propiedad = Propiedad::with('imagenes', 'servicios')->findOrFail($id);
        $servicios = Servicio::all();
        return view('admin.propiedades.edit', compact('propiedad', 'servicios'));
    }

    public function update(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->tipo !== 'admin') {
            abort(403, 'Acceso denegado.');
        }

        $propiedad = Propiedad::findOrFail($id);

        $request->validate([
            'titulo' => 'required',
            'descripcion' => 'required',
            'tipo' => 'required|string',
            'huespedes' => 'required|integer|min:1',
            'precio' => 'required|numeric',
            'ubicacion' => 'required',
            'imagen_principal' => 'image|mimes:jpeg,png,jpg|max:2048',
            'imagenes.*' => 'image|mimes:jpeg,png,jpg|max:2048',
            'servicios' => 'array|nullable'
        ]);

        // Actualizar datos
        $propiedad->fill($request->only(['titulo', 'descripcion', 'tipo', 'huespedes', 'precio', 'ubicacion']));

        // Actualizar imagen principal
        if ($request->hasFile('imagen_principal')) {
            if ($propiedad->imagen_principal) {
                Storage::disk('public')->delete($propiedad->imagen_principal);
            }
            $rutaImagen = $request->file('imagen_principal')->store('propiedades', 'public');
            $propiedad->imagen_principal = $rutaImagen;
        }


        if ($request->has('servicios')) {
        $propiedad->servicios()->sync($request->servicios);
        } else {
        $propiedad->servicios()->detach(); // Si no envían servicios, quita todos
        }

        $propiedad->save();

        // Guardar nuevas imágenes adicionales
        if ($request->hasFile('imagenes')) {
            $imagenes = $request->file('imagenes');
            $countImagens = $propiedad->imagenes->count();
            $maximo = 5;

            foreach ($imagenes as $imagen) {
                if ($countImagens >= $maximo) {
                    break;
                }

                $url = $imagen->store('imagenes_propiedad', 'public');

                ImagenPropiedad::create([
                    'propiedad_id' => $propiedad->id,
                    'url' => $url,
                ]);

                $countImagens++;
            }
        }

        return redirect()->route('admin.propiedades.index')->with('success', 'Propiedad actualizada correctamente.');
    }

    public function destroy($id)
    {
        if (!Auth::check() || Auth::user()->tipo !== 'admin') {
            abort(403, 'Acceso denegado.');
        }

        $propiedad = Propiedad::with('imagenes')->findOrFail($id);

        // Eliminar imagen principal
        if ($propiedad->imagen_principal) {
            Storage::disk('public')->delete($propiedad->imagen_principal);
        }

        // Eliminar imágenes adicionales
        foreach ($propiedad->imagenes as $imagen) {
            Storage::disk('public')->delete($imagen->url);
            $imagen->delete();
        }

        $propiedad->delete();

        return redirect()->route('admin.propiedades.index')->with('success', 'Propiedad eliminada correctamente.');
    }

        public function deleteImagen($id)
    {
        if (!Auth::check() || Auth::user()->tipo !== 'admin') {
            abort(403, 'Acceso denegado.');
        }

        $imagen = ImagenPropiedad::findOrFail($id);
        Storage::disk('public')->delete($imagen->url);
        $imagen->delete();

        return back()->with('success', 'Imagen eliminada.');
    }

    // ✅ Método para activar la ventana flotante de confirmación
    public function showDeleteModal($id)
    {
        session()->flash('show_delete_modal', true);
        session()->flash('idAEliminar', $id);
        return redirect()->route('admin.propiedades.index');
    }
}