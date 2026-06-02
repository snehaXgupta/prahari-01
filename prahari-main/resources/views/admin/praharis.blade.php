@extends('admin.layouts.master')

@section('page-content')

{{-- <div class="row mt-4 px-3">
    <div class="col-sm-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Praharis</li>
            </ol>
        </nav>
    </div>
</div> --}}

<div class="row my-4 align-items-center">
    <div class="col-sm-12 d-flex justify-content-between">
        <h3 class="fw-bold m-0">Prahari</h3>
        <button class="btn btn-outline-primary addBtn d-flex align-items-center text-nowrap px-3" style="height: 38px;">
            <i class="bi bi-plus-lg me-1"></i> Add Prahari
        </button>
    </div>
</div>

<div class="row mt-4 mb-3">
    <div class="col-sm-12 d-flex gap-3 align-items-center">
        <div class="input-group flex-grow-1">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" class="form-control border-start-0 ps-0 custom-search" placeholder="Search praharis...">
        </div>
        <div class="dropdown">
            <button class="btn btn-light border text-muted d-flex align-items-center px-3 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="height: 38px;">
                <i class="bi bi-filter fs-5 me-2" style="line-height: 1;"></i> Filter
            </button>
            <ul class="dropdown-content dropdown-menu">
                <li><a class="dropdown-item sort-item" href="javascript:void(0);" data-col="1" data-dir="asc">Prahari ID (A-Z)</a></li>
                <li><a class="dropdown-item sort-item" href="javascript:void(0);" data-col="2" data-dir="asc">Name (A-Z)</a></li>
                <li><a class="dropdown-item sort-item" href="javascript:void(0);" data-col="2" data-dir="desc">Name (Z-A)</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item sort-item" href="javascript:void(0);" data-col="7" data-dir="asc">Status</a></li>
            </ul>
        </div>
        <button class="btn btn-export d-flex align-items-center text-nowrap px-3" style="height: 38px;">
            <i class="bi bi-file-earmark-arrow-up me-2"></i> Import CSV
        </button>
        <button onclick="exportTableToCSV('praharisTable', 'praharis.csv')" class="btn btn-export d-flex align-items-center text-nowrap px-3" style="height: 38px;">
            <i class="bi bi-file-earmark-spreadsheet me-2"></i> Export CSV
        </button>
    </div>
</div>

<div class="row mt-3">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered align-middle" id="praharisTable">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Prahari ID</th>
                    <th>Name</th>
                    <th>Mobile</th>
                    <th>Aadhaar Number</th>
                    <th>Bank Account Number</th>
                    <th>IFSC Code</th>
                    <th>Aadhaar Status</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>



<!-- MODAL -->
<div class="modal fade" id="prahariModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Prahari</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="prahariForm">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="prahari_id">

                    <!-- NAME -->
                    <div class="mb-3">
                        <label class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter Full Name">
                        <div class="invalid-feedback" id="error_name"></div>
                    </div>

                    <!-- MOBILE -->
                    <div class="mb-3">
                        <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="mobile" name="mobile" placeholder="Enter 10-digit mobile number">
                        <div class="invalid-feedback" id="error_mobile"></div>
                    </div>

                    <!-- AADHAAR -->
                    <div class="mb-3">
                        <label class="form-label">Aadhaar Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="adhaar_number" name="adhaar_number" placeholder="Enter 12-digit Aadhaar number">
                        <div class="invalid-feedback" id="error_adhaar_number"></div>
                    </div>

                    <!-- BANK -->
                    <div class="mb-3">
                        <label class="form-label">Bank Account Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="bank_account_number" name="bank_account_number" placeholder="Enter Account Number">
                        <div class="invalid-feedback" id="error_bank_account_number"></div>
                    </div>

                    <!-- IFSC -->
                    <div class="mb-3">
                        <label class="form-label">IFSC Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="ifsc_code" name="ifsc_code" placeholder="Enter 11-character IFSC Code" maxlength="11">
                        <div class="invalid-feedback" id="error_ifsc_code"></div>
                    </div>

                    <div class="row">
                        <!-- AADHAAR STATUS -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Aadhaar Status <span class="text-danger">*</span></label>
                            <select class="form-control" id="adhaar_status" name="adhaar_status">
                                <option value="Verified">Verified</option>
                                <option value="Unverified">Unverified</option>
                            </select>
                        </div>

                        <!-- STATUS -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-control" id="status" name="status">
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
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

@endsection


@push('page-script')

<script>
const PRAHARI_EDIT = "{{ url('/admin/praharis/edit') }}";
const PRAHARI_UPDATE = "{{ url('/admin/praharis/update') }}";
const PRAHARI_DELETE = "{{ url('/admin/praharis/delete') }}";
const PRAHARI_STORE = "{{ url('/admin/praharis/store') }}";

$(document).ready(function () {

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    let modal = new bootstrap.Modal(document.getElementById('prahariModal'));

    // ================= TABLE =================
    let table = $('#praharisTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('praharis') }}",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'prahari_uid', name: 'prahari_uid'},
            {data: 'name', name: 'name'},
            { data: 'mobile' },
            { data: 'adhaar_number' },
            { data: 'bank_account_number' },
            { data: 'ifsc_code', name: 'ifsc_code' },
            { 
                data: 'adhaar_status', 
                name: 'adhaar_status',
                render: function(data, type, row) {
                    let verifiedSel = data === 'Verified' ? 'selected' : '';
                    let unverifiedSel = data === 'Unverified' ? 'selected' : '';
                    return `
                        <select class="status-select change-status" data-type="prahari-adhaar" data-id="${row.id}">
                            <option value="Verified" ${verifiedSel}>Verified</option>
                            <option value="Unverified" ${unverifiedSel}>Unverified</option>
                        </select>
                    `;
                }
            },
            { 
                data: 'status', 
                name: 'status',
                render: function(data, type, row) {
                    let activeSel = data === 'Active' ? 'selected' : '';
                    let inactiveSel = data === 'Inactive' ? 'selected' : '';
                    return `
                        <select class="status-select change-status" data-type="prahari" data-id="${row.id}">
                            <option value="Active" ${activeSel}>Active</option>
                            <option value="Inactive" ${inactiveSel}>Inactive</option>
                        </select>
                    `;
                }
            },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });

    $('.custom-search').on('keyup', function() {
        table.search(this.value).draw();
    });

    // Filter/Sort Dropdown
    $(document).on('click', '.sort-item', function() {
        let col = $(this).data('col');
        let dir = $(this).data('dir');
        table.order([col, dir]).draw();
    });

    // ================= ADD BUTTON =================
    $('.addBtn').click(function () {
        $('#prahariForm')[0].reset();
        $('#prahari_id').val('');
        $('.form-control').removeClass('is-valid is-invalid');
        $('div.invalid-feedback:not([id^="error_"])').remove();
        $('div[id^="error_"]').text('');
        $('#modalTitle').text('Add Prahari');
        modal.show();
    });

    // ================= VALIDATION =================
    $('#prahariForm').validate({
        rules: {
            name: { required: true, minlength: 3 },
            mobile: { required: true, digits: true, minlength: 10, maxlength: 10 },
            adhaar_number: { required: true, digits: true, minlength: 12, maxlength: 12 },
            bank_account_number: { required: true },
            ifsc_code: { required: true, minlength: 11, maxlength: 11 }
        },
        messages: {
            name: {
                required: "Please enter name",
                minlength: "Name must be at least 3 characters"
            },
            mobile: {
                required: "Please enter mobile number",
                digits: "Please enter only digits",
                minlength: "Must be exactly 10 digits",
                maxlength: "Must be exactly 10 digits"
            },
            adhaar_number: {
                required: "Please enter Aadhaar number",
                digits: "Please enter only digits",
                minlength: "Must be exactly 12 digits",
                maxlength: "Must be exactly 12 digits"
            },
            bank_account_number: {
                required: "Please enter bank account number"
            },
            ifsc_code: {
                required: "Please enter IFSC code",
                minlength: "Must be exactly 11 characters",
                maxlength: "Must be exactly 11 characters"
            }
        },

        highlight: function (element) {
            $(element).addClass('is-invalid').removeClass('is-valid');
        },

        unhighlight: function (element) {
            $(element).removeClass('is-invalid').addClass('is-valid');
        },

        errorElement: 'div',
        errorClass: 'invalid-feedback',

        errorPlacement: function (error, element) {
            error.insertAfter(element);
        },

        submitHandler: function (form) {

            let id = $('#prahari_id').val();

            let url = id
                ? "/admin/praharis/update/" + id
                : "/admin/praharis/store";

            let type = "POST";

            let formData = new FormData(form);

            if (id) {
                formData.append('_method', 'PUT');
            }

            $.ajax({
                url: url,
                type: type,
                data: formData,
                processData: false,
                contentType: false,

                beforeSend: function () {
                    $('.submitBtn').text('Saving...');
                },

                success: function (res) {
                    showAlert('Success', res.message, 'success');
                    modal.hide();
                    table.ajax.reload();
                    form.reset();
                },

                error: function (xhr) {
                    $('.form-control').removeClass('is-invalid');
                    $('.invalid-feedback').text('');

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function (key, val) {
                            $('#' + key).addClass('is-invalid');
                            $('#error_' + key).text(val[0]);
                        });
                    } else {
                        showAlert('Error', 'Something went wrong. Please check console.', 'error');
                        console.log(xhr.responseText);
                    }
                },

                complete: function () {
                    $('.submitBtn').text('Submit');
                }
            });

        }
    });

    // ================= EDIT =================
    $(document).on('click', '.editBtn', function () {

    let id = $(this).data('id');
    $('.form-control').removeClass('is-valid is-invalid');
    $('div.invalid-feedback:not([id^="error_"])').remove();
    $('div[id^="error_"]').text('');

    $.ajax({
        url: PRAHARI_EDIT + "/" + id,
        type: "GET",

        success: function (res) {

            $('#modalTitle').text('Edit Prahari');

            $('#prahari_id').val(res.data.id);
            $('#name').val(res.data.name);
            $('#mobile').val(res.data.mobile);
            $('#adhaar_number').val(res.data.adhaar_number);
            $('#bank_account_number').val(res.data.bank_account_number);
            $('#ifsc_code').val(res.data.ifsc_code);
            $('#adhaar_status').val(res.data.adhaar_status);
            $('#status').val(res.data.status);

            $('#prahariModal').modal('show');
        },

        error: function (xhr) {
            console.log(xhr.responseText);
            showAlert('Error', 'Edit failed - check console', 'error');
        }
    });

});

    // ================= DELETE =================
    $(document).on('click', '.deleteBtn', function () {
        let id = $(this).data('id');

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
                    url: PRAHARI_DELETE + "/" + id,
                    type: "POST",
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        _method: "DELETE"
                    },
                    success: function (res) {
                        showAlert('Deleted!', res.message, 'success');
                        $('#praharisTable').DataTable().ajax.reload();
                    },
                    error: function (xhr) {
                        console.log(xhr.responseText);
                        showAlert('Error', 'Delete failed - check console', 'error');
                    }
                });
            }
        });
    });

});

</script>

@endpush
