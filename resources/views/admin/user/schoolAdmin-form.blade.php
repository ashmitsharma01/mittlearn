<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <h5 class="card-title pb-0">School Details</h5>
            <hr class="form-divider">

            <div class="row g-3">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('assign_to', 'Assign To', ['class' => 'form-label required']) !!}
                    {{ Form::select('assign_to', $users, $userData->userAdditionalDetail->assign_to ?? null, ['class' => 'form-select', 'placeholder' => '--Select--', 'disabled' => $viewOnly ? 'disabled' : null]) }}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('lead', 'Lead', ['class' => 'form-label']) !!}
                    {{ Form::select('lead', $users, $userData->userAdditionalDetail->lead ?? null, ['class' => 'form-select', 'placeholder' => '--Select--', 'disabled' => $viewOnly ? 'disabled' : null]) }}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('name', 'School Name', ['class' => 'form-label required ']) !!}
                    {!! Form::text('name', null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter School Name',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('parent_school_name', 'Parent School Name', ['class' => 'form-label ']) !!}
                    {!! Form::text('parent_school_name', $userData->userAdditionalDetail->parent_school_name ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Parent School Name',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('email', 'Email', ['class' => 'form-label ']) !!}
                    {!! Form::text('email', null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Email',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('website', 'Website', ['class' => 'form-label ']) !!}
                    {!! Form::text('website', $userData->userAdditionalDetail->website ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Website',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('decision_maker', 'Decision Maker', ['class' => 'form-label ']) !!}
                    {!! Form::text('decision_maker', $userData->userAdditionalDetail->decision_maker ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Decision Maker Name',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('decision_maker_mobile_no', 'Decision Maker Mobile No.', ['class' => 'form-label ']) !!}
                    {!! Form::text('decision_maker_mobile_no', $userData->userAdditionalDetail->decision_maker_mobile_no ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Decision Maker Mobile',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('decision_maker_role', 'Decision Maker Role', ['class' => 'form-label']) !!}
                    {{ Form::select('decision_maker_role', $roles, $userData->userAdditionalDetail->decision_maker_role ?? null, ['class' => 'form-select', 'placeholder' => '--Select--', 'disabled' => $viewOnly ? 'disabled' : null]) }}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('school_board', 'School Board', ['class' => 'form-label required']) !!}
                    {{ Form::select('school_board', $boards, $userData->userAdditionalDetail->school_board ?? null, ['class' => 'form-select', 'placeholder' => '--Select--', 'disabled' => $viewOnly ? 'disabled' : null]) }}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('school_medium', 'School Medium', ['class' => 'form-label required']) !!}
                    {{ Form::select('school_medium', $mediums, $userData->userAdditionalDetail->school_medium ?? null, ['class' => 'form-select', 'placeholder' => '--Select--', 'disabled' => $viewOnly ? 'disabled' : null]) }}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('strength', 'Strength', ['class' => 'form-label ']) !!}
                    {!! Form::text('strength', $userData->userAdditionalDetail->strength ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Strength',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('grade', 'Grade', ['class' => 'form-label required']) !!}
                    {{ Form::select('grade', config('constants.SUBSCRIPTION_PLAN_TYPES'), $userData->userAdditionalDetail->grade ?? null, ['class' => 'form-select', 'placeholder' => '--Select--', 'disabled' => $viewOnly ? 'disabled' : null]) }}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('school_affiliation', 'School Affiliation Number/PAN Number', [
                        'class' => 'form-label required',
                    ]) !!}
                    {!! Form::text('school_affiliation', $userData->userAdditionalDetail->school_affiliation_no ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter School Affiliation Number',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('school_registration_no', 'School Registration Number', ['class' => 'form-label required ']) !!}
                    {!! Form::text('school_registration_no', $userData->userAdditionalDetail->school_registration_no ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter School Registration Number',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('incorporation_date', 'Incorporation Date', ['class' => 'form-label']) !!}
                    {!! Form::date('incorporation_date', $userData->userAdditionalDetail->incorporation_date ?? null, [
                        'class' => 'form-control',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('assign_distributor', 'Assign Distributor', ['class' => 'form-label required']) !!}
                    {{ Form::select('assign_distributor', config('constants.SUBSCRIPTION_PLAN_TYPES'), $userData->userAdditionalDetail->assign_distributor ?? null, ['class' => 'form-select', 'placeholder' => '--Select--', 'disabled' => $viewOnly ? 'disabled' : null]) }}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('gst_no', 'GST No.', ['class' => 'form-label ']) !!}
                    {!! Form::text('gst_no', $userData->userAdditionalDetail->gst_no ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter GST No.',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="form-group bginput mb-3">
                        {!! Form::label('class', 'Assign Classes', ['class' => 'form-label required']) !!}
                        <select name="class[]" class="js-select2 form-select" ,
                            @if ($viewOnly) disabled @endif , multiple="multiple"
                            placeholder="Select">
                            @foreach ($classes as $id => $name)
                                <option value="{{ $id }}" @if (in_array($id, $selectedClasses)) selected @endif>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>


                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::checkbox('onboardERP', 1, $userData->userAdditionalDetail->board_erp ?? null, [
                        'class' => 'form-check-input',
                        'id' => 'onboardERP',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                    {!! Form::label('onboardERP', 'On Board for ERP?', ['class' => 'form-label required']) !!}
                </div>
            </div>

            <hr class="form-divider">
            <h5 class="card-title pb-0">Address Details</h5>
            <hr class="form-divider">

            <div class="row g-3">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('pincode', 'Pin Code', ['class' => 'form-label required ']) !!}
                    {!! Form::text('pincode', $userData->schoolDetails->postal_code ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter PIN Code',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('state', 'State', ['class' => 'form-label required ']) !!}
                
                    {{ Form::select(
                        'state',
                        $states, // Dynamic states array
                        old('state', $userData->schoolDetails->state ?? null), // Pre-fill value or old input
                        [
                            'class' => 'form-select' . ($errors->has('state') ? ' is-invalid' : ''),
                            'placeholder' => 'Select',
                            'id' => 'state-select',
                            'wire:model' => 'selectedState', // Livewire binding
                            'wire:change' => 'stateChanged($event.target.value)',
                                                        'disabled' => $viewOnly ? 'disabled' : null,
                        ]
                    ) }}
                </div>
                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('district', 'District', ['class' => 'form-label required ']) !!}
                
                    {{ Form::select(
                        'district',
                        $cities, // Dynamically populated cities based on selected state
                        old('district', null), // Pre-fill value or retain old input
                        [
                            'class' => 'form-select',
                            'placeholder' => 'Select',
                            'id' => 'city-select',
                            'wire:model' => 'cities', // Livewire binding
                            'disabled' => $viewOnly ? 'disabled' : null,
                        ]
                    ) }}
                </div>
                

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('address_1', 'Address Line 1', ['class' => 'form-label required ']) !!}
                    {!! Form::text('address_1', $userData->schoolDetails->address ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Address',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('address_2', 'Address Line 2', ['class' => 'form-label required ']) !!}
                    {!! Form::text('address_2', $userData->userAdditionalDetail->address ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Address',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('landmark', 'Landmark', ['class' => 'form-label required ']) !!}
                    {!! Form::text('landmark', $userData->userAdditionalDetail->landmark ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Landmark',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>
            </div>

            <hr class="form-divider">
            <h5 class="card-title pb-0">Bank Details</h5>
            <hr class="form-divider">

            <div class="row g-3">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('bank_name', 'Bank Name', ['class' => 'form-label required ']) !!}
                    {!! Form::text('bank_name', $userData->userAdditionalDetail->bank_name ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Bank Name',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('acc_holder_name', 'Bank Account Holder Name', ['class' => 'form-label required ']) !!}
                    {!! Form::text('acc_holder_name', $userData->userAdditionalDetail->acc_holder_name ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Account Holder Name',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('branch_name', 'Branch Name', ['class' => 'form-label required ']) !!}
                    {!! Form::text('branch_name', $userData->userAdditionalDetail->branch_name ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Branch Name',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('acc_no', 'Bank Account Number', ['class' => 'form-label required ']) !!}
                    {!! Form::text('acc_no', $userData->userAdditionalDetail->acc_no ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter Account Number',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('ifsc_code', 'IFSC Code', ['class' => 'form-label required ']) !!}
                    {!! Form::text('ifsc_code', $userData->userAdditionalDetail->ifsc_code ?? null, [
                        'class' => 'form-control',
                        'placeholder' => 'Enter IFSC Code',
                        'disabled' => $viewOnly ? 'disabled' : null,
                    ]) !!}
                </div>
            </div>


        </div>
    </div>

</section>

