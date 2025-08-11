<div>
  @if($curso->horarios->isEmpty() || $curso->inscripciones->isEmpty())
    <div class="alert alert-info">Agrega sesiones y alumnos inscritos para registrar asistencia.</div>
  @else
    <div class="table-responsive">
      <table class="table table-sm table-bordered align-middle">
        <thead>
          <tr>
            <th>Participante</th>
            @foreach($curso->horarios as $h)
              <th class="text-center">{{ optional($h->fecha)->format('d/m') }}<br>{{ substr((string)$h->hora_inicio,0,5) }}</th>
            @endforeach
          </tr>
        </thead>
        <tbody>
        @foreach($curso->inscripciones as $ins)
            <tr wire:key="{{ $ins->id_curso_inscripcion }}">
                <td>{{ $ins->nombre }}</td>
                @foreach($curso->horarios as $h)
                    @php
                        $a = $ins->hasMany(App\Models\CursoAsistencia::class,'id_curso_inscripcion','id_curso_inscripcion')
                            ->where('id_curso_horario',$h->id_curso_horario)->first();
                    @endphp
                    <td class="text-center">
                        <input type="checkbox" {{ ($a && $a->asistio) ? 'checked' : '' }} wire:click="toggle({{ $ins->id_curso_inscripcion }}, {{ $h->id_curso_horario }})" />
                    </td>
                @endforeach
            </tr>
        @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>


