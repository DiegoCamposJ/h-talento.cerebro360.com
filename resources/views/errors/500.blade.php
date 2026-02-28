<link rel="stylesheet" media="screen" href="https://fontlibrary.org/face/koodak" type="text/css"/>
<link href="https://fonts.googleapis.com/css?family=Philosopher&display=swap" rel="stylesheet">
{!!Html::style('css/cloud.css')!!}


<div id="clouds">
            <div class="cloud x1"></div>
            <div class="cloud x1_5"></div>
            <div class="cloud x2"></div>
            <div class="cloud x3"></div>
            <div class="cloud x4"></div>
            <div class="cloud x5"></div>
        </div>
        <div class='c'>
            <div class='_404'>500</div>
            <hr>
            <div class='_1'>Error General</div>
            <div class="_1"> {{ $exception->getMessage() }} </div>
            <br>
            <a class='btn' href="{{  url()->previous() }}">Retornar</a>
        </div>
