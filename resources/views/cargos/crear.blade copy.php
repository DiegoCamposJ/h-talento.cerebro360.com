@extends('layouts.app')
@section('title', 'Registrar Levantamiento')
@section('content')
@include('alerts.danger')
@include('alerts.errors')


 {!!Form::open(['class'=>'form-horizontal', 'route' => 'cargo.store', 'method' => 'POST','files' => false])!!}
     @csrf

    <div id="panel-1" class="panel">
        <div class="panel-hdr">
            <h2>LEVANTAMIENTO DE CARGO</h2>
            <div class="panel-toolbar">
                <button class="btn btn-panel waves-effect waves-themed" data-action="panel-collapse" data-toggle="tooltip" data-offset="0,10" data-original-title="Collapse"></button>
            </div>
        </div>
        <div class="panel-container show">
            <div class="panel-content">
                <div class="row">
                    <div class="col-sm-4">
                        <label class="form-label" for="simpleinput">Nombre cargo</label>
                        <input type="text" name="cargo" id="cargo" value="{{ old('cargo') }}" class="form-control form-control-sm">
                        <br>
                        <label class="form-label" for="simpleinput">Nivel del cargo</label>
                        {!!Form::select('nivel', $niveles, null, ['class' => 'form-control form-control-sm']) !!}
                        <br>
                        <label class="form-label" for="simpleinput">Área de trabajo</label>
                        {!!Form::select('area', $areast, null, ['class' => 'form-control form-control-sm']) !!}
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label" for="simpleinput">Cargo superior inmediato</label>
                        <input type="text" name="cargo_supervisor" id="cargo_supervisor" value="{{ old('cargo_supervisor') }}" class="form-control form-control-sm">
                        <br>
                        <label class="form-label" for="simpleinput">Cargos bajo su dependencia</label>
                        <input type="text" name="cargo_par" id="cargo_par" value="{{ old('cargo_par') }}" class="form-control form-control-sm">
                        <br>
                        <label class="form-label" for="simpleinput">Número de personas en rol similar</label>
                        <input type="text" name="num_roles" id="num_roles" value="{{ old('num_roles') }}" class="form-control form-control-sm">
                        <br>
                        <label class="form-label" for="simpleinput">Tiempo para proceso de selección</label>
                        <input type="text" name="tiempo" id="tiempo" value="{{ old('tiempo') }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label" for="simpleinput">Perspectiva</label>
                        <select id="tipoB4L" name="tipoB4L" class="B4Lt form-control form-control-sm">
                            <option value="0" selected="selected">Seleccione</option>
                            <option value="INDIVIDUAL">Individual</option>
                            <option value="B4L">Colectivo</option>
                        </select>
                        <label id="lblevaluador" class="form-label" for="simpleinput">Evaluador Supervisor</label>
                        {!!Form::select('evaluador_super', $personal, null, [ 'id' =>'evaluador_super', 'class' => 'form-control form-control-sm']) !!}
                        <br>
                        <label id="lblpar" class="form-label" for="simpleinput">Evaluador Par</label>
                        {!!Form::select('evaluador_par', $personal, null, ['id' =>'evaluador_par', 'class' => 'form-control form-control-sm']) !!}
                        <br>
                        <label id="lblth" class="form-label" for="simpleinput">Evaluador Talento Humano</label>
                        {!!Form::select('evaluador_th', $personal, null, ['id' =>'evaluador_th', 'class' => 'form-control form-control-sm']) !!}

                    </div>
                </div>
                <br>
                <span class="badge border border-primary text-primary">CUADRANCIAS (Deben sumar 100)</span>
                <div class="row">
                    <div class="col-sm-4">
                    <label class="form-label" for="simpleinput">Talento Humano</label>
                        <input type="text" name="pon_talentoh" id="pon_talentoh" value="{{ old('pon_talentoh') }}" class="form-control form-control-sm">
                        <br>
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label" for="simpleinput">Evaluador Supervisor</label>
                        <input type="text" name="pon_supervisor" id="pon_talentoh" value="{{ old('pon_supervisor') }}" class="form-control form-control-sm">
                        <br>                        
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label" for="simpleinput">Evaluador Par</label>
                        <input type="text" name="pon_par" id="pon_par" value="{{ old('pon_par') }}" class="form-control form-control-sm">
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="panel" id="panelCuadrancias">
        <div class="panel-hdr">
            <h2> INGRESO DE DATOS Y PONDERACIÓN </h2>
        </div>
        <div class="panel-container show">
            <div class="panel-content">
                <div class="row">
                    <div class="col-sm-4">
                        <span class="badge border border-primary text-primary">MATRIZ DE LEVANTAMIENTO DE CARGO</span>
                        <br><br>
                        <label class="form-label" for="simpleinput">CUADRANTE A</label>
                        <input type="text" name="cuadrantea" id="cuadrantea" value="{{ old('cuadrantea') }}" class="form-control form-control-sm">
                        <br>
                        <label class="form-label" for="simpleinput">CUADRANTE B</label>
                        <input type="text" name="cuadranteb" id="cuadranteb" value="{{ old('cuadranteb') }}" class="form-control form-control-sm">
                        <br>
                        <label class="form-label" for="simpleinput">CUADRANTE C</label>
                        <input type="text" name="cuadrantec" id="cuadrantec" value="{{ old('cuadrantec') }}" class="form-control form-control-sm">
                        <br>
                        <label class="form-label" for="simpleinput">CUADRANTE D</label>
                        <input type="text" name="cuadranted" id="cuadranted" value="{{ old('cuadranted') }}" class="form-control form-control-sm">
                        <br>
                        <label class="form-label" for="simpleinput">NÚMERO DE FUNCIONES CALIFICADAS</label>
                        <input type="text" name="num_funciones" id="num_funciones" value="{{ old('num_funciones') }}" class="form-control form-control-sm">

                    </div>
                    
                    <div class="col-sm-4">
                        <span class="badge border border-primary text-primary">BRAIN 4 LIFE</span>
                        <br><br>


                        <label class="form-label" for="simpleinput">Lineal - Lateral A</label>
                        <input type="text" name="b4L_lineal_lateralA" id="b4L_lineal_lateralA" value="{{ old('b4L_lineal_lateralA') }}" class="form-control form-control-sm">
                        <br>
                        <label class="form-label" for="simpleinput">Frontal - Basal B</label>
                        <input type="text" name="b4L_frontal_basalB" id="b4L_frontal_basalB" value="{{ old('b4L_frontal_basalB') }}" class="form-control form-control-sm">
                    </div>
                </div>


            </div>
        </div>
    </div>

    <div class="form-group text-center">
        <button type="submit" class="btn btn-secondary">{{ __('Registrar') }}</button
        <i class="fas fa-h1"></i>
        {{ link_to_action('CargoController@listarCargos', $title = 'Cancelar', $parameters = [$slugEmpresa], $attributes = ['class' => 'btn btn-light waves-effect waves-themed']) }}
    </div>

{!!Form::close()!!}
@stop
@section('scripts')
<script>
    $(document).ready(function(){

                
        
        $( ".B4Lt" ).change(function()
        {
            if(this.value == "INDIVIDUAL")
            {
                //$( "#panelCuadrancias" ).hide( "slow", function() {});
                $( "#evaluador_super" ).hide( "slow", function() {});
                $( "#lblevaluador" ).hide( "slow", function() {});
                $( "#evaluador_par" ).hide( "slow", function() {});
                $( "#lblpar" ).hide( "slow", function() {});
                // $( "#evaluador_th" ).hide( "slow", function() {});
                // $( "#lblth" ).hide( "slow", function() {});


            }
            else
            {
                //$( "#panelCuadrancias" ).show( "slow", function() {});
                $( "#evaluador_super" ).show( "slow", function() {});
                $( "#lblevaluador" ).show( "slow", function() {});
                $( "#evaluador_par" ).show( "slow", function() {});
                $( "#lblpar" ).show( "slow", function() {});
                // $( "#evaluador_th" ).show( "slow", function() {});
                // $( "#lblth" ).show( "slow", function() {});
            }

        });

    });

</script>
@stop
