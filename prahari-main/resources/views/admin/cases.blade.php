@extends('admin.layouts.master')

@push('page-style')
@endpush

@section('page-content')

{{-- <div class="row mt-4 px-3">
    <div class="col-sm-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Cases</li>
            </ol>
        </nav>
    </div>
</div> --}}

<div class="row my-4 align-items-center">
    <div class="col-sm-12 d-flex justify-content-between">
        <h3 class="fw-bold m-0">Cases</h3>
        <button class="btn btn-outline-primary addBtn d-flex align-items-center text-nowrap px-3" style="height: 38px;">
            <i class="bi bi-plus-lg me-1"></i> Add Case
        </button>
    </div>
</div>

<div class="row mt-4 mb-3">
    <div class="col-sm-12 d-flex gap-3 align-items-center">
        <div class="input-group flex-grow-1">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" class="form-control border-start-0 ps-0 custom-search" placeholder="Search cases...">
        </div>
        <div class="dropdown">
            <button class="btn btn-light border text-muted d-flex align-items-center px-3 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="height: 38px;">
                <i class="bi bi-filter fs-5 me-2" style="line-height: 1;"></i> Filter
            </button>
            <ul class="dropdown-content dropdown-menu">
                <li><a class="dropdown-item sort-item" href="javascript:void(0);" data-col="6" data-dir="desc">Newest First</a></li>
                <li><a class="dropdown-item sort-item" href="javascript:void(0);" data-col="6" data-dir="asc">Oldest First</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item sort-item" href="javascript:void(0);" data-col="1" data-dir="asc">Case ID (A-Z)</a></li>
                <li><a class="dropdown-item sort-item" href="javascript:void(0);" data-col="4" data-dir="asc">Location (A-Z)</a></li>
            </ul>
        </div>
        <button class="btn btn-export d-flex align-items-center text-nowrap px-3" style="height: 38px;">
            <i class="bi bi-file-earmark-arrow-up me-2"></i> Import CSV
        </button>
        <button onclick="exportTableToCSV('casesTable', 'cases.csv')" class="btn btn-export d-flex align-items-center text-nowrap px-3" style="height: 38px;">
            <i class="bi bi-file-earmark-spreadsheet me-2"></i> Export CSV
        </button>
    </div>
</div>

<div class="row mt-3">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered align-middle" id="casesTable">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Case ID</th>
                    <th>Prahari</th>
                    <th>Category</th>
                    <th>Location</th>
                    <th>Vehicle Number</th>
                    <th>Violation DateTime</th>
                    <th>Evidence</th>
                    <th>Approval Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>



<!-- MODAL -->
<div class="modal fade" id="caseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Case</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="caseForm">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="case_id">

                    <!-- PRAHARI -->
                    <div class="mb-3">
                        <label class="form-label">Prahari <span class="text-danger">*</span></label>
                        <select class="form-control" id="prahari_id" name="prahari_id">
                            <option value="">Select Prahari</option>
                            @foreach($praharis as $prahari)
                                <option value="{{ $prahari->id }}">{{ $prahari->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- CATEGORY -->
                    <div class="mb-3">
                        <label class="form-label">Category <span class="text-danger">*</span></label>
                        <select class="form-control" id="category_id" name="category_id">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->type }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- LOCATION -->
                    <div class="mb-3">
                        <label class="form-label">Location <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="location" name="location" placeholder="Enter Location">
                    </div>

                    <!-- VEHICLE NUMBER -->
                    <div class="mb-3">
                        <label class="form-label">Vehicle Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="vehicle_number" name="vehicle_number" placeholder="Enter Vehicle Number">
                    </div>

                    <!-- VIOLATION DATETIME -->
                    <div class="mb-3">
                        <label class="form-label">Violation DateTime <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" id="violation_datetime" name="violation_datetime">
                    </div>

                    <!-- EVIDENCE FILE -->
                    <div class="mb-3">
                        <label class="form-label">Evidence File (Photo/Video) <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="evidence_file" name="evidence_file" accept="image/*,video/*">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary submitBtn">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- APPROVE MODAL -->
<div class="modal fade" id="approveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Approve Case & Generate Challan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="approveForm">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="approve_case_id">

                    <!-- VEHICLE NUMBER -->
                    <div class="mb-3">
                        <label class="form-label">Vehicle Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="approve_vehicle_number" name="vehicle_number" placeholder="Enter Vehicle Number (from Evidence)" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary approveSubmitBtn">Approve</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- EVIDENCE MODAL -->
<div class="modal fade" id="evidenceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-indigo text-white" style="background-color: #4f46e5;">
                <h5 class="modal-title">Evidence Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <span class="text-muted small text-uppercase fw-semibold d-block">Vehicle Number</span>
                        <h4 id="previewVehicle" class="fw-bold m-0">N/A</h4>
                    </div>
                    <div class="text-end">
                        <span class="text-muted small text-uppercase fw-semibold d-block">Violation Category</span>
                        <h4 id="previewViolation" class="fw-bold m-0 text-primary">N/A</h4>
                    </div>
                </div>
                <div id="evidenceContent" class="bg-light rounded d-flex align-items-center justify-content-center" style="min-height: 400px; background-color: #f8fafc !important;">
                    <!-- Image or Video injected here -->
                </div>
            </div>
            <div class="modal-footer border-top-0">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('page-script')

<script>

let evidenceModal;

function viewEvidence(url, vehicle, violation) {
    let extension = url.split('.').pop().toLowerCase();
    let content = '';
    
    if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(extension)) {
        content = `<img src="${url}" class="img-fluid rounded shadow-sm w-100" style="max-height: 600px; object-fit: contain;" alt="Evidence">`;
    } else if (['mp4', 'webm', 'ogg', 'mov', 'avi', 'm4v'].includes(extension)) {
        content = `<video controls autoplay class="w-100 rounded shadow-sm" style="max-height: 600px;">
                      <source src="${url}" type="video/${extension === 'mov' || extension === 'avi' || extension === 'm4v' ? 'mp4' : extension}">
                      Your browser does not support the video tag.
                   </video>`;
    } else {
        content = `<div class="text-center p-5">
                    <i class="bi bi-file-earmark-text fs-1 text-muted"></i>
                    <p class="mt-2">Preview not available for this file type.<br>
                    <a href="${url}" target="_blank" class="btn btn-link">Download File</a></p>
                   </div>`;
    }

    $('#evidenceContent').html(content);
    $('#previewVehicle').text(vehicle);
    $('#previewViolation').text(violation);
    
    if (!evidenceModal) {
        evidenceModal = new bootstrap.Modal(document.getElementById('evidenceModal'));
    }
    evidenceModal.show();
}

$(document).ready(function () {

    // CSRF TOKEN
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // BOOTSTRAP 5 MODAL INSTANCE
    let modal = new bootstrap.Modal(document.getElementById('caseModal'));
    let approveModal = new bootstrap.Modal(document.getElementById('approveModal'));

    // OPEN MODAL
    $('.addBtn').on('click', function () {
        $('#caseForm')[0].reset();
        $('#case_id').val('');
        $('.form-control').removeClass('is-valid is-invalid');
        $('.invalid-feedback').remove();
        $('#modalTitle').text('Add Case');
        modal.show();
    });

    // DATATABLE
    let table = $('#casesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('cases.data') }}",
        order: [[3, 'asc']], // default order by location
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'case_uid', name: 'case_uid' },
            { data: 'prahari_name', name: 'prahari_name', orderable: true, searchable: true },
            { data: 'category_type', name: 'category_type', orderable: true, searchable: true },
            { data: 'location', name: 'location' },
            { data: 'vehicle_number', name: 'vehicle_number' },
            { data: 'violation_datetime', name: 'violation_datetime' },
            { data: 'evidence_file', name: 'evidence_file', orderable: false, searchable: false },
            { 
                data: 'approval_status', 
                name: 'approval_status',
                render: function(data, type, row) {
                    let pendingSel = data === 'Pending' ? 'selected' : '';
                    let approvedSel = data === 'Approved' ? 'selected' : '';
                    let rejectedSel = data === 'Rejected' ? 'selected' : '';
                    return `
                        <select class="status-select change-status" data-type="case" data-id="${row.id}">
                            <option value="Pending" ${pendingSel}>Pending</option>
                            <option value="Approved" ${approvedSel}>Approved</option>
                            <option value="Rejected" ${rejectedSel}>Rejected</option>
                        </select>
                    `;
                }
            },
            { data: 'action', orderable: false, searchable: false }
        ]
    });

    // Custom Search
    $('.custom-search').on('keyup', function() {
        table.search(this.value).draw();
    });

    // Filter/Sort Dropdown
    $(document).on('click', '.sort-item', function() {
        let col = $(this).data('col');
        let dir = $(this).data('dir');
        table.order([col, dir]).draw();
    });

    // VALIDATION
    $('#caseForm').validate({
        rules: {
            prahari_id: { required: true },
            category_id: { required: true },
            vehicle_number: { required: true },
            location: { required: true },
            violation_datetime: { required: true },
            evidence_file: {
                required: function() {
                    return $('#case_id').val() === '';
                }
            }
        },
        messages: {
            prahari_id: { required: "Please select a Prahari" },
            category_id: { required: "Please select a category" },
            vehicle_number: { required: "Please enter vehicle number" },
            location: { required: "Please enter location" },
            violation_datetime: { required: "Please select date and time" },
            evidence_file: { required: "Please upload an evidence file" }
        },
        errorElement: 'div',
        errorClass: 'invalid-feedback',
        highlight: function(element) {
            $(element).addClass('is-invalid').removeClass('is-valid');
        },
        unhighlight: function(element) {
            $(element).removeClass('is-invalid').addClass('is-valid');
        },
        errorPlacement: function(error, element) {
            error.insertAfter(element);
        },
        submitHandler: function(form) {
            let id = $('#case_id').val();
            let url = id
                ? "{{ route('cases.update', ':id') }}".replace(':id', id)
                : "{{ route('cases.store') }}";

            let formData = new FormData(form);

            if (id) {
                formData.append('_method', 'PUT');
            }

            $.ajax({
                url: url,
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function () {
                    $('.submitBtn').prop('disabled', true).text('Submitting...');
                },
                success: function(response) {
                    showAlert('Success', response.message, 'success');
                    $('#caseForm')[0].reset();
                    modal.hide();
                    $('.submitBtn').prop('disabled', false).text('Submit');
                    table.ajax.reload();
                },
                error: function(xhr) {
                    $('.submitBtn').prop('disabled', false).text('Submit');
                    $('.invalid-feedback').remove();
                    $('.form-control').removeClass('is-invalid');

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function(field, messages) {
                            let input = $('#' + field);
                            input.addClass('is-invalid');
                            input.after(
                                '<div class="invalid-feedback">' + messages[0] + '</div>'
                            );
                        });
                    } else {
                        showAlert('Error', 'Something went wrong', 'error');
                    }
                }
            });

            return false;
        }
    });

    // DELETE
    $(document).on('click', '.deleteBtn', function () {
        let id = $(this).data('id');
        let url = "{{ route('cases.delete', ':id') }}".replace(':id', id);

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5',
            cancelButtonColor: '#a5b4fc',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        _method: 'DELETE',
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(res) {
                        showAlert('Deleted!', res.message, 'success');
                        table.ajax.reload();
                    },
                    error: function() {
                        showAlert('Error', 'Something went wrong', 'error');
                    }
                });
            }
        });
    });

    // DIRECT APPROVE
    $(document).on('click', '.approveCaseBtn', function () {
        let id = $(this).data('id');
        let rowData = table.row($(this).closest('tr')).data();
        let vehicleNumber = rowData.vehicle_number;

        if (vehicleNumber && vehicleNumber !== 'N/A') {
            Swal.fire({
                title: 'Approve Case?',
                text: "Approve this case for Vehicle " + vehicleNumber + "?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#a5b4fc',
                confirmButtonText: 'Yes, approve it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    let url = "{{ route('cases.approve', ':id') }}".replace(':id', id);
                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: { _token: $('meta[name="csrf-token"]').attr('content') },
                        success: function(res) {
                            showAlert('Approved', res.message, 'success');
                            table.ajax.reload();
                        },
                        error: function() {
                            showAlert('Error', 'Something went wrong', 'error');
                        }
                    });
                }
            });
        } else {
            // Fallback to modal if no vehicle number (should not happen with new mandatory field)
            $('#approveForm')[0].reset();
            $('#approve_case_id').val(id);
            $('#approve_vehicle_number').removeClass('is-invalid');
            approveModal.show();
        }
    });

    // SUBMIT APPROVE FORM
    $('#approveForm').on('submit', function (e) {
        e.preventDefault();
        
        let id = $('#approve_case_id').val();
        let vehicle_number = $('#approve_vehicle_number').val();
        
        if (!vehicle_number) {
            $('#approve_vehicle_number').addClass('is-invalid');
            return;
        }

        let url = "{{ route('cases.approve', ':id') }}".replace(':id', id);

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                vehicle_number: vehicle_number,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                $('.approveSubmitBtn').prop('disabled', true).text('Approving...');
            },
            success: function(res) {
                showAlert('Approved', res.message, 'success');
                approveModal.hide();
                $('.approveSubmitBtn').prop('disabled', false).text('Approve');
                table.ajax.reload();
            },
            error: function() {
                $('.approveSubmitBtn').prop('disabled', false).text('Approve');
                showAlert('Error', 'Something went wrong', 'error');
            }
        });
    });

});

</script>

@endpush

