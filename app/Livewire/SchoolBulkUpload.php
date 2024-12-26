<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Http\Controllers\admin\UserController;
use App\Models\Board;
use App\Models\Classes;
use App\Models\Medium;
use App\Models\Role;
use App\Models\SchoolAssignedClass;
use App\Models\Schools;
use App\Models\StudentDetails;
use App\Models\UserAdditionalDetail;
use App\Models\UserRole;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SchoolBulkUpload extends Component
{
    use WithFileUploads;

    public $roles;
    public $roleName;
    public $file;
    public $isLoading = false;  // Add this property to track the loader state
    public $uploadedData = [];
    public $selectedData = [];
    public $isModalOpen = false;
    public $headers = [];
    public $rowErrors = [];

    public function uploadUsers()
    {

        $this->isLoading = true;

        if ($this->file) {

            try {
                // Convert the Excel file into an array
                $data = Excel::toArray([], $this->file)[0];

                // Extract headers from the first row and remove empty headers
                $this->headers = array_filter($data[0], function ($header) {
                    return !empty($header);
                });

                // Process the remaining rows
                $this->uploadedData = array_map(function ($row) {
                    if (empty(array_filter($row))) {
                        return null; // Skip completely empty rows
                    }

                    // Match row with header count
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
                $convertedRow = [];
                foreach ($row as $key => $value) {
                    $newKey = $this->convertToSnakeCase($key);
                    $convertedRow[$newKey] = $value;
                }

                $role = Role::where('role_name', $convertedRow['role'])->first();

                if (!$role) {
                    $this->rowErrors[$rowKey]['role'] = "Role '{$convertedRow['role']}' does not exist.";
                    continue;
                }
                $convertedRow['role'] = $role->role_slug;

                try {
                    // Call the appropriate save method based on the role
                    $this->saveDataBasedOnRole($convertedRow, $rowKey);
                    $successCount++;
                } catch (\Exception $e) {
                    // Collect all validation errors for specific columns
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

    private function parseValidationErrors($errorMessage)
    {
        $errors = json_decode($errorMessage, true);
        return is_array($errors) ? $errors : [];
    }

    /**
     * Save data based on the role type.
     */
    private function saveDataBasedOnRole(array $data, string $rowKey)
    {
        switch ($data['role']) {
            case 'school_teacher':
                $this->saveTeacher($data, $rowKey);
                break;

            case 'school_student':
                $this->saveStudent($data, $rowKey);
                break;

            default:
                throw new \Exception("Unsupported role: {$data['role']}");
        }
    }
    private function saveTeacher(array $data, string $rowKey)
    {
        // Step 1: Validate the incoming data
        $validator = Validator::make($data, [
            'sl_no' => 'required',
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'mobile_no' => 'required|numeric|unique:users,mobile_no,' . ($data['mobile_no'] ?? 'null'),
            'email' => 'email|unique:users,email,' . ($data['email'] ?? 'null'),
            'role' => 'required|exists:roles,role_slug',
            'gender' => 'required|in:male,female,other',
            'age' => 'required',
            'address' => 'nullable|max:255',
            'city' => 'nullable|max:255',
            'state' => 'nullable|max:255',
            'country' => 'nullable|max:255',
            'qualification' => 'nullable|max:255',
            'classes_assigned' => 'nullable|max:255',
            'experience' => 'nullable|min:0',
        ]);

        // If validation fails, throw an exception with error details
        if ($validator->fails()) {
            throw new \Exception(json_encode($validator->errors()->toArray()));
        }

        // Step 2: Create the user
        $fullName = "{$data['first_name']} {$data['last_name']}";
        $user = User::create([
            'name' => $fullName,
            'mobile_no' => $data['mobile_no'],
            'email' => $data['email'],
            'created_by' => Auth::id(),
        ]);

        if (!$user) {
            throw new \Exception("Error saving user data for row with key: {$rowKey}.");
        }

        // Step 3: Assign the role to the user
        $userRole = UserRole::create([
            'user_id' => $user->id,
            'role_slug' => $data['role'],
        ]);

        if (!$userRole) {
            throw new \Exception("Error saving user role for row with key: {$rowKey}.");
        }

        // Step 4: Save user additional details
        $userAdditionalDetail = UserAdditionalDetail::create([
            'role' => $data['role'],
            'user_id' => $user->id,
            'last_name' => $data['last_name'],
            'gender' => $data['gender'],
            'age' => $data['age'],
            'address' => $data['address'] ?? null,
            'city' => $data['city'] ?? null,
            'state' => $data['state'] ?? null,
            'country' => $data['country'] ?? null,
            'qualification' => $data['qualification'] ?? null,
            'class_assigned' => $data['classes_assigned'] ?? null,
            'experience' => $data['experience'] ?? null,
        ]);

        if (!$userAdditionalDetail) {
            throw new \Exception("Error saving user additional details for row with key: {$rowKey}.");
        }
        $this->isModalOpen = false;

        // If all operations succeed, return success message or continue with further logic
        return "Teacher data successfully saved for row: {$rowKey}";
    }

    /**
     * Save student data.
     */
    private function saveStudent(array $data, string $rowKey)
    {
        // Step 1: Validate the incoming data
        $validator = Validator::make($data, [
            'sl_no' => 'required',
            'student_name' => 'required|max:255',
            'parent_or_guardian_mobile_number' => 'required|numeric|unique:users,mobile_no,' . ($data['mobile_no'] ?? 'null'),
            'role' => 'required|exists:roles,role_slug',
            'admission_date' => 'required|date_format:d/m/Y',
            'date_of_birth' => 'required|date_format:d/m/Y',
            'class' => 'required|exists:classes,name',
            'section' => 'required|max:10',
            'admission_no_or_sr_no' => 'required|max:255',
        ]);
        // If validation fails, throw an exception with error details
        if ($validator->fails()) {
            throw new \Exception(json_encode($validator->errors()->toArray()));
        }

        // Step 2: Create the user
        $user = User::create([
            'name' => $data['student_name'],
            'mobile_no' => $data['parent_or_guardian_mobile_number'],
            'created_by' => Auth::id(),
        ]);

        if (!$user) {
            throw new \Exception("Error saving user data for row with key: {$rowKey}.");
        }

        // Step 3: Assign the role to the user
        $userRole = UserRole::create([
            'user_id' => $user->id,
            'role_slug' => $data['role'],
        ]);

        if (!$userRole) {
            throw new \Exception("Error saving user role for row with key: {$rowKey}.");
        }

        // Step 4: Find the class and save student details
        $class = Classes::where('name', $data['class'])->first();
        if (!$class) {
            throw new \Exception("Class not found for row with key: {$rowKey}.");
        }

        $studentDetail = StudentDetails::create([
            'user_id' => $user->id,
            'doj' => Carbon::createFromFormat('d/m/Y', $data['admission_date'])->format('Y-m-d'),
            'dob' => Carbon::createFromFormat('d/m/Y', $data['date_of_birth'])->format('Y-m-d'),
            'class' => $class->id,
            'section' => $data['section'],
        ]);

        if (!$studentDetail) {
            throw new \Exception("Error saving student details for row with key: {$rowKey}.");
        }

        // Step 5: Save user additional details
        $userAdditionalDetail = UserAdditionalDetail::create([
            'role' => $data['role'],
            'user_id' => $user->id,
            'admission_no' => $data['admission_no_or_sr_no'],
        ]);
        if (!$userAdditionalDetail) {
            throw new \Exception("Error saving user additional details for row with key: {$rowKey}.");
        }
        $this->isModalOpen = false;

        // If all operations succeed, return success message or continue with further logic
        return "Student data successfully saved for row: {$rowKey}";
    }
    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->isLoading = false;
    }
    public function render()
    {
        return view('livewire.school-bulk-upload');
    }
}
