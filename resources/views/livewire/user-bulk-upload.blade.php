<div>
    <!-- Upload Form -->
    <div class="card-body">
        <div class="row">
            <div class="col-md-2 col-sm-12 mt-2">
                <!-- Right side: Download Sample File -->
                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" id="downloadDropdown"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    Download Sample File
                </button>
                <ul class="dropdown-menu" aria-labelledby="downloadDropdown">
                    @foreach ($roles as $roleKey => $roleValue)
                        <li>
                            <a class="dropdown-item" href="#" onclick="downloadSampleFile('{{ $roleKey }}')">
                                {{ $roleValue }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="col-md-4 col-sm-12 mt-2">
            </div>
            <div class="col-md-4 col-sm-12 mt-2">
                <!-- Left side: Bulk Upload Form -->
                <form wire:submit.prevent="uploadUsers">
                    <input type="file" wire:model="file" class="form-control">
                    @error('file')
                        <span class="error">{{ $message }}</span>
                    @enderror
                    <div class="text-end mt-3">
                        <div wire:loading wire:target="uploadUsers" class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
            </div>
            <div class="col-md-2 col-sm-12 mt-2">
                <button type="submit" class="btn btn-primary">Upload File</button>
            </div>
            </form>
            <div class="text-center">
                @if (session()->has('successMsg'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-1"></i>
                        @if (is_array(session('successMsg')))
                            {{ implode(', ', session('successMsg')) }}
                        @else
                            {{ session('successMsg') }}
                        @endif
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <!-- Loader Spinner and Alerts -->

    <!-- Modal to show uploaded data -->
    <div x-data="{ open: @entangle('isModalOpen') }" x-show="open" x-transition @click.away="open = false"
        @keydown.escape.window="open = false" class="modal fade" tabindex="-1" :class="{ 'show d-block': open }"
        style="background: rgba(0, 0, 0, 0.5);">
        <div class="modal-dialog modal-xl">
            @if (session()->has('errorMsg'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-octagon me-1"></i>
                    <strong>Error:</strong>
                    @if (is_array(session('errorMsg')))
                        {{ implode(', ', session('errorMsg')) }}
                    @else
                        {{ session('errorMsg') }}
                    @endif
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Uploaded Data</h5>
                    <button type="button" class="btn-close" x-on:click="open = false; @this.closeModal()"></button>
                </div>
                @if (!empty($uploadedData))
                    <form wire:submit.prevent="processSelectedData">
                        <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>
                                            <input type="checkbox" id="select-all-checkbox" x-data="{ isChecked: false }"
                                                x-model="isChecked"
                                                @click="$dispatch('select-all', { isChecked: !isChecked })">
                                            <label for="select-all-checkbox" style="margin-left: 5px;">Select
                                                All</label>
                                        </th>
                                        @foreach ($headers as $header)
                                            <th>{{ $header }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody x-data
                                    @select-all.window="event => {
                                const checkboxes = [...$el.querySelectorAll('input[type=checkbox]')];
                                checkboxes.forEach(c => {
                                    c.checked = event.detail.isChecked;
                                    if (event.detail.isChecked) {
                                        @this.set('selectedData', [...@this.get('selectedData'), c.value]);
                                    } else {
                                        @this.set('selectedData', []);
                                    }
                                });
                            }">
                                    @foreach ($uploadedData as $rowKey => $row)
                                        <tr>
                                            <td>
                                                <input type="checkbox" wire:model="selectedData"
                                                    value="{{ $row[$this->headers[0]] }}">
                                            </td>
                                            @foreach ($headers as $header)
                                                <td>
                                                    @php
                                                        $convertedHeader = $this->convertToSnakeCase($header); // Ensure this matches the conversion in $convertedRow
                                                    @endphp {{ $row[$header] }}
                                                    @if (isset($rowErrors[$rowKey]) && isset($rowErrors[$rowKey][$convertedHeader]))
                                                        <div class="errormsg p-1" style="background-color: #ff2137">
                                                            <span class="text-white small d-block p-0">
                                                                @foreach ($rowErrors[$rowKey][$convertedHeader] as $error)
                                                                    {{ $error }}<br>
                                                                @endforeach
                                                            </span>
                                                        </div>
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Process Selected Data</button>
                            <button type="button" class="btn btn-secondary"
                                x-on:click="open = false; @this.closeModal()">Close</button>
                        </div>
                    </form>
                @else
                    <p>No data available to display.</p>
                @endif
            </div>
        </div>
    </div>


    <script>
        function downloadSampleFile(roleKey) {
            //     const downloadUrl = `{{ route('user.download.sample', ['roleKey' => ':roleKey']) }}`.replace(':roleKey', roleKey);
            const downloadUrl = `/admin/sample-files/${roleKey}-sample-file.xlsx`;
            window.location.href = downloadUrl;
        }
    </script>

</div>
