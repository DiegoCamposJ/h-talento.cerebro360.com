<br>
<div class="row">
    <div class="col-sm-12">
        <table id="dt-basic-example" class="table ">
                    <thead class="bg-info-900">

                      <th class="text-center">Pregunta</th>
                      <th class="text-center">Respuesta</th>
                      <th class="text-center">Tipo</th>
                    </thead>
                    <tbody>
                        @foreach($preguntasUsuario as $pregunta)
                        <tr>
                            <td class="text-left">{{$pregunta->descripcion}}</td>
                            <td class="text-center">{{$pregunta->valor}}</td>
                            <td class="text-center">{{$pregunta->tipo}}</td>
                        </tr>
                        @endforeach

                    </tbody>
        </table>
    </div>
</div>




