<section class="section">
    <div class="row">
      <div class="col-lg-12">

        <h5 class="card-title pb-0">User Details</h5>
        <hr class="form-divider">
        

<div class="row g-3">

    <div class="col-md-6 col-sm-6 col-xs-12">
        {!! Form::label('name', 'Student Name', ['class' => "form-label required"]) !!}
        {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Enter Student Name', 'disabled' => $viewOnly ? 'disabled' : null]) !!}
    </div>
    

    <div class="col-md-6 col-sm-6 col-xs-12">
        {!! Form::label('email', 'Email ID', ['class'=>"form-label ",'disabled' => $viewOnly ?? false]) !!}
        {!! Form::text('email', null, ['class' => 'form-control', 'placeholder' => 'Enter Email', 'disabled' => $viewOnly ? 'disabled' : null]) !!}
    </div>

    <div class="col-md-6 col-sm-6 col-xs-12">
        {!! Form::label('mobile_no', 'Mobile No.', ['class'=>"form-label ",'disabled' => $viewOnly ?? false]) !!}
        {!! Form::text('mobile_no', null, ['class' => 'form-control', 'placeholder' => 'Enter Mobile No.', 'disabled' => $viewOnly ? 'disabled' : null]) !!}
    </div>

    @if($viewOnly != true)
    <div class="col-md-6 col-sm-6 col-xs-12">
        {!! Form::label('password', 'Password', ['class'=>"form-label ",'disabled' => $viewOnly ?? false]) !!}
        {!! Form::text('password',null, ['class' => 'form-control', 'placeholder' => 'Enter Password ', 'disabled' => $viewOnly ? 'disabled' : null]) !!}
    @endif
    </div>

    
</div>
</div>
</div>
</section>
