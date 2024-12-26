<section class="section">
    <div class="row">
      <div class="col-lg-12">

        <h5 class="card-title pb-0">Student Details</h5>
        <hr class="form-divider">

<div class="row g-3">
    <div class="col-md-6 col-sm-6 col-xs-12">
        {!! Form::label('admission_no', 'Admission No./Sr.No.', ['class'=>"form-label required "]) !!}
        {!! Form::text('admission_no', $userData->userAdditionalDetail->admission_no ?? null, ['class' => 'form-control', 'placeholder' => 'Enter Admission Number', 'disabled' => $viewOnly ? 'disabled' : null]) !!}
    </div>

    <div class="col-md-6 col-sm-6 col-xs-12">
        {!! Form::label('admission_date', 'Admission Date', ['class' => "form-label required"]) !!}
        {!! Form::date('admission_date', $userData->studentDetails->doj ?? null, ['class' => 'form-control', 'disabled' => $viewOnly ? 'disabled' : null]) !!}
    </div>

    <div class="col-md-6 col-sm-6 col-xs-12">
        {!! Form::label('name', 'Student Name', ['class'=>"form-label required"]) !!}
        {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Enter Student Name', 'disabled' => $viewOnly ? 'disabled' : null]) !!}
    </div>

    <div class="col-md-6 col-sm-6 col-xs-12">
        {!! Form::label('dob', 'Date of Birth', ['class' => "form-label required"]) !!}
        {!! Form::date('dob', $userData->studentDetails->dob ?? null, ['class' => 'form-control', 'disabled' => $viewOnly ? 'disabled' : null]) !!}
    </div>

    <div class="col-md-6 col-sm-6 col-xs-12">
        {!! Form::label('class', 'Select Class', ['class'=>"form-label required"]) !!}
        {{ Form::select('class', $classes, $userData->studentDetails->class ?? null, ['class'=>'form-select','placeholder'=>'--Select--', 'disabled' => $viewOnly ? 'disabled' : null]) }}   
    </div>

    <div class="col-md-6 col-sm-6 col-xs-12">
        {!! Form::label('section', 'Select Section', ['class'=>"form-label required"]) !!}
        {{ Form::select('section', config('constants.SUBSCRIPTION_PLAN_TYPES'), $userData->studentDetails->section ?? null, ['class'=>'form-select','placeholder'=>'--Select--', 'disabled' => $viewOnly ? 'disabled' : null]) }}   
    </div>

    <div class="col-md-6 col-sm-6 col-xs-12">
        {!! Form::label('parent_mobile_no', 'Parent/Guardian Mobile Number', ['class'=>"form-label required "]) !!}
        {!! Form::text('parent_mobile_no', $userData->mobile_no ?? null, ['class' => 'form-control', 'placeholder' => 'Enter Parent/Guardian Mobile Number', 'disabled' => $viewOnly ? 'disabled' : null]) !!}
    </div>
    
</div>
</div>
</div>
</section>
