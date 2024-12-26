<div class="row">
    {{-- @dump($course) --}}
    <div class="col-md-6 col-sm-6 col-xs-12 input-div">
        {!! Form::label('group', 'Group', ['class' => 'form-label required']) !!}
        {!! Form::select('group', $categories, $selectedCategory, [
            'class' => 'form-select',
            'required',
            'placeholder' => '--Select Group--',
            'wire:model' => 'selectedCategory',
            'wire:change' => 'loadConstants($event.target.value)',
        ]) !!}
    </div>
    <!-- Conditional Child Category Dropdown for academic type only -->
    @if (!empty($childCategories) && $selectedCategory == 1)
        <div class="col-md-6 col-sm-6 col-xs-12 input-div" id="acadmic-category-div">
            {!! Form::label('subgroup', 'Subgroup', ['class' => 'form-label required']) !!}
            {!! Form::select('subgroup', $childCategories, $selectedSubCategory, [
                'class' => 'form-select',
                'required',
                'placeholder' => '--Select Subgroup--',
                'wire:model' => 'selectedSubCategory',
                'wire:change' => 'getMetaDataByCategoryId',
            ]) !!}
        </div>
    @endif
    <div class="col-md-6 col-sm-6 col-xs-12 input-div {{ $selectedCategory == 2 ? '' : 'd-none' }}"
        id="non-acadmic-category-div">
        <div class="" wire:ignore>
            {!! Form::label('subgroup', 'Subgroup', ['class' => 'form-label']) !!}
            {{ Form::text('subgroup', null, ['class' => 'form-control', 'id' => 'non-academic-category-input-courses', 'autocomplete' => 'off', 'placeholder' => '--Select Subgroup--']) }}
            {!! Form::hidden('subgroup', '', ['id' => 'subCategoryInput']) !!} <!-- Hidden input field -->
        </div>
    </div>

    <div class="col-md-6 col-sm-6 col-xs-12 input-div">
        {!! Form::label('course_name', 'Course Name', ['class' => 'form-label required']) !!}
        {!! Form::text('course_name', $course->course_name ?? null, [
            'class' => 'form-control',
            'wire:model' => 'course_name',
            'placeholder' => 'Enter Course Name',
            'required' => true,
        ]) !!}
        @error('course_name')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 col-sm-6 col-xs-12 input-div">
        {!! Form::label('price', 'Price', ['class' => 'form-label required']) !!}
        {{ Form::number('price', $course->price ?? null, ['class' => 'form-control', 'placeholder' => 'Enter Price', 'wire:model' => 'price', 'wire:keyup' => "onChangeFiledValue(\$event.target.value, 'price')"]) }}
        @error('price')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 col-sm-6 col-xs-12 input-div">
        {!! Form::label('discount_type', 'Discount Type', ['class' => 'form-label required']) !!}
        {{ Form::select('discount_type', config('constants.DISCOUNT_TYPES'), $course->discount_type ?? null, ['class' => 'form-select', 'id' => 'discount_type', 'placeholder' => '--Select--', 'wire:model' => 'discount_type', 'wire:change' => "onChangeFiledValue(\$event.target.value, 'discount_type')"]) }}
        @error('discount_type')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 col-sm-6 col-xs-12 input-div">
        {!! Form::label('discount_value', 'Discount Value', ['class' => 'form-label required']) !!}
        <div class="input-group">
            <span class="input-group-text" id="discount-symbol"></span>
            {{ Form::number('discount_value', null, ['class' => 'form-select', 'placeholder' => 'Enter Amount', 'wire:model' => 'discount_value', 'wire:keyup' => "onChangeFiledValue(\$event.target.value, 'discount_value')"]) }}
            @error('discount_value')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-6 col-sm-6 col-xs-12 input-div">
        {!! Form::label('amount', 'Amount', ['class' => 'form-label']) !!}
        {{ Form::text('amount', $amount ?? null, ['class' => 'form-control', 'placeholder' => 'Plan Final Price', 'readonly' => true]) }}
    </div>
    {{-- @dump($courseMetadataFields) --}}
    @if (($showBoardSelect && !empty($courseMetadataFields)) || $course)
        @foreach ($courseMetadataFields as $field)
            {{-- @dump($metadataFieldValues[$field->field_name]) --}}

            <div class="col-md-6 col-sm-6 col-xs-12 input-div">
                {!! Form::label($field->field_name, $field->field_label, [
                    'class' => 'form-label' . ($field->is_required ? ' required' : ''),
                ]) !!}
                {{-- Display additional message for specific fields --}}
                @if (in_array($field->field_name, ['book_cover_image', 'thumbnail_image', 'banner_image', 'instructor_image']))
                    <small>(jpg, png, svg, webp image)</small>
                @endif

                @switch($field->field_type)
                    @case('select')
                        {!! Form::select(
                            "course_attribute[{$field->field_name}][{$field->id}]",
                            $modelsDataList[$field->lookup_with] ?? [],
                            $metadataFieldValues[$field->field_name] ?? null,
                            [
                                'class' => 'form-select',
                                'wire:model' => $field->field_name,
                                'required' => $field->is_required ? true : false,
                                'placeholder' => $field->field_placeholder,
                            ],
                        ) !!}
                    @break

                    @case('text')
                        {!! Form::text(
                            "course_attribute[{$field->field_name}][{$field->id}]",
                            $metadataFieldValues[$field->field_name] ?? null,
                            [
                                'class' => 'form-control',
                                'wire:model' => $field->field_name,
                                'required' => $field->is_required ? true : false,
                                'placeholder' => $field->field_placeholder,
                            ],
                        ) !!}
                    @break

                    @case('textarea')
                        <div class="textarea-grid">
                            <div class="textarea-container">
                                {!! Form::textarea(
                                    "course_attribute[{$field->field_name}][{$field->id}]",
                                    $metadataFieldValues[$field->field_name] ?? null,
                                    [
                                        'class' => 'form-control textarea-input',
                                        'wire:model' => $field->field_name,
                                        'rows' => '1',
                                        'required' => $field->is_required ? true : false,
                                        'placeholder' => $field->field_placeholder,
                                        'data-field-name' => $field->field_name,
                                    ],
                                ) !!}
                            </div>
                        </div>
                    @break

                    @case('number')
                        {!! Form::number(
                            "course_attribute[{$field->field_name}][{$field->id}]",
                            $metadataFieldValues[$field->field_name] ?? null,
                            [
                                'class' => 'form-control',
                                'wire:model' => $field->field_name,
                                'required' => $field->is_required ? true : false,
                                'placeholder' => $field->field_placeholder,
                            ],
                        ) !!}
                    @break

                    {{-- @case('file')
                        <!-- For content_file, allow multiple file selection -->
                        @if ($field->field_name === 'content_file' || $field->field_name === 'attach_file_pdfs')
                            {!! Form::file("course_attribute[{$field->field_name}][{$field->id}][]", [
                                'class' => 'form-control',
                                'wire:model' => $field->field_name,
                                'required' => $field->is_required ? true : false,
                                'multiple' => 'multiple',
                            ]) !!}
                        @else
                            {!! Form::file("course_attribute[{$field->field_name}][{$field->id}]", [
                                'class' => 'form-control',
                                'wire:model' => $field->field_name,
                                'required' => $field->is_required ? true : false,
                            ]) !!}
                        @endif
                    @break --}}
                    @case('file')
                        {{-- For content_file or attach_file_pdfs, allow multiple file selection --}}
                        @if ($field->field_name === 'content_file' || $field->field_name === 'attach_file_pdfs')
                            {{-- Display existing files if in edit mode --}}
                            {{-- @if (isset($course) && !empty($metadataFieldValues[$field->field_name]))
                                <div class="mb-2">
                                    <label>Uploaded Files:</label>
                                    <ul>
                                        @foreach ($metadataFieldValues[$field->field_name] as $file)
                                            <li>
                                                <a href="{{ Storage::url($file) }}" target="_blank">
                                                    {{ basename($file) }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif --}}
                            {{-- Input for uploading multiple files --}}
                            {!! Form::file("course_attribute[{$field->field_name}][{$field->id}][]", [
                                'class' => 'form-control',
                                'wire:model' => $field->field_name,
                                'required' => $field->is_required ? true : false,
                                'multiple' => 'multiple',
                            ]) !!}
                        @else
                            {{-- Display existing file if in edit mode --}}
                            @if (isset($course) && !empty($metadataFieldValues[$field->field_name]))
                                <div class="mb-2">
                                    <img src="{{ Storage::url($metadataFieldValues[$field->field_name]) }}"alt="course-image"
                                        width="100" height="50">
                                </div>
                            @endif
                            {{-- Input for uploading a single file --}}
                            {!! Form::file("course_attribute[{$field->field_name}][{$field->id}]", [
                                'class' => 'form-control',
                                'wire:model' => $field->field_name,
                                'required' => $field->is_required ? true : false,
                            ]) !!}
                        @endif
                    @break

                    @case('checkbox')
                        {!! Form::checkbox(
                            "course_attribute[{$field->field_name}][{$field->id}]",
                            1,
                            $metadataFieldValues[$field->field_name] ?? false,
                            [
                                'class' => 'form-check-input',
                                'wire:model' => $field->field_name,
                                'required' => $field->is_required ? true : false,
                            ],
                        ) !!}
                    @break

                    @case('radio')
                        {!! Form::radio(
                            "course_attribute[{$field->field_name}][{$field->id}]",
                            1,
                            $metadataFieldValues[$field->field_name] ?? false,
                            [
                                'class' => 'form-check-input',
                                'wire:model' => $field->field_name,
                                'required' => $field->is_required ? true : false,
                            ],
                        ) !!}
                    @break

                    @case('date')
                        {!! Form::date(
                            "course_attribute[{$field->field_name}][{$field->id}]",
                            $metadataFieldValues[$field->field_name] ?? null,
                            [
                                'class' => 'form-control',
                                'wire:model' => $field->field_name,
                                'required' => $field->is_required ? true : false,
                            ],
                        ) !!}
                    @break

                    @case('datetime')
                        {!! Form::datetimeLocal(
                            "course_attribute[{$field->field_name}][{$field->id}]",
                            $metadataFieldValues[$field->field_name] ?? null,
                            [
                                'class' => 'form-control',
                                'wire:model' => $field->field_name,
                                'required' => $field->is_required ? true : false,
                            ],
                        ) !!}
                    @break

                    @default
                @endswitch

            </div>
        @endforeach
    @endif
    <div class="text-end">
        <button type="submit" class="btn btn-primary">Submit</button>
        <button type="button" wire:click="reset" class="btn btn-secondary">Reset</button>
    </div>
</div>
@push('scripts')
    <script>
        // Display '₹' or '%' symbol before the discount value
        document.addEventListener('DOMContentLoaded', function() {
            const discountType = document.getElementById('discount_type');
            const discountSymbol = document.getElementById('discount-symbol');

            function updateDiscountSymbol() {
                discountSymbol.textContent = discountType.value === 'flat' ? '₹' : '%';
            }
            updateDiscountSymbol();
            discountType.addEventListener('change', updateDiscountSymbol);
        });
        // Initialize comboTree for non-academic category selection
        document.addEventListener('livewire:init', function() {
            let comboTreeForCourses;
            const jsonData = {!! json_encode($allChildCategories) !!};
            const selectedSubCategory =
                {{ isset($selectedSubCategory) ? json_encode($selectedSubCategory) : 'null' }};

            comboTreeForCourses = $("#non-academic-category-input-courses").comboTree({
                source: jsonData,
                isMultiple: false,
                selected: selectedSubCategory ? [selectedSubCategory] : [],
            });
            if (comboTreeForCourses?.onChange) {
                comboTreeForCourses.onChange(() => {
                    const selectedItems = comboTreeForCourses.getSelectedIds();
                    console.log("Selected items:", selectedItems);
                    $('#subCategoryInput').val(selectedItems);
                });
            }

        });
    </script>
@endpush
