{{-- resources/views/admin/propiedades/index.blade.php --}}
@extends('layouts.admin')  

@section('title', 'Propiedades')  

@section('content')  
<div class="container my-4">  
    <div class="card shadow-sm border-0 rounded-4 p-4 mx-auto" style="max-width: 800px;">  
        <h2 class="text-center mb-4">Agregar nueva propiedad</h2>  

        <form method="POST" action="{{ route('admin.propiedades.store') }}" enctype="multipart/form-data" class="card p-4 shadow-sm rounded-4">  
            @csrf  

            <div class="row g-3">  

                <!-- Título -->  
                <div class="col-12">  
                    <label for="titulo" class="form-label fw-semibold">Título</label>  
                    <input type="text" name="titulo" class="form-control" placeholder="Ej. Vista al mar" required>  
                </div>  

                <!-- Descripción -->  
                <div class="col-12">  
                    <label for="descripcion" class="form-label fw-semibold">Descripción</label>  
                    <textarea name="descripcion" rows="4" class="form-control" placeholder="Describe la propiedad..." required></textarea>  
                </div>  

                <!-- Tipo de propiedad -->  
                <div class="col-md-6">  
                    <label for="tipo" class="form-label fw-semibold">Tipo de propiedad</label>  
                    <select name="tipo" class="form-control" required>  
                        <option value="" disabled selected>Selecciona un tipo</option>  
                        <option value="Departamento">Departamento</option>  
                        <option value="Cabaña">Cabaña</option>  
                        <option value="Casa">Casa</option>  
                        <option value="Edificios">Edificios</option>  
                        <option value="Habitacion">Habitación</option>  
                    </select>  
                </div>  

                <!-- Cantidad de huéspedes -->  
                <div class="col-md-6">  
                    <label for="huespedes" class="form-label fw-semibold">Cantidad de huéspedes</label>  
                    <input type="number" name="huespedes" class="form-control" min="1" placeholder="Ej. 4" required>  
                </div>  

                <!-- Precio por noche -->  
                <div class="col-md-6">  
                    <label for="precio" class="form-label fw-semibold">Precio por noche ($)</label>  
                    <input type="number" name="precio" class="form-control" step="1" min="0" placeholder="Ej. 150" required>  
                </div>  


                <!-- Ubicación -->  
                <div class="col-md-6">  
                    <label for="ubicacion" class="form-label fw-semibold">Ubicación</label>  
                    <input type="text" name="ubicacion" class="form-control" placeholder="Ej. Playa del Carmen" required>  
                </div>  

                <div class="col-12">
    <label class="form-label fw-semibold">Servicios disponibles</label>
    <div class="d-flex flex-wrap gap-2">
        @foreach($servicios as $servicio)
            <div class="form-check">
                <input 
                    class="form-check-input" 
                    type="checkbox" 
                    name="servicios[]" 
                    value="{{ $servicio->id }}"
                    {{ is_array(old('servicios')) && in_array($servicio->id, old('servicios')) ? 'checked' : '' }}
                >
                <label class="form-check-label">
                    {{ $servicio->name }}
                </label>
            </div>
        @endforeach
    </div>
</div>

                <!-- Imagen principal -->  
                <div class="col-12 mt-3">  
                    <label for="imagen_principal" class="form-label fw-semibold">Imagen principal</label>  
                    <input type="file" name="imagen_principal" class="form-control" accept="image/*" onchange="previewImagenPrincipal(event)" required>  
                    <div class="mt-2 d-flex justify-content-center">  
                        <img id="preview_principal" class="rounded shadow" width="200" style="display: none;">  
                    </div>  
                </div>  

                <!-- Otras imágenes -->  
                <div class="col-12 mt-3">  
                    <label for="imagenes" class="form-label fw-semibold">Otras imágenes (máximo 5)</label>  
                    <input type="file" name="imagenes[]" class="form-control" accept="image/*" multiple onchange="previewImagenesAdicionales(event)">  
                    <div id="preview_adicionales" class="d-flex flex-wrap gap-3 mt-2"></div>  
                    <small class="text-muted">Puedes seleccionar hasta 5 imágenes</small>  
                </div>  
            </div>  

            <!-- Botón -->  
            <div class="d-flex justify-content-between gap-2 mt-4">
                <a href="{{ route('admin.propiedades.index') }}" class="btn btn-secondary w-50">Cancelar</a>
                <button type="submit" class="btn btn-primary w-50">Guardar propiedad</button>
            </div>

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
            output.style.display = 'block'; // Mostrar la imagen
        };
        if(event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }

    function previewImagenesAdicionales(event) {
        const previewContainer = document.getElementById('preview_adicionales');
        previewContainer.innerHTML = ""; // Limpiar previas

        const files = event.target.files;
        if (files.length > 5) {
            alert('Solo puedes seleccionar hasta 5 imágenes.');
            event.target.value = ""; // Borrar selección
            return;
        }

        for (let i = 0; i < files.length; i++) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement("img");
                img.src = e.target.result;
                img.width = 120;
                img.height = 120;
                img.style.objectFit = 'cover';
                img.classList.add("rounded", "shadow-sm", "me-2");
                previewContainer.appendChild(img);
            };
            reader.readAsDataURL(files[i]);
        }
    }
</script>