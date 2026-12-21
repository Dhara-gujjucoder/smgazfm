@extends('layouts.module')

@section('title')
Document Workflow – Status &amp; Transitions
@endsection

@section('custom_style')
<link href="{{ asset('css/new-doc.css') }}" rel="stylesheet">
<link href="{{ asset('css/new-doc-responsive.css') }}" rel="stylesheet">
<script src="{{ asset('js/jquery.min.js') }}"></script>
@endsection

@section('content')
<div class="main-content">
    <div class="dashboard-middle-wrapper dc-wrap">
        @include('document-new.partials.workflow-report-panels', ['showSignatureCompletion' => true])
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    (function() {
        const chartEl = document.getElementById('completionChart');
        if (!chartEl) {
            return;
        }

        const signed = parseInt(chartEl.dataset.signed, 10) || 0;
        const pending = parseInt(chartEl.dataset.pending, 10) || 0;
        const overdue = parseInt(chartEl.dataset.overdue, 10) || 0;
        const complete = parseInt(chartEl.dataset.complete, 10) || 0;

        new Chart(chartEl, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [signed, pending, overdue],
                    backgroundColor: ['#039855', '#EC930D', '#d92d20'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    spacing: 0,
                    hoverOffset: 0,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                cutout: '72%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label(context) {
                                const labels = ['Signed', 'Pending', 'Overdue'];
                                return `${labels[context.dataIndex]}: ${context.raw}`;
                            },
                        },
                    },
                },
            },
            plugins: [{
                id: 'completionCenterText',
                beforeDraw(chart) {
                    const {
                        ctx,
                        chartArea
                    } = chart;
                    if (!chartArea) {
                        return;
                    }

                    ctx.save();
                    const centerX = (chartArea.left + chartArea.right) / 2;
                    const centerY = (chartArea.top + chartArea.bottom) / 2;

                    ctx.textAlign = 'center';
                    ctx.fillStyle = '#EC930D';
                    ctx.font = '700 24px Inter, Arial, sans-serif';
                    ctx.fillText(`${complete}%`, centerX, centerY - 2);

                    ctx.fillStyle = '#8a8a8a';
                    ctx.font = '500 11px Inter, Arial, sans-serif';
                    ctx.fillText('complete', centerX, centerY + 16);
                    ctx.restore();
                },
            }],
        });
    })();
</script>
@endsection
