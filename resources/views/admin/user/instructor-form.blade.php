<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <h5 class="card-title pb-0">Instructor Details</h5>
            <hr class="form-divider">

            <div class="row g-3">

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('name', 'First Name', ['class' => 'form-label required ']) !!}
                    {!! Form::text('name', null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter First Name',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                {{-- @dump($userData->userAdditionalDetail) --}}
                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('last_name', 'Last Name', ['class' => 'form-label required']) !!}
                    {!! Form::text('last_name', $userData->userAdditionalDetail->last_name ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Last Name',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('gender', 'Gender', ['class' => 'form-label required']) !!}
                    {{ Form::select('gender', config('constants.GENDER'), $userData->userAdditionalDetail->gender ?? null, ['class' => 'form-select', 'placeholder' => '--Select--', 'disabled' => $viewOnly ? 'disabled' : null]) }}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('age', 'Age', ['class' => 'form-label required ']) !!}
                    {!! Form::text('age', $userData->userAdditionalDetail->age ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Age',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('email', 'Email', ['class' => 'form-label required']) !!}
                    {!! Form::text('email', null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Email',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('mobile_no', 'Mobile No.', ['class' => 'form-label required']) !!}
                    {!! Form::text('mobile_no', null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Mobile No.',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('address', 'Address', ['class' => 'form-label required']) !!}
                    {!! Form::text('address', $userData->userAdditionalDetail->address ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Address',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>
                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('image', 'Profile Image', ['class' => 'form-label']) !!}
                    {!! Form::file('image', ['class' => 'form-control', 'disabled' => $viewOnly ? 'disabled' : null]) !!}
                    @if ($flag === 1)
                        <img src="{{ Storage::url('uploads/user/instructor/' . $userData->userAdditionalDetail->image) }}"
                            alt="image" width="200" height="100">
                    @endif
                </div>
                {{-- <div class="col-md-6 col-sm-6 col-xs-12">
        {!! Form::label('city', 'City', ['class'=>"form-label required"]) !!}
        {{ Form::select('city', config('constants.SUBSCRIPTION_PLAN_TYPES'), null, ['class'=>'form-select','placeholder'=>'--Select--']) }}   
    </div>

    <div class="col-md-6 col-sm-6 col-xs-12">
        {!! Form::label('state', 'State', ['class'=>"form-label required"]) !!}
        {{ Form::select('state', config('constants.SUBSCRIPTION_PLAN_TYPES'), null, ['class'=>'form-select','placeholder'=>'--Select--']) }}   
    </div>

    <div class="col-md-6 col-sm-6 col-xs-12">
        {!! Form::label('country', 'Country', ['class'=>"form-label required"]) !!}
        {{ Form::select('country', config('constants.SUBSCRIPTION_PLAN_TYPES'), null, ['class'=>'form-select','placeholder'=>'--Select--']) }}   
    </div> --}}
                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('country', 'Country', ['class' => 'form-label required']) !!}
                    {!! Form::select('country', ['india' => 'India'], $userData->userAdditionalDetail->country ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Select Country',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="form-group col-md-6">
                    <label for="state">State</label>
                    <select class="form-control" id="state" name='state' wire:change="stateChanged"
                        wire:model="selectedState" @if ($viewOnly) disabled @endif>
                        <option value="">Select State</option>
                        @foreach ($states as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- <div class="col-md-6 col-sm-6 col-xs-12">
        {!! Form::label('state', 'State') !!} <b>*</b>
        {{ Form::select('state', $states, $userData->userAdditionalDetail->state ?? null, [
            'class' => 'form-select', 
            'placeholder' => 'Select', 
            'id' => 'state-select', 
            'wire:model' => 'selectedState', 
            'wire:change' => 'stateChanged',
            'disabled' => $viewOnly ? 'disabled' : null
        ]) }}
    </div> --}}

                {{-- <div class="col-md-6 col-sm-6 col-xs-12">
        {!! Form::label('city', 'City') !!} <b>*</b>
        {{ Form::select('city', $cities, $userData->userAdditionalDetail->city ?? null, [
            'class' => 'form-select', 
            'placeholder' => 'Select', 
            'id' => 'state-select', 
            'wire:model' => 'selectedCity', 
            'disabled' => $viewOnly ? 'disabled' : null
        ]) }}
    </div> --}}

                <div class="form-group col-md-6">
                    <label for="city">City</label>
                    <select class="form-control" id="city" name="city" wire:model="selectedCity"
                        @if ($viewOnly) disabled @endif>
                        @if ($cities->isEmpty())
                            <option value="">No cities available</option>
                        @else
                            <option value="">Select City</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->id }}">{{ $city->city }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('qualification', 'Qualification', ['class' => 'form-label required']) !!}
                    {!! Form::text('qualification', $userData->userAdditionalDetail->qualification ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Qualification',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('experience', 'Experience', ['class' => 'form-label required']) !!}
                    {!! Form::text('experience', $userData->userAdditionalDetail->experience ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Experience',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('designation', 'Designation', ['class' => 'form-label required']) !!}
                    {!! Form::text('designation', $userData->userAdditionalDetail->designation ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Designation',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-12 col-sm-6 col-xs-12">
                    {!! Form::label('about', 'About Instructor', ['class' => 'form-label required']) !!}
                    {!! Form::text('about', $userData->userAdditionalDetail->about ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter About',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <hr class="form-divider">
                <h5 class="card-title pb-0">Social Media Links</h5>
                <hr class="form-divider">

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('facebook', 'Facebook', ['class' => 'form-label ']) !!}
                    {!! Form::text('facebook', $userData->userAdditionalDetail->facebook ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Link',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('instagram', 'Instagram', ['class' => 'form-label ']) !!}
                    {!! Form::text('instagram', $userData->userAdditionalDetail->instagram ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Link',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('linkedin', 'LinkedIn', ['class' => 'form-label ']) !!}
                    {!! Form::text('linkedin', $userData->userAdditionalDetail->linkedin ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Link',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('twitter', 'Twitter', ['class' => 'form-label ']) !!}
                    {!! Form::text('twitter', $userData->userAdditionalDetail->twitter ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Link',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>




            </div>
        </div>
    </div>
</section>
