<?php

namespace App\Livewire;

use App\Models\AdditionalDataRow;
use App\Models\Board;
use App\Models\BookSeries;
use App\Models\Classes;
use App\Models\Course;
use App\Models\CourseChapter;
use App\Models\CourseMetadataValue;
use App\Models\MediaFiles;
use App\Models\Medium;
use App\Models\Planner;
use App\Models\Subject;
use Livewire\Component;
use Livewire\WithFileUploads;

class PlannerForm extends Component
{
    use WithFileUploads;
    public $stepTypes = [
        2 => 'teaching_aids',
        3 => 'prior_knowledge',
        4 => 'learning_objectives',
        5 => 'teaching_methodology',
        6 => 'topics_covered',
        7 => 'concept_learned',
        8 => 'exercises',
        9 => 'classwork',
        10 => 'homework',
        11 => 'notes',
        12 => 'topic_related_activities',
        13 => 'Screening_review_time',
        14 => 'student_to_bring',
        15 => 'any_other_info_remark',
    ];
    public $stepTypesName = [
        2 => 'Teaching Aids',
        3 => 'Prior Knowledge',
        4 => 'Learning Objectives',
        5 => 'Teaching Methodology',
        6 => ' Topics Covered',
        7 => 'Concept Learned',
        8 => 'Exercises',
        9 => 'Classwork',
        10 => 'Homework',
        11 => 'Notes',
        12 => 'Topic Related Activities',
        13 => 'Screening/Review Time',
        14 => 'Student to Bring',
        15 => 'Any other info/ Remark',
    ];

    public $planner;
    public $boards;
    public $mediums;
    public $subject;
    public $chapters = [];
    public $series;
    public $class;
    public $step;
    public $board_id, $medium_id, $series_id, $class_id, $subject_id, $chapter_id, $allotted_days, $start_date, $completion_date, $total_periods;
    public $rows_1 = [];
    public $coreTitle;
    public $coreHeading;
    public $coreAcademicFeatureAddtional;

    public function mount()
    {
        $this->step = 1;
        $this->boards = Board::pluck('name', 'id')->toArray();
        $this->mediums = Medium::pluck('name', 'id')->toArray();
        $this->series = BookSeries::pluck('name', 'id')->toArray();
        $this->class = Classes::pluck('name', 'id')->toArray();
        $this->subject = Subject::pluck('name', 'id')->toArray();
        $this->stepTypesName = $this->stepTypesName;
        $this->addRow();
    }
    public function updateCompletionDate()
    {
        if ($this->start_date && $this->allotted_days) {
            $this->completion_date = calculatePlannerCompletionDate($this->start_date, $this->allotted_days, true, false);
        } else {
            $this->completion_date = null;
        }
    }
    public function updateChapterName()
    {
        if ($this->board_id && $this->medium_id && $this->series_id && $this->class_id && $this->subject_id) {
            $courses = Course::whereHas('metadataValues', function ($query) {
                $query->where('field_name', 'board')
                    ->where('field_value', $this->board_id);
            })
                ->whereHas('metadataValues', function ($query) {
                    $query->where('field_name', 'medium')
                        ->where('field_value', $this->medium_id);
                })
                ->whereHas('metadataValues', function ($query) {
                    $query->where('field_name', 'series')
                        ->where('field_value', $this->series_id);
                })
                ->whereHas('metadataValues', function ($query) {
                    $query->where('field_name', 'class')
                        ->where('field_value', $this->class_id);
                })
                ->whereHas('metadataValues', function ($query) {
                    $query->where('field_name', 'subject')
                        ->where('field_value', $this->subject_id);
                })
                ->get();
            $courseIds = $courses->pluck('id')->toArray(); // Extract the course IDs

            $this->chapters = CourseChapter::whereIn('course_id', $courseIds)->pluck('chapter_name', 'id')->toArray();
        } else {
            $this->chapters = [];
        }
    }
    // Validation rules for Step 1
    protected $rules = [
        'board_id' => 'required',
        'medium_id' => 'required',
        'series_id' => 'required',
        'class_id' => 'required',
        'chapter_id' => 'required',
        'allotted_days' => 'required|numeric',
        'start_date' => 'required|date',
        'completion_date' => 'required|date|after_or_equal:start_date',
        'total_periods' => 'required|numeric',
    ];

    // Validation messages for Step 1
    protected $messages = [
        'board_id.required' => 'Board is required.',
        'medium_id.required' => 'Medium is required.',
        'series_id.required' => 'Series is required.',
        'class_id.required' => 'Class is required.',
        'chapter_id.required' => 'Chapter title is required.',
        'allotted_days.required' => 'Allotted days are required.',
        'allotted_days.numeric' => 'Allotted days must be a number.',
        'start_date.required' => 'Start date is required.',
        'completion_date.required' => 'Completion date is required.',
        'completion_date.after_or_equal' => 'Completion date must be on or after the start date.',
        'total_periods.required' => 'Total periods are required.',
        'total_periods.numeric' => 'Total periods must be a number.',
    ];

    // Validate and save step 1
    public function validateAndSaveStep1()
    {
        // Validate step 1 data
        $validatedData = $this->validate();

        // Save the validated data
        $this->savePlannerData();
    }
    public function nextStep()
    {
        if ($this->step === 1) {
            $this->validateAndSaveStep1();
        } elseif (in_array($this->step, [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16])) {
            $this->savePlannerChapters([
                'plannerId' => $this->planner->id,
                'steps' => $this->step,
            ]);
        }

        if ($this->step <= 15) {
            $this->step++;
        }

        $this->rows_1 = [['title' => '', 'image' => '', 'description' => '']];
    }

    public function savePlannerChapters($params)
    {
        foreach ($this->rows_1 as $index => $row) {
            $type = $this->stepTypes[$params['steps']];
            $title = $row['title'];
            $description = $row['description'];
            $image = isset($row['image']) ? $row['image'] : null;


            $imagePath = null;
            if ($image) {
                $filename = time() . "planner_files{$index}." . $image->getClientOriginalExtension();
                $imagePath = $image->storeAs('uploads/planner-files', $filename, 'public');
            }

            AdditionalDataRow::create([
                'model_id' => $params['plannerId'],
                'type' => $type,
                'title' => $title,
                'description' => $description ?? null,
                'image' => $filename ?? null,
            ]);
        }
        session()->flash('success', 'Planner chapters saved successfully!');
    }

    public function prevStep()
    {
        // Move back one step
        if ($this->step > 1) {
            $this->step--;
        }
    }
    public function finish()
    {
        return redirect()->to(request()->header('Referer'))->with(['success', config('constants.FLASH_REC_ADD_1')]);
    }

    public function savePlannerData()
    {
        $data = [
            'board_id' => $this->board_id,
            'medium_id' => $this->medium_id,
            'series_id' => $this->series_id,
            'class_id' => $this->class_id,
            'subject_id' => $this->subject_id,
            'chapter_id' => $this->chapter_id,
            'allotted_days' => $this->allotted_days,
            'start_date' => $this->start_date,
            'completion_date' => $this->completion_date,
            'total_periods' => $this->total_periods,
        ];

        // If the planner exists, update it; otherwise, create it
        $this->planner = Planner::updateOrCreate(
            ['id' => $this->id ?? 0],
            $data
        );
        // Return success message
        session()->flash('message', 'Planner data saved successfully!');
    }

    public function addRow()
    {
        $this->rows_1[] = ['title' => '', 'image' => '', 'description' => ''];
    }

    public function removeRow($index)
    {
        unset($this->rows_1[$index]);
        $this->rows_1 = array_values($this->rows_1); // Reindex the array
    }

    public function updatedStep($value)
    {
        if ($value > $this->step + 1 || $value < $this->step - 1) {
            $this->step = $this->step;
            return;
        }

        if ($value == 2 && !$this->isStep1Valid()) {
            $this->step = 1;
        }
    }

    public function render()
    {
        return view('livewire.planner-form');
    }
}
