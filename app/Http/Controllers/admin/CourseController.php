<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Board;
use App\Models\BookSeries;
use App\Models\Category;
use App\Models\Classes;
use App\Models\Course;
use App\Models\CourseChapter;
use App\Models\CourseLevel;
use App\Models\CourseMetadataValue;
use App\Models\Language;
use App\Models\LessonNumber;
use App\Models\MediaFiles;
use App\Models\MediaFolder;
use App\Models\Medium;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public $data = [];

    public function index()
    {
        $this->data['courses'] = Course::with('metadataValues')->orderBy('id', 'DESC')->paginate(config('PAGINATION.default'));
        // return $this->data;
        return view('admin.courses.index', $this->data);
    }

    public function create()
    {
        // $this->data['category'] = Category::where('parent_id', null)
        //     ->where('is_default', 1)
        //     ->with('children')
        //     ->pluck('name', 'id');
        $this->data['category'] = Category::getAllCategories();

        //   return $this->data['category'];

        $this->setCourseFormVars();
        return view('admin.courses.add_edit', $this->data);
    }
    public function saveCourse(Request $request)
    {
        if ($request->id > 0) {
            $success = config('constants.FLASH_REC_UPDATE_1');
            $error = config('constants.FLASH_REC_UPDATE_0');
        } else {
            $success = config('constants.FLASH_REC_ADD_1');
            $error = config('constants.FLASH_REC_ADD_0');
        }
        $slug = generateUniqueSlug($request->course_name, Course::class, 'slug', $request->id);

        $dataArr = [
            "category_id" => $request->group,
            "sub_category_id" => $request->subgroup,
            "course_name" => $request->course_name,
            "slug" => $slug,
            "price" => $request->price,
            "discount_type" => $request->discount_type,
            "discount_value" => $request->discount_value,
            "is_active" => true,
        ];

        // Create or Update the course
        $course = Course::updateOrCreate(['id' => $request->id], $dataArr);

        if ($course) {
            // Handle course metadata values
            CourseMetadataValue::whereCourseId($course->id)->delete();
            if ($request->has('course_attribute')) {
                $metadataDataArr = [];
                foreach ($request->course_attribute as $fieldName => $values) {
                    foreach ($values as $fieldId => $fieldValue) {

                        // Check if the field value is a file
                        if ($request->hasFile("course_attribute.$fieldName.$fieldId")) {
                            $file = $request->file("course_attribute.$fieldName.$fieldId");
                            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                            $path = Storage::disk('public')->put("uploads/course_files/{$filename}", file_get_contents($file));
                            $fieldValue = "uploads/course_files/{$filename}";
                        }
                        // Prepare the metadata data array for insertion
                        $metadataDataArr[] = [
                            "course_id" => $course->id,
                            "field_id" => $fieldId,
                            "field_name" => $fieldName,
                            "field_value" => is_array($fieldValue) ? json_encode($fieldValue) : $fieldValue,
                        ];
                    }
                }
                // Insert the metadata data into the database
                CourseMetadataValue::insert($metadataDataArr);
            }

            return redirect()->back()->with(['success' => $success]);
        }

        return redirect()->back()->with(['error' => $error]);
    }

    public function edit($id)
    {
        $this->data['course'] = Course::with('metadataValues')->findOrFail($id);

        // Prepare course metadata fields with values
        $metadataFieldValues = [];
        foreach ($this->data['course']->metadataValues as $metadataValue) {
            $metadataFieldValues[$metadataValue->field_name] = $metadataValue->field_value;
        }
        $this->data['metadataFieldValues'] = $metadataFieldValues;
        $this->data['category'] = Category::where('parent_id', null)
            ->where('is_default', 1)
            ->with('children')
            ->pluck('name', 'id');

        $this->setCourseFormVars();
        return view('admin.courses.add_edit', $this->data);
    }

    public function delete($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();

        return redirect()->route('course.index')->with('success', 'Course deleted successfully!');
    }
    public function createChapter(Request $request)
    {
        $this->data['chapters'] = CourseChapter::where('course_id', $request->route('course_id'))->orderBy('id', 'DESC')->paginate(config('constants.PAGINATION.default'));
        $this->data['folder_list'] = MediaFolder::where('parent_id', Auth::id())->pluck('folder_name', 'id');

        return view('admin.courses.add_edit_chapter', $this->data);
    }
    public function saveChapter(Request $request)
    {
        // Validate the request
        $request->validate([
            'course_id' => 'required',
            'chapter_title' => 'required|max:255',
            'chapter_description' => 'nullable',
            'sort_order' => 'nullable',
            'supporting_folder_id' => 'nullable',
        ]);

        DB::beginTransaction();

        try {
            // Update or Create the chapter
            $chapter = CourseChapter::updateOrCreate(
                [
                    'id' => $request->id,
                ],
                [
                    'course_id' => $request->course_id,
                    'chapter_name' => $request->chapter_title,
                    'chapter_description' => $request->chapter_description,
                    'sort_order' => $request->sort_order,
                    'supporting_folder_id' => $request->supporting_folder_id,
                    'created_by' => auth()->id(),
                    'created_date' => now(),
                    'is_approved' => 0,
                ]
            );

            // If there are files, save them
            if ($request->hasFile('chapter_file')) {
                foreach ($request->file('chapter_file') as $file) {
                    $originalName = $file->getClientOriginalName();
                    $fileExtension = $file->getClientOriginalExtension();
                    $fileSize = $file->getSize();
                    $mimeType = $file->getMimeType();
                    $fileName = time() . '.' . $fileExtension;
                    Storage::disk('public')->put('uploads/course_chapter_files/' . $fileName, file_get_contents($file));

                    MediaFiles::create([
                        'tbl_id' => $chapter->id,
                        'type' => 'course_chapter',
                        'attachment_file' => $fileName,
                        'original_name' => $originalName,
                        'file_extension' => $fileExtension,
                        'file_size' => $fileSize,
                        'mime_type' => $mimeType,
                        'uploaded_by' => auth()->id(),
                    ]);
                }
            }

            DB::commit();

            // Redirect back with success message
            return redirect()->back()->with('success', $request->id ? 'constants.FLASH_REC_UPDATE_1' : config('constants.FLASH_REC_ADD_1'));

        } catch (\Exception $e) {
            DB::rollBack();

            // Redirect back with error message
            return redirect()->back()->with('error', 'Failed to save or update chapter: ' . $e->getMessage());
        }
    }
    public function editChapter($id)
    {
        $this->data['chapter'] = CourseChapter::where('id', $id)->first();
        $this->data['chapter_content'] = MediaFiles::where('tbl_id', $id)->where('type', 'course_chapter')->get();
        $this->data['folder_list'] = MediaFolder::pluck('folder_name', 'id');

        return view('admin.courses.edit_chapter', $this->data);
    }
    public function updateChapter(Request $request, $id)
    {
        // Validate the request
        $request->validate([
            'chapter_title' => 'required|max:255',
            'chapter_description' => 'nullable',
            'sort_order' => 'nullable|integer',
            'supporting_folder_id' => 'nullable|exists:media_folders,id',
        ]);

        DB::beginTransaction();

        try {
            // Update Chapter
            $chapter = CourseChapter::findOrFail($id);
            $chapter->update([
                'chapter_name' => $request->chapter_title,
                'chapter_description' => $request->chapter_description,
                'sort_order' => $request->sort_order,
                'supporting_folder_id' => $request->supporting_folder_id,
            ]);

            // Add New Files
            if ($request->hasFile('chapter_file')) {
                foreach ($request->file('chapter_file') as $file) {
                    if ($file) {

                        $originalName = $file->getClientOriginalName();
                        $fileExtension = $file->getClientOriginalExtension();
                        $fileSize = $file->getSize();
                        $mimeType = $file->getMimeType();
                        $fileName = time() . '.' . $fileExtension;
                        Storage::disk('public')->put('uploads/course_chapter_files/' . $fileName, file_get_contents($file));
                        MediaFiles::create([
                            'tbl_id' => $chapter->id,
                            'type' => 'course_chapter',
                            'attachment_file' => $fileName,
                            'original_name' => $originalName,
                            'file_extension' => $fileExtension,
                            'file_size' => $fileSize,
                            'mime_type' => $mimeType,
                            'uploaded_by' => auth()->id(),
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->back()->with('success', 'constants.FLASH_REC_UPDATE_1');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to update chapter: ' . $e->getMessage());
        }
    }

    public function deleteChapter($id)
    {
        $courseChapter = CourseChapter::where('id', $id)->first();
        $file = MediaFiles::where('tbl_id', $id)->where('type', 'course_chapter')->get();

        if ($file) {
            foreach ($file as $key => $value) {
                if (Storage::disk('public')->exists('uploads/course_chapter_files-files/' . $value->attachment_file)) {
                    Storage::disk('public')->delete('uploads/media-ficourse_chapter_filesles/' . $value->attachment_file);
                }
                $value->delete();
            }
        }
        $courseChapter->delete();
        $file->delete();
        return redirect()->back()->with(['success' => config('constants.FLASH_REC_DELETE_1')]);
    }
    public function deleteChapterFiles($id)
    {
        $chapterFile = MediaFiles::where('id', $id)->first();

        if ($chapterFile) {
            $filePath = 'uploads/course_chapter_files/' . $chapterFile->attachment_file;
            if (Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }

            // Delete the record from the MediaFiles table
            $chapterFile->delete();

            // Redirect with success message
            return redirect()->back()->with('success', config('constants.FLASH_REC_DELETE_1'));
        } else {
            return redirect()->back()->with('error', 'File not found.');
        }
    }

    public function setCourseFormVars()
    {
        $modelsData = [];
        $modelsData['boards'] = Board::where('is_active', 1)->pluck('name', 'id');
        $modelsData['mediums'] = Medium::where('is_active', 1)->pluck('name', 'id');
        $modelsData['book_series'] = BookSeries::where('is_active', 1)->pluck('name', 'id');
        $modelsData['classes'] = Classes::where('is_active', 1)->pluck('name', 'id');
        $modelsData['subjects'] = Subject::where('is_active', 1)->pluck('name', 'id');
        $modelsData['content_language'] = Language::where('is_active', 1)->pluck('name', 'id');
        $modelsData['lesson_numbers'] = LessonNumber::where('is_active', 1)->pluck('number', 'id');
        $modelsData['levels'] = CourseLevel::where('is_active', 1)->pluck('name', 'id');
        $modelsData['channel_to_push'] = config('constants.CHANNEL_TO_PUSH');
        $modelsData['status'] = config('constants.STATUS_LIST');
        $modelsData['certification_status'] = config('constants.CERTIFICATION_STATUS');

        $this->data['modelsData'] = $modelsData;
    }
}
