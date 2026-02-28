@if(count($errors) > 0)

<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Error: </strong>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true"><i class="fal fa-times-circle"></i></span>
    </button>
    @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
    @endforeach

</div>

@endif




