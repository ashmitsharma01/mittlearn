<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\AccessCode;
use App\Models\MediaFiles;
use App\Models\MediaFolder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MediaGallaryController extends Controller
{
    public $data = [];

    public function folderList(Request $request)
    {
        $this->data['folderListing'] = MediaFolder::withCount('fileCount')->where('parent_id', Auth::id())->paginate(config('PAGINATION.default'));
        $this->data['classCourses'] = AccessCode::with('class')
            ->select('class_id')
            ->where('school_id', Auth::id())
            ->groupBy('class_id')
            ->get();
        return view('admin.mediaGallery.index', $this->data);
    }


    public function mediaGalleryFolderView($id)
    {
        try {
            $this->data['folder'] = MediaFolder::where('parent_id', Auth::id())->find($id);
            $this->data['contentFolderView'] = MediaFiles::where('type', 'content_upload')->where('tbl_id', $id)->get();

            return view('admin.mediaGallery.folder_files_view', $this->data);
        } catch (\Exception $e) {
            return redirect()->back()->with(['error' => config('constants.FLASH_TRY_CATCH')]);
        }
    }
    public function contentUpload(Request $request)
    {
        $this->data['folderListing'] = MediaFolder::withCount('fileCount')->get();
        $this->data['classCourses'] = AccessCode::with('class')
            ->select('class_id')
            ->where('school_id', Auth::id())
            ->groupBy('class_id')
            ->get();
        return view('schoolPortal.media_content.content_upload', $this->data);
    }
    public function createFolder(Request $request)
    {
        $request->validate([
            "folder_name" => "required|string",
            // "folder_color" => "required|string",
        ]);
        try {
            $folder = new MediaFolder;
            $folder->folder_name = $request->folder_name;
            $folder->folder_color = $request->folder_color ?? '#dbf8ea';
            $folder->parent_id = Auth::id();
            $folder->folder_icon = 'frontend/images/folder-yellow.svg';
            $folder->save();
            if ($folder) {
                return redirect()->back()->with(['success' => config('constants.FLASH_REC_ADD_1')]);
            }
        } catch (\Exception $e) {
            return redirect()->back()->with(['error' => config('constants.FLASH_TRY_CATCH')]);
        }
        return view('schoolPortal.content_upload');
    }
    public function contentFolderView($id)
    {
        try {
            $this->data['folder'] = MediaFolder::find($id);
            $this->data['contentFolderView'] = MediaFiles::where('type', 'content_upload')->where('tbl_id', $id)->get();

            return view('schoolPortal.media_content.content_folder_view', $this->data);
        } catch (\Exception $e) {
            return redirect()->back()->with(['error' => config('constants.FLASH_TRY_CATCH')]);
        }
    }

    public function storeFile(Request $request)
    {
        $maxFileSize = config('constants.MAX_FILE_SIZE');

        $request->validate([
            'file' => "required|file|mimes:jpg,jpeg,png,bmp,gif,svg,doc,docx,xls,xlsx,pdf,mp3,wav,mp4,mov,avi|max:$maxFileSize",
        ]);

        try {
            $file = $request->file('file');
            $extension = $file->getClientOriginalExtension();

            // Check if the file is an image before compressing
            $imageMimeTypes = ['jpg', 'jpeg', 'png', 'bmp', 'gif', 'svg'];
            if (in_array($extension, $imageMimeTypes)) {
                // Compress the image
                $compressedImagePath = storage_path('app/public/uploads/media-files/' . time() . '.' . $extension);
                compressImage($file, $compressedImagePath);

                $fileName = basename($compressedImagePath); // Extract file name after compression
                $path = 'uploads/media-files/' . $fileName;
            } else {
                // For non-image files, upload without compression
                $fileName = time() . '.' . $extension;
                $path = Storage::disk('public')->put('uploads/media-files/' . $fileName, file_get_contents($file));
            }

            if ($path) {
                $mediaFile = new MediaFiles();
                $mediaFile->tbl_id = $request->folder_id;
                $mediaFile->type = 'content_upload';
                $mediaFile->attachment_file = $fileName;
                $mediaFile->original_name = $file->getClientOriginalName();
                $mediaFile->file_extension = $extension;
                $mediaFile->file_size = $file->getSize();
                $mediaFile->mime_type = $file->getMimeType();
                $mediaFile->uploaded_by = Auth::id();
                $mediaFile->save();

                return redirect()->back()->with(['success' => config('constants.FLASH_REC_ADD_1')]);
            } else {
                return redirect()->back()->with(['error' => config('constants.FLASH_REC_ADD_0')]);
            }
        } catch (\Exception $e) {
            // dd($e);
            return redirect()->back()->with(['error' => config('constants.FLASH_TRY_CATCH')]);
        }
    }

    public function contentDelete($id)
    {
        try {
            $folder = MediaFolder::find($id);

            if (!$folder) {
                return redirect()->back()->with('error', 'Folder not found');
            }

            $fileName = MediaFiles::where('tbl_id', $folder->id)->where('type', 'content_upload')->first();
            if ($fileName) {
                if (Storage::disk('public')->exists('uploads/media-files/' . $fileName->attachment_file)) {
                    Storage::disk('public')->delete('uploads/media-files/' . $fileName->attachment_file);
                }
                $fileName->delete();
            }
            $folder->delete();
            return redirect()->back()->with(['success' => config('constants.FLASH_REC_DELETE_1')]);
        } catch (\Exception $e) {
            return redirect()->back()->with(['error' => config('constants.FLASH_TRY_CATCH')]);
        }
    }
    public function classContentFolder()
    {
        return view('schoolPortal.class_content_folder');
    }

    public function fileDelete($id)
    {
        try {
            $file = MediaFiles::where('id', $id)->where('type', 'content_upload')->first();

            if ($file) {
                if (Storage::disk('public')->exists('uploads/media-files/' . $file->attachment_file)) {
                    Storage::disk('public')->delete('uploads/media-files/' . $file->attachment_file);
                }
                $file->delete();

                return redirect()->back()->with(['success' => config('constants.FLASH_REC_DELETE_1')]);
            } else {
                return redirect()->back()->with(['error' => config('constants.FLASH_REC_DELETE_0')]);
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', config('constants.FLASH_TRY_CATCH'));
        }
    }
}
