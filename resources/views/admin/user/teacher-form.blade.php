<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <h5 class="card-title pb-0">Teacher Details</h5>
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
                    {!! Form::label('country', 'Country', ['class' => 'form-label required']) !!}

                    {{ Form::select(
                        'country',
                        ['india' => 'India'],
                        old('country', $userData->userAdditionalDetail->country ?? null),
                        [
                            'class' => 'form-select',
                            'placeholder' => 'Select',
                        ],
                    ) }}
                </div>


                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('state', 'State', ['class' => 'form-label required']) !!}

                    {{ Form::select('state', $states, old('state', $userData->userAdditionalDetail->state ?? null), [
                        'class' => 'form-select' . ($errors->has('state') ? ' is-invalid' : ''),
                        'placeholder' => 'Select',
                        'id' => 'state-select',
                        'wire:model' => 'selectedState', // Livewire binding
                        'wire:change' => 'stateChanged($event.target.value)',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) }}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('city', 'City', ['class' => 'form-label required']) !!}

                    {{ Form::select('city', $cities, old('city', null), [
                        'class' => 'form-select',
                        'placeholder' => 'Select',
                        'id' => 'city-select',
                        'wire:model' => 'cities', // Livewire binding
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) }}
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
                    {!! Form::checkbox('classes_assigned', 1, $userData->userAdditionalDetail->class_assigned ?? null, [
                        'class' => 'form-check-input ',
                        'id' => 'classes_assigned',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                    {!! Form::label('classes_assigned', 'Classes Assigned', ['class' => 'form-label required']) !!}
                </div>


                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('experience', 'Experience', ['class' => 'form-label required']) !!}
                    {!! Form::text('experience', $userData->userAdditionalDetail->experience ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Experience',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

            </div>
        </div>
    </div>
</section>
