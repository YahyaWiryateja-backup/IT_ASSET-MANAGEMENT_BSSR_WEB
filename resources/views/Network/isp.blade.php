
@extends('layouts.main')

@section('content')

<div class="content">
    <h2>ISP Performance</h2>
    @auth
        @if (auth()->user()->role === 'admin' || auth()->user()->role === 'staff')
            <div class="container mt-5">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped-bordered" id="isp-table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama ISP</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endauth
    <div class="container mt-5">
        <select id="yearSelector">
        </select>
        <div class="row" id="chartsisp"></div>
    </div>
    <div id="chart" style="height: 400px;"></div>
    <div class="modal fade" id="viewModal" tabindex="-1" role="dialog" aria-labelledby="viewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewModalLabel">ISP Performance Details</h5>
                    <button type="button" class="close" data-dismiss="modal" onclick="closeModal()" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table table-striped-bordered" id="ispperformance-table" style="width:100%" border="2">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ISP</th>
                                <th>Date/Time</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="insertModal" tabindex="-1" role="dialog" aria-labelledby="insertModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="insertModalLabel">Add Performance Network</h5>
                    <button type="button" class="close" data-dismiss="modal" onclick="closeModal()" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="insertForm" method="POST" action="{{ route('isp.store2') }}">
                        @csrf
                        <input type="hidden" id="isp_id" name="isp_id">
                        <div class="form-group">
                            <label for="namaisp" class="col-form-label">Nama Isp</label>
                            <input type="text" class="form-control" id="namaisp" name="namaisp" readonly>
                        </div>
                        <div class="form-group">
                            <label for="datetime">Enter Date and Time</label>
                            <input type="datetime-local" id="datetime" name="datetime" required>
                        </div>
                        <div class="form-group">
                            <label for="status" class="col-form-label">Status</label>
                            <select class="form-control" id="status" name="status" required>
                                <option value="">---Pilih Status---</option>
                                <option value="UP">UP</option>
                                <option value="DOWN">DOWN</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="keterangan" class="col-form-label">Keterangan</label>
                            <input type="keterangan" value="-" class="form-control" id="keterangan" name="keterangan">
                        </div>
                        <button type="submit" class="btn btn-primary" id="simpan">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit ISP Performance</h5>
                    <button type="button1" class="close" data-dismiss="modal" onclick="closeModal()" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editForm" method="POST" action="{{ route('isp.performance.update') }}">
                        @csrf
                        <input type="hidden" id="editId" name="id">
                        <div class="form-group">
                            <label for="editStartDate">Date/Time</label>
                            <input type="datetime-local" id="editStartDate" name="start_date">
                        </div>
                        <div class="form-group">
                            <label for="editStatus">Status</label>
                            <select class="form-control" id="editStatus" name="status" required>
                                <option value="">---Pilih Status---</option>
                                <option value="UP">UP</option>
                                <option value="DOWN">DOWN</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="editKeterangan">Keterangan</label>
                            <textarea class="form-control" id="editKeterangan" name="keterangan"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/echarts/dist/echarts.min.js"></script>

<script>
    $(document).ready(function() {
        fetch_data();
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $("#insertForm").on('submit', function(e){
            e.preventDefault();
            $("#simpan").html('Processing...').attr('disabled','disabled');
            var link = $("#insertForm").attr('action');

            $.ajax({
                url: link,
                type: "POST",
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response){
                    $("#simpan").html('Save').removeAttr('disabled');
                    $('input').val('');
                    $('body').removeClass('modal-open');
                    $('#insertModal').removeClass('show');
                    $('.modal-backdrop').remove();
                    fetch_data();
                    alert("data berhasil disimpan!");
                },
                error: function(response){
                    $("#simpan").html('Save').removeAttr('disabled');
                    alert(response.responseText);
                }
            });
        });

        $('#editForm').on('submit', function(e) {
            e.preventDefault();
            
            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        $('#editModal').modal('hide');
                        $('#ispperformance-table').DataTable().ajax.reload();
                        alert('ISP performance updated successfully');
                    }
                },
                error: function(xhr) {
                    console.log('Error updating data:', xhr.responseText);
                }
            });
        });
        
    });



    function fetch_data() {
        $('#isp-table').DataTable({
            lengthChange: true,
            destroy: true,
            processing: true,
            serverSide: true,
            ajax: "{{ route('isp.data') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', className: "text-center", orderable: false, searchable: false },
                { data: 'isp', name: 'isp' },
                {
                    data: 'action',
                    className: "text-center",
                    orderable: false,
                    searchable: false
                }
            ]
        });
    }


    function fetch_data2(id) {
        $('#ispperformance-table').DataTable({
            lengthChange: true,
            destroy: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('isp.data2') }}",
                type: "GET",
                data: { id: id }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', className: "text-center", orderable: false, searchable: false },
                { data: 'isp', name: 'isp' },
                { data: 'start_date', name: 'start_date' },
                { data: 'status', name: 'status' },
                { data: 'keterangan', name: 'keterangan' }, 
                {
                    data: 'action',
                    className: "text-center",
                    orderable: false,
                    searchable: false
                }                
            ],
        });
    }

    function editIspPerformance(id) {

        $.ajax({
            url: "{{ route('isp.performance.show') }}", 
            type: "GET",
            data: { id: id },
            success: function(response) {
             
                $('#editId').val(response.id);
                $('#editStartDate').val(response.start_date);
                $('#editStatus').val(response.status);
                $('#editKeterangan').val(response.keterangan);
                $('#viewModal').modal('hide');
                $('#editModal').modal('show');
            },
            error: function(xhr) {
                console.log('Error fetching data:', xhr.responseText);
            }
        });
    }

    


    function view(id) {
        $('#viewModal').modal('show');
        fetch_data2(id);
    }

    function addisp(ispId) {
        $.ajax({
            url: '/get-isp/' + ispId, 
            type: 'GET',
            success: function(data) {
                console.log(data); // Debug: Cek data yang diterima
                $('#isp_id').val(data.id);
                $('#namaisp').val(data.isp);
                $('#insertModal').modal('show');
            },
            error: function() {
                alert('Gagal mengambil data ISP');
            }
        });
    }



    

    // document.addEventListener('DOMContentLoaded', function () {
    //     const yearSelector = document.getElementById('yearSelector');

    //     function fetchDataAndRenderCharts(year) {
    //         fetch('isp/chartdata')
    //             .then(response => response.json())
    //             .then(data => {
    //                 console.log(data); 
    //                 const chartsContainer = document.getElementById('chartsisp');
    //                 chartsContainer.innerHTML = '';

    //                 Object.keys(data).forEach((ispName, index) => {
                        
    //                     const chartData = data[ispName].filter(item => new Date(item.down_start_date).getFullYear() === year) || [];
    //                     const monthlyData = Array(12).fill(0);

    //                     chartData.forEach(item => {
    //                         const month = new Date(item.down_start_date).getMonth();
    //                         monthlyData[month] += item.durasi_down_up_hours;
    //                     });

    //                     const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    //                     const availabilityData = months.map((_, i) => {
    //                         const daysInMonth = new Date(year, i + 1, 0).getDate();
    //                         const totalHoursInMonth = daysInMonth * 24;
    //                         const totalDownHours = monthlyData[i];
    //                         const availability = ((totalHoursInMonth - totalDownHours) / totalHoursInMonth) * 100;
    //                         return parseFloat(availability.toFixed(2));
    //                     });

    //                     const initialChartHTML = `
    //                         <div class="col-lg-12">
    //                             <div class="card">
    //                                 <div class="card-body">
    //                                     <div id="initialChart${index}" style="width: 100%; height: 300px;"></div>
    //                                     <button id="backButton${index}" style="display:none;"><-Back</button>
    //                                 </div>
    //                             </div>
    //                         </div>
    //                     `;
    //                     chartsContainer.insertAdjacentHTML('beforeend', initialChartHTML);

    //                     const initialChart = echarts.init(document.getElementById(`initialChart${index}`));
    //                     const backButton = document.getElementById(`backButton${index}`);

    //                     const initialOption = {
    //                         title: {
    //                             text: `${ispName} Monthly Availability`
    //                         },
    //                         tooltip: {},
    //                         xAxis: {
    //                             type: 'category',
    //                             data: months
    //                         },
    //                         yAxis: {
    //                             type: 'value'
    //                         },
    //                         series: [{
    //                             name: 'Availability (%)',
    //                             type: 'bar',
    //                             data: availabilityData,
    //                             label: {
    //                                 show: true,
    //                                 position: 'top',
    //                                 formatter: '{c}%' 
    //                             },
    //                             itemStyle: {
    //                                 color: function(params) {
    //                                     const value = params.data;
    //                                     if (value === 100) {
    //                                         return '#5ce65c';
    //                                     } else if (value < 100 && value >= 95) {
    //                                         return 'orange';
    //                                     } else {
    //                                         return 'red';
    //                                     }
    //                                 }
    //                             }
    //                         }]
    //                     };

    //                     initialChart.setOption(initialOption);

    //                     function attachMonthClickListener() {
    //                         initialChart.on('click', monthClickListener);
    //                     }

    //                     function monthClickListener(params) {
    //                         const clickedMonthIndex = params.dataIndex;
    //                         const selectedData = chartData.filter(item => new Date(item.down_start_date).getMonth() === clickedMonthIndex);

    //                         const weeks = ['Week 1', 'Week 2', 'Week 3', 'Week 4'];
    //                         const weeklyData = Array(4).fill(0);

    //                         selectedData.forEach(item => {
    //                             const week = Math.floor(new Date(item.down_start_date).getDate() / 7);
    //                             weeklyData[week] += item.durasi_down_up_hours;
    //                         });

    //                         const daysInMonth = new Date(year, clickedMonthIndex + 1, 0).getDate();
    //                         const weeklyAvailabilityData = weeks.map((_, i) => {
    //                             const daysInWeek = i === 3 ? daysInMonth - (i * 7) : 7;
    //                             const totalHoursInWeek = daysInWeek * 24;
    //                             const totalDownHours = weeklyData[i];
    //                             const availability = ((totalHoursInWeek - totalDownHours) / totalHoursInWeek) * 100;
    //                             return parseFloat(availability.toFixed(2));
    //                         });

    //                         const weeklyOption = {
    //                             title: {
    //                                 text: `${ispName} Weekly Availability for ${months[clickedMonthIndex]}`
    //                             },
    //                             tooltip: {},
    //                             xAxis: {
    //                                 type: 'category',
    //                                 data: weeks
    //                             },
    //                             yAxis: {
    //                                 type: 'value'
    //                             },
    //                             series: [{
    //                                 name: 'Availability (%)',
    //                                 type: 'bar',
    //                                 data: weeklyAvailabilityData,
    //                                 label: {
    //                                     show: true,
    //                                     position: 'top', 
    //                                     formatter: '{c}%' 
    //                                 },
    //                                 itemStyle: {
    //                                     color: function(params) {
    //                                         const value = params.data;
    //                                         if (value === 100) {
    //                                             return '#5ce65c';
    //                                         } else if (value < 100 && value >= 90) {
    //                                             return 'orange';
    //                                         } else {
    //                                             return 'red';
    //                                         }
    //                                     }
    //                                 }
    //                             }]
    //                         };

    //                         initialChart.setOption(weeklyOption);
    //                         backButton.style.display = 'block';

    //                         initialChart.off('click', monthClickListener);
    //                         initialChart.on('click', function (params) {
    //                             const clickedWeekIndex = params.dataIndex;
    //                             const weekStart = clickedWeekIndex * 7;
    //                             const weekEnd = weekStart + 7;

    //                             const detailedData = selectedData.filter(item => {
    //                                 const date = new Date(item.down_start_date).getDate();
    //                                 return date >= weekStart && date < weekEnd;
    //                             });

    //                             if (detailedData.length === 0) {
    //                                 alert("no data disconnect available");
    //                                 return;
    //                             }

    //                             const detailedOption = {
    //                                 title: {
    //                                     text: `${ispName} Details for ${weeks[clickedWeekIndex]} of ${months[clickedMonthIndex]}`
    //                                 },
    //                                 tooltip: {},
    //                                 legend: {
    //                                     data: ['Durasi (Hours)']
    //                                 },
    //                                 xAxis: {
    //                                     type: 'category',
    //                                     data: detailedData.map(item => item.down_start_date)
    //                                 },
    //                                 yAxis: {
    //                                     type: 'value'
    //                                 },
    //                                 series: [{
    //                                     name: 'Durasi (Hours)',
    //                                     type: 'bar',
    //                                     data: detailedData.map(item => item.durasi_down_up_hours),
    //                                     label: {
    //                                         show: true,
    //                                         position: 'top',
    //                                         formatter: '{c} jam' 
    //                                     },
    //                                     itemStyle: {
    //                                     color: function(params) {
    //                                         const value = params.data;
    //                                         if (value === 100) {
    //                                             return '#5ce65c';
    //                                         } else if (value < 100 && value >= 90) {
    //                                             return 'orange';
    //                                         } else {
    //                                             return 'red';
    //                                         }
    //                                     }
    //                                 }
    //                                 }]
    //                             };

    //                             initialChart.setOption(detailedOption);
    //                             initialChart.off('click');
    //                         });
    //                     }

    //                     attachMonthClickListener();

    //                     backButton.addEventListener('click', function () {
    //                         initialChart.setOption(initialOption);
    //                         backButton.style.display = 'none';
    //                         initialChart.off('click');
    //                         attachMonthClickListener();
    //                     });
    //                 });
    //             });
    //     }
        
    //     fetchDataAndRenderCharts(parseInt(yearSelector.value));

    //     yearSelector.addEventListener('change', function () {
    //         fetchDataAndRenderCharts(parseInt(this.value));
    //     });
    // });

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
        }

        function fetchDataAndRenderCharts(year) {
            fetch('isp/chartdata')
                .then(response => response.json())
                .then(data => {
                    console.log(data); 
                    const chartsContainer = document.getElementById('chartsisp');
                    chartsContainer.innerHTML = '';

                    const ispNames = Object.keys(data);
                    const yearlyAvailabilityData = ispNames.map(ispName => {
                        const yearlyData = data[ispName].filter(item => new Date(item.down_start_date).getFullYear() === year) || [];
                        const totalHoursInYear = 365 * 24;
                        const totalDownHours = yearlyData.reduce((sum, item) => sum + item.durasi_down_up_hours, 0);
                        const availability = ((totalHoursInYear - totalDownHours) / totalHoursInYear) * 100;
                        return parseFloat(availability.toFixed(2));
                    });

                    const chartHTML = `
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <div id="initialChartIsp" style="width: 100%; height: 300px;"></div>
                                    <button id="backButtonIsp" style="display:none;"><-Back</button>
                                </div>
                            </div>
                        </div>
                    `;
                    chartsContainer.insertAdjacentHTML('beforeend', chartHTML);
                    

                    const initialChart = echarts.init(document.getElementById('initialChartIsp'));
                    const backButton = document.getElementById('backButtonIsp');

                    const initialOption = {
                        title: {
                            text: `Yearly ISP Availability (${year})`
                        },
                        tooltip: {},
                        xAxis: {
                            type: 'category',
                            data: ispNames
                        },
                        yAxis: {
                            type: 'value'
                        },
                        series: [{
                            name: 'Availability (%)',
                            type: 'bar',
                            data: yearlyAvailabilityData,
                            label: {
                                show: true,
                                position: 'top',
                                formatter: '{c}%'
                            },
                            itemStyle: {
                                color: function(params) {
                                    const value = params.data;
                                    if (value === 100) {
                                        return '#5ce65c';
                                    } else if (value < 100 && value >= 95) {
                                        return 'orange';
                                    } else {
                                        return 'red';
                                    }
                                }
                            }
                        }]
                    };

                    initialChart.setOption(initialOption);

                    function attachIspClickListener() {
                        initialChart.on('click', ispClickListener);
                    }

                    function ispClickListener(params) {
                        const clickedIspIndex = params.dataIndex;
                        const ispName = ispNames[clickedIspIndex];
                        const chartData = data[ispName].filter(item => new Date(item.down_start_date).getFullYear() === year) || [];
                        const monthlyData = Array(12).fill(0);

                        chartData.forEach(item => {
                            const month = new Date(item.down_start_date).getMonth();
                            monthlyData[month] += item.durasi_down_up_hours;
                        });

                        const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                        const availabilityData = months.map((_, i) => {
                            const daysInMonth = new Date(year, i + 1, 0).getDate();
                            const totalHoursInMonth = daysInMonth * 24;
                            const totalDownHours = monthlyData[i];
                            const availability = ((totalHoursInMonth - totalDownHours) / totalHoursInMonth) * 100;
                            return parseFloat(availability.toFixed(2));
                        });

                        const monthlyOption = {
                            title: {
                                text: `${ispName} Monthly Availability`
                            },
                            tooltip: {},
                            xAxis: {
                                type: 'category',
                                data: months
                            },
                            yAxis: {
                                type: 'value'
                            },
                            series: [{
                                name: 'Availability (%)',
                                type: 'bar',
                                data: availabilityData,
                                label: {
                                    show: true,
                                    position: 'top',
                                    formatter: '{c}%'
                                },
                                itemStyle: {
                                    color: function(params) {
                                        const value = params.data;
                                        if (value === 100) {
                                            return '#5ce65c';
                                        } else if (value < 100 && value >= 95) {
                                            return 'orange';
                                        } else {
                                            return 'red';
                                        }
                                    }
                                }
                            }]
                        };

                        initialChart.setOption(monthlyOption);
                        backButton.style.display = 'block';

                        initialChart.off('click', ispClickListener);
                        initialChart.on('click', monthClickListener);

                        function monthClickListener(params) {
                            const clickedMonthIndex = params.dataIndex;
                            const selectedData = chartData.filter(item => new Date(item.down_start_date).getMonth() === clickedMonthIndex);

                            const weeks = ['Week 1', 'Week 2', 'Week 3', 'Week 4'];
                            const weeklyData = Array(4).fill(0);

                            selectedData.forEach(item => {
                                const week = Math.floor(new Date(item.down_start_date).getDate() / 7);
                                weeklyData[week] += item.durasi_down_up_hours;
                            });

                            const daysInMonth = new Date(year, clickedMonthIndex + 1, 0).getDate();
                            const weeklyAvailabilityData = weeks.map((_, i) => {
                                const daysInWeek = i === 3 ? daysInMonth - (i * 7) : 7;
                                const totalHoursInWeek = daysInWeek * 24;
                                const totalDownHours = weeklyData[i];
                                const availability = ((totalHoursInWeek - totalDownHours) / totalHoursInWeek) * 100;
                                return parseFloat(availability.toFixed(2));
                            });

                            const weeklyOption = {
                                title: {
                                    text: `${ispName} Weekly Availability for ${months[clickedMonthIndex]}`
                                },
                                tooltip: {},
                                xAxis: {
                                    type: 'category',
                                    data: weeks
                                },
                                yAxis: {
                                    type: 'value'
                                },
                                series: [{
                                    name: 'Availability (%)',
                                    type: 'bar',
                                    data: weeklyAvailabilityData,
                                    label: {
                                        show: true,
                                        position: 'top',
                                        formatter: '{c}%'
                                    },
                                    itemStyle: {
                                        color: function(params) {
                                            const value = params.data;
                                            if (value === 100) {
                                                return '#5ce65c';
                                            } else if (value < 100 && value >= 90) {
                                                return 'orange';
                                            } else {
                                                return 'red';
                                            }
                                        }
                                    }
                                }]
                            };

                            initialChart.setOption(weeklyOption);
                            initialChart.off('click', monthClickListener);
                            initialChart.on('click', function (params) {
                                const clickedWeekIndex = params.dataIndex;
                                const weekStart = clickedWeekIndex * 7;
                                const weekEnd = weekStart + 7;

                                const detailedData = selectedData.filter(item => {
                                    const date = new Date(item.down_start_date).getDate();
                                    return date >= weekStart && date < weekEnd;
                                });

                                // if (detailedData.length === 0) {
                                //     alert("No data available");
                                //     return;
                                // }

                                const detailedOption = {
                                    title: {
                                        text: `${ispName} Details for ${weeks[clickedWeekIndex]} of ${months[clickedMonthIndex]}`
                                    },
                                    tooltip: {},
                                    legend: {
                                        data: ['Duration (Hours)']
                                    },
                                    xAxis: {
                                        type: 'category',
                                        data: detailedData.map(item => item.down_start_date)
                                    },
                                    yAxis: {
                                        type: 'value'
                                    },
                                    series: [{
                                        name: 'Duration (Hours)',
                                        type: 'bar',
                                        data: detailedData.map(item => item.durasi_down_up_hours),
                                        label: {
                                            show: true,
                                            position: 'top',
                                            formatter: '{c} hours'
                                        },
                                        itemStyle: {
                                            color: function(params) {
                                                const value = params.data;
                                                if (value === 100) {
                                                    return '#5ce65c';
                                                } else if (value < 100 && value >= 90) {
                                                    return 'orange';
                                                } else {
                                                    return 'red';
                                                }
                                            }
                                        }
                                    }]
                                };

                                initialChart.setOption(detailedOption);
                                initialChart.off('click');
                            });
                        }

                        backButton.addEventListener('click', function () {
                            initialChart.setOption(initialOption);
                            backButton.style.display = 'none';
                            initialChart.off('click', monthClickListener);
                            attachIspClickListener();
                        });
                    }

                    attachIspClickListener();
                })
                .catch(error => {
                    console.error('Error fetching data:', error);
                });

        }

        generateYearOptions();


        const currentYear = new Date().getFullYear();
        yearSelector.value = currentYear;


        fetchDataAndRenderCharts(currentYear);

        yearSelector.addEventListener('change', function () {
        const selectedYear = parseInt(yearSelector.value);
        fetchDataAndRenderCharts(selectedYear);
        });
    });

    function closeModal()
    {
        $('.modal').modal('hide');
    }

    
    function deleteIsp(id) {
        Swal.fire({
            title: "Anda Yakin Ingin Menghapus Isp Log?",
            text: "Menghapus Isp Log Permanen",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: "{{ route('isp.delete') }}",
                    data: {
                        "_token": "{{ csrf_token() }}",
                        iddelete: id
                    },
                    dataType: 'json',
                    success: function(response) {
                        Swal.fire({
                            title: "Deleted!",
                            text: "Isp Log telah terhapus.",
                            icon: "success"
                        }).then(() => {
                            $('#ispperformance-table').DataTable().ajax.reload();
                            // fetch_data2();
                        });
                    },
                    error: function(response) {
                        Swal.fire({
                            title: "Error!",
                            text: "Failed to delete the log.",
                            icon: "error"
                        });
                    }
                });
            }
        });
    }

</script>
@endpush
