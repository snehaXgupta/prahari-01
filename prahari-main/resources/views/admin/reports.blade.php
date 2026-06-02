@extends('admin.layouts.master')

@push('page-style')
<style>
    .card-box {
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        border: 1px solid rgba(165, 180, 252, 0.25);
        background: #f3f4ff;
        padding: 20px;
        margin-bottom: 20px;
    }
    .metric-title {
        font-size: 14px;
        color: #6c757d;
        font-weight: 500;
        margin-bottom: 10px;
    }
    .metric-value {
        font-size: 24px;
        font-weight: 700;
        color: #212529;
    }
    .chart-box {
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        border: 1px solid rgba(165, 180, 252, 0.25);
        background: #f3f4ff;
        padding: 20px;
    }
    .chart-title {
        font-size: 16px;
        font-weight: 600;
        color: #212529;
        margin-bottom: 15px;
    }
</style>
@endpush

@section('page-content')

<div class="row mt-2 px-3">
    <div class="col-sm-12">
        <h3 class="fw-bold mb-1">
                Reports & Analytics
            </h3>
        
        <div class="d-flex align-items-center justify-content-between mt-2 mb-3">
            <div class="ms-auto d-flex gap-3 align-items-center">
                <button onclick="exportPageToPDF('', 'prahari_report.pdf')" class="btn btn-export btn-sm text-nowrap px-3">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                </button>
                
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted small fw-semibold"><i class="bi bi-calendar3 me-1"></i>Filter Date:</span>
                    <input type="text" id="dateRangePicker" class="form-control form-control-sm border-0 shadow-sm text-center" 
                           placeholder="Select date range" value="{{ $dateRangeValue }}" style="width: 220px; background: #ffffff;">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4 px-3">
    <div class="col-md-4">
        <div class="card-box">
            <div class="metric-title">Total Cases</div>
            <div class="metric-value">{{ number_format($totalCases) }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-box">
            <div class="metric-title">Total Challans</div>
            <div class="metric-value">{{ number_format($totalChallans) }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-box">
            <div class="metric-title">Total Revenue</div>
            <div class="metric-value">₹ {{ number_format($totalRevenue, 2) }}</div>
        </div>
    </div>
</div>

<div class="row mt-2 px-3">
    <div class="col-md-6 mb-4">
        <div class="chart-box">
            <div class="chart-title">Cases Trend</div>
            <div id="casesChart"></div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="chart-box">
            <div class="chart-title">Revenue Trend</div>
            <div id="revenueChart"></div>
        </div>
    </div>
</div>



@endsection

@push('page-script')
<script>
document.addEventListener("DOMContentLoaded", function() {
    
    var months = {!! json_encode($months) !!};
    var casesTrend = {!! json_encode($casesTrend) !!};
    var revenueTrend = {!! json_encode($revenueTrend) !!};

    // Cases Chart (Line Chart)
    var casesOptions = {
        series: [{
            name: "Cases",
            data: casesTrend
        }],
        chart: {
            height: 300,
            type: 'line',
            toolbar: { show: false },
            zoom: { enabled: false }
        },
        colors: ['#4f46e5'],
        dataLabels: { enabled: false },
        stroke: {
            curve: 'smooth',
            width: 3
        },
        xaxis: {
            categories: months,
        },
        yaxis: {
            labels: {
                formatter: function (val) { return Math.round(val); }
            }
        },
        grid: {
            borderColor: '#f1f1f1',
        }
    };
    var casesChart = new ApexCharts(document.querySelector("#casesChart"), casesOptions);
    casesChart.render();


    // Revenue Chart (Bar Chart)
    var revenueOptions = {
        series: [{
            name: "Revenue (₹)",
            data: revenueTrend
        }],
        chart: {
            height: 300,
            type: 'bar',
            toolbar: { show: false }
        },
        colors: ['#4f46e5'],
        plotOptions: {
            bar: {
                borderRadius: 4,
                columnWidth: '40%',
            }
        },
        dataLabels: { enabled: false },
        xaxis: {
            categories: months,
        },
        grid: {
            borderColor: '#f1f1f1',
        }
    };
    var revenueChart = new ApexCharts(document.querySelector("#revenueChart"), revenueOptions);
    revenueChart.render();

    // Initialize Flatpickr date range picker
    flatpickr("#dateRangePicker", {
        mode: "range",
        dateFormat: "Y-m-d",
        onClose: function(selectedDates, dateStr, instance) {
            if (selectedDates.length > 0) {
                window.location.href = "{{ route('reports.index') }}?date_range=" + dateStr;
            }
        }
    });

});
</script>
@endpush
