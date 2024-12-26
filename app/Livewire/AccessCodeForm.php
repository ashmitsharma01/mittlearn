<?php

namespace App\Livewire;

use App\Models\AccessCode;
use App\Models\AccessCodePrefix;
use App\Models\Board;
use App\Models\BookSeries;
use App\Models\BookSet;
use App\Models\Classes;
use App\Models\Medium;
use App\Models\SchoolClass;
use App\Models\Schools;
use App\Models\Subject;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;

class AccessCodeForm extends Component
{
    use WithFileUploads;

    public $tab = 'digitalContent';
    public $uploadedData = [];
    public $selectedData = [];
    public $isModalOpen = false;
    public $file;
    // Form fields
    public $generationType = 'random';
    public $series_name;
    public $book_series_id;
    public $codeType = 'digital_content';
    public $prefix = '';
    public $code_length = '';
    public $numbers_of_code = '';
    public $start_date;
    public $end_date;
    public $accessCodes = [];
    public $expirationDate;
    public $isLoading = false;
    public $bookSeries = [];
    public $schools = [];
    public $schoolClasses = [];
    public $boards = [];
    public $mediums = [];
    public $subjects = [];
    public $bookSets = [];
    public $prefixes = [];
    public $headers = [];
    public $rowErrors = []; // Store errors for specific rows and columns
    public $showNewPrefixInput = false;
    public $newPrefix;
    public $selectedPrefix;
    public $school_id = null;
    public $board_id = null;
    public $medium_id = null;
    public $class_id = null;
    public $book_set_id = null;
    public $subject_ids = [];
    public $selectedSubject = [];
    public $selectedOption = 'book_set';

    public function updatedSelectedOption($value)
    {
        // Reset values when the option changes
        if ($value === 'book_set') {
            $this->reset('subject_ids');
        } elseif ($value === 'subject') {
            $this->reset('book_set_id');
        }
    }
    public function mount()
    {
        $this->schools = Schools::where('is_verified_by_admin', 1)->pluck('name', 'id');
        $this->boards = Board::where('is_active', 1)->pluck('name', 'id');
        $this->mediums = Medium::where('is_active', 1)->pluck('name', 'id');
        $this->schoolClasses = SchoolClass::where('is_active', 1)->pluck('name', 'id');
        $this->subjects = Subject::where('is_active', 1)->pluck('name', 'id');
        $this->prefixes = AccessCodePrefix::where('is_active', 1)->pluck('prefix', 'prefix');
        $this->series_name = $this->series_name ?? 'Mittsure Digital Content';
    }
    public function updatedTab($tab)
    {
        $this->resetForm();
        if ($tab === 'lumalearn') {
            $this->series_name = 'Luma learn';
            $this->codeType = 'lumalearn';
        } elseif ($tab === 'digitalContent') {
            $this->series_name = 'Mittsure Digital Content';
            $this->codeType = 'digital_content'; // 1 is stand for all series
        } else {
            $this->series_name = 'Embibe';
            $this->codeType = 'embibe';
        }
    }
    public function updatedGenerationType()
    {
        if ($this->generationType === 'random') {
            // Clear custom generation fields when switching to random
            $this->prefix = null;
            $this->code_length = null;
        }
        $this->resetForm();
    }
    public function handlePrefixChange($value)
    {
        $this->selectedPrefix = $value;

        // Show input box if "Add New" is selected
        if ($value === 'add_new') {
            $this->showNewPrefixInput = true;
            $this->prefix = '';
        } else {
            $this->showNewPrefixInput = false;
        }
    }
    public function saveNewPrefix()
    {
        $this->validate([
            'prefix' => 'required|string|max:255|unique:access_code_prefixes,prefix',
        ]);
        // Save to database
        $prefix = AccessCodePrefix::create(['prefix' => $this->prefix]);
    }
    public function loadBookSet()
    {
        if ($this->board_id && $this->medium_id) {
            $this->bookSeries = BookSeries::where('board_id', $this->board_id)
                ->where('medium_id', $this->medium_id)
                ->pluck('name', 'id')
                ->toArray();
        }
        if ($this->board_id && $this->medium_id && $this->class_id) {
            $this->bookSets = BookSet::where('board_id', $this->board_id)
                ->where('medium_id', $this->medium_id)
                ->where('class_id', $this->class_id)
                ->pluck('name', 'id')
                ->toArray();
        }
    }
    public function generatePreviewCodes()
    {
        if ($this->book_set_id) {
            $subjectIdsString = BookSet::where('id', $this->book_set_id)->value('subject_id');
            $this->subject_ids = $subjectIdsString ? explode(',', $subjectIdsString) : [];
        } else {
            $this->subject_ids = $this->selectedSubject;
        }

        $this->validate([
            'board_id' => 'required',
            'medium_id' => 'required',
            'class_id' => 'required',
            'numbers_of_code' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'generationType' => 'required',
        ]);

        $this->accessCodes = [];

        // Calculate the random part length, including prefix length for custom generation
        if ($this->generationType === 'custom' && $this->code_length) {
            $randomPartLength = $this->code_length - strlen($this->prefix);
            if ($randomPartLength < 1) {
                session()->flash('error', 'Code length must be greater than the prefix length.');
                return;
            }
        } else {
            $randomPartLength = 8;
        }

        // Generate access codes
        for ($i = 1; $i <= $this->numbers_of_code; $i++) {
            $isUnique = false;
            $randomString = '';

            while (!$isUnique) {
                // Generate code based on type
                if ($this->generationType === 'random') {
                    $randomString = strtoupper(Str::random($randomPartLength));
                } else {
                    $randomString = $this->prefix . strtoupper(Str::random($randomPartLength));
                }

                $isUnique = !AccessCode::where('access_code', $randomString)->exists();
            }
            // Store code along with other details
            $this->accessCodes[] = [
                'school_name' => Schools::where('id', $this->school_id)->value('name'),
                'class_name' => Classes::where('id', $this->class_id)->value('name'),

                'series_name' => $this->series_name, // Stand for access code type
                'series_id' => $this->codeType, // Stand for access code type
                'book_series_id' => $this->book_series_id, // Stand for access code type
                'code' => $randomString,
                'status' => 'Generated',
                'generation_date' => $this->start_date,
                'expiration_date' => $this->end_date,
                'user_id' => null,

                'school_id' => $this->school_id,
                'board_id' => $this->board_id,
                'medium_id' => $this->medium_id,
                'class_id' => $this->class_id,
                'book_set_id' => $this->book_set_id ?? null,
                'subject_ids' => $this->subject_ids,
            ];
        }
        // $this->dispatch('openModal');
    }

    public function saveCodes()
    {

        if (empty($this->accessCodes)) {
            session()->flash('error', 'No access codes available to save.');
            return;
        }
        foreach ($this->accessCodes as $accessCode) {
            // dd($accessCode);
            $subjectIdsString = implode(',', $accessCode['subject_ids']);
            // dd($accessCode['series_id']);
            AccessCode::create([
                'book_series_id' => $accessCode['book_series_id'],
                'type' => $accessCode['series_id'],
                'school_id' => null,
                'status' => $accessCode['status'],
                'generated_by' => auth()->id(),
                'start_date' => $accessCode['generation_date'],
                'end_date' => $accessCode['expiration_date'],
                'generation_type' => $this->generationType,
                'prefix_code' => $this->prefix,
                'postfix_code' => null,
                'access_code' => $accessCode['code'],
                'school_id' => $accessCode['school_id'],
                'board_id' => $accessCode['board_id'],
                'medium_id' => $accessCode['medium_id'],
                'class_id' => $accessCode['class_id'],
                'book_set_id' => $accessCode['book_set_id'],
                'subject_id' => $subjectIdsString,
            ]);
        }

        $this->reset('accessCodes');
        $this->dispatch('codeSaved');
        return redirect()->route('access.code.index')->with(['success' => config('constants.FLASH_REC_ADD_1')]);
    }
    public function resetForm()
    {
        $this->prefix = null; // Clear prefix
        $this->code_length = null; // Clear code length
        $this->school_id = null; // Reset school selection
        $this->board_id = null; // Reset board selection
        $this->medium_id = null; // Reset medium selection
        $this->class_id = null; // Reset class selection
        $this->numbers_of_code = null; // Reset number of codes
        $this->start_date = null; // Clear start date
        $this->end_date = null; // Clear expiration date
        $this->accessCodes = []; // Clear preview codes
    }
    public function uploadEmbibeAccessCode()
    {
        $this->isLoading = true;
        if ($this->file) {
            try {
                $data = Excel::toArray([], $this->file)[0];

                $this->headers = array_filter($data[0], function ($header) {
                    return !empty($header);
                });

                $this->uploadedData = array_map(function ($row) {
                    if (empty(array_filter($row))) {
                        return null; // Skip completely empty rows
                    }

                    $row = array_pad($row, count($this->headers), null); // Pad if row has fewer values
                    $row = array_slice($row, 0, count($this->headers)); // Trim if row has extra values

                    // Combine headers with row values
                    return array_combine($this->headers, $row);
                }, array_slice($data, 1)); // Exclude the first row (headers)

                // Remove null rows
                $this->uploadedData = array_filter($this->uploadedData);

                // Display the modal with data
                $this->isModalOpen = true;
                $this->isLoading = false;
            } catch (\Exception $e) {
                session()->flash('errorMsg', ['Error processing the file. Please check the format and try again.']);
            }
        } else {
            session()->flash('errorMsg', ['No file uploaded.']);
        }
    }

    public function convertToSnakeCase($string)
    {
        $string = preg_replace('/\s+/', '_', $string);
        $string = str_replace('*', '', $string);
        $string = strtolower($string);
        return $string;
    }

    public function processSelectedData()
    {
        if (!empty($this->selectedData)) {
            $this->rowErrors = []; // Reset row errors
            $successCount = 0;

            foreach ($this->uploadedData as $rowKey => $row) {
                if (!in_array($row[$this->headers[0]], $this->selectedData)) {
                    continue;
                }

                // Convert row keys to snake case
                $convertedRow = [];
                foreach ($row as $key => $value) {
                    $newKey = $this->convertToSnakeCase($key);
                    $convertedRow[$newKey] = $value;
                }
                try {
                    $this->saveAccessCode($convertedRow, $rowKey);
                    $successCount++;
                } catch (\Exception $e) {
                    // Collect validation errors
                    $this->rowErrors[$rowKey] = array_merge($this->rowErrors[$rowKey] ?? [], $this->parseValidationErrors($e->getMessage()));
                }
            }

            if ($successCount > 0) {
                session()->flash('successMsg', "{$successCount} row(s) successfully saved!");
            }

            if (!empty($this->rowErrors)) {
                session()->flash('errorMsg', 'Some rows have errors. Please review.');
            }
        } else {
            session()->flash('errorMsg', 'No data selected for processing.');
        }
    }

    private function saveAccessCode(array $data, string $rowKey)
    {
        // Adjust the validation rules based on your data structure
        $validationRules = [
            'school_name' => 'required|string|max:255',
            'board_name' => 'required|string|max:255',
            'medium_name' => 'required|string|max:255',
            'class_name' => 'required|string|max:255',
            'access_code' => 'required|string|max:255|unique:access_codes,access_code,' . ($data['access_code'] ?? 'null'),
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ];

        $validator = Validator::make($data, $validationRules);

        if ($validator->fails()) {
            throw new \Exception(json_encode($validator->errors()->toArray()));
        }
        $school = Schools::where('name', $data['school_name'])->where('is_verified_by_admin', 1)->first();
        $board = Board::where('name', $data['board_name'])->where('is_active', 1)->first();
        $class = Classes::where('name', $data['class_name'])->where('is_active', 1)->first();
        $medium = Medium::where('name', $data['medium_name'])->where('is_active', 1)->first();
        $accessCode = AccessCode::create([
            'school_id' => $school->id,
            'board_id' => $board->id,
            'medium_id' => $medium->id,
            'generated_by' => Auth::id(),
            'class_id' => $class->id,
            'access_code' => $data['access_code'],
            'start_date' => Carbon::createFromFormat('d-m-Y', $data['start_date'])->format('Y-m-d'), // Format date as needed
            'end_date' => Carbon::createFromFormat('d-m-Y', $data['end_date'])->format('Y-m-d'), // Convert from d/m/Y to Y-m-d
        ]);
        if (!$accessCode) {
            throw new \Exception("Error saving user data for row with key: {$rowKey}.");
        }

        $this->isModalOpen = false;
        return "Access code data successfully saved for row: {$rowKey}";
    }

    private function parseValidationErrors($errorMessage)
    {
        $errors = json_decode($errorMessage, true);
        return is_array($errors) ? $errors : [];
    }
    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->isLoading = false;
    }
    public function render()
    {
        return view('livewire.access-code-form');
    }
}
