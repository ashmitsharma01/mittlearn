@extends('admin.layouts.master')
@section('content')
    <div>
        <div class="pagetitle">
            <h1>Settings</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Home</li>
                    <li class="breadcrumb-item active">Settings</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">

                            <!-- Tabs Navigation -->
                            <ul class="nav nav-tabs tbs " id="settingsTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link tab-btn active" id="general-tab" data-bs-toggle="tab"
                                        data-bs-target="#general" type="button" role="tab" aria-controls="general"
                                        aria-selected="true">General Setting</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link tab-btn" id="emailSetting-tab" data-bs-toggle="tab"
                                        data-bs-target="#emailSetting" type="button" role="tab"
                                        aria-controls="emailSetting" aria-selected="false">Email Setting</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link tab-btn" id="smsSetting-tab" data-bs-toggle="tab"
                                        data-bs-target="#smsSetting" type="button" role="tab"
                                        aria-controls="smsSetting" aria-selected="false">SMS Setting</button>
                                </li>
                            </ul>

                            <!-- Tabs Content -->
                            <div class="tab-content" id="settingsTabsContent">
                                <!-- General Tab -->
                                <div class="tab-pane fade show active" id="general" role="tabpanel"
                                    aria-labelledby="general-tab">

                                    {{ Form::model($settings, ['route' => 'setting.save', 'id' => 'edit-settings-form', 'class' => 'row g-3', 'method' => 'POST', 'enctype' => 'multipart/form-data']) }}
                                    @csrf
                                    <!-- General Settings -->
                                    <h3 class="card-title ms-2">Site Information</h3>
                                    <hr class="form-divider">
                                    <div class="col-md-6 col-sm-6 col-xs-12 mb-3">
                                        {!! Form::label('site_page_title', 'Site Page Title', ['class' => 'form-label']) !!}
                                        {{ Form::text('site_page_title', $settings['site_page_title'] ?? '', ['class' => 'form-control', 'placeholder' => 'Enter Site Page Information']) }}
                                    </div>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        {!! Form::label('site_logo', 'Site Logo', ['class' => 'form-label']) !!}
                                        {{ Form::file('site_logo', ['class' => 'form-control']) }}
                                        <img src="{{ Storage::url('uploads/logo/' . $settings['site_logo']) }}"
                                            alt="Profile Image" width="200" height="100">
                                    </div>
                                    <br />
                                    <!-- Contact Info -->
                                    <h3 class="card-title ms-2">Contact Information</h3>
                                    <hr class="form-divider">
                                    <div class="col-md-6 col-sm-6 col-xs-12 ">
                                        {!! Form::label('email', 'Email', ['class' => 'form-label']) !!}
                                        {{ Form::email('email', $settings['email'] ?? '', ['class' => 'form-control', 'placeholder' => 'Enter Email']) }}
                                    </div>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        {!! Form::label('contact_number', 'Contact Number', ['class' => 'form-label']) !!}
                                        {{ Form::text('contact_number', $settings['contact_number'] ?? '', ['class' => 'form-control', 'placeholder' => 'Enter Contact Number']) }}
                                    </div>
                                    <div class="col-md-6 col-sm-6 col-xs-12  mb-3">
                                        {!! Form::label('address', 'Address', ['class' => 'form-label']) !!}
                                        {{ Form::text('address', $settings['address'] ?? '', ['class' => 'form-control', 'placeholder' => 'Enter Address']) }}
                                    </div>
                                    <br />
                                    <h3 class="card-title ms-2">Social Media Links</h3>
                                    <hr class="form-divider">
                                    <div class="col-md-6 col-sm-6 col-xs-12 ">
                                        {!! Form::label('facebook', 'Facebook', ['class' => 'form-label']) !!}
                                        {{ Form::text('facebook', $settings['facebook'] ?? '', ['class' => 'form-control', 'placeholder' => 'Enter Facebook Link']) }}
                                    </div>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        {!! Form::label('instagram', 'Instagram', ['class' => 'form-label']) !!}
                                        {{ Form::text('instagram', $settings['instagram'] ?? '', ['class' => 'form-control', 'placeholder' => 'Enter Instagram Link']) }}
                                    </div>
                                    <div class="col-md-6 col-sm-6 col-xs-12  mb-3">
                                        {!! Form::label('twitter', 'Twitter', ['class' => 'form-label']) !!}
                                        {{ Form::text('twitter', $settings['twitter'] ?? '', ['class' => 'form-control', 'placeholder' => 'Enter Twitter Link']) }}
                                    </div>
                                    <div class="col-md-6 col-sm-6 col-xs-12  mb-3">
                                        {!! Form::label('linkedin', 'LinkedIn', ['class' => 'form-label']) !!}
                                        {{ Form::text('linkedin', $settings['linkedin'] ?? '', ['class' => 'form-control', 'placeholder' => 'Enter LinkedIn Link']) }}
                                    </div>
                                    <div class="col-md-6 col-sm-6 col-xs-12  mb-3">
                                        {!! Form::label('you_tube', 'YouTube', ['class' => 'form-label']) !!}
                                        {{ Form::text('you_tube', $settings['you_tube'] ?? '', ['class' => 'form-control', 'placeholder' => 'Enter YouTube Link']) }}
                                    </div>
                                    <div class="text-end">
                                        {!! Form::submit('Submit', ['class' => 'btn btn-primary']) !!}
                                        {!! Form::reset('Reset', ['class' => 'btn btn-secondary']) !!}
                                    </div>
                                    {{ Form::close() }}
                                </div>

                                <!-- Email Tab -->
                                <div class="tab-pane fade" id="emailSetting" role="tabpanel"
                                    aria-labelledby="emailSetting-tab">
                                    {{ Form::model($settings, ['route' => 'setting.save', 'id' => 'edit-settings-form', 'class' => 'row g-3', 'method' => 'POST', 'enctype' => 'multipart/form-data']) }}
                                    @csrf
                                    <h3 class="card-title ms-2">Email Settings</h3>
                                    <hr class="form-divider">
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        {!! Form::label('mail_mailer', 'Mail Mailer', ['class' => 'form-label']) !!}
                                        {{ Form::text('mail_mailer', $settings['mail_mailer'] ?? '', ['class' => 'form-control', 'placeholder' => 'Enter mailer ex. smtp']) }}
                                    </div>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        {!! Form::label('mail_host', 'Mail Host', ['class' => 'form-label']) !!}
                                        {{ Form::text('mail_host', $settings['mail_host'] ?? '', ['class' => 'form-control', 'placeholder' => 'Enter mail host ex. gmail.com']) }}
                                    </div>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        {!! Form::label('mail_port', 'Mail Port', ['class' => 'form-label']) !!}
                                        {{ Form::text('mail_port', $settings['mail_port'] ?? '', ['class' => 'form-control', 'placeholder' => 'Enter mail port ex. 487']) }}
                                    </div>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        {!! Form::label('mail_user_name', 'Mail Username', ['class' => 'form-label']) !!}
                                        {{ Form::text('mail_user_name', $settings['mail_user_name'] ?? '', ['class' => 'form-control', 'placeholder' => 'Enter mail username']) }}
                                    </div>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        {!! Form::label('mail_password', 'Mail Password', ['class' => 'form-label']) !!}
                                        {{ Form::text('mail_password', $settings['mail_password'] ?? '', ['class' => 'form-control', 'placeholder' => 'Enter mail password']) }}
                                    </div>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        {!! Form::label('mail_encryption', 'Mail Encryption', ['class' => 'form-label']) !!}
                                        {{ Form::text('mail_encryption', $settings['mail_encryption'] ?? '', ['class' => 'form-control', 'placeholder' => 'Enter Encryption ex.ssl,tls']) }}
                                    </div>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        {!! Form::label('from_mail_address', 'From Mail Address', ['class' => 'form-label']) !!}
                                        {{ Form::text('from_mail_address', $settings['from_mail_address'] ?? '', ['class' => 'form-control', 'placeholder' => 'Enter from mail address']) }}
                                    </div>
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">Save Email Settings</button>
                                    </div>
                                    {{ Form::close() }}
                                </div>
                                <!-- SMS Tab -->
                                <div class="tab-pane fade" id="smsSetting" role="tabpanel" aria-labelledby="smsSetting-tab">
                                    {{ Form::model($settings, ['route' => 'setting.save', 'id' => 'edit-settings-form', 'class' => 'row g-3', 'method' => 'POST', 'enctype' => 'multipart/form-data']) }}
                                    @csrf
                                    <h3 class="card-title ms-2">SMS Settings</h3>
                                    <hr class="form-divider">
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        {!! Form::label('sms_sender_id', 'SMS Sender Id', ['class' => 'form-label']) !!}
                                        {{ Form::text('sms_sender_id', $settings['sms_sender_id'] ?? '', ['class' => 'form-control', 'placeholder' => 'Enter SMS sender id']) }}
                                    </div>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        {!! Form::label('sms_api_key', 'SMS API Key', ['class' => 'form-label']) !!}
                                        {{ Form::text('sms_api_key', $settings['sms_api_key'] ?? '', ['class' => 'form-control', 'placeholder' => 'Enter SMS API key']) }}
                                    </div>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        {!! Form::label('sms_api_url', 'SMS API Url', ['class' => 'form-label']) !!}
                                        {{ Form::text('sms_api_url', $settings['sms_api_url'] ?? '', ['class' => 'form-control', 'placeholder' => 'Enter SMS api url']) }}
                                    </div>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        {!! Form::label('sms_api_username', 'SMS API Username', ['class' => 'form-label']) !!}
                                        {{ Form::text('sms_api_username', $settings['sms_api_username'] ?? '', ['class' => 'form-control', 'placeholder' => 'Enter SMS api username']) }}
                                        {{ Form::hidden('sms_api_active', '1') }}

                                    </div>

                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">Save SMS Settings</button>
                                    </div>
                                    {{ Form::close() }}
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
