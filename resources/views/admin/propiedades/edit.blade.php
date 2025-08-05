{{-- resources/views/admin/propiedades/edit.blade.php --}}
@extends('layouts.admin')

@section('title', 'Editar Propiedad')

@section('content')  
<div class="container my-4">  
    <div class="card shadow-sm border-0 rounded-4 p-4 mx-auto" style="max-width: 800px;">  
        <h2 class="text-center mb-4">Editar propiedad</h2>  

        <form method="POST" action="{{ route('admin.propiedades.update', $propiedad->id) }}" enctype="multipart/form-data" class="needs-validation" novalidate>  
            @csrf  
            @method('PUT')  

            <div class="row g-4">  

                <!-- Título -->  
                <div class="col-12">  
                    <label for="titulo" class="form-label fw-semibold">Título</label>  
                    <input type="text" id="titulo" name="titulo" class="form-control shadow-sm" value="{{ old('titulo', $propiedad->titulo) }}" required autofocus>  
                </div>  

                <!-- Descripción -->  
                <div class="col-12">  
                    <label for="descripcion" class="form-label fw-semibold">Descripción</label>  
                    <textarea id="descripcion" name="descripcion" rows="4" class="form-control shadow-sm" required>{{ old('descripcion', $propiedad->descripcion) }}</textarea>  
                </div>  

                <!-- Tipo -->  
                <div class="col-md-6">  
                    <label for="tipo" class="form-label fw-semibold">Tipo de propiedad</label>  
                    <select id="tipo" name="tipo" class="form-select shadow-sm" required>  
                        <option value="" disabled>Selecciona un tipo</option>  
                        @foreach(['Departamento', 'Cabaña', 'Casa', 'Edificios', 'Habitacion'] as $tipo)  
                            <option value="{{ $tipo }}" {{ (old('tipo', $propiedad->tipo) == $tipo) ? 'selected' : '' }}>{{ $tipo }}</option>  
                        @endforeach  
                    </select>  
                </div>  

                <!-- Huéspedes -->  
                <div class="col-md-6">  
                    <label for="huespedes" class="form-label fw-semibold">Huéspedes</label>  
                    <input type="number" id="huespedes" name="huespedes" class="form-control shadow-sm" value="{{ old('huespedes', $propiedad->huespedes) }}" min="1" required>  
                </div>  

                <!-- Precio -->  
                <div class="col-12 col-md-6">  
                    <label for="precio" class="form-label fw-semibold">Precio por noche ($)</label>  
                    <input type="number" id="precio" name="precio" class="form-control shadow-sm" value="{{ old('precio', $propiedad->precio) }}" step="1" min="0" required>  
                </div>  

                <!-- Ubicación -->  
                <div class="col-12 col-md-6">  
                    <label for="ubicacion" class="form-label fw-semibold">Ubicación</label>  
                    <input type="text" id="ubicacion" name="ubicacion" class="form-control shadow-sm" value="{{ old('ubicacion', $propiedad->ubicacion) }}" required>  
                </div>  

                <div class="col-m6">
                    <label class="form-label fw-semibold">Servicios disponibles</label>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($servicios as $servicio)
                            <div class="form-check">
                                <input 
                                    class="form-check-input" 
                                    type="checkbox" 
                                    name="servicios[]" 
                                    value="{{ $servicio->id }}"
                                    {{ in_array($servicio->id, $propiedad->servicios->pluck('id')->toArray()) ? 'checked' : '' }}
                                >
                                <label class="form-check-label">
                                    {{ $servicio->name }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Imagen principal -->  
                <div class="col-12 mb-3">  
                    <label for="imagen_principal" class="form-label fw-semibold">Imagen principal</label>  
                    <input type="file" id="imagen_principal" name="imagen_principal" class="form-control shadow-sm" accept="image/*" onchange="previewImagenPrincipal(event)">  
                    <div class="mt-3 text-center">  
                        <img id="preview_principal" src="{{ asset('storage/' . $propiedad->imagen_principal) }}" class="img-thumbnail rounded shadow-sm" style="max-width: 200px;">  
                    </div>  
                </div>  

                        {{-- Mostrar imágenes existentes y opción de eliminar --}}
            @if($propiedad->imagenes->count())  
                <div class="col-12 mb-3">  
                    {{-- <label class="form-label">Otras Imágenes</label> --}}  
                    <div class="d-flex flex-wrap gap-3">  
                        @foreach($propiedad->imagenes as $imagen)  
                            <div style="position:relative;">  
                                {{-- Aquí puedes poner la imagen y botón de eliminar cuando decidas implementarlo --}}
                            </div>  
                        @endforeach  
                    </div>
                </div>
            @endif


            <div class="col-12 mb-3">  
                <label for="imagenes" class="form-label">Agregar nuevas imágenes (máximo 5 en total)</label>
                <input type="file" name="imagenes[]" class="form-control" accept="image/*" multiple onchange="previewImagenesAdicionales(event)">
                <div id="preview_adicionales" class="d-flex flex-wrap gap-2 mt-2"></div>
                <small class="text-muted"> solo puedes subir hasta 5 imagenes.</small>
                </div>
            </div>

            <button class="btn btn-primary">Actualizar Propiedad</button>
            <a href="{{ route('admin.propiedades.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
<script>
    function previewImagenPrincipal(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const output = document.getElementById('preview_principal');
            output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }

    function previewImagenesAdicionales(event) {
    const container = document.getElementById('preview_adicionales');
    container.innerHTML = ""; // Limpiar anteriores

    const files = event.target.files;
    if (files.length > 5) {
        alert('Solo puedes seleccionar hasta 5 imágenes.');
        event.target.value = ""; // Reestablecer
        return;
    }

    for (let i = 0; i < files.length; i++) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.createElement("img");
            img.src = e.target.result;
            img.style.width = "100px";   // tamaño uniforme
            img.style.height = "100px";
            img.style.objectFit = "cover";
            img.className = "rounded shadow-sm m-1"; // con margen
            container.appendChild(img);
        };
        reader.readAsDataURL(files[i]);
    }
}
</script>


