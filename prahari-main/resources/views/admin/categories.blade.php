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
                <li class="breadcrumb-item active">Categories</li>
            </ol>
        </nav>
    </div>
</div> --}}

<div class="row mt-2">
    <div class="col-sm-12">
        <h4 class="h4 mb-0">Categories List</h4>
    </div>
</div>

<div class="row mt-4 mb-3">
    <div class="col-sm-12 d-flex gap-3">
        <div class="input-group flex-grow-1">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" class="form-control border-start-0 ps-0 custom-search" placeholder="Search categories...">
        </div>
        <button class="btn btn-light border text-muted d-flex align-items-center px-3">
            <i class="bi bi-filter fs-5 me-2" style="line-height: 1;"></i> Filter
        </button>
        <button class="btn btn-export d-flex align-items-center text-nowrap px-3" style="height: 38px;">
            <i class="bi bi-file-earmark-arrow-up me-2"></i> Import CSV
        </button>
        <button onclick="exportTableToCSV('categoriesTable', 'categories.csv')" class="btn btn-export d-flex align-items-center text-nowrap px-3" style="height: 38px;">
            <i class="bi bi-file-earmark-spreadsheet me-2"></i> Export CSV
        </button>
        <button class="btn btn-outline-primary addBtn d-flex align-items-center text-nowrap px-3">
            <i class="bi bi-plus-lg me-1"></i> Add Category
        </button>
    </div>
</div>

<div class="row mt-3">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered align-middle" id="categoriesTable">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="categoryForm">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="category_id">

                    <!-- TYPE -->
                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <input type="text" class="form-control" id="type" name="type" placeholder="Enter Category Type">
                    </div>

                    <!-- AMOUNT -->
                    <div class="mb-3">
                        <label class="form-label">Amount</label>
                        <input type="number" class="form-control" id="amount" name="amount" placeholder="Enter Fine Amount">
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
    let modal = new bootstrap.Modal(document.getElementById('categoryModal'));

    // OPEN MODAL
    $('.addBtn').on('click', function () {
        $('#categoryForm')[0].reset();
        $('#category_id').val('');
        $('.form-control').removeClass('is-valid is-invalid');
        $('.invalid-feedback').remove();
        $('#modalTitle').text('Add Category');
        modal.show();
    });

    // DATATABLE
    let table = $('#categoriesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('categories.data') }}",
        order: [[1, 'asc']], // default order by type
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'type', name: 'type' },
            { data: 'amount', name: 'amount' },
            { data: 'action', orderable: false, searchable: false }
        ]
    });

    // VALIDATION
    $('#categoryForm').validate({
        rules: {
            type: { required: true },
            amount: { required: true, number: true, min: 0 }
        },
        messages: {
            type: { required: "Please enter category type" },
            amount: { required: "Please enter fine amount", number: "Must be a valid number" }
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
            let id = $('#category_id').val();
            let url = id
                ? "{{ route('categories.update', ':id') }}".replace(':id', id)
                : "{{ route('categories.store') }}";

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
                    $('#categoryForm')[0].reset();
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
        let url = "{{ route('categories.edit', ':id') }}".replace(':id', id);

        $.ajax({
            url: url,
            type: "GET",
            success: function(res) {
                $('#modalTitle').text('Edit Category');
                $('#category_id').val(res.id);
                $('#type').val(res.type);
                $('#amount').val(res.amount);
                modal.show();
            }
        });
    });

    // DELETE
    $(document).on('click', '.deleteBtn', function () {
        let id = $(this).data('id');
        let url = "{{ route('categories.delete', ':id') }}".replace(':id', id);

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
