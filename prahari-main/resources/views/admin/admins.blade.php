@extends('admin.layouts.master')

@section('page-content')
{{-- <div class="row mt-4 px-3">
    <div class="col-sm-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Admin</li>
            </ol>
        </nav>
    </div>
</div> --}}

<div class="row my-4 align-items-center">
    <div class="col-sm-12 d-flex justify-content-between">
        <h3 class="fw-bold m-0">Admins</h3>
        <button class="btn btn-outline-primary addBtn d-flex align-items-center text-nowrap px-3" style="height: 38px;">
            <i class="bi bi-plus-lg me-1"></i> Add Admin
        </button>
    </div>
</div>

<div class="row mt-4 mb-3">
    <div class="col-sm-12 d-flex gap-3 align-items-center">
        <div class="input-group flex-grow-1">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" class="form-control border-start-0 ps-0 custom-search" placeholder="Search admins...">
        </div>
        <div class="dropdown">
            <button class="btn btn-light border text-muted d-flex align-items-center px-3 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="height: 38px;">
                <i class="bi bi-filter fs-5 me-2" style="line-height: 1;"></i> Filter
            </button>
            <ul class="dropdown-content dropdown-menu">
                <li><a class="dropdown-item sort-item" href="javascript:void(0);" data-col="1" data-dir="asc">Name (A-Z)</a></li>
                <li><a class="dropdown-item sort-item" href="javascript:void(0);" data-col="1" data-dir="desc">Name (Z-A)</a></li>
                <li><a class="dropdown-item sort-item" href="javascript:void(0);" data-col="3" data-dir="asc">Role</a></li>
            </ul>
        </div>
        <button class="btn btn-export d-flex align-items-center text-nowrap px-3" style="height: 38px;">
            <i class="bi bi-file-earmark-arrow-up me-2"></i> Import CSV
        </button>
        <button onclick="exportTableToCSV('adminsTable', 'admins.csv')" class="btn btn-export d-flex align-items-center text-nowrap px-3" style="height: 38px;">
            <i class="bi bi-file-earmark-spreadsheet me-2"></i> Export CSV
        </button>
    </div>
</div>

<div class="row mt-3">
    <div class="col-sm-12 table-responsive">
        <table class="table table-bordered align-middle" id="adminsTable">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>



<!-- MODAL -->
<div class="modal fade" id="adminModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Admin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="adminForm">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="admin_id">

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter Name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password <small class="text-muted" id="pwdHelp"></small></label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter Password">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select class="form-control" id="role" name="role" required>
                            <option value="admin">Admin</option>
                            <option value="sub-admin">Sub-Admin</option>
                            <option value="user">User</option>
                        </select>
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
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    let modal = new bootstrap.Modal(document.getElementById('adminModal'));

    $('.addBtn').on('click', function () {
        $('#adminForm')[0].reset();
        $('#admin_id').val('');
        $('#pwdHelp').text('');
        $('.form-control').removeClass('is-valid is-invalid');
        $('.invalid-feedback').remove();
        $('#modalTitle').text('Add Admin');
        modal.show();
    });

    let table = $('#adminsTable').DataTable({
        processing: true, serverSide: true,
        ajax: "{{ route('admins.data') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'role', name: 'role' },
            { data: 'action', orderable: false, searchable: false }
        ]
    });

    $('#adminForm').on('submit', function (e) {
        e.preventDefault();
        let id = $('#admin_id').val();
        let url = id ? "{{ route('admins.update', ':id') }}".replace(':id', id) : "{{ route('admins.store') }}";
        let formData = new FormData(this);
        if (id) formData.append('_method', 'PUT');

        $.ajax({
            url: url, type: "POST", data: formData, processData: false, contentType: false,
            beforeSend: function () { $('.submitBtn').prop('disabled', true).text('Submitting...'); },
            success: function(response) {
                showAlert('Success', response.message, 'success');
                modal.hide();
                $('.submitBtn').prop('disabled', false).text('Submit');
                table.ajax.reload();
            },
            error: function(xhr) {
                $('.submitBtn').prop('disabled', false).text('Submit');
                $('.invalid-feedback').remove(); $('.form-control').removeClass('is-invalid');
                if (xhr.status === 422) {
                    $.each(xhr.responseJSON.errors, function(field, messages) {
                        let input = $('#' + field);
                        input.addClass('is-invalid');
                        input.after('<div class="invalid-feedback">' + messages[0] + '</div>');
                    });
                } else showAlert('Error', 'Something went wrong', 'error');
            }
        });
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

    $(document).on('click', '.editBtn', function () {
        let id = $(this).data('id');
        let url = "{{ route('admins.edit', ':id') }}".replace(':id', id);
        $.ajax({
            url: url, type: "GET",
            success: function(res) {
                $('#modalTitle').text('Edit Admin');
                $('#pwdHelp').text('(Leave blank to keep current password)');
                $('#admin_id').val(res.id);
                $('#name').val(res.name);
                $('#email').val(res.email);
                $('#role').val(res.role);
                $('#password').val('');
                modal.show();
            }
        });
    });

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
                    url: "{{ route('admins.delete', ':id') }}".replace(':id', id),
                    type: 'POST', data: { _method: 'DELETE', _token: $('meta[name="csrf-token"]').attr('content') },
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
