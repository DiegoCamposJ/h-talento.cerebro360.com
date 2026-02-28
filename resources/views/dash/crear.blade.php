@extends('layouts.app')
@section('title', 'Registrar Dashboard')
@section('content')
@include('alerts.danger')
@include('alerts.errors')


 {!!Form::open(['class'=>'form-horizontal', 'route' => 'dash.store', 'method' => 'POST','files' => false])!!}
     @csrf
    <div class="row">

        <div class="col-sm-4">
        </div>
        <div class="col-sm-4">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>
                        Registrar Dashboard
                    </h2>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Descripción</label>
                                <input type="text" name="descripcion" id="descripcion" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="simpleinput">Detalle</label>
                                <input type="text" name="detalle" id="detalle" class="form-control form-control-lg rounded-0 border-top-0 border-left-0 border-right-0 px-0">
                            </div>

                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-secondary">
                                    {{ __('Registrar') }}
                                </button>
                                &nbsp;&nbsp;&nbsp;&nbsp;
                                {!! link_to_action('DashboardController@listarDash', $title = 'Cancelar', $parameters = [$slugEmpresa], $attributes = ['class' => 'btn btn-light waves-effect waves-themed'])  !!}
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

