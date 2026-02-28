<div class="row">

    <div class="col-sm-12 text-center">
        <div class="text-center fs-xxl fw-900 color-primary-600 keep-print-font pt-1 l-h-n m-0">
        ANÁLISIS de UNIVERSIDADES

        </div>
    </div>
</div>
<div class="row">
    <div class="col-sm-12">
        <table id="dt-basic-example" class="table table-bordered table-hover table-striped w-100">
            <thead class="bg-info-900">
            <th class="text-center">Profesión/Carrera</th>
              <th class="text-center">Universidad</th>
              <th class="text-center">Ciudad</th>
              <th class="text-center">Tipo</th>
            </thead>
            <tbody>
                @foreach($universidades as $universidad)
                <tr>
                    <td class="text-left">  {{$universidad->profesion}}</td>
                    <td class="text-left">  {{$universidad->tipo}}</td>
                    <td class="text-center">{{$universidad->nombre}}</td>
                    <td class="text-center">{{$universidad->ciudad}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>



