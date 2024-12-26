<?php

namespace App\Livewire;

use App\Models\City;
use App\Models\Role;
use Livewire\Component;

class RoleForm extends Component
{
    public $selectedRole = null;
    public $selectedClasses = null;
    public $roles;
    public $users;
    public $boards;
    public $mediums;
    public $classes;
    public $cities = [];
    public $states;
    public $userData;
    public $school_classes;
    public $flag;
    public $viewOnly;
    public $selectedState = null;
    public $selectedCity = null;


    public function mount($roles, $users, $boards, $mediums, $classes, $cities = [], $states, $userData = null, $school_classes = null)
    {
        $this->roles = $roles;
        $this->users = $users;
        $this->boards = $boards;
        $this->mediums = $mediums;
        $this->classes = $classes;
        $this->cities = $cities;
        $this->states = $states;

        if ($userData) {

            // dd($school_classes);
            $this->userData = $userData;
            $this->selectedRole = $userData->userRole->role ?? null;
            $this->selectedClasses = $school_classes ?? null;

            if ($userData->userAdditionalDetail && $userData->userAdditionalDetail->state) {
                $this->selectedState = $userData->userAdditionalDetail->state;
                $this->selectedCity = $userData->userAdditionalDetail->city;
                $this->stateChanged($this->selectedState);
            }
        } else {
            $this->userData = null;
            $this->selectedRole = null;
            $this->selectedState = null;
            // dd($this->selectedRole); 

            $this->stateChanged($this->selectedState);
            $this->selectedClasses = [];
        }
    }

    public function stateChanged($stateId)
    {
        $this->cities = City::where('state_id', $stateId)
            ->pluck('city', 'id')
            ->toArray();
    }

    public function roleChanged() {}



    public function render()
    {
        return view('livewire.role-form', [
            'cities' => $this->cities,
            'states' => $this->states,
            'classes' =>  $this->classes,
        ]);
    }
}
