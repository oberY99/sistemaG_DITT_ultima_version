<div class="step-content">
    <h5 class="mb-4"><i class="fas fa-calendar-alt text-primary mr-2"></i>Fechas y Presupuesto</h5>
    
    <div class="row">
        <div class="col-md-6">
            <div class="form-group required">
                <label for="fecha_inicio">Fecha de Inicio</label>
                <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" required>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group">
                <label for="fecha_fin">Fecha de Finalización</label>
                <input type="date" class="form-control" id="fecha_fin" name="fecha_fin">
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group">
                <label for="presupuesto">Presupuesto (S/.)</label>
                <input type="number" step="0.01" min="0" class="form-control" id="presupuesto" name="presupuesto" placeholder="0.00">
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="form-group">
                <label for="moneda">Moneda</label>
                <select class="form-control" id="moneda" name="moneda">
                    <option value="PEN">Nuevos Soles (S/.)</option>
                    <option value="USD">Dólares (US$)</option>
                    <option value="EUR">Euros (€)</option>
                </select>
            </div>
        </div>
    </div>
    
    <h5 class="mt-4 mb-3"><i class="fas fa-cogs text-primary mr-2"></i>Detalles Técnicos</h5>
    
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label for="objetivos">Objetivos</label>
                <textarea class="form-control" id="objetivos" name="objetivos" rows="3" 
                         placeholder="Describa los objetivos del proyecto..."></textarea>
            </div>
        </div>
        
        <div class="col-md-12">
            <div class="form-group">
                <label for="alcance">Alcance</label>
                <textarea class="form-control" id="alcance" name="alcance" rows="3" 
                         placeholder="Describa el alcance del proyecto..."></textarea>
            </div>
        </div>
        
        <div class="col-md-12">
            <div class="form-group">
                <label for="metodologia">Metodología</label>
                <textarea class="form-control" id="metodologia" name="metodologia" rows="3" 
                         placeholder="Describa la metodología a utilizar..."></textarea>
            </div>
        </div>
    </div>
</div>
