@extends('layouts.app')
@section('content')
@include('alerts.success')
@include('alerts.danger')
@include('alerts.errors')

@section('title', 'Carga Masiva')


    {!! Form::open(array('action' => array('EvaluacionController@procesarBatchEvaluaciones', $empresa_slug), 'method' => 'POST', 'files' => true))  !!}

    @csrf
    <div class="row">

        <div class="col-sm-3">
        </div>
        <div class="col-sm-6">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>
                        Carga Masiva Participantes
                    </h2>
                    <br>
                    <a href="{{ URL::to( '/ad/EjemploCarga.xlsx')  }}" target="_blank"><i class="fa fa-file-pdf-o"></i> <span class="nav-label"> Archivo Ejemplo Carga</a>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <input type="file" name="archivo">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                    <label class="form-label" for="simpleinput">Número Participantes</label>
                                    {!! Form::number('nparticipantes', '10', ['min' => '10', 'max' => 200, 'class' => 'text-center ']) !!}

                            </div>
                        </div>
                        <br><br>
                        <div class="form-group text-center">
                            <button type="submit" class="btn btn-secondary">
                                {{ __('Validar Archivo') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="col-sm-3">
        </div>
    </div>
</form>




@endsection
