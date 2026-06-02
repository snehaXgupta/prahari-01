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
                <li class="breadcrumb-item active">Challans</li>
            </ol>
        </nav>
    </div>
</div> --}}

<div class="row my-4 align-items-center">
    <div class="col-sm-12 d-flex justify-content-between">
        <h3 class="fw-bold m-0">Challans</h3>
        <button class="btn btn-outline-primary addBtn d-flex align-items-center text-nowrap px-3" style="height: 38px;">
            <i class="bi bi-plus-lg me-1"></i> Add Challan
        </button>
    </div>
</div>

<div class="row mt-4 mb-3">
    <div class="col-sm-12 d-flex gap-3 align-items-center">
        <div class="input-group flex-grow-1">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" class="form-control border-start-0 ps-0 custom-search" placeholder="Search challans...">
        </div>
        <div class="dropdown">
            <button class="btn btn-light border text-muted d-flex align-items-center px-3 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="height: 38px;">
                <i class="bi bi-filter fs-5 me-2" style="line-height: 1;"></i> Filter
            </button>
            <ul class="dropdown-content dropdown-menu">
                <li><a class="dropdown-item sort-item" href="javascript:void(0);" data-col="9" data-dir="desc">Newest First</a></li>
                <li><a class="dropdown-item sort-item" href="javascript:void(0);" data-col="9" data-dir="asc">Oldest First</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item sort-item" href="javascript:void(0);" data-col="7" data-dir="desc">Amount (High to Low)</a></li>
                <li><a class="dropdown-item sort-item" href="javascript:void(0);" data-col="7" data-dir="asc">Amount (Low to High)</a></li>
                <li><a class="dropdown-item sort-item" href="javascript:void(0);" data-col="8" data-dir="asc">Status</a></li>
            </ul>
        </div>
        <button class="btn btn-export d-flex align-items-center text-nowrap px-3" style="height: 38px;">
            <i class="bi bi-file-earmark-arrow-up me-2"></i> Import CSV
        </button>
        <button onclick="exportTableToCSV('challansTable', 'challans.csv')" class="btn btn-export d-flex align-items-center text-nowrap px-3" style="height: 38px;">
            <i class="bi bi-file-earmark-spreadsheet me-2"></i> Export CSV
        </button>
    </div>
</div>

<div class="row mt-3">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered align-middle" id="challansTable">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Prahari</th>
                    <th>Prahari ID</th>
                    <th>Case ID</th>
                    <th>Case Location</th>
                    <th>Category</th>
                    <th>Vehicle Number</th>
                    <th class="text-end px-4">Fine Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>



<!-- MODAL -->
<div class="modal fade" id="challanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Challan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="challanForm">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="challan_id">

                    <div class="row">
                        <!-- PRAHARI -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prahari <span class="text-danger">*</span></label>
                            <select class="form-control" id="prahari_id" name="prahari_id">
                                <option value="">Select Prahari</option>
                                @foreach($praharis as $prahari)
                                    <option value="{{ $prahari->id }}">{{ $prahari->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- CASE -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Case <span class="text-danger">*</span></label>
                            <select class="form-control" id="case_id" name="case_id">
                                <option value="">Select Case</option>
                                @foreach($cases as $case)
                                    <option value="{{ $case->id }}">#{{ $case->id }} - {{ $case->location }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- CATEGORY -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category <span class="text-danger">*</span></label>
                            <select class="form-control" id="category_id" name="category_id">
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->type }} ({{ $category->amount }})</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- VEHICLE NUMBER -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Vehicle Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="vehicle_number" name="vehicle_number" placeholder="Enter Vehicle Number">
                        </div>

                        <!-- FINE AMOUNT -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fine Amount <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="fine_amount" name="fine_amount" placeholder="Enter Fine Amount">
                        </div>

                        <!-- STATUS -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-control" id="status" name="status">
                                <option value="Pending">Pending</option>
                                <option value="Paid">Paid</option>
                                <option value="Cancelled">Cancelled</option>
                            </select>
                        </div>

                        <!-- DATE -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" id="date" name="date">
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

$(document).ready(function () {

    // CSRF TOKEN
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // BOOTSTRAP 5 MODAL INSTANCE
    let modal = new bootstrap.Modal(document.getElementById('challanModal'));

    // OPEN MODAL
    $('.addBtn').on('click', function () {
        $('#challanForm')[0].reset();
        $('#challan_id').val('');
        $('.form-control').removeClass('is-valid is-invalid');
        $('.invalid-feedback').remove();
        $('#modalTitle').text('Add Challan');
        modal.show();
    });

    // DATATABLE
    let table = $('#challansTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('challans.data') }}",
        order: [[9, 'desc']], // default order by date
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'prahari_name', name: 'prahari_name', searchable: true },
            { data: 'prahari_uid', name: 'prahari_uid', searchable: true },
            { data: 'case_uid', name: 'case_uid', searchable: true },
            { data: 'case_location', name: 'case_location', orderable: true, searchable: true },
            { data: 'category_type', name: 'category_type', orderable: true, searchable: true },
            { data: 'vehicle_number', name: 'vehicle_number' },
            { data: 'fine_amount', name: 'fine_amount', className: 'text-end px-4' },
            { 
                data: 'status', 
                name: 'status',
                render: function(data, type, row) {
                    let pendingSel = data === 'Pending' ? 'selected' : '';
                    let paidSel = data === 'Paid' ? 'selected' : '';
                    let cancelledSel = data === 'Cancelled' ? 'selected' : '';
                    return `
                        <select class="status-select change-status" data-type="challan" data-id="${row.id}">
                            <option value="Pending" ${pendingSel}>Pending</option>
                            <option value="Paid" ${paidSel}>Paid</option>
                            <option value="Cancelled" ${cancelledSel}>Cancelled</option>
                        </select>
                    `;
                }
            },
            { data: 'date', name: 'date' },
            { data: 'action', orderable: false, searchable: false }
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

    // AUTO-FILL FINE AMOUNT BASED ON CATEGORY SELECTION
    $('#category_id').on('change', function() {
        let text = $(this).find('option:selected').text();
        let match = text.match(/\(([^)]+)\)/);
        if (match) {
            $('#fine_amount').val(match[1]);
        }
    });

    // VALIDATION
    $('#challanForm').validate({
        rules: {
            prahari_id: { required: true },
            case_id: { required: true },
            category_id: { required: true },
            vehicle_number: { required: true },
            fine_amount: { required: true, number: true },
            status: { required: true },
            date: { required: true }
        },
        messages: {
            prahari_id: { required: "Please select prahari" },
            case_id: { required: "Please select case" },
            category_id: { required: "Please select category" },
            vehicle_number: { required: "Please enter vehicle number" },
            fine_amount: { required: "Please enter fine amount" },
            status: { required: "Please select status" },
            date: { required: "Please select date" }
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
            let id = $('#challan_id').val();
            let url = id
                ? "{{ route('challans.update', ':id') }}".replace(':id', id)
                : "{{ route('challans.store') }}";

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
                    $('#challanForm')[0].reset();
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

    // EDIT
    $(document).on('click', '.editBtn', function () {
        let id = $(this).data('id');
        let url = "{{ route('challans.edit', ':id') }}".replace(':id', id);

        $.ajax({
            url: url,
            type: "GET",
            success: function(res) {
                $('#modalTitle').text('Edit Challan');
                $('#challan_id').val(res.id);
                $('#prahari_id').val(res.prahari_id);
                $('#case_id').val(res.case_id);
                $('#category_id').val(res.category_id);
                $('#vehicle_number').val(res.vehicle_number);
                $('#fine_amount').val(res.fine_amount);
                $('#status').val(res.status);
                $('#date').val(res.date);
                modal.show();
            }
        });
    });

    // DELETE
    $(document).on('click', '.deleteBtn', function () {
        let id = $(this).data('id');
        let url = "{{ route('challans.delete', ':id') }}".replace(':id', id);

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

});

</script>

@endpush
