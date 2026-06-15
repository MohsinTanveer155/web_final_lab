@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Admin Dashboard</h1>
                <p class="text-muted">Monitor users, resumes, downloads and portal analytics.</p>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm p-4">
                    <h6 class="text-uppercase text-muted">Total Users</h6>
                    <h2>{{ $totalUsers }}</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm p-4">
                    <h6 class="text-uppercase text-muted">Total Resumes</h6>
                    <h2>{{ $totalResumes }}</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm p-4">
                    <h6 class="text-uppercase text-muted">Active Users</h6>
                    <h2>{{ $activeUsers }}</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm p-4">
                    <h6 class="text-uppercase text-muted">PDF Downloads</h6>
                    <h2>{{ $pdfDownloads }}</h2>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-4">
                <div class="card shadow-sm p-4">
                    <h5>Monthly User Growth</h5>
                    <canvas id="userGrowthChart" height="200"></canvas>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm p-4">
                    <h5>Resume Creation</h5>
                    <canvas id="resumeCreationChart" height="200"></canvas>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm p-4">
                    <h5>Skills Distribution</h5>
                    <canvas id="skillsDistributionChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const renderChart = (elementId, labels, values, color) => {
        const canvas = document.getElementById(elementId);
        if (!canvas) return;
        new Chart(canvas, {
            type: 'bar',
            data: {
                labels,
                datasets: [{ label: 'Total', backgroundColor: color, data: values }]
            },
            options: { responsive: true, plugins: { legend: { display: false } } }
        });
    };

    renderChart('userGrowthChart', {!! json_encode($monthlyUserGrowth->pluck('month')) !!}, {!! json_encode($monthlyUserGrowth->pluck('total')) !!}, 'rgba(13,110,253,0.6)');
    renderChart('resumeCreationChart', {!! json_encode($resumeCreationChart->pluck('month')) !!}, {!! json_encode($resumeCreationChart->pluck('total')) !!}, 'rgba(25,135,84,0.6)');
    renderChart('skillsDistributionChart', {!! json_encode($skillsDistribution->pluck('name')) !!}, {!! json_encode($skillsDistribution->pluck('total')) !!}, 'rgba(13,110,253,0.6)');
</script>
@endpush
