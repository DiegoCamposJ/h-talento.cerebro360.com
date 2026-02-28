@extends('layouts.app')
@section('title', 'Registrar Campaña')
@section('content')
@include('alerts.danger')
@include('alerts.errors')


 {!!Form::open(['class'=>'form-horizontal', 'route' => 'campana.store', 'method' => 'POST','files' => false])!!}
     @csrf
    <div class="row">

        <div class="col-sm-4">
        </div>
        <div class="col-sm-4">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>
                        Registrar Campaña
                    </h2>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Descripción</label>
                                <input type="text" name="descripción" id="descripción" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Herramienta Cerebral</label>
                                {!!Form::select('herramienta_id', $herramientas, null, [ 'id'=>'herramienta_id', 'class' => ' TpHerramienta form-control rounded-0 border-top-0 border-left-0 border-right-0 px-0']) !!}
                            </div>
                            @if( $rol == 'superadmin')

                                <div class="form-group" id="selectDemo">
                                    <label class="form-label" for="simpleinput">La Campaña es un Demo?</label>
                                    {!!Form::select('demo', ['NO' => 'NO', 'SI' => 'SI'], null,['class' => 'form-control rounded-0 border-top-0 border-left-0 border-right-0 px-0']) !!}
                                </div>
                                <div class="form-group" id="selectCapacitacion">
                                    <label class="form-label" for="simpleinput">La Campaña tiene acceso a Moodle ?</label>
                                    {!!Form::select('capacitacion', [0 => 'NO', 1 => 'SI'], null,['class' => 'form-control rounded-0 border-top-0 border-left-0 border-right-0 px-0']) !!}
                                </div>
                                <div class="form-group" id="selectResultados">
                                    <label class="form-label" for="simpleinput">El usuario puede ver los resultados de su test?</label>
                                    {!!Form::select('visualiza', ['NO' => 'NO', 'SI' => 'SI'], null,['class' => 'form-control rounded-0 border-top-0 border-left-0 border-right-0 px-0']) !!}
                                </div>

                            @endif
                            <div class="form-group" id="selectNotificacion">
                                <label class="form-label" for="simpleinput">Notificar a tu empresa cada vez que se finalice un test en esta campaña ?</label>
                                {!!Form::select('notificacion', ['NO' => 'NO', 'SI' => 'SI'], null,['class' => 'form-control rounded-0 border-top-0 border-left-0 border-right-0 px-0']) !!}
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Quien Participa en la Campaña?</label>
                                {!!Form::select('tipo', ['EMPRESA' => 'Toda la Empresa', 'PERSONALIZADA' => 'Personalizada'], null,['class' => 'form-control rounded-0 border-top-0 border-left-0 border-right-0 px-0']) !!}
                            </div>
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-secondary">
                                    {{ __('Registrar') }}
                                </button>
                                &nbsp;&nbsp;&nbsp;&nbsp;
                                {!! link_to_action('CampanaController@listarCampanas', $title = 'Cancelar', $parameters = [$slugEmpresa], $attributes = ['class' => 'btn btn-light waves-effect waves-themed'])  !!}
                            </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="col-sm-4">
        </div>
    </div>
{!!Form::close()!!}
@stop

@section('scripts')
<script>
    $(document).ready(function(){

        $( ".TpHerramienta" ).change(function()
        {
            if(this.value == "1")
            {
                $( "#selectDemo" ).show( "slow", function() {});
                $( "#selectCapacitacion" ).show( "slow", function() {});
            }
            else
            {
                $( "#selectDemo" ).hide( "slow", function() {});
                $( "#selectCapacitacion" ).hide( "slow", function() {});
            }

        });

    });

</script>
@stop

