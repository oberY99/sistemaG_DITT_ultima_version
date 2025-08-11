<div>
  @if($actividad->horarios->isEmpty() || $actividad->inscripciones->isEmpty())
    <div class="alert alert-info">Agrega sesiones e inscritos para registrar asistencia.</div>
  @else
    <div class="table-responsive">
      <table class="table table-sm table-bordered align-middle">
        <thead>
          <tr>
            <th>Participante</th>
            @foreach($actividad->horarios as $h)
              <th class="text-center">{{ optional($h->fecha)->format('d/m') }}<br>{{ substr((string)$h->hora_inicio,0,5) }}</th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          @foreach($actividad->inscripciones as $ins)
            <tr>
              <td>{{ $ins->nombre }}</td>
              @foreach($actividad->horarios as $h)
                @php
                  $a = $ins->hasMany(App\Models\ActividadAsistencia::class,'id_actividad_inscripcion','id_actividad_inscripcion')
                       ->where('id_actividad_horario',$h->id_actividad_horario)->first();
                @endphp
                <td class="text-center">
                  <input type="checkbox" {{ ($a && $a->asistio) ? 'checked' : '' }} wire:click="toggle({{ $ins->id_actividad_inscripcion }}, {{ $h->id_actividad_horario }})" />
                </td>
              @endforeach
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>


