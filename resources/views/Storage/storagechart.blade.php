@extends('layouts.main')
@section('content')
<div class="content">
    <div class="row" id="chartRow">
        @foreach($data as $index => $department)
            @if($index % 2 == 0)
                <div class="w-100"></div>
            @endif
            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div id="chart_{{$department->id}}" class="chart-container" style="width: 100%; height: 300px;"></div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<style>
    .chart-container {
        width: 100%;
        height: 300px;
    }
</style>
<script src="https://cdn.jsdelivr.net/npm/echarts/dist/echarts.min.js"></script>
<script>
    $(document).ready(function () {
        function renderChart(departmentId, data) {
            var chartElement = document.getElementById('chart_' + departmentId);
            var chart = echarts.init(chartElement);


            var maxMovePercent = Math.max.apply(null, data.map(function (item) {
                return parseInt(item.move);
            }));


            var maxPercentage = maxMovePercent > 100 ? maxMovePercent * 1.5 : 100;

            var options = {
                title: {
                    text: data[0].departemen,
                    left: 'center',
                    top: '10px'
                },
                tooltip: {
                    trigger: 'axis',
                    axisPointer: {
                        type: 'shadow'
                    }
                },
                legend: {
                    data: ['Used (%)', 'Move (%)', 'Used (GB)', 'Available (GB)'],
                    top: '40px'
                },
                grid: {
                    top: '100px',
                    left: '3%',
                    right: '4%',
                    bottom: '3%',
                    containLabel: true
                },
                xAxis: {
                    type: 'category',
                    data: data.map(function (item) {
                        return item.tanggal;
                    })
                },
                yAxis: [
                    {
                        type: 'value',
                        name: 'Percentage (%)',
                        min: 0,
                        max: maxPercentage,
                        position: 'left',
                        axisLabel: {
                            formatter: '{value} %'
                        }
                    },
                    {
                        type: 'value',
                        name: 'Storage (GB)',
                        min: 0,
                        position: 'right',
                        axisLabel: {
                            formatter: '{value} GB'
                        }
                    }
                ],
                series: [
                    {
                        name: 'Used (%)',
                        type: 'line',
                        yAxisIndex: 0,
                        data: data.map(function (item) {
                            return parseFloat(item.persen); 
                        }),
                        lineStyle: {
                            color: '#ADD8E6'
                        }
                    },
                    {
                        name: 'Move (%)',
                        type: 'line',
                        yAxisIndex: 0,
                        data: data.map(function (item) {
                            return parseFloat(item.move); 
                        }),
                        lineStyle: {
                            color: 'blue'
                        }
                    },
                    {
                        name: 'Used (GB)',
                        type: 'bar',
                        yAxisIndex: 1,
                        stack: 'storage',
                        data: data.map(function (item) {
                            return parseFloat(item.used); 
                        })
                    },
                    {
                        name: 'Available (GB)',
                        type: 'line',
                        yAxisIndex: 1,
                        stack: 'storage',
                        data: data.map(function (item) {
                            return parseFloat(item.available); 
                        })
                    }
                ]
            };
            
            chart.setOption(options);

            window.addEventListener('resize', function () {
                chart.resize();
            });
        }

        function fetchData(departmentId) {
            $.ajax({
                url: '{{ route('storage.data4') }}', 
                method: 'GET',
                data: { id: departmentId },
                success: function (response) {
                    renderChart(departmentId, response);
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching data:', error);
                }
            });
        }
        
        
        @foreach($data as $department)
            fetchData({{ $department->id }});
        @endforeach
    });
</script>
@endpush

