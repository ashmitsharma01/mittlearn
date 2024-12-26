<?php

namespace App\Livewire;

use App\Models\AdditionalDataRow;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithFileUploads;

class HomePageAcademicGroup extends Component
{
    use WithFileUploads;

    public $academicCategory = [];
    public $rows = [];
    public $firstBannerAddtional; // Accepts passed data

    public function mount($firstBannerAddtional = null)
    {
        $this->loadAcademicCategories();
        $this->firstBannerAddtional = $firstBannerAddtional;

        if ($this->firstBannerAddtional && !$this->firstBannerAddtional->isEmpty()) {
            foreach ($this->firstBannerAddtional as $additionalDataRow) {
                $this->rows[] = [
                    'id' => $additionalDataRow->id,
                    'group_academic_title' => $additionalDataRow->title,
                    'group_academic_image' => $additionalDataRow->image,
                ];
            }
        } else {
            $this->addRow();
        }
    }


    public function loadAcademicCategories()
    {
        $this->academicCategory = Category::whereIn('parent_id', [1, 2])->pluck('name', 'id')->toArray();
    }

    public function addRow()
    {
        $this->rows[] = ['group_academic_title' => null, 'group_academic_image' => null];
    }

    public function removeRow($index)
    {
        if (isset($this->rows[$index]['id'])) {
            $rowId = $this->rows[$index]['id'];
            AdditionalDataRow::find($rowId)?->delete(); // Safely delete the record
        }

        unset($this->rows[$index]);
        $this->rows = array_values($this->rows); // Reindex the array
    }


    public function render()
    {
        return view('livewire.home-page-academic-group');
    }
}
