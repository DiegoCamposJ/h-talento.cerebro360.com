@extends('layouts.app')
@section('content')
@include('alerts.danger')
@include('alerts.errors')

<form action="{{ route('deparmaneto.importexcel') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row">

        <div class="col-lg-4">
        </div>
        <div class="col-lg-4">
            <div id="panel-1" class="panel">
                <div class="panel-hdr">
                    <h2>
                        Importar Departamentos
                    </h2>
                </div>
                <div class="panel-container show">
                    <div class="panel-content">
                        <div class="form-group">
                            <input type="file" name="file">
                        </div>
                        <div class="form-group text-center">
                            <button type="submit" class="btn btn-secondary">
                                {{ __('Cargar') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="col-lg-4">
        </div>
    </div>
</form>




@endsection
