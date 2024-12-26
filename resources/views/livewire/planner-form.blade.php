<div class="container mt-5">
    <!-- Progress Bar -->
    <div class="container mt-5" x-data="{
        step: @entangle('step'), // Sync with Livewire's 'step'
        totalSteps: 15,
        nextStep() {
            if (this.step < this.totalSteps) {
                this.step++; // This will trigger Livewire to update
            }
        },
        prevStep() {
            if (this.step > 1) {
                this.step--; // This will trigger Livewire to update
            }
        }
    }">
        <!-- Progress Bar -->
        <div class="d-flex justify-content-between mb-2">
            @for ($i = 1; $i <= 15; $i++)
                <div class="step" :class="{ 'active': step >= {{ $i }} }">
                    <span class="step-number">{{ $i }}</span>
                    @if ($i < 15)
                        <span class="step-title">---</span>
                    @endif
                </div>
            @endfor
        </div>

        @for ($i = 1; $i <= 15; $i++)
            @if ($i == 1)
                <div x-show="step === {{ $i }}" x-cloak>
                    <form wire:submit.prevent="save">
                        <h5 class="card-title pb-0">Planner Info - Step {{ $i }}</h5>
                        <hr class="form-divider">
                        <div class="row g-3">
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                {!! Form::label('board_id', 'Board', ['class' => 'form-label required ']) !!}
                                {!! Form::select('board_id', $boards, null, [
                                    'class' => 'form-control form-select fs-8 ',
                                    'placeholder' => '--Select--',
                                    'wire:model' => 'board_id',
                                    'wire:change' => 'updateChapterName',
                                ]) !!}
                                @error('board_id')
                                    <span class="text-danger" style="font-size: 13px;">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                {!! Form::label('medium_id', 'Medium', ['class' => 'form-label required ']) !!}
                                {!! Form::select('medium_id', $mediums, null, [
                                    'class' => 'form-control form-select fs-8 ',
                                    'placeholder' => '--Select--',
                                    'wire:model' => 'medium_id',
                                    'wire:change' => 'updateChapterName',
                                ]) !!}
                                @error('medium_id')
                                    <span class="text-danger" style="font-size: 13px;">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                {!! Form::label('series_id', 'Series', ['class' => 'form-label required ']) !!}
                                {!! Form::select('series_id', $series, null, [
                                    'class' => 'form-control form-select fs-8 ',
                                    'placeholder' => '--Select--',
                                    'wire:model' => 'series_id',
                                    'wire:change' => 'updateChapterName',
                                ]) !!}
                                @error('series_id')
                                    <span class="text-danger" style="font-size: 13px;">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                {!! Form::label('class_id', 'Class', ['class' => 'form-label required ']) !!}
                                {!! Form::select('class_id', $class, null, [
                                    'class' => 'form-control form-select fs-8 ',
                                    'placeholder' => '--Select--',
                                    'wire:model' => 'class_id',
                                    'wire:change' => 'updateChapterName',
                                ]) !!}
                                @error('class_id')
                                    <span class="text-danger" style="font-size: 13px;">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                {!! Form::label('subject_id', 'Subject', ['class' => 'form-label required ']) !!}
                                {!! Form::select('subject_id', $subject, null, [
                                    'class' => 'form-control form-select fs-8 ',
                                    'placeholder' => '--Select--',
                                    'wire:model' => 'subject_id',
                                    'wire:change' => 'updateChapterName',
                                ]) !!}
                                @error('subject_id')
                                    <span class="text-danger" style="font-size: 13px;">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                {!! Form::label('chapter_id', 'Chapter Title', ['class' => 'form-label required']) !!}
                                {!! Form::select('chapter_id', $chapters, null, [
                                    'class' => 'form-control form-select fs-8 ',
                                    'placeholder' => '--Select--',
                                    'wire:model' => 'chapter_id',
                                ]) !!}
                                @error('chapter_id')
                                    <span class="text-danger" style="font-size: 13px;">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                {!! Form::label('allotted_days', 'Allotted Days', ['class' => 'form-label required']) !!}
                                {!! Form::number('allotted_days', null, [
                                    'class' => 'form-control',
                                    'placeholder' => 'Enter Allotted Days',
                                    'wire:model' => 'allotted_days',
                                    'wire:change' => 'updateCompletionDate',
                                ]) !!}
                                @error('allotted_days')
                                    <span class="text-danger" style="font-size: 13px;">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6 col-sm-6 col-xs-12">
                                {!! Form::label('start_date', 'Start Date', ['class' => 'form-label required']) !!}
                                {!! Form::date('start_date', null, [
                                    'class' => 'form-control',
                                    'wire:model' => 'start_date',
                                    'wire:change' => 'updateCompletionDate',
                                ]) !!}
                                @error('start_date')
                                    <span class="text-danger" style="font-size: 13px;">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6 col-sm-6 col-xs-12">
                                {!! Form::label('completion_date', 'Completion Date', ['class' => 'form-label required']) !!}
                                <span class="text-info" data-bs-toggle="tooltip" data-bs-placement="right"
                                    title="Note: This is not a fixed completion date. Based on holidays, the completion date may change. Currently, it skips Sundays only."
                                    style="cursor: pointer;">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                </span>
                                {!! Form::date('completion_date', null, [
                                    'class' => 'form-control',
                                    'wire:model' => 'completion_date',
                                    'readonly' => 'readonly', // Make it read-only
                                ]) !!}
                                @error('completion_date')
                                    <span class="text-danger" style="font-size: 13px;">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6 col-sm-6 col-xs-12">
                                {!! Form::label('total_periods', 'Total Periods', ['class' => 'form-label required']) !!}
                                {!! Form::number('total_periods', null, [
                                    'class' => 'form-control',
                                    'placeholder' => 'Enter Total Periods',
                                    'wire:model' => 'total_periods',
                                ]) !!}
                                @error('total_periods')
                                    <span class="text-danger" style="font-size: 13px;">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-sm-12 text-end  mt-3">
                                <div x-data="{ step: @entangle('step') }">
                                    <button type="button" class="btn btn-primary" wire:click="nextStep"
                                        x-show="step < totalSteps">
                                        Next
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            @endif
            @if (in_array($i, [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16]))
                <div x-show="step === {{ $i }}" x-cloak>
                    <form wire:submit.prevent="save">
                        <h5 class="card-title pb-0">{{ $stepTypesName[$i] }} - {{ $i }}</h5>
                        <hr class="form-divider">
                        <div class="row">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Title</th>
                                        <th>Image</th>
                                        <th>Description</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rows_1 as $index => $row)
                                        <tr wire:key="row-{{ $index }}">
                                            <!-- Serial Number -->
                                            <td>{{ $index + 1 }}</td>


                                            <td>
                                                {!! Form::text("rows_1[$index][title]", $row['title'], [
                                                    'class' => 'form-control',
                                                    'required',
                                                    'wire:model.defer' => "rows_1.$index.title",
                                                    'placeholder' => 'Enter Icon Title',
                                                ]) !!}
                                            </td>

                                            <!-- Icon Image Field -->
                                            <td>
                                                {!! Form::file("rows_1[$index][image]", [
                                                    'class' => 'form-control',
                                                    'wire:model.defer' => "rows_1.$index.image",
                                                ]) !!}
                                                @if (isset($row['image']) && $row['image'])
                                                    <div class="mt-2">
                                                        <img src="{{ Storage::url('uploads/website-pages/core_image/' . $row['image']) }}"
                                                            alt="Icon Image" width="100">
                                                    </div>
                                                @endif
                                            </td>

                                            <!-- Icon Description Field -->
                                            <td>
                                                {!! Form::textarea("rows_1[$index][description]", $row['description'], [
                                                    'class' => 'form-control',
                                                    'rows' => 2,
                                                    'wire:model.defer' => "rows_1.$index.description",
                                                    'placeholder' => 'Enter Icon Description',
                                                    'required',
                                                ]) !!}
                                            </td>

                                            <!-- Delete Button -->
                                            <td>
                                                <button wire:click.prevent="removeRow({{ $index }})"
                                                    type="button" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach

                                    <!-- Add More Button -->
                                    <tr>
                                        <td colspan="5" class="text-right">
                                            <button wire:click.prevent="addRow" type="button"
                                                class="btn btn-success btn-sm">Add More</button>
                                        </td>
                                    </tr>
                                </tbody>

                            </table>
                            <div class="text-end mt-3 d-flex justify-content-end g-3">
                                <button type="button" class="btn btn-secondary me-2" x-show="step > 1"
                                    x-on:click="prevStep()">Back</button>
                                @if ($i === 15)
                                    <button type="button" class="btn btn-primary me-2" wire:click="finish"
                                        x-show="step > 1">
                                        Finish
                                    </button>
                                @endif
                                <div x-data="{ step: @entangle('step') }">
                                    <button type="button" class="btn btn-primary" wire:click="nextStep"
                                        x-show="step < totalSteps">
                                        Next
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            @endif
        @endfor
    </div>
</div>
