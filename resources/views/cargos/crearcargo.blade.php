@extends('layouts.app')
@section('title', 'Registrar Levantamiento')
@section('content')
@include('alerts.danger')
@include('alerts.errors')

<div class="row">
    <div class="col-sm-3">
    </div>
    <div class="col-sm-6">
        {!!Form::open(['class'=>'form-horizontal', 'route' => 'cargo.store', 'method' => 'POST','files' => false])!!}
            @csrf
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>LEVANTAMIENTO DE CARGO</h2>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                        <div class="row">
                            <div class="col-sm-6">
                                <label class="form-label" for="simpleinput">Nombre cargo</label>
                                <input type="text" name="cargo" id="cargo" value="{{ old('cargo') }}" class="form-control form-control-sm" placeholder="Ingrese el nombre del cargo">
                                <br>
                                <label class="form-label" for="simpleinput">Nivel del cargo</label>
                                {!!Form::select('nivel', $niveles, null, ['class' => 'form-control form-control-sm']) !!}
                                <br>
                                <label class="form-label" for="simpleinput">Área de trabajo</label>
                                {!!Form::select('area', $areast, null, ['class' => 'form-control form-control-sm']) !!}
                                <br>
                                <label class="form-label" for="simpleinput">Perspectiva del levantamiento</label>
                                <select id="tipoB4L" name="tipoB4L" class="B4Lt form-control form-control-sm">
                                    <option value="0" selected="selected">Seleccione</option>
                                    <option value="INDIVIDUAL">Individual</option>
                                    <option value="COLECTIVO">Colectivo</option>
                                </select>
                            </div>

                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-9">
                                        <label id="lblth" class="form-label" for="simpleinput">Talento Humano</label>
                                        {!!Form::select('evaluador_th', $personal, null, ['id' =>'evaluador_th', 'class' => 'form-control form-control-sm']) !!}
                                    </div>
                                    <div class="col-sm-3 text-center">
                                        <label id="lblponth" class="form-label" for="simpleinput">%</label>
                                        <input type="number" name="pond_th" id="pond_th"  value="{{ old('pond_th') }}" class="form-control form-control-sm">
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-sm-9">
                                        <label  id="lblevaluador" class="form-label" for="simpleinput">Evaluador Supervisor</label>
                                        {!!Form::select('evaluador_supervisor', $personal, null, [ 'id' =>'evaluador_supervisor', 'class' => 'form-control form-control-sm']) !!}
                                    </div>
                                    <div class="col-sm-3 text-center">
                                        <label id="lblponsuper" class="form-label" for="simpleinput">%</label>
                                        <input type="number" name="pond_supervisor" id="pond_supervisor" value="{{ old('pond_supervisor') }}" class="form-control form-control-sm">
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-sm-9">
                                        <label id="lblpar" class="form-label" for="simpleinput">Evaluador Par</label>
                                        {!!Form::select('evaluador_par', $personal, null, ['id' =>'evaluador_par', 'class' => 'form-control form-control-sm']) !!}
                                    </div>
                                    <div class="col-sm-3 text-center">
                                        <label id="lblponpar" class="form-label" for="simpleinput">%</label>
                                        <input type="number" name="pond_par" id="pond_par" value="{{ old('pond_par') }}" class="form-control form-control-sm">
                                    </div>
                                </div>
                                <input id="slugEmpresa" name="slugEmpresa" type="hidden" value="{{ $slugEmpresa}}">

                            </div>
                        </div>
                        <br>
                        <hr>
                        <div class="form-group text-center">
                            <button type="submit" class="btn btn-secondary">{{ __('Registrar') }}</button
                            <i class="fas fa-h1"></i>
                            {!! link_to_action('CargoController@listarCargos', $title = 'Cancelar', $parameters = [$slugEmpresa], $attributes = ['class' => 'btn btn-light waves-effect waves-themed'])  !!}
                        </div>

                    </div>
                </div>
            </div>
        {!!Form::close()!!}
    </div>
    <div class="col-sm-3">
    </div>
</div>


@stop
@section('scripts')
<script>
    $(document).ready(function(){

        $( ".B4Lt" ).change(function()
        {
            if(this.value == "INDIVIDUAL")
            {
                $( "#lblevaluador" ).hide( "slow", function() {});
                $( "#lblpar" ).hide( "slow", function() {});
                $( "#lblponsuper" ).hide( "slow", function() {});
                $( "#lblponpar" ).hide( "slow", function() {});
                $( "#lblponth" ).hide( "slow", function() {});

                $( "#evaluador_supervisor" ).hide( "slow", function() {});
                $( "#evaluador_par" ).hide( "slow", function() {});
                $( "#pond_supervisor" ).hide( "slow", function() {});
                $( "#pond_par" ).hide( "slow", function() {});
                $( "#pond_th" ).hide( "slow", function() {});


            }
            else
            {
                $( "#lblevaluador" ).show( "slow", function() {});
                $( "#lblpar" ).show( "slow", function() {});
                $( "#lblponsuper" ).show( "slow", function() {});
                $( "#lblponpar" ).show( "slow", function() {});
                $( "#lblponth" ).show( "slow", function() {});

                $( "#evaluador_supervisor" ).show( "slow", function() {});
                $( "#evaluador_par" ).show( "slow", function() {});
                $( "#pond_supervisor" ).show( "slow", function() {});
                $( "#pond_par" ).show( "slow", function() {});
                $( "#pond_th" ).show( "slow", function() {});




            }

        });

    });

</script>
@stop
