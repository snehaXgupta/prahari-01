@extends('admin.layouts.master')

@section('page-content')

<style>
    .activity-card {
        background-color: #ffffff !important;
        border: 1px solid rgba(165, 180, 252, 0.2) !important;
        border-radius: 16px !important;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important;
    }
    .profile-card {
        background-color: #f3f4ff !important;
        border: 1px solid rgba(165, 180, 252, 0.25) !important;
        border-radius: 16px !important;
        color: #475569 !important;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03) !important;
    }
    .badge-status {
        font-size: 0.8rem;
        padding: 5px 10px;
        border-radius: 50px;
        font-weight: 600;
    }
    .badge-success-custom {
        background-color: #d1fae5 !important;
        color: #065f46 !important;
    }
    .badge-warning-custom {
        background-color: #fef3c7 !important;
        color: #92400e !important;
    }
    .badge-danger-custom {
        background-color: #fee2e2 !important;
        color: #991b1b !important;
    }
    .stat-number {
        font-size: 2rem;
        font-weight: 800;
        color: #4f46e5;
    }
    .stat-label {
        font-size: 0.8rem;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 600;
    }
    .table-container {
        max-height: 500px;
        overflow-y: auto;
    }
    .sticky-header th {
        position: sticky;
        top: 0;
        background-color: #f8fafc !important;
        z-index: 2;
        border-bottom: 2px solid #e2e8f0 !important;
    }
</style>

<div class="container-fluid px-4 py-4">
    
    <!-- Breadcrumb & Back Actions -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Prahari Profile</h3>
            <p class="text-muted mb-0">Detailed Activity & Metrics Page</p>
        </div>
        <div>
            <a href="{{ route('cases') }}" class="btn btn-outline-primary d-flex align-items-center px-4" style="border-radius: 8px; font-weight: 600;">
                <i class="bi bi-arrow-left me-2"></i> Back to Cases
            </a>
        </div>
    </div>

    <div class="row g-4">
        
        <!-- Profile Details Card -->
        <div class="col-lg-4">
            <div class="card profile-card p-4 h-100">
                <div class="card-body d-flex flex-column justify-content-between p-0">
                    <div>
                        <div class="d-flex align-items-center mb-4">
                            <div class="rounded-circle bg-white shadow-sm d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; min-width: 60px; border: 1px solid rgba(165, 180, 252, 0.2)">
                                <i class="bi bi-person-badge fs-2" style="color: #4f46e5;"></i>
                            </div>
                            <div class="ms-3">
                                <h4 class="fw-bold m-0 text-dark">{{ $prahari->name }}</h4>
                                <span class="badge bg-primary mt-1" style="background-color: #4f46e5 !important;">{{ $prahari->prahari_uid }}</span>
                            </div>
                        </div>

                        <hr class="my-4" style="border-top: 1px solid rgba(165, 180, 252, 0.25);">

                        <div class="mb-3">
                            <label class="text-muted small fw-semibold d-block">Mobile Number</label>
                            <span class="fs-5 fw-semibold text-dark">{{ $prahari->mobile }}</span>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted small fw-semibold d-block">Aadhaar Number</label>
                            <span class="fs-5 fw-semibold text-dark">{{ substr($prahari->adhaar_number, 0, 4) }}-XXXX-XXXX</span>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted small fw-semibold d-block">Bank Account Number</label>
                            <span class="fs-5 fw-semibold text-dark">{{ $prahari->bank_account_number }}</span>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted small fw-semibold d-block">IFSC Code</label>
                            <span class="fs-5 fw-semibold text-dark">{{ $prahari->ifsc_code ?? 'N/A' }}</span>
                        </div>
                    </div>

                    <div class="mt-4">
                        <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded-3 border shadow-sm" style="border-color: rgba(165, 180, 252, 0.2) !important;">
                            <div>
                                <span class="small text-muted d-block">Aadhaar Status</span>
                                <span class="fw-semibold text-dark">
                                    @if($prahari->adhaar_status === 'Verified')
                                        <i class="bi bi-patch-check-fill text-info me-1"></i> Verified
                                    @else
                                        <i class="bi bi-clock-history text-warning me-1"></i> Unverified
                                    @endif
                                </span>
                            </div>
                            <div class="text-end">
                                <span class="small text-muted d-block">Status</span>
                                <span class="badge {{ $prahari->status === 'Active' ? 'bg-success' : 'bg-danger' }} px-3 py-1.5" style="border-radius: 50px;">
                                    {{ $prahari->status }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity Overview Card -->
        <div class="col-lg-8">
            <div class="card activity-card p-4 h-100">
                <h5 class="fw-bold mb-4" style="color: #4f46e5;"><i class="bi bi-graph-up-arrow me-2"></i>Performance Summary</h5>
                
                <div class="row g-4 text-center">
                    <div class="col-6 col-md-4">
                        <div class="p-3 bg-light rounded-4">
                            <div class="stat-number">{{ count($cases) }}</div>
                            <div class="stat-label">Total Cases</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="p-3 bg-light rounded-4">
                            <div class="stat-number">{{ count($challans) }}</div>
                            <div class="stat-label">Total Challans</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="p-3 bg-light rounded-4">
                            <div class="stat-number">₹{{ number_format($totalEarned, 2) }}</div>
                            <div class="stat-label">Total Money Earned</div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 p-4 rounded-4" style="background-color: #f3f4ff; border: 1px solid rgba(165,180,252,0.25)">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-white p-3 text-indigo me-3" style="box-shadow: 0 4px 6px rgba(79, 70, 229, 0.08);">
                            <i class="bi bi-wallet2 fs-3 text-indigo" style="color: #4f46e5;"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color: #4f46e5;">Earnings Breakup</h6>
                            <p class="text-muted small mb-0">Earnings are credited dynamically to the Prahari wallet for approved traffic violation case submissions that have successfully generated challans.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Tables Row -->
    <div class="row g-4 mt-3">
        
        <!-- Cases List Table -->
        <div class="col-12">
            <div class="card activity-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-file-earmark-text me-2" style="color: #4f46e5;"></i>Cases Reported</h5>
                    <span class="badge bg-secondary rounded-pill px-3 py-1.5">{{ count($cases) }} Cases</span>
                </div>
                
                <div class="table-responsive border rounded table-container">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light sticky-header">
                            <tr>
                                <th class="px-3" style="width: 60px;">S.No</th>
                                <th>Case ID</th>
                                <th>Category</th>
                                <th>Vehicle Number</th>
                                <th>Location</th>
                                <th>Violation DateTime</th>
                                <th class="text-center" style="width: 150px;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cases as $index => $case)
                                <tr>
                                    <td class="px-3 text-muted fw-semibold">{{ $index + 1 }}</td>
                                    <td class="font-monospace fw-semibold text-primary" style="font-size: 0.9rem;">
                                        {{ $case->case_uid }}
                                    </td>
                                    <td>{{ $case->category->type ?? 'N/A' }}</td>
                                    <td class="fw-semibold text-dark">{{ $case->vehicle_number ?? 'N/A' }}</td>
                                    <td>{{ $case->location }}</td>
                                    <td class="small text-muted">
                                        {{ $case->violation_datetime ? $case->violation_datetime->format('Y-m-d H:i:s') : 'N/A' }}
                                    </td>
                                    <td class="text-center">
                                        @if($case->approval_status === 'Approved')
                                            <span class="badge badge-status badge-success-custom">Approved</span>
                                        @elseif($case->approval_status === 'Pending')
                                            <span class="badge badge-status badge-warning-custom">Pending</span>
                                        @else
                                            <span class="badge badge-status badge-danger-custom">Rejected</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">No cases reported yet by this Prahari</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Challans List Table -->
        <div class="col-12 mt-4">
            <div class="card activity-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-receipt me-2" style="color: #4f46e5;"></i>Challans Generated</h5>
                    <span class="badge bg-secondary rounded-pill px-3 py-1.5">{{ count($challans) }} Challans</span>
                </div>
                
                <div class="table-responsive border rounded table-container">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light sticky-header">
                            <tr>
                                <th class="px-3" style="width: 60px;">S.No</th>
                                <th>Challan ID</th>
                                <th>Vehicle Number</th>
                                <th>Fine Amount</th>
                                <th>Created Date</th>
                                <th class="text-center" style="width: 150px;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($challans as $index => $challan)
                                <tr>
                                    <td class="px-3 text-muted fw-semibold">{{ $index + 1 }}</td>
                                    <td class="font-monospace fw-semibold text-dark" style="font-size: 0.9rem;">
                                        #{{ $challan->id }}
                                    </td>
                                    <td class="fw-semibold">{{ $challan->vehicle_number }}</td>
                                    <td class="fw-bold text-dark">₹{{ number_format($challan->fine_amount, 2) }}</td>
                                    <td class="small text-muted">
                                        {{ $challan->date ? \Carbon\Carbon::parse($challan->date)->format('Y-m-d H:i:s') : $challan->created_at->format('Y-m-d H:i:s') }}
                                    </td>
                                    <td class="text-center">
                                        @if($challan->status === 'Paid')
                                            <span class="badge badge-status badge-success-custom">Paid</span>
                                        @elseif($challan->status === 'Pending')
                                            <span class="badge badge-status badge-warning-custom">Pending</span>
                                        @else
                                            <span class="badge badge-status badge-danger-custom">Cancelled</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No challans generated yet for this Prahari</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
