@extends('admin.layouts.master')

@section('page-content')
{{-- <div class="row mt-4 px-3">
    <div class="col-sm-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Settings</li>
            </ol>
        </nav>
    </div>
</div> --}}

<div class="row mt-2 px-3">
    <div class="col-sm-12">
        <h4 class="h4 mb-4" style="color: #475569; font-weight: 700;">System Settings</h4>
    </div>
</div>

<div class="row px-3">
    <div class="col-sm-12">
        <div class="card shadow-sm" style="border-radius: 12px; border: none;">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0" style="border-radius: 12px 12px 0 0;">
                <ul class="nav nav-tabs border-bottom-0" id="settingsTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-semibold" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab">General</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab">Profile</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" id="rewards-tab" data-bs-toggle="tab" data-bs-target="#rewards" type="button" role="tab">Rewards & Payouts</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" id="case-tab" data-bs-toggle="tab" data-bs-target="#case" type="button" role="tab">Case Management</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" id="sidebar-tab" data-bs-toggle="tab" data-bs-target="#sidebar-options" type="button" role="tab">Sidebar</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold" id="categories-tab" data-bs-toggle="tab" data-bs-target="#categories" type="button" role="tab">Categories</button>
                    </li>
                </ul>
            </div>
            
            <form id="saveSettingsForm">
                @csrf
                <div class="card-body p-4 bg-light" style="border-radius: 0 0 12px 12px;">
                    <div class="tab-content" id="settingsTabContent">
                        
                        <!-- General Tab -->
                        <div class="tab-pane fade show active" id="general" role="tabpanel">
                            <h5 class="mb-4">General Setup</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Language</label>
                                    <select class="form-select" name="settings[language]">
                                        <option value="en" {{ ($settings['language'] ?? 'en') == 'en' ? 'selected' : '' }}>English</option>
                                        <option value="hi" {{ ($settings['language'] ?? 'en') == 'hi' ? 'selected' : '' }}>Hindi</option>
                                        <option value="mr" {{ ($settings['language'] ?? 'en') == 'mr' ? 'selected' : '' }}>Marathi</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Theme</label>
                                    <select class="form-select" name="settings[theme]">
                                        <option value="light" {{ ($settings['theme'] ?? 'light') == 'light' ? 'selected' : '' }}>Light</option>
                                        <option value="dark" {{ ($settings['theme'] ?? 'light') == 'dark' ? 'selected' : '' }}>Dark</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Notify Admin on New Case</label>
                                    <select class="form-select" name="settings[notify_admin_new_case]">
                                        <option value="1" {{ ($settings['notify_admin_new_case'] ?? '1') == '1' ? 'selected' : '' }}>Enabled</option>
                                        <option value="0" {{ ($settings['notify_admin_new_case'] ?? '1') == '0' ? 'selected' : '' }}>Disabled</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Notify User on Case Approval</label>
                                    <select class="form-select" name="settings[notify_user_approval]">
                                        <option value="1" {{ ($settings['notify_user_approval'] ?? '1') == '1' ? 'selected' : '' }}>Enabled</option>
                                        <option value="0" {{ ($settings['notify_user_approval'] ?? '1') == '0' ? 'selected' : '' }}>Disabled</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Profile Tab -->
                        <div class="tab-pane fade" id="profile" role="tabpanel">
                            <h5 class="mb-4">Edit Profile</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" class="form-control" name="profile[name]" value="{{ auth()->user()->name ?? '' }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" class="form-control" name="profile[email]" value="{{ auth()->user()->email ?? '' }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone Number</label>
                                    <input type="text" class="form-control" name="profile[phone]" value="{{ auth()->user()->phone ?? '' }}" placeholder="Optional">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Profile Image / Avatar</label>
                                    <input type="file" class="form-control" name="profile_image" accept="image/*">
                                    @if(auth()->user()->profile_image)
                                        <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" alt="Profile Image" class="mt-2" style="width: 50px; height: 50px; border-radius: 50%;">
                                    @endif
                                </div>
                            </div>
                            <h5 class="mb-4 mt-4">Change Password</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Current Password</label>
                                    <input type="password" class="form-control" name="current_password">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">New Password</label>
                                    <input type="password" class="form-control" name="new_password">
                                </div>
                            </div>
                        </div>

                        <!-- Rewards Tab -->
                        <div class="tab-pane fade" id="rewards" role="tabpanel">
                            <h5 class="mb-4">Rewards & Payouts</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Reward Percentage (%) <small class="text-muted">Percentage of fine given to Prahari</small></label>
                                    <input type="number" class="form-control" name="settings[reward_percentage]" value="{{ $settings['reward_percentage'] ?? '10' }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Minimum Withdrawal Amount (₹)</label>
                                    <input type="number" class="form-control" name="settings[minimum_withdrawal]" value="{{ $settings['minimum_withdrawal'] ?? '500' }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tax Deduction (%)</label>
                                    <input type="number" class="form-control" name="settings[tax_deduction]" value="{{ $settings['tax_deduction'] ?? '2' }}">
                                </div>
                            </div>
                        </div>

                        <!-- Case Management Tab -->
                        <div class="tab-pane fade" id="case" role="tabpanel">
                            <h5 class="mb-4">Case & Challan Management</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Auto-reject cases without evidence</label>
                                    <select class="form-select" name="settings[auto_reject_no_evidence]">
                                        <option value="1" {{ ($settings['auto_reject_no_evidence'] ?? '1') == '1' ? 'selected' : '' }}>Yes</option>
                                        <option value="0" {{ ($settings['auto_reject_no_evidence'] ?? '1') == '0' ? 'selected' : '' }}>No</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Challan Grace Period (Days)</label>
                                    <input type="number" class="form-control" name="settings[challan_grace_period]" value="{{ $settings['challan_grace_period'] ?? '15' }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Late Fee Percentage (%)</label>
                                    <input type="number" class="form-control" name="settings[late_fee_percentage]" value="{{ $settings['late_fee_percentage'] ?? '5' }}">
                                </div>
                            </div>
                        </div>

                        <!-- Sidebar Options Tab -->
                        <div class="tab-pane fade" id="sidebar-options" role="tabpanel">
                            <h5 class="mb-4">Configure Sidebar Menu Visibility</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Prahari Management</label>
                                    <select class="form-select" name="settings[sidebar_prahari]">
                                        <option value="1" {{ ($settings['sidebar_prahari'] ?? '1') == '1' ? 'selected' : '' }}>Show</option>
                                        <option value="0" {{ ($settings['sidebar_prahari'] ?? '1') == '0' ? 'selected' : '' }}>Hide</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Cases</label>
                                    <select class="form-select" name="settings[sidebar_cases]">
                                        <option value="1" {{ ($settings['sidebar_cases'] ?? '1') == '1' ? 'selected' : '' }}>Show</option>
                                        <option value="0" {{ ($settings['sidebar_cases'] ?? '1') == '0' ? 'selected' : '' }}>Hide</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Challans</label>
                                    <select class="form-select" name="settings[sidebar_challans]">
                                        <option value="1" {{ ($settings['sidebar_challans'] ?? '1') == '1' ? 'selected' : '' }}>Show</option>
                                        <option value="0" {{ ($settings['sidebar_challans'] ?? '1') == '0' ? 'selected' : '' }}>Hide</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Payments</label>
                                    <select class="form-select" name="settings[sidebar_payments]">
                                        <option value="1" {{ ($settings['sidebar_payments'] ?? '1') == '1' ? 'selected' : '' }}>Show</option>
                                        <option value="0" {{ ($settings['sidebar_payments'] ?? '1') == '0' ? 'selected' : '' }}>Hide</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Reports & Analytics</label>
                                    <select class="form-select" name="settings[sidebar_reports]">
                                        <option value="1" {{ ($settings['sidebar_reports'] ?? '1') == '1' ? 'selected' : '' }}>Show</option>
                                        <option value="0" {{ ($settings['sidebar_reports'] ?? '1') == '0' ? 'selected' : '' }}>Hide</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Admin Management</label>
                                    <select class="form-select" name="settings[sidebar_admins]">
                                        <option value="1" {{ ($settings['sidebar_admins'] ?? '1') == '1' ? 'selected' : '' }}>Show</option>
                                        <option value="0" {{ ($settings['sidebar_admins'] ?? '1') == '0' ? 'selected' : '' }}>Hide</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Categories Tab -->
                        <div class="tab-pane fade" id="categories" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h5 class="mb-0">Manage Violation Categories</h5>
                                <button type="button" class="btn btn-outline-primary addCategoryBtn d-flex align-items-center text-nowrap px-3">
                                    <i class="bi bi-plus-lg me-1"></i> Add Category
                                </button>
                            </div>
                            <div class="mt-2 mb-3 d-flex gap-2">
                                <button type="button" class="btn btn-export btn-sm text-nowrap px-3">
                                    <i class="bi bi-file-earmark-arrow-up me-1"></i> Import CSV
                                </button>
                                <button type="button" onclick="exportTableToCSV('categoriesTable', 'categories.csv')" class="btn btn-export btn-sm text-nowrap px-3">
                                    <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV
                                </button>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle bg-white" id="categoriesTable" style="width:100%">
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



                    </div>
                </div>
                <div class="card-footer bg-white text-end py-3" style="border-radius: 0 0 12px 12px;">
                    <button type="submit" class="btn btn-primary px-4 shadow-sm" id="saveBtn">Save Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- CATEGORY MODAL -->
<div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="catModalTitle">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="categoryForm">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="category_id">
                    <div class="mb-3">
                        <label class="form-label">Type <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="type" name="type" placeholder="Enter Category Type">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Amount <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="amount" name="amount" placeholder="Enter Fine Amount">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary submitCatBtn">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .card {
        background-color: #f3f4ff !important;
        border: 1px solid rgba(165, 180, 252, 0.25) !important;
    }
    .card-header, .card-body, .card-footer {
        background-color: #f3f4ff !important;
        background: #f3f4ff !important;
        border-color: rgba(165, 180, 252, 0.15) !important;
    }
    .nav-tabs .nav-link {
        color: #64748b;
        border: none;
        border-bottom: 3px solid transparent;
        padding: 12px 20px;
    }
    .nav-tabs .nav-link:hover {
        color: var(--primary-color);
        border-color: transparent;
    }
    .nav-tabs .nav-link.active {
        color: var(--primary-color);
        border-bottom: 3px solid var(--primary-color);
        background: transparent !important;
    }
    .form-label {
        font-weight: 500;
        color: #334155;
    }
</style>
@endsection

@push('page-script')
<script>
$(document).ready(function () {
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    // Restore active tab
    let activeTab = localStorage.getItem('activeSettingsTab');
    if (activeTab) {
        let tabEl = document.querySelector(`button[data-bs-target="${activeTab}"]`);
        if (tabEl) {
            let tab = new bootstrap.Tab(tabEl);
            tab.show();
        }
    }

    // Save active tab on change
    $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        let target = $(e.target).data('bs-target');
        localStorage.setItem('activeSettingsTab', target);
    });

    $('#saveSettingsForm').on('submit', function (e) {
        e.preventDefault();
        let formData = new FormData(this);
        
        $.ajax({
            url: "{{ route('settings.save_all') }}",
            type: "POST", 
            data: formData, 
            processData: false, 
            contentType: false,
            beforeSend: function () { 
                $('#saveBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Saving...'); 
            },
            success: function(response) {
                showAlert('Success', response.message || 'Settings saved successfully!', 'success').then(() => {
                    location.reload();
                });
                $('#saveBtn').prop('disabled', false).text('Save Settings');
            },
            error: function(xhr) {
                $('#saveBtn').prop('disabled', false).text('Save Settings');
                showAlert('Error', 'Something went wrong while saving settings.', 'error');
            }
        });
    });

    // ================= CATEGORIES LOGIC =================
    let catModal = new bootstrap.Modal(document.getElementById('categoryModal'));
    
    $('.addCategoryBtn').on('click', function () {
        $('#categoryForm')[0].reset();
        $('#category_id').val('');
        $('#catModalTitle').text('Add Category');
        catModal.show();
    });

    let catTable = $('#categoriesTable').DataTable({
        processing: true, serverSide: true,
        ajax: "{{ route('categories.data') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'type', name: 'type' },
            { data: 'amount', name: 'amount' },
            { data: 'action', orderable: false, searchable: false }
        ]
    });

    $('#categoryForm').on('submit', function (e) {
        e.preventDefault();
        let id = $('#category_id').val();
        let url = id ? "{{ route('categories.update', ':id') }}".replace(':id', id) : "{{ route('categories.store') }}";
        let formData = new FormData(this);
        if (id) formData.append('_method', 'PUT');

        $.ajax({
            url: url, type: "POST", data: formData, processData: false, contentType: false,
            beforeSend: function () { $('.submitCatBtn').prop('disabled', true).text('Submitting...'); },
            success: function(response) {
                showAlert('Success', response.message, 'success');
                catModal.hide();
                $('.submitCatBtn').prop('disabled', false).text('Submit');
                catTable.ajax.reload();
            },
            error: function() {
                $('.submitCatBtn').prop('disabled', false).text('Submit');
                showAlert('Error', 'Something went wrong', 'error');
            }
        });
    });

    $(document).on('click', '.editBtn', function () {
        let id = $(this).data('id');
        if($(this).closest('table').attr('id') !== 'categoriesTable') return; // Only handle category table edits
        
        $.ajax({
            url: "{{ route('categories.edit', ':id') }}".replace(':id', id),
            type: "GET",
            success: function(res) {
                $('#catModalTitle').text('Edit Category');
                $('#category_id').val(res.id);
                $('#type').val(res.type);
                $('#amount').val(res.amount);
                catModal.show();
            }
        });
    });

    $(document).on('click', '.deleteBtn', function () {
        let id = $(this).data('id');
        if($(this).closest('table').attr('id') !== 'categoriesTable') return;
        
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
                    url: "{{ route('categories.delete', ':id') }}".replace(':id', id),
                    type: 'POST', data: { _method: 'DELETE' },
                    success: function(res) { 
                        showAlert('Deleted!', res.message, 'success'); 
                        catTable.ajax.reload(); 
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
