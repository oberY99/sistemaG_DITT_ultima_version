<div>
    <div class="controls-section">
        <div class="controls-row">
            <div class="search-section-solo search-section">
                <div class="search-container">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" class="search-input" placeholder="Buscar DOI por título, código o inventor" wire:model.live="search" />
                </div>
                <button class="btn btn-new-project" wire:click="openCreate" style="display:flex;align-items:center;gap:6px;">
                    <i class="bi bi-plus-lg"></i>
                    <span>Nueva DOI</span>
                </button>
            </div>
        </div>
    </div>

    <div class="table-section">
        <div class="table-responsive">
            <table class="table table-hover align-middle" x-data>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Título</th>
                        <th>Inventor(es)</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dois as $d)
                        <tr>
                            <td class="skeleton-line" style="width:120px"></td>
                            <td class="skeleton-line" style="width:40%"></td>
                            <td class="skeleton-line" style="width:25%"></td>
                            <td><span class="badge bg-secondary">Pendiente</span></td>
                            <td class="skeleton-line" style="width:120px"></td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn-icon edit" title="Editar"><i class="bi bi-pencil"></i></button>
                                    <button class="btn-icon delete" title="Eliminar"><i class="bi bi-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="bi bi-folder2-open"></i>
                                    <h6>Sin DOI registrados</h6>
                                    <p>Cuando definamos el modelo de PI, esta tabla se llenará automáticamente.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-section">
            <div class="pagination-info">Mostrando {{ $dois->firstItem() ?? 0 }} - {{ $dois->lastItem() ?? 0 }} de {{ $dois->total() ?? 0 }}</div>
            <div class="pagination-modern">
                <span class="nav" aria-disabled="true">«</span>
                <span class="page is-active">1</span>
                <span class="nav" aria-disabled="true">»</span>
            </div>
        </div>
    </div>

    @if($showModal)
        <div class="livewire-modal-overlay" wire:key="modal-doi" x-data x-transition.opacity>
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="bi bi-journal-text"></i>
                            Nueva DOI (Plantilla)
                        </h5>
                        <button type="button" class="btn-close-custom" wire:click="closeModal">✕</button>
                    </div>
                    <div class="modal-body">
                        <div class="modal-form">
                            <div class="form-group">
                                <label class="form-label">Título</label>
                                <input type="text" class="form-input @error('form.titulo') is-invalid @enderror" placeholder="Título provisional" wire:model.defer="form.titulo">
                                @error('form.titulo')<span class="text-danger small">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Inventores</label>
                                <input type="text" class="form-input" placeholder="Buscar persona (nombre o DNI)" wire:model.live="inventorSearch">
                                @if(!empty($inventorOptions))
                                    <div class="list-group" style="max-height: 180px; overflow:auto; border:1px solid #e5e7eb; border-radius:6px; margin-top:6px;">
                                        @foreach($inventorOptions as $opt)
                                            <button type="button" class="list-group-item list-group-item-action" wire:click="selectInventor({{ $opt['id'] }})">{{ $opt['label'] }}</button>
                                        @endforeach
                                    </div>
                                @endif
                                @if(!empty($form['inventores']))
                                    <div class="d-flex" style="gap:6px; flex-wrap:wrap; margin-top:8px;">
                                        @foreach($form['inventores'] as $invId)
                                            <span class="badge bg-info">{{ $invId }} <a href="#" class="text-white ms-1" wire:click.prevent="removeInventor({{ $invId }})">×</a></span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <div class="form-group">
                                <label class="form-label">Resumen</label>
                                <textarea class="form-input @error('form.resumen') is-invalid @enderror" rows="3" placeholder="Resumen provisional" wire:model.defer="form.resumen"></textarea>
                                @error('form.resumen')<span class="text-danger small">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-cancel" wire:click="closeModal">Cancelar</button>
                        <button class="btn btn-save" wire:click="save">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>


