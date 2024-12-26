@extends('admin.layouts.master')
@section('content')
    @php
        $flag = 0;
        $heading = 'Add';
        if (isset($data) && !empty($data)) {
            $flag = 1;
            $heading = 'Update';
        }
    @endphp

    <div>
        <div class="pagetitle">
            <h1>{{ $heading }} BookSeries</h1>
            {{-- <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item" >Home</li>
          <li class="breadcrumb-item active">Users</li>
        </ol>
      </nav> --}}
    </div>

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">

               @if($flag==1)
                  {{ Form::model($data,array('url'=>route('book.series.save'),'id'=>"edit-plan-form", 'class'=>"row g-3")) }}
                  {{Form::hidden('id',null)}}
              @else
                  {{ Form::open(array('url'=>route('book.series.save'),'id'=>"add-plan-form", 'class'=>"row g-3")) }}
              @endif
                <h5 class="card-title pb-0">BookSeries Info</h5>
                <hr class="form-divider">

                <div class="col-md-6 col-sm-6 col-xs-12">
                  {!! Form::label('board_id', 'Board Name', ['class' => 'form-label required ']) !!}
                  {!! Form::select('board_id', $boards, null, ['class' => 'form-control form-select fs-8 ', 'placeholder' => '--Select--']) !!}
              </div>

              <div class="col-md-6 col-sm-6 col-xs-12">
                  {!! Form::label('medium_id', 'Medium Name', ['class' => 'form-label required ']) !!}
                  {!! Form::select('medium_id', $mediums, null, ['class' => 'form-control form-select fs-8 ', 'placeholder' => '--Select--']) !!}
              </div>
                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('name', 'BookSeries Name', ['class' => 'form-label required']) !!}
                    {!! Form::text('name',null, ['class' => 'form-control','placeholder' => 'Enter name' ]) !!}
                </div>
                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('short_code', 'Short Code', ['class' => 'form-label required']) !!}
                    {!! Form::text('short_code',null, ['class' => 'form-control','placeholder' => 'Enter Short Code' ]) !!}
                </div>
               
                <div class="col-md-6 col-sm-6 col-xs-12">
                    {!! Form::label('is_active', 'Status', ['class' => 'form-label required ']) !!}
                    {!! Form::select('is_active', config('constants.STATUS_LIST'), null, ['class' => 'form-control form-select fs-8 ', 'placeholder' => '--Select--']) !!}
                </div>

                <div class="col-sm-12 text-end">
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <button type="reset" class="btn btn-secondary" onclick="window.location.reload();">Reset</button>
                </div>
                
              {{Form::close()}}

            </div>
          </div>
        </div>
    </div>
@endsection
