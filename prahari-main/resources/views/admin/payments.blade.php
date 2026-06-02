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
                <li class="breadcrumb-item active">Payments / Withdrawals</li>
            </ol>
        </nav>
    </div>
</div> --}}

<div class="row my-4 align-items-center">
    <div class="col-sm-12 d-flex justify-content-between">
        <h3 class="fw-bold m-0">Payments / Withdrawals</h3>
        <div id="dynamicAddBtn">
            <!-- Button will be injected here via JS based on active tab -->
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-sm-12">
        <!-- TABS NAV -->
        <ul class="nav nav-tabs border-bottom" id="paymentTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="transactions-tab" data-bs-toggle="tab" data-bs-target="#transactions" type="button" role="tab">All Transactions</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="withdrawals-tab" data-bs-toggle="tab" data-bs-target="#withdrawals" type="button" role="tab">Withdrawal Requests</button>
            </li>
        </ul>

        <!-- TABS CONTENT -->
        <div class="tab-content mt-3" id="paymentTabsContent">
            
            <!-- TRANSACTIONS TAB -->
            <div class="tab-pane fade show active" id="transactions" role="tabpanel">
                <div class="d-flex mb-3 gap-3 align-items-center">
                    <div class="input-group flex-grow-1">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0 custom-search" placeholder="Search by Prahari, Amount, Status...">
                    </div>
                    <button class="btn btn-light border text-muted d-flex align-items-center px-3" style="height: 38px;">
                        <i class="bi bi-filter fs-5 me-2" style="line-height: 1;"></i> Filter
                    </button>
                    <button class="btn btn-export d-flex align-items-center text-nowrap px-3" style="height: 38px;">
                        <i class="bi bi-file-earmark-arrow-up me-2"></i> Import CSV
                    </button>
                    <button onclick="exportTableToCSV('paymentsTable', 'transactions.csv')" class="btn btn-export d-flex align-items-center text-nowrap px-3" style="height: 38px;">
                        <i class="bi bi-file-earmark-spreadsheet me-2"></i> Export CSV
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle w-100" id="paymentsTable">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Type</th>
                                <th>Prahari</th>
                                <th>Bank Account</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

            </div>

            <!-- WITHDRAWALS TAB -->
            <div class="tab-pane fade" id="withdrawals" role="tabpanel">
                <div class="d-flex mb-3 gap-3 align-items-center">
                    <div class="input-group flex-grow-1">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0 custom-search" placeholder="Search by Prahari, Amount, Status...">
                    </div>
                    <button class="btn btn-light border text-muted d-flex align-items-center px-3" style="height: 38px;">
                        <i class="bi bi-filter fs-5 me-2" style="line-height: 1;"></i> Filter
                    </button>
                    <button class="btn btn-export d-flex align-items-center text-nowrap px-3" style="height: 38px;">
                        <i class="bi bi-file-earmark-arrow-up me-2"></i> Import CSV
                    </button>
                    <button onclick="exportTableToCSV('withdrawalsTable', 'withdrawals.csv')" class="btn btn-export d-flex align-items-center text-nowrap px-3" style="height: 38px;">
                        <i class="bi bi-file-earmark-spreadsheet me-2"></i> Export CSV
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle w-100" id="withdrawalsTable">
                        <thead>
                            <tr>
                                <th>Request ID</th>
                                <th>Prahari</th>
                                <th>Amount</th>
                                <th>Bank Account</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

            </div>

        </div>
    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="paymentForm">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="payment_id">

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

                    <!-- AMOUNT PAID -->
                    <div class="mb-3">
                        <label class="form-label">Amount Paid <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="amount_paid" name="amount_paid" placeholder="Enter Amount Paid">
                    </div>

                    <!-- STATUS -->
                    <div class="mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-control" id="status" name="status">
                            <option value="Pending">Pending</option>
                            <option value="Approved">Approved</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    </div>

                    <!-- DATE -->
                    <div class="mb-3">
                        <label class="form-label">Date <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" id="date" name="date">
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

<!-- WITHDRAWAL MODAL -->
<div class="modal fade" id="withdrawalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitleW">Withdrawal Request</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="withdrawalForm">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="withdrawal_id">

                    <!-- PRAHARI -->
                    <div class="mb-3">
                        <label class="form-label">Prahari <span class="text-danger">*</span></label>
                        <select class="form-control" id="w_prahari_id" name="prahari_id">
                            <option value="">Select Prahari</option>
                            @foreach($praharis as $prahari)
                                <option value="{{ $prahari->id }}">{{ $prahari->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- AMOUNT -->
                    <div class="mb-3">
                        <label class="form-label">Amount <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="w_amount" name="amount" placeholder="Enter Amount">
                    </div>

                    <!-- BANK ACCOUNT -->
                    <div class="mb-3">
                        <label class="form-label">Bank Account <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="w_bank_account" name="bank_account" placeholder="Enter Bank Account No.">
                    </div>

                    <!-- STATUS -->
                    <div class="mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-control" id="w_status" name="status">
                            <option value="Pending">Pending</option>
                            <option value="Approved">Approved</option>
                            <option value="Rejected">Rejected</option>
                        </select>
                    </div>

                    <!-- DATE -->
                    <div class="mb-3">
                        <label class="form-label">Date <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" id="w_date" name="date">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary submitWBtn">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('page-script')

<script>

$(document).ready(function () {
    
    // DYNAMIC ADD BUTTON INJECTION
    function updateAddBtn() {
        let activeTab = $('#paymentTabs .nav-link.active').attr('id');
        let btnHtml = '';
        if(activeTab === 'transactions-tab') {
            btnHtml = '<button class="btn btn-outline-primary addBtn d-flex align-items-center text-nowrap px-3" style="height: 38px;"><i class="bi bi-plus-lg me-1"></i> Add Payment</button>';
        } else {
            btnHtml = '<button class="btn btn-outline-primary addWBtn d-flex align-items-center text-nowrap px-3" style="height: 38px;"><i class="bi bi-plus-lg me-1"></i> Request Withdrawal</button>';
        }
        $('#dynamicAddBtn').html(btnHtml);
    }

    // Initialize and handle tab change
    updateAddBtn();
    $('#paymentTabs .nav-link').on('shown.bs.tab', function() {
        updateAddBtn();
    });
    
    // EXPORT HANDLER
    $('#exportPaymentBtn').on('click', function() {
        let activeTab = $('#paymentTabs .nav-link.active').attr('id');
        if(activeTab === 'transactions-tab') {
            exportTableToCSV('paymentsTable', 'transactions.csv');
        } else {
            exportTableToCSV('withdrawalsTable', 'withdrawals.csv');
        }
    });

    // CSRF TOKEN
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // BOOTSTRAP 5 MODAL INSTANCE
    let modal = new bootstrap.Modal(document.getElementById('paymentModal'));

    // OPEN MODAL
    $('.custom-search').on('keyup', function() {
        table.search(this.value).draw();
    });

    // Filter/Sort Dropdown for Transactions
    $(document).on('click', '.sort-item-trans', function() {
        let col = $(this).data('col');
        let dir = $(this).data('dir');
        table.order([col, dir]).draw();
    });

    // Filter/Sort Dropdown for Withdrawals
    $(document).on('click', '.sort-item-with', function() {
        let col = $(this).data('col');
        let dir = $(this).data('dir');
        wTable.order([col, dir]).draw();
    });

    $(document).on('click', '.addBtn', function () {
        $('#paymentForm')[0].reset();
        $('#payment_id').val('');
        $('.form-control').removeClass('is-valid is-invalid');
        $('.invalid-feedback').remove();
        $('#modalTitle').text('Add Payment');
        modal.show();
    });

    // DATATABLE
    let table = $('#paymentsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('transactions.data') }}",
        order: [[6, 'desc']], // default order by date
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'type', name: 'type' },
            { data: 'prahari_name', name: 'prahari_name', orderable: false, searchable: false },
            { data: 'bank_account', name: 'bank_account', orderable: false, searchable: false },
            { data: 'amount', name: 'amount' },
            { 
                data: 'status', 
                name: 'status',
                render: function(data, type, row) {
                    if (row.type === 'Payment') {
                        let pendingSel = data === 'Pending' ? 'selected' : '';
                        let approvedSel = data === 'Approved' ? 'selected' : '';
                        let cancelledSel = data === 'Cancelled' ? 'selected' : '';
                        return `
                            <select class="status-select change-status" data-type="payment" data-id="${row.id}">
                                <option value="Pending" ${pendingSel}>Pending</option>
                                <option value="Approved" ${approvedSel}>Approved</option>
                                <option value="Cancelled" ${cancelledSel}>Cancelled</option>
                            </select>
                        `;
                    } else {
                        let pendingSel = data === 'Pending' ? 'selected' : '';
                        let approvedSel = data === 'Approved' ? 'selected' : '';
                        let rejectedSel = data === 'Rejected' ? 'selected' : '';
                        return `
                            <select class="status-select change-status" data-type="withdrawal" data-id="${row.id}">
                                <option value="Pending" ${pendingSel}>Pending</option>
                                <option value="Approved" ${approvedSel}>Approved</option>
                                <option value="Rejected" ${rejectedSel}>Rejected</option>
                            </select>
                        `;
                    }
                }
            },
            { data: 'date', name: 'date' },
            { data: 'action', orderable: false, searchable: false }
        ]
    });

    // VALIDATION
    $('#paymentForm').validate({
        rules: {
            prahari_id: { required: true },
            amount_paid: { required: true, number: true },
            status: { required: true },
            date: { required: true }
        },
        messages: {
            prahari_id: { required: "Please select prahari" },
            amount_paid: { required: "Please enter amount paid" },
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
            let id = $('#payment_id').val();
            let url = id
                ? "{{ route('payments.update', ':id') }}".replace(':id', id)
                : "{{ route('payments.store') }}";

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
                    $('#paymentForm')[0].reset();
                    modal.hide();
                    $('.submitBtn').prop('disabled', false).text('Submit');
                    table.ajax.reload();
                    wTable.ajax.reload();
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
        let url = "{{ route('payments.edit', ':id') }}".replace(':id', id);

        $.ajax({
            url: url,
            type: "GET",
            success: function(res) {
                $('#modalTitle').text('Edit Payment');
                $('#payment_id').val(res.id);
                $('#prahari_id').val(res.prahari_id);
                $('#amount_paid').val(res.amount_paid);
                $('#status').val(res.status);
                $('#date').val(res.date);
                modal.show();
            }
        });
    });

    // DELETE
    $(document).on('click', '.deleteBtn', function () {
        let id = $(this).data('id');
        let url = "{{ route('payments.delete', ':id') }}".replace(':id', id);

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
                        wTable.ajax.reload();
                    },
                    error: function() {
                        showAlert('Error', 'Something went wrong', 'error');
                    }
                });
            }
        });
    });

    // ==========================================
    // WITHDRAWALS JS
    // ==========================================

    let wModal = new bootstrap.Modal(document.getElementById('withdrawalModal'));

    $(document).on('click', '.addWBtn', function () {
        $('#withdrawalForm')[0].reset();
        $('#withdrawal_id').val('');
        $('.form-control').removeClass('is-valid is-invalid');
        $('.invalid-feedback').remove();
        $('#modalTitleW').text('Add Withdrawal Request');
        wModal.show();
    });

    let wTable = $('#withdrawalsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('withdrawals.data') }}",
        order: [[5, 'desc']], // default order by date
        columns: [
            { data: 'request_id', name: 'request_id' },
            { data: 'prahari_name', name: 'prahari_name', orderable: false, searchable: false },
            { data: 'amount', name: 'amount' },
            { data: 'bank_account', name: 'bank_account' },
            { 
                data: 'status', 
                name: 'status',
                render: function(data, type, row) {
                    let pendingSel = data === 'Pending' ? 'selected' : '';
                    let approvedSel = data === 'Approved' ? 'selected' : '';
                    let rejectedSel = data === 'Rejected' ? 'selected' : '';
                    return `
                        <select class="status-select change-status" data-type="withdrawal" data-id="${row.id}">
                            <option value="Pending" ${pendingSel}>Pending</option>
                            <option value="Approved" ${approvedSel}>Approved</option>
                            <option value="Rejected" ${rejectedSel}>Rejected</option>
                        </select>
                    `;
                }
            },
            { data: 'date', name: 'date' },
            { data: 'action', orderable: false, searchable: false }
        ]
    });

    $('#withdrawalForm').validate({
        rules: {
            prahari_id: { required: true },
            amount: { required: true, number: true },
            bank_account: { required: true },
            status: { required: true },
            date: { required: true }
        },
        errorElement: 'div',
        errorClass: 'invalid-feedback',
        highlight: function(element) { $(element).addClass('is-invalid').removeClass('is-valid'); },
        unhighlight: function(element) { $(element).removeClass('is-invalid').addClass('is-valid'); },
        errorPlacement: function(error, element) { error.insertAfter(element); },
        submitHandler: function(form) {
            let id = $('#withdrawal_id').val();
            let url = id ? "{{ route('withdrawals.update', ':id') }}".replace(':id', id) : "{{ route('withdrawals.store') }}";
            let formData = new FormData(form);
            if (id) formData.append('_method', 'PUT');

            $.ajax({
                url: url, type: "POST", data: formData, processData: false, contentType: false,
                beforeSend: function () { $('.submitWBtn').prop('disabled', true).text('Submitting...'); },
                success: function(response) {
                    showAlert('Success', response.message, 'success');
                    $('#withdrawalForm')[0].reset();
                    wModal.hide();
                    $('.submitWBtn').prop('disabled', false).text('Submit');
                    table.ajax.reload();
                    wTable.ajax.reload();
                },
                error: function() {
                    $('.submitWBtn').prop('disabled', false).text('Submit');
                    showAlert('Error', 'Something went wrong', 'error');
                }
            });
            return false;
        }
    });

    $(document).on('click', '.editWBtn', function () {
        let id = $(this).data('id');
        let url = "{{ route('withdrawals.edit', ':id') }}".replace(':id', id);

        $.ajax({
            url: url, type: "GET",
            success: function(res) {
                $('#modalTitleW').text('Edit Withdrawal');
                $('#withdrawal_id').val(res.id);
                $('#w_prahari_id').val(res.prahari_id);
                $('#w_amount').val(res.amount);
                $('#w_bank_account').val(res.bank_account);
                $('#w_status').val(res.status);
                $('#w_date').val(res.date);
                wModal.show();
            }
        });
    });

    $(document).on('click', '.deleteWBtn', function () {
        let id = $(this).data('id');
        let url = "{{ route('withdrawals.delete', ':id') }}".replace(':id', id);

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this withdrawal request!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4f46e5',
            cancelButtonColor: '#a5b4fc',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url, type: 'POST',
                    data: { _method: 'DELETE', _token: $('meta[name="csrf-token"]').attr('content') },
                    success: function(res) {
                        showAlert('Deleted!', res.message, 'success');
                        table.ajax.reload();
                        wTable.ajax.reload();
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
