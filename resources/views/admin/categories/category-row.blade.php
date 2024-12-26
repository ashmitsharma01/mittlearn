<tr>
    <td>
        @if ($child_index !== '')
            {{ $parent_index . '.' . $child_index }}
        @else
            {{ $parent_index }}.
        @endif
    </td>
    <td>{{ $category->name }}</td>
    <td>
        <div class="d-flex align-items-center">
            @isPermission('sub-category.edit')
                <a class="btn btn-sm btn-warning me-2" href="{{ route('sub-category.edit', $category->id) }}" title="Edit">
                    <i class="fa fa-pencil"></i>
                </a>
            @endisPermission

            <button class="btn btn-sm btn-primary me-2" type="button" data-bs-toggle="collapse"
                data-bs-target="#subcategories-{{ $category->id }}" title="Sub-Group">
                <i class="fa fa-code-fork"></i>
                <span class="badge bg-white text-primary">
                    {{ $category->children()->count() }}
                </span>
            </button>
            @livewire('category-index', ['category' => $category->id])
        </div>
    </td>
</tr>

<tr>
    <td colspan="3">
        <div class="collapse" id="subcategories-{{ $category->id }}">
            <table class="table table-bordered">
                <tbody>
                    @if ($category->children->isEmpty())
                        <tr>
                            <td colspan="3" class="text-center">No subcategories available</td>
                        </tr>
                    @else
                        @foreach ($category->children as $subcategory)
                            @include('admin.categories.category-row', [
                                'child_index' => '',
                                'parent_index' => $parent_index . '.' . $loop->iteration,
                                'category' => $subcategory,
                            ])
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </td>
</tr>
