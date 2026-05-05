@extends('layouts.main')

@section('content')
<div class="content">
  <div class="row">
    <!-- Left Side: Three Cards in a Row -->
    <div class="col-lg-8">
      <div class="row">
        <div class="col-lg-4 col-md-3 col-sm-6">
          <a href="{{ route('storage.index2') }}" style="text-decoration: none; color: inherit;">
            <div class="card card-stats shadow-lg">
              <div class="card-body">
                <div class="row">
                  <div class="col-5 col-md-4">
                    <div class="icon-big text-center icon-warning">
                      <i class="nc-icon nc-tile-56 text-warning"></i>
                    </div>
                  </div>
                  <div class="col-7 col-md-8">
                    <div class="numbers">
                      <p class="card-category">Capacity</p>
                      <p class="card-title" id="capacity-count">...</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="card-footer">
                <hr>
                <div class="stats">
                  <i class="fa fa-refresh"></i> Last Update
                </div>
              </div>
            </div>
          </a>
        </div>
        
        <div class="col-lg-3 col-md-6 col-sm-6">
          <a href="{{ route('asset.index') }}" style="text-decoration: none; color: inherit;">
            <div class="card card-stats shadow-lg">
              <div class="card-body">
                <div class="row">
                  <div class="col-5 col-md-4">
                    <div class="icon-big text-center icon-warning">
                      <i class="nc-icon nc-vector text-danger"></i>
                    </div>
                  </div>
                  <div class="col-7 col-md-8">
                    <div class="numbers">
                      <p class="card-category">Asset</p>
                      <p class="card-title" id="asset-count">...</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="card-footer">
                <hr>
                <div class="stats">
                  <i class="fa fa-clock-o"></i> Last Update
                </div>
              </div>
            </div>
          </a>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6">
            <a href="{{ route('checklog.index') }}" style="text-decoration: none; color: inherit;">
                <div class="card card-stats shadow-lg">
                    <div class="card-body">
                    <div class="row">
                        <div class="col-5 col-md-4">
                        <div class="icon-big text-center icon-warning">
                            <i class="nc-icon nc-single-02 text-success"></i>
                        </div>
                        </div>
                        <div class="col-7 col-md-8">
                        <div class="numbers">
                            <p class="card-category">Check Log</p>
                            <p class="card-title" id="combined-count">...</p>
                        </div>
                        </div>
                    </div>
                </div>
            </a>
            <div class="card-footer">
              <hr>
              <div class="stats">
                <i class="fa fa-calendar-o"></i> Last Update
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Department Storage Card -->
      <div class="row mt-4">
        <div class="col-lg-10">
          <div class="card shadow-lg">
            <div class="card-header">
              <h5 class="card-title">Department Storage Used</h5>
              <p class="card-category"></p>
            </div>
            <div class="card-body">   
                <div id="storage-chart" style="height: 418px;"></div>
            </div>
            <div class="card-footer">
              <hr>
              <div class="stats">
                <i class="fa fa-history"></i> Updated This Last Month
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-5" style="margin-left: -130px;">
        <!-- Year Selector -->
        <div class="row mb-4">
            <div class="col">
                <select id="yearSelector" class="form-control">

                </select>
            </div>
        </div>
        <div class="row mb-4">
            <a href="{{ route('isp.index') }}" style="text-decoration: none; color: inherit;">
                <div class="col">
                    <div class="card shadow-lg" style="min-height: 100px;">
                        <div class="card-body">
                            <div class="row">
                                <h7 class="card-title">ISP Yearly Availability</h7>
                                <div class="col-lg-4 d-flex flex-column align-items-center">
                                    <div id="gaugeChartIsp0" style="width: 100%; height: 150px; margin: auto;"></div>
                                    <div id="ispName0" class="text-center" style="font-size: 14px; font-weight: bold; margin-top: -20px;"></div>
                                </div>
                                <div class="col-lg-4 d-flex flex-column align-items-center">
                                    <div id="gaugeChartIsp1" style="width: 100%; height: 150px; margin: auto;"></div>
                                    <div id="ispName1" class="text-center" style="font-size: 14px; font-weight: bold; margin-top: -20px;"></div>
                                </div>
                                <div class="col-lg-4 d-flex flex-column align-items-center">
                                    <div id="gaugeChartIsp2" style="width: 100%; height: 150px; margin: auto;"></div>
                                    <div id="ispName2" class="text-center" style="font-size: 14px; font-weight: bold; margin-top: -20px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="row mb-4">
            <div class="col">
                <div class="card shadow-lg" style="min-height: 100px;">
                    <div class="card-body">
                        <div class="row">
                            <h7 class="card-title">Local and CCTV Yearly Availability</h7>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <a href="{{ route('cctv.index') }}" style="text-decoration: none; color: inherit;">
                                    <div id="gaugeChartCCTV" style="width: 100%; height: 150px;"></div>
                                    <div class="text-center"style="font-size: 14px; font-weight: bold;  margin-top: -25px;">CCTV</div>
                                </a>
                            </div>
                            <div class="col-lg-6">
                                <a href="{{ route('local.index') }}" style="text-decoration: none; color: inherit;">
                                    <div id="gaugeChartLocal" style="width: 100%; height: 150px;"></div>
                                    <div class="text-center" style="font-size: 14px; font-weight: bold;  margin-top: -25px;">LOCAL</div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col">
                <div class="card shadow-lg" style="min-height: 100px;">
                    <div class="card-body">
                        <div class="row">
                            <h7 class="card-title">Local and CCTV device location</h7>
                        </div>
                        <div id="device-chart" style="height: 170px; width: 100%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </div>
</div>
<style>
.card:hover {
    transform: scale(1.05);
    transition: all 0.3s ease-in-out;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
}

</style>
@endsection
@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/echarts/dist/echarts.min.js"></script>
<script>
$(document).ready(function() {
  $.ajax({
      url: "{{ route('asset.count') }}",
      method: 'GET',
      success: function(response) {
          $('#asset-count').text(response.total_assets);
      },
      error: function() {
          $('#asset-count').text('Error loading data');
      }
  });


  $.ajax({
      url: "{{ route('storage.count') }}",
      method: 'GET',
      success: function(response) {
          $('#capacity-count').text(response.total_capacity + ' ' + 'GB');
      },
      error: function() {
          $('#capacity-count').text('Error loading data');
      }
  });

  $.ajax({
    url: '/api/combined-count',
    method: 'GET',
    success: function(data) {
        $('#combined-count').text(data.combinedCount);
    },
    error: function(xhr, status, error) {
            console.error('Error fetching data:', error);
        }
    });
});


document.addEventListener('DOMContentLoaded', function () {

    var chart = echarts.init(document.getElementById('storage-chart'));


    fetch('/storage-chart')
        .then(response => response.json())
        .then(data => {
       
            const departments = [...new Set(data.map(item => item.departemen))];
            const monthYearSet = [...new Set(data.map(item => item.month_year))].sort();
            
            const seriesData = departments.map(department => {
                return {
                    name: department,
                    type: 'line',
                    connectNulls: true,  
                    data: monthYearSet.map(monthYear => {
                        const entry = data.find(item => item.departemen === department && item.month_year === monthYear);
                        return entry ? entry.used : null; 
                    }),
                    symbol: 'circle',  
                    symbolSize: 6      
                };
            });

   
            const option = {
                tooltip: {
                    trigger: 'axis',
                    formatter: function (params) {
                 
                        let tooltipData = params.map(param => ({
                            name: param.seriesName,
                            value: param.value,
                            color: param.color
                        }));
                        
                     
                        tooltipData = tooltipData.sort((a, b) => b.value - a.value);

                      
                        let tooltipHtml = '<div>';
                        tooltipData.forEach(dataPoint => {
                            tooltipHtml += `<div><span style="color: ${dataPoint.color};">●</span> <strong>${dataPoint.name}</strong>: ${dataPoint.value}</div>`;
                        });
                        tooltipHtml += '</div>';

                        return tooltipHtml;
                    }
                },
                legend: {
                    data: departments,
                    top: 'bottom',  
                    itemWidth: 10,  
                    textStyle: {
                        fontSize: 10 
                    }
                },
                grid: {
                    left: '10%',
                    right: '10%',
                    bottom: '25%'  
                },
                xAxis: {
                    type: 'category',
                    boundaryGap: false,
                    data: monthYearSet
                },
                yAxis: {
                    type: 'value'
                },
                series: seriesData
            };

            chart.setOption(option);
        })
        .catch(error => console.error('Error fetching data:', error));
});





document.addEventListener('DOMContentLoaded', function () {
    const yearSelector = document.getElementById('yearSelector');
    
    function generateYearOptions() {
        const currentYear = new Date().getFullYear();
        const endYear = 2050;
        for (let year = currentYear; year <= endYear; year++) {
            const option = document.createElement('option');
            option.value = year;
            option.textContent = year;
            yearSelector.appendChild(option);
        }
        yearSelector.value = currentYear; // Set current year as default selected year
    }

    function getGaugeColor(availability) {
        if (availability < 95) {
            return 'red';  // Red for availability below 95%
        } else if (availability < 100) {
            return 'orange';  // Orange for availability below 100%
        } else {
            return '#91c7ae';  // Default green color for 100% or above
        }
    }

    function fetchAndRenderISPData(year) {
        fetch('isp/chartdata')
            .then(response => response.json())
            .then(data => {
                console.log('ISP Data:', data); // Debugging line
                const ispNames = Object.keys(data);

                ispNames.forEach((ispName, index) => {
                    const chartElement = document.getElementById(`gaugeChartIsp${index}`);
                    const nameElement = document.getElementById(`ispName${index}`);
                    if (chartElement && nameElement) {
                        const yearlyData = data[ispName].filter(item => new Date(item.down_start_date).getFullYear() === year) || [];
                        const totalHoursInYear = 365 * 24;
                        const totalDownHours = yearlyData.reduce((sum, item) => sum + item.durasi_down_up_hours, 0);
                        const availability = ((totalHoursInYear - totalDownHours) / totalHoursInYear) * 100;

                        const gaugeChart = echarts.init(chartElement);
                        const gaugeOption = {
                            series: [
                                {
                                    type: 'gauge',
                                    progress: {
                                        show: true,
                                        width: 5
                                    },
                                    axisLine: {
                                        lineStyle: {
                                            width: 2
                                        }
                                    },
                                    axisTick: {
                                        show: false
                                    },
                                    splitLine: {
                                        length: 2,
                                        lineStyle: {
                                            width: 2,
                                            color: '#999'
                                        }
                                    },
                                    axisLabel: {
                                        distance: 5,
                                        color: '#999',
                                        fontSize: 8
                                    },
                                    anchor: {
                                        show: true,
                                        showAbove: true,
                                        size: 10,
                                        itemStyle: {
                                            borderWidth: 5
                                        }
                                    },
                                    title: {
                                        show: false
                                    },
                                    detail: {
                                        valueAnimation: true,
                                        fontSize: 12,
                                        offsetCenter: [0, '90%'],
                                        formatter: '{value}%',
                                    },
                                    itemStyle: {
                                        color: getGaugeColor(availability)  // Set color based on availability
                                    },
                                    data: [
                                        {
                                            value: parseFloat(availability.toFixed(2))
                                        }
                                    ]
                                }
                            ]
                        };

                        gaugeChart.clear();
                        gaugeChart.setOption(gaugeOption, { notMerge: false, silent: false });
                        nameElement.textContent = ispName;
                    }
                });
            })
            .catch(error => console.error('Error fetching ISP data:', error));
    }

    function fetchAndRenderCCTVData(year) {
        fetch('cctv/chartdata')
            .then(response => response.json())
            .then(data => {
                console.log('CCTV Data:', data); // Debugging line
                const ispNames = Object.keys(data);
                const yearlyAvailabilityData = ispNames.map(ispName => {
                    const yearlyData = data[ispName].filter(item => new Date(item.down_start_date).getFullYear() === year) || [];
                    const totalHoursInYear = 365 * 24;
                    const totalDownHours = yearlyData.reduce((sum, item) => sum + item.durasi_down_up_hours, 0);
                    const availability = ((totalHoursInYear - totalDownHours) / totalHoursInYear) * 100;
                    return parseFloat(availability.toFixed(2));
                });

                const averageAvailability = (yearlyAvailabilityData.reduce((sum, value) => sum + value, 0) / ispNames.length).toFixed(2);
                const option = {
                    series: [
                        {
                            type: 'gauge',
                            center: ['50%', '60%'],
                            startAngle: 200,
                            endAngle: -20,
                            min: 0,
                            max: 100,
                            splitNumber: 10,
                            itemStyle: {
                                color: getGaugeColor(averageAvailability)
                            },
                            progress: {
                                show: true,
                                width: 15
                            },
                            pointer: {
                                show: false
                            },
                            axisLine: {
                                lineStyle: {
                                    width: 15
                                }
                            },
                            axisTick: {
                                distance: -26,
                                splitNumber: 5,
                                lineStyle: {
                                    width: 2,
                                    color: '#999'
                                }
                            },
                            splitLine: {
                                distance: -30,
                                length: 8,
                                lineStyle: {
                                    width: 3,
                                    color: '#999'
                                }
                            },
                            axisLabel: {
                                distance: -9,
                                color: '#999',
                                fontSize: 9
                            },
                            anchor: {
                                show: false
                            },
                            title: {
                                show: false
                            },
                            detail: {
                                valueAnimation: true,
                                width: '60%',
                                lineHeight: 40,
                                borderRadius: 8,
                                offsetCenter: [0, '-15%'],
                                fontSize: 17,
                                fontWeight: 'bolder',
                                formatter: '{value} %',
                                color: 'inherit'
                            },
                            data: [
                                {
                                    value: averageAvailability
                                }
                            ]
                        },
                        {
                            type: 'gauge',
                            center: ['50%', '60%'],
                            startAngle: 200,
                            endAngle: -20,
                            min: 0,
                            max: 100,
                            itemStyle: {
                                color: getGaugeColor(averageAvailability)
                            },
                            progress: {
                                show: true,
                                width: 8
                            },
                            pointer: {
                                show: false
                            },
                            axisLine: {
                                show: false
                            },
                            axisTick: {
                                show: false
                            },
                            splitLine: {
                                show: false
                            },
                            axisLabel: {
                                show: false
                            },
                            detail: {
                                show: false
                            },
                            data: [
                                {
                                    value: averageAvailability
                                }
                            ]
                        }
                    ]
                };

                const gaugeChart = echarts.init(document.getElementById('gaugeChartCCTV'));
                gaugeChart.clear();
                gaugeChart.setOption(option, { notMerge: false, silent: false });
            })
            .catch(error => console.error('Error fetching CCTV data:', error));
    }

    function fetchAndRenderLocalData(year) {
        fetch('local/chartdata')
            .then(response => response.json())
            .then(data => {
                console.log('Local Data:', data); // Debugging line
                const ispNames = Object.keys(data);
                const yearlyAvailabilityData = ispNames.map(ispName => {
                    const yearlyData = data[ispName].filter(item => new Date(item.down_start_date).getFullYear() === year) || [];
                    const totalHoursInYear = 365 * 24;
                    const totalDownHours = yearlyData.reduce((sum, item) => sum + item.durasi_down_up_hours, 0);
                    const availability = ((totalHoursInYear - totalDownHours) / totalHoursInYear) * 100;
                    return parseFloat(availability.toFixed(2));
                });

                const averageAvailability = (yearlyAvailabilityData.reduce((sum, value) => sum + value, 0) / ispNames.length).toFixed(2);
                const option = {
                    series: [
                        {
                            type: 'gauge',
                            center: ['50%', '60%'],
                            startAngle: 200,
                            endAngle: -20,
                            min: 0,
                            max: 100,
                            splitNumber: 10,
                            itemStyle: {
                                color: getGaugeColor(averageAvailability)
                            },
                            progress: {
                                show: true,
                                width: 15
                            },
                            pointer: {
                                show: false
                            },
                            axisLine: {
                                lineStyle: {
                                    width: 15
                                }
                            },
                            axisTick: {
                                distance: -26,
                                splitNumber: 5,
                                lineStyle: {
                                    width: 2,
                                    color: '#999'
                                }
                            },
                            splitLine: {
                                distance: -30,
                                length: 8,
                                lineStyle: {
                                    width: 3,
                                    color: '#999'
                                }
                            },
                            axisLabel: {
                                distance: -9,
                                color: '#999',
                                fontSize: 9
                            },
                            anchor: {
                                show: false
                            },
                            title: {
                                show: false
                            },
                            detail: {
                                valueAnimation: true,
                                width: '60%',
                                lineHeight: 40,
                                borderRadius: 8,
                                offsetCenter: [0, '-15%'],
                                fontSize: 17,
                                fontWeight: 'bolder',
                                formatter: '{value} %',
                                color: 'inherit'
                            },
                            data: [
                                {
                                    value: averageAvailability
                                }
                            ]
                        },
                        {
                            type: 'gauge',
                            center: ['50%', '60%'],
                            startAngle: 200,
                            endAngle: -20,
                            min: 0,
                            max: 100,
                            itemStyle: {
                                color: getGaugeColor(averageAvailability)
                            },
                            progress: {
                                show: true,
                                width: 8
                            },
                            pointer: {
                                show: false
                            },
                            axisLine: {
                                show: false
                            },
                            axisTick: {
                                show: false
                            },
                            splitLine: {
                                show: false
                            },
                            axisLabel: {
                                show: false
                            },
                            detail: {
                                show: false
                            },
                            data: [
                                {
                                    value: averageAvailability
                                }
                            ]
                        }
                    ]
                };

                const gaugeChart = echarts.init(document.getElementById('gaugeChartLocal'));
                gaugeChart.clear();
                gaugeChart.setOption(option, { notMerge: false, silent: false });
            })
            .catch(error => console.error('Error fetching Local data:', error));
    }

    generateYearOptions();

    // Call rendering functions after yearSelector has a value
    const initialYear = parseInt(yearSelector.value);
    fetchAndRenderISPData(initialYear);
    fetchAndRenderCCTVData(initialYear);
    fetchAndRenderLocalData(initialYear);

    yearSelector.addEventListener('change', function () {
        const selectedYear = parseInt(this.value);
        fetchAndRenderISPData(selectedYear);
        fetchAndRenderCCTVData(selectedYear);
        fetchAndRenderLocalData(selectedYear);
    });
});




const data = @json($deviceCounts);
const barData = data.map(item => item.count);
const locations = data.map(item => item.lokasi);

const option = {
    xAxis: {
        max: 'dataMax',
        type: 'value',
        axisLabel: {
            formatter: '{value}'
        }
    },
    yAxis: {
        type: 'category',
        data: locations, 
        inverse: true,
        axisLabel: {
            formatter: function(value) {
                return value; 
            },
            textStyle: {
                fontSize: 12, 
                color: '#000' 
            }
        },
        nameGap: 30 
    },
    series: [
        {
            realtimeSort: true,
            name: 'Devices',
            type: 'bar',
            data: barData,
            label: {
                show: true,
                position: 'right',
                valueAnimation: true,
                formatter: '{c}' 
            },
            itemStyle: {
                color: '#3398DB'
            }
        },
    ],
    legend: {
        show: true
    },
    animationDuration: 2000, 
    animationDurationUpdate: 1000, 
    animationEasing: 'linear', 
    animationEasingUpdate: 'linear' 
};

const myChart = echarts.init(document.getElementById('device-chart'));
myChart.setOption(option);
</script>
@endpush




