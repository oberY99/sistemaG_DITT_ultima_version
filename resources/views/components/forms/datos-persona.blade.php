@props(['tiposDocumentos', 'generos', 'tiposPersona'])

<div>
    <div class="mb-4">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label class="fw-semibold">Nombre completo<span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('datosPersonales.nombres') is-invalid @enderror" wire:model.defer="datosPersonales.nombres" placeholder="Nombres completos...">
                    @error('datosPersonales.nombres') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Tipo Documento <span class="text-danger">*</span></label>
                    <select class="form-control @error('datosPersonales.id_tipo_doc_person') is-invalid @enderror" wire:model="datosPersonales.id_tipo_doc_person" required disabled>
                        <option value="">DNI</option>
                        @foreach($tiposDocumentos as $tipo)
                        <option value="{{ $tipo->id_tipo_doc_person }}">{{ $tipo->tipo }}</option>
                        @endforeach
                    </select>
                    @error('datosPersonales.id_tipo_doc_person') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label class="form-label"><i class="fas fa-hashtag me-1"></i>N° Documento *</label>
                    <div class="input-group">
                        <input type="tel" class="form-control @error('datosPersonales.nro_doc') is-invalid @enderror" wire:model.debounce.500ms="datosPersonales.nro_doc" placeholder="Número de documento..." required pattern="[0-9]{8}" maxlength="8" minlength="8" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,8);">
                        <button class="btn btn-outline-secondary" type="button" wire:click="buscarPorDNI"><i class="fas fa-search"></i></button>
                    </div>
                    @error('datosPersonales.nro_doc') <div class="invalid-feedback">{{ $message }}</div> @enderror
@if(isset($dniDuplicado) && $dniDuplicado)
    <div class="invalid-feedback d-block">Ya existe una persona con ese documento.</div>
@endif
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label class="form-label"><i class="fas fa-envelope me-1"></i>Correo Electrónico *</label>
                    <input type="email" class="form-control @error('datosPersonales.correo') is-invalid @enderror" wire:model="datosPersonales.correo" placeholder="ejemplo@correo.com" required>
                    @error('datosPersonales.correo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <div class="form-group mb-3">
                <label class="form-label"><i class="fas fa-phone me-1"></i>Teléfono</label>
                <input type="text" class="form-control" wire:model="datosPersonales.telefono" placeholder="Teléfono de contacto...">
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="form-group mb-3">
                <label class="form-label"><i class="fas fa-map-marker-alt me-1"></i>Dirección</label>
                <input type="text" class="form-control" wire:model="datosPersonales.direccion" placeholder="Dirección completa...">
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label"><i class="fas fa-venus-mars me-1"></i>Género *</label>
            <select class="form-select @error('datosPersonales.id_genero') is-invalid @enderror" wire:model="datosPersonales.id_genero" required>
                <option value="">Seleccione...</option>
                @foreach($generos as $genero)
                    <option value="{{ $genero->id_genero }}">{{ $genero->nombre }}</option>
                @endforeach
            </select>
            @error('datosPersonales.id_genero') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4 mb-3">
            {{-- Espacio reservado para mantener la alineación --}}
        </div>
    </div>
</div>
