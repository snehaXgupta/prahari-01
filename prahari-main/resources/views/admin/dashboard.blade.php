@extends('admin.layouts.master')

@section('page-content')

<style>
    .stats-card {
        background-color: #f3f4ff !important;
        border: 1px solid rgba(165, 180, 252, 0.25) !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .stats-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(165, 180, 252, 0.15) !important;
    }
    .stats-card h3 {
        color: #4f46e5 !important;
    }
    .chart-card {
        background-color: #f3f4ff !important;
        border: 1px solid rgba(165, 180, 252, 0.25) !important;
    }
    .chart-card h5 {
        color: #475569 !important;
    }
</style>

<div class="container-fluid px-4 py-4">

    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">
                Dashboard
            </h3>

            <p class="text-muted mb-0">
                Prahari Admin Panel
            </p>
        </div>

        <div>
            <span class="fw-semibold">
                
            </span>
        </div>

    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">

        <!-- Card -->
        <div class="col-md-3">

            <div class="card border-0 shadow-sm rounded-4 stats-card">

                <div class="card-body">

                    <p class="text-muted mb-2">
                        Total Prahari
                    </p>

                    <h3 class="fw-bold">
                        {{ number_format($total_praharis) }}
                    </h3>

                </div>

            </div>

        </div>

        <!-- Card -->
        <div class="col-md-3">

            <div class="card border-0 shadow-sm rounded-4 stats-card">

                <div class="card-body">

                    <p class="text-muted mb-2">
                        Total Cases
                    </p>

                    <h3 class="fw-bold">
                        {{ number_format($total_cases) }}
                    </h3>

                </div>

            </div>

        </div>

        <!-- Card -->
        <div class="col-md-3">

            <div class="card border-0 shadow-sm rounded-4 stats-card">

                <div class="card-body">

                    <p class="text-muted mb-2">
                        Total Challans
                    </p>

                    <h3 class="fw-bold">
                        {{ number_format($total_challans) }}
                    </h3>

                </div>

            </div>

        </div>

        <!-- Card -->
        <div class="col-md-3">

            <div class="card border-0 shadow-sm rounded-4 stats-card">

                <div class="card-body">

                    <p class="text-muted mb-2">
                        Total Revenue
                    </p>

                    <h3 class="fw-bold">
                        ₹{{ number_format($total_revenue) }}
                    </h3>

                </div>

            </div>

        </div>

        <!-- Second Row -->

        <div class="col-md-3">

            <div class="card border-0 shadow-sm rounded-4 stats-card">

                <div class="card-body">

                    <p class="text-muted mb-2">
                        Pending Withdrawals
                    </p>

                    <h3 class="fw-bold">
                        ₹{{ number_format($pending_withdrawals) }}
                    </h3>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card border-0 shadow-sm rounded-4 stats-card">

                <div class="card-body">

                    <p class="text-muted mb-2">
                        Today's Cases
                    </p>

                    <h3 class="fw-bold">
                        {{ number_format($today_cases) }}
                    </h3>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card border-0 shadow-sm rounded-4 stats-card">

                <div class="card-body">

                    <p class="text-muted mb-2">
                        Today's Challans
                    </p>

                    <h3 class="fw-bold">
                        {{ number_format($today_challans) }}
                    </h3>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card border-0 shadow-sm rounded-4 stats-card">

                <div class="card-body">

                    <p class="text-muted mb-2">
                        Active Prahari
                    </p>

                    <h3 class="fw-bold">
                        {{ number_format($active_praharis) }}
                    </h3>

                </div>

            </div>

        </div>

    </div>

    <!-- Charts Section -->
    <div class="row g-4">

        <!-- Cases Overview -->
        <div class="col-md-8">

            <div class="card border-0 shadow-sm rounded-4 h-100 chart-card">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <h5 class="fw-bold mb-0">
                            Cases Overview
                        </h5>

                        <select id="dashboardFilter" class="form-select w-auto">
                            <option value="6_months" {{ $filter == '6_months' ? 'selected' : '' }}>Last 6 Months</option>
                            <option value="this_month" {{ $filter == 'this_month' ? 'selected' : '' }}>This Month</option>
                            <option value="last_month" {{ $filter == 'last_month' ? 'selected' : '' }}>Last Month</option>
                        </select>

                    </div>

                    <!-- Fake Graph -->
                    <div style="height:300px;">

                        <canvas id="casesChart"></canvas>

                    </div>

                </div>

            </div>

        </div>

        <!-- Challan Status -->
        <div class="col-md-4">

            <div class="card border-0 shadow-sm rounded-4 h-100 chart-card">

                <div class="card-body">

                    <h5 class="fw-bold mb-4">
                        Challan Status
                    </h5>

                    <div style="height:300px;">

                        <canvas id="challanChart"></canvas>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Chart JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

    // Line Chart for Cases Overview
    const ctx = document.getElementById('casesChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($cases_labels) !!},
            datasets: [{
                label: 'Cases',
                data: {!! json_encode($cases_data) !!},
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79, 70, 229, 0.35)',
                borderWidth: 2,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    // Pie Chart for Challan Status
    const doughnut = document.getElementById('challanChart');
    new Chart(doughnut, {
        type: 'pie',
        data: {
            labels: ['Paid', 'Pending', 'Cancelled'],
            datasets: [{
                data: [{{ $challan_paid }}, {{ $challan_pending }}, {{ $challan_cancelled }}],
                backgroundColor: [
                    '#312e81', // Dark Lavender/Indigo (Paid)
                    '#4f46e5', // Lavender/Indigo (Pending)
                    '#c7d2fe'  // Soft Lavender (Cancelled)
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    // Handle Dashboard Filter Change
    document.getElementById('dashboardFilter').addEventListener('change', function() {
        let val = this.value;
        window.location.href = "{{ route('dashboard') }}?filter=" + val;
    });

</script>

@endsection
