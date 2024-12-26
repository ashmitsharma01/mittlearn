<div>
    <div class="col-md-4 col-sm-3 col-xs-12">
        {!! Form::label('role', 'Role', ['class' => 'form-label required']) !!}
        <select wire:model="selectedRole" name="role" wire:change="roleChanged" class="form-control form-select fs-8"
            {{ $flag ? 'disabled' : '' }}>
            <option value="">--Select--</option>
            @foreach ($roles as $roleKey => $roleValue)
                <option value="{{ $roleKey }}"
                    {{ isset($selectedRole) && $roleKey == $selectedRole ? 'selected' : '' }}>
                    {{ $roleValue }}
                </option>
            @endforeach
        </select>
        @if ($flag)
            {{ Form::hidden('selectedRole', isset($selectedRole) ? $selectedRole->role_slug : '') }}
        @endif
    </div>



    {{-- Conditional form inclusion --}}
    @if (
        ($selectedRole && $selectedRole === 'super_admin') ||
            (isset($selectedRole->role_slug) && $selectedRole->role_slug === 'super_admin'))
        @include('admin.user.admin-form', ['viewOnly' => $viewOnly])
    @elseif (
        ($selectedRole && $selectedRole === 'parent') ||
            (isset($selectedRole->role_slug) && $selectedRole->role_slug === 'parent'))
        @include('admin.user.parent-form', ['viewOnly' => $viewOnly])
    @elseif (
        ($selectedRole && $selectedRole === 'school_admin') ||
            (isset($selectedRole->role_slug) && $selectedRole->role_slug === 'school_admin'))
        @include('admin.user.schoolAdmin-form', ['viewOnly' => $viewOnly, 'classes' => $classes])
    @elseif (
        ($selectedRole && $selectedRole === 'school_student') ||
            (isset($selectedRole->role_slug) && $selectedRole->role_slug === 'school_student'))
        @include('admin.user.student-form', ['viewOnly' => $viewOnly])
    @elseif (
        ($selectedRole && $selectedRole === 'school_teacher') ||
            (isset($selectedRole->role_slug) && $selectedRole->role_slug === 'school_teacher'))
        @include('admin.user.teacher-form', ['viewOnly' => $viewOnly])
    @elseif (
        ($selectedRole && $selectedRole === 'instructor') ||
            (isset($selectedRole->role_slug) && $selectedRole->role_slug === 'instructor'))
        @include('admin.user.instructor-form', ['viewOnly' => $viewOnly])
        {{--  @elseif (
        ($selectedRole && $selectedRole === 'leaders') ||
            (isset($selectedRole->role_slug) && $selectedRole->role_slug === 'leaders'))
        @include('admin.user.leaders-form', ['viewOnly' => $viewOnly])  --}}
    @elseif (
        ($selectedRole && $selectedRole === 'b2c_student') ||
            (isset($selectedRole->role_slug) && $selectedRole->role_slug === 'b2c_student'))
        @include('admin.user.user-form', ['viewOnly' => $viewOnly])
    @endif
</div>
