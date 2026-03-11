@extends('varsha.layouts.app')

@push('scripts')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
    <style>
        .gallery-item {
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .gallery-item:hover {
            transform: translateY(-5px);
            border-color: #696cff !important;
        }
        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(105, 108, 255, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            border-radius: 0.375rem;
        }
        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }
    </style>
@endpush

@section('title', $moduleConfig['record_title'].' | Varsha Fashion')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ $moduleConfig['record_title'] }} for {{ $moduleUser->name }}</h5>
                @if (isset($totalPayable))
                    <h5 class="mb-0"><span class="badge bg-success">Total Payable: ₹{{ number_format($totalPayable) }}</span></h5>
                @endif
            </div>
            <div class="card-body">
                <form id="recordsActionForm" method="GET" action="{{ route('varsha.modules.records', ['module' => $moduleKey, 'userId' => $moduleUser->u_id]) }}" class="row g-3 align-items-end mb-4">
                    <div class="col-md-3">
                        <label class="form-label" for="start_date">Start Date</label>
                        <input type="date" class="form-control" name="start_date" id="start_date" value="{{ $filters['start_date'] ?? '' }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="end_date">End Date</label>
                        <input type="date" class="form-control" name="end_date" id="end_date" value="{{ $filters['end_date'] ?? '' }}">
                    </div>
                    @php
                        $statusFieldConfig = collect($moduleConfig['fields'])->firstWhere('name', 'status');
                        $statusOptions = $statusFieldConfig['options'] ?? [];
                    @endphp
                    @if (!empty($statusOptions))
                        <div class="col-md-2" id="statusFilterCol">
                            <label class="form-label" for="filter_status">Status</label>
                            <select class="form-select" name="status" id="filter_status">
                                <option value="">All Statuses</option>
                                @foreach ($statusOptions as $opt)
                                    <option value="{{ $opt }}" {{ ($filters['status'] ?? '') === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 d-none" id="statusNewCol">
                            <label class="form-label text-warning fw-bold" for="new_status">Change All To</label>
                            <select class="form-select border-warning" name="new_status" id="new_status">
                                <option value="">-- New Status --</option>
                                @foreach ($statusOptions as $opt)
                                    <option value="{{ $opt }}">{{ $opt }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="col d-flex gap-2">
                        <button type="submit" id="filterBtn" class="btn btn-outline-primary">Filter</button>
                        @if ($isAdmin && !empty($statusOptions))
                            <button type="button" id="bulkToggleBtn" class="btn btn-outline-warning">Bulk Change</button>
                            <button type="submit" id="bulkSubmitBtn" class="btn btn-warning d-none">Apply Bulk Change</button>
                            <button type="button" id="cancelBulkBtn" class="btn btn-outline-secondary d-none">Cancel</button>
                        @endif
                        <a href="{{ route('varsha.modules.records', ['module' => $moduleKey, 'userId' => $moduleUser->u_id]) }}" id="resetBtn" class="btn btn-outline-secondary">Reset</a>
                        <a href="{{ route('varsha.modules.records.export', ['module' => $moduleKey, 'userId' => $moduleUser->u_id, 'start_date' => $filters['start_date'] ?? '', 'end_date' => $filters['end_date'] ?? '', 'status' => $filters['status'] ?? '']) }}" id="exportBtn" class="btn btn-outline-success">
                            <i class="bx bx-download me-1"></i>CSV
                        </a>
                        <a href="{{ route('varsha.modules.records.print', ['module' => $moduleKey, 'userId' => $moduleUser->u_id, 'start_date' => $filters['start_date'] ?? '', 'end_date' => $filters['end_date'] ?? '', 'status' => $filters['status'] ?? '']) }}" target="_blank" id="printBtn" class="btn btn-outline-danger">
                            <i class="bx bx-printer me-1"></i>PDF
                        </a>
                    </div>
                    @csrf
                </form>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const form = document.getElementById('recordsActionForm');
                        const bulkToggleBtn = document.getElementById('bulkToggleBtn');
                        const bulkSubmitBtn = document.getElementById('bulkSubmitBtn');
                        const cancelBulkBtn = document.getElementById('cancelBulkBtn');
                        const filterBtn = document.getElementById('filterBtn');
                        const resetBtn = document.getElementById('resetBtn');
                        const exportBtn = document.getElementById('exportBtn');
                        const printBtn = document.getElementById('printBtn');
                        const statusFilterCol = document.getElementById('statusFilterCol');
                        const statusNewCol = document.getElementById('statusNewCol');
                        const newStatusSelect = document.getElementById('new_status');
                        const statusFilterSelect = document.getElementById('filter_status');

                        if (bulkToggleBtn) {
                            bulkToggleBtn.addEventListener('click', function() {
                                // Switch to Bulk Mode
                                form.method = 'POST';
                                form.action = "{{ route('varsha.modules.records.bulkUpdate', ['module' => $moduleKey, 'userId' => $moduleUser->u_id]) }}";
                                
                                bulkToggleBtn.classList.add('d-none');
                                filterBtn.classList.add('d-none');
                                resetBtn.classList.add('d-none');
                                exportBtn.classList.add('d-none');
                                printBtn.classList.add('d-none');
                                statusFilterCol.classList.add('d-none');
                                
                                bulkSubmitBtn.classList.remove('d-none');
                                cancelBulkBtn.classList.remove('d-none');
                                statusNewCol.classList.remove('d-none');
                                
                                // Set required for the new status select
                                if (newStatusSelect) newStatusSelect.setAttribute('required', 'required');
                                // Rename the original status field so it doesn't conflict or just let it be 'from_status' in backend
                                if (statusFilterSelect) statusFilterSelect.name = 'from_status';
                            });

                            cancelBulkBtn.addEventListener('click', function() {
                                // Revert to Filter Mode
                                form.method = 'GET';
                                form.action = "{{ route('varsha.modules.records', ['module' => $moduleKey, 'userId' => $moduleUser->u_id]) }}";
                                
                                bulkToggleBtn.classList.remove('d-none');
                                filterBtn.classList.remove('d-none');
                                resetBtn.classList.remove('d-none');
                                exportBtn.classList.remove('d-none');
                                printBtn.classList.remove('d-none');
                                statusFilterCol.classList.remove('d-none');
                                
                                bulkSubmitBtn.classList.add('d-none');
                                cancelBulkBtn.classList.add('d-none');
                                statusNewCol.classList.add('d-none');
                                
                                if (newStatusSelect) newStatusSelect.removeAttribute('required');
                                if (statusFilterSelect) statusFilterSelect.name = 'status';
                            });

                            form.addEventListener('submit', function(e) {
                                if (form.method.toUpperCase() === 'POST') {
                                    if (!confirm('Are you sure you want to bulk update the status for all records in this date range?')) {
                                        e.preventDefault();
                                    }
                                }
                            });
                        }
                    });
                </script>

                @if ($isAdmin)
                    <form method="POST" action="{{ route('varsha.modules.records.store', ['module' => $moduleKey, 'userId' => $moduleUser->u_id]) }}" class="row g-3 mb-4">
                        @csrf
                        @foreach ($moduleConfig['fields'] as $field)
                            @if ($field['name'] === 'status') @continue @endif
                            <div class="col-md-3">
                                <label class="form-label" for="add_{{ $field['name'] }}">{{ $field['label'] }}</label>
                                @if ($field['type'] === 'select')
                                    <select class="form-select" id="add_{{ $field['name'] }}" name="{{ $field['name'] }}" required>
                                        <option value="">-- Select --</option>
                                        @foreach ($field['options'] as $option)
                                            <option value="{{ $option }}" {{ old($field['name']) === $option ? 'selected' : '' }}>{{ $option }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    <input
                                        type="{{ $field['type'] === 'number' ? 'number' : ($field['type'] === 'date' ? 'date' : 'text') }}"
                                        class="form-control"
                                        id="add_{{ $field['name'] }}"
                                        name="{{ $field['name'] }}"
                                        value="{{ old($field['name']) }}"
                                        required>
                                @endif
                            </div>
                        @endforeach
                        @if ($moduleConfig['has_images'] ?? false)
                            <div class="col-md-3">
                                <label class="form-label" for="add_images">Upload Images</label>
                                <input type="file" class="form-control" id="add_images" multiple accept="image/*" onchange="handleImageUpload(this, 'hidden_add_images')">
                                <div id="hidden_add_images"></div>
                            </div>
                        @endif
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Add Record</button>
                        </div>
                    </form>
                @endif

                @if ($records->isEmpty())
                    <p class="mb-0">No records found for this user.</p>
                @else
                    <div class="table-responsive text-nowrap">
                        <table class="table table-bordered">
                            <thead>
                            <tr>

                                @foreach ($moduleConfig['table_columns'] as $column)
                                    <th>{{ $column['label'] }}</th>
                                @endforeach
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($records as $record)
                                <tr>

                                    @foreach ($moduleConfig['table_columns'] as $column)
                                        <td>{{ $record->{$column['name']} }}</td>
                                    @endforeach
                                        <td>
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#moreModal{{ $record->id }}">
                                                    More
                                                </button>
                                                <a href="{{ route('varsha.modules.records.pdf', ['module' => $moduleKey, 'userId' => $moduleUser->u_id, 'recordId' => $record->id]) }}" class="btn btn-sm btn-outline-secondary">
                                                    Receipt
                                                </a>
                                                @if ($isAdmin)
                                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $record->id }}">
                                                        Edit
                                                    </button>
                                                    <form method="POST" action="{{ route('varsha.modules.records.delete', ['module' => $moduleKey, 'userId' => $moduleUser->u_id, 'recordId' => $record->id]) }}" onsubmit="return confirm('Delete this record?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                                    </form>
                                                @endif
                                            </div>

                                            <!-- More Modal (View Only) -->
                                            <div class="modal fade" id="moreModal{{ $record->id }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header border-bottom pb-3">
                                                            <h5 class="modal-title" id="modalCenterTitle">Details for {{ $moduleConfig['record_title'] }} (#{{ $record->id }})</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body pt-3">
                                                            <!-- Detail Rows -->
                                                            <div class="row g-3 mb-4">
                                                                @foreach ($moduleConfig['fields'] as $field)
                                                                    <div class="col-sm-6 col-md-4">
                                                                        <label class="form-label text-muted mb-0" style="font-size: 0.75rem; text-transform: uppercase;">{{ $field['label'] }}</label>
                                                                        <p class="fw-semibold mb-0 fs-6">{{ $record->{$field['name']} }}</p>
                                                                    </div>
                                                                @endforeach
                                                            </div>

                                                            <!-- Images Gallery -->
                                                            @if ($moduleConfig['has_images'] ?? false)
                                                                <hr>
                                                                <h6 class="mb-3 text-muted">Attached Photos</h6>
                                                                @if ($record->images && $record->images->count() > 0)
                                                                    <div class="d-flex flex-wrap gap-3">
                                                                        @foreach ($record->images as $img)
                                                                            <div class="position-relative border p-1 rounded bg-lighter shadow-sm gallery-item">
                                                                                @php $serveUrl = route('varsha.modules.records.images.serve', ['module' => $moduleKey, 'userId' => $moduleUser->u_id, 'recordId' => $record->id, 'imageId' => $img->id]) . '?v=' . strtotime($img->updated_at); @endphp
                                                                                <a href="{{ $serveUrl }}" class="glightbox" data-gallery="gallery-{{ $record->id }}">
                                                                                    <img src="{{ $serveUrl }}" class="rounded" style="height: 120px; width: 120px; object-fit: cover;" alt="Image">
                                                                                    <div class="gallery-overlay"><i class="bx bx-zoom-in text-white"></i></div>
                                                                                </a>
                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                @else
                                                                    <div class="alert alert-secondary mb-0 p-2 text-center" role="alert">
                                                                      <i class="bx bx-image text-muted me-1"></i> No images have been attached to this record.
                                                                    </div>
                                                                @endif
                                                            @endif
                                                        </div>
                                                        <div class="modal-footer border-top pt-3">
                                                            <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- /More Modal -->

                                            @if ($isAdmin)
                                                <!-- Edit Modal -->
                                                <div class="modal fade" id="editModal{{ $record->id }}" tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="modalCenterTitle">Edit {{ $moduleConfig['record_title'] }} (#{{ $record->id }})</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <form method="POST" action="{{ route('varsha.modules.records.update', ['module' => $moduleKey, 'userId' => $moduleUser->u_id, 'recordId' => $record->id]) }}">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="modal-body">
                                                                    <div class="row g-3">
                                                                        @foreach ($moduleConfig['fields'] as $field)
                                                                            <div class="col-12">
                                                                                <label class="form-label" for="edit_{{ $record->id }}_{{ $field['name'] }}">{{ $field['label'] }}</label>
                                                                                @if ($field['type'] === 'select')
                                                                                    <select class="form-select" id="edit_{{ $record->id }}_{{ $field['name'] }}" name="{{ $field['name'] }}" required>
                                                                                        @foreach ($field['options'] as $option)
                                                                                            <option value="{{ $option }}" {{ $record->{$field['name']} === $option ? 'selected' : '' }}>{{ $option }}</option>
                                                                                        @endforeach
                                                                                    </select>
                                                                                @else
                                                                                    <input
                                                                                        type="{{ $field['type'] === 'number' ? 'number' : ($field['type'] === 'date' ? 'date' : 'text') }}"
                                                                                        class="form-control"
                                                                                        id="edit_{{ $record->id }}_{{ $field['name'] }}"
                                                                                        name="{{ $field['name'] }}"
                                                                                        value="{{ $record->{$field['name']} }}"
                                                                                        required>
                                                                                @endif
                                                                            </div>
                                                                        @endforeach
                                                                        
                                                                        @if ($moduleConfig['has_images'] ?? false)
                                                                            <div class="col-12">
                                                                                <label class="form-label" for="edit_add_images_{{ $record->id }}">Add New Images</label>
                                                                                <input type="file" class="form-control mb-2" id="edit_add_images_{{ $record->id }}" multiple accept="image/*" onchange="handleImageUpload(this, 'hidden_edit_images_{{ $record->id }}')">
                                                                                <div id="hidden_edit_images_{{ $record->id }}"></div>
                                                                            </div>

                                                                            @if ($record->images && $record->images->count() > 0)
                                                                                <div class="col-12 mt-3">
                                                                                    <label class="form-label d-block text-muted">Currently Saved Images</label>
                                                                                    <div class="d-flex flex-wrap gap-2">
                                                                                        @foreach ($record->images as $img)
                                                                            <div class="position-relative border p-1 rounded d-flex flex-column align-items-center bg-lighter" style="width:100px;">
                                                                                @php $serveUrl = route('varsha.modules.records.images.serve', ['module' => $moduleKey, 'userId' => $moduleUser->u_id, 'recordId' => $record->id, 'imageId' => $img->id]) . '?v=' . strtotime($img->updated_at); @endphp
                                                                                <img id="thumb_{{ $img->id }}" src="{{ $serveUrl }}" class="rounded mb-1" style="max-height: 80px; width:100%; object-fit: cover;" alt="Image">
                                                                                {{-- Hidden file input for this specific image's replacement --}}
                                                                                <input type="file"
                                                                                       id="replace_file_{{ $img->id }}"
                                                                                       accept="image/*"
                                                                                       class="d-none"
                                                                                       onchange="handleReplaceImage(this, {{ $img->id }})">
                                                                                {{-- Hidden base64 value submitted as replace_images[id] --}}
                                                                                <input type="hidden" id="replace_input_{{ $img->id }}" name="replace_images[{{ $img->id }}]" value="">
                                                                                <div class="d-flex gap-1 mt-1">
                                                                                    <button type="button" class="btn btn-xs btn-outline-primary p-0 px-1"
                                                                                            onclick="document.getElementById('replace_file_{{ $img->id }}').click()">
                                                                                        <i class="bx bx-refresh"></i> Replace
                                                                                    </button>
                                                                                    <button type="button" class="btn btn-xs btn-danger p-0 px-1"
                                                                                            onclick="deleteImage({{ $record->id }}, {{ $img->id }})">
                                                                                        <i class="bx bx-trash"></i>
                                                                                    </button>
                                                                                </div>
                                                                            </div>
                                                                        @endforeach
                                                                                    </div>
                                                                                </div>
                                                                            @endif
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                                                                    <button type="submit" class="btn btn-primary">Save changes</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- /Edit Modal -->
                                            @endif
                                        </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{-- Pagination --}}
                    <div class="d-flex justify-content-center mt-3">
                        {{ $records->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // ─── Image Compression & Upload ───────────────────────────────────────────
    const MAX_IMAGE_DIM = 1200;   // Maximum width or height in px
    const IMAGE_QUALITY  = 0.80;  // JPEG quality (0–1)

    function compressAndEncode(file) {
        return new Promise((resolve) => {
            const img = new Image();
            const objectUrl = URL.createObjectURL(file);
            img.onload = function () {
                URL.revokeObjectURL(objectUrl);
                let { width, height } = img;

                // Resize if larger than MAX_IMAGE_DIM
                if (width > MAX_IMAGE_DIM || height > MAX_IMAGE_DIM) {
                    if (width > height) {
                        height = Math.round(height * MAX_IMAGE_DIM / width);
                        width  = MAX_IMAGE_DIM;
                    } else {
                        width  = Math.round(width * MAX_IMAGE_DIM / height);
                        height = MAX_IMAGE_DIM;
                    }
                }

                const canvas  = document.createElement('canvas');
                canvas.width  = width;
                canvas.height = height;
                canvas.getContext('2d').drawImage(img, 0, 0, width, height);
                resolve(canvas.toDataURL('image/jpeg', IMAGE_QUALITY));
            };
            img.src = objectUrl;
        });
    }

    async function handleImageUpload(input, hiddenContainerId) {
        const container = document.getElementById(hiddenContainerId);
        container.innerHTML = '';

        if (!input.files) return;

        for (let i = 0; i < input.files.length; i++) {
            const file    = input.files[i];
            const dataUrl = await compressAndEncode(file);
            const hidden  = document.createElement('input');
            hidden.type   = 'hidden';
            hidden.name   = 'base64_images[]';
            hidden.value  = dataUrl;
            container.appendChild(hidden);
        }
    }

    // ─── Replace Existing Image ───────────────────────────────────────────────
    async function handleReplaceImage(input, imageId) {
        if (!input.files || !input.files[0]) return;

        const file    = input.files[0];
        const dataUrl = await compressAndEncode(file);

        // Populate hidden input so it's submitted with the form
        document.getElementById('replace_input_' + imageId).value = dataUrl;

        // Swap preview thumbnail immediately (instant visual feedback)
        const thumb = document.getElementById('thumb_' + imageId);
        if (thumb) thumb.src = dataUrl;
    }

    // ─── Delete Image ─────────────────────────────────────────────────────────
    function deleteImage(recordId, imageId) {
        if (!confirm('Are you sure you want to permanently delete this image?')) return;

        const form   = document.createElement('form');
        form.method  = 'POST';
        form.action  = `/varsha/{{ $moduleKey }}/users/{{ $moduleUser->u_id }}/records/${recordId}/images/${imageId}`;

        const csrf   = document.createElement('input');
        csrf.type    = 'hidden';
        csrf.name    = '_token';
        csrf.value   = '{{ csrf_token() }}';
        form.appendChild(csrf);

        const method = document.createElement('input');
        method.type  = 'hidden';
        method.name  = '_method';
        method.value = 'DELETE';
        form.appendChild(method);

        document.body.appendChild(form);
        form.submit();
    }
</script>
<script src="https://cdn.jsdelivr.net/gh/mcstudios/glightbox/dist/js/glightbox.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (window.GLightbox) {
            GLightbox({
                selector: '.glightbox',
                touchNavigation: true,
                loop: true,
                zoomable: true
            });
        }
    });
</script>
@endpush
