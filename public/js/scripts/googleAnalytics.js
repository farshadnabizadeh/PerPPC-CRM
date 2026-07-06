$(document).ready(function () {
    /** Variables */
    var host = window.location.hostname;
    var port = window.location.port;
    var protocol = window.location.protocol;
    var dyUrl = protocol + '//' + host + (port ? ':' + port : '');
    var currentChart;
    var selectedCompany;
    /** Requests and Responses */
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    const fetchData = (config, successCallback) => {
        $.ajax({
            type: config.type
            , url: config.url
            , data: config.data
            , success: successCallback
            , error: config.error || function (err) {
                console.error('AJAX request failed:', err);
            }
        });
    }
    /** DatePickers */
    $("#datepickerfrom").datepicker({
        dateFormat: "yy-mm-dd"
        , showButtonPanel: false
    });
    $("#datepickerto").datepicker({
        dateFormat: "yy-mm-dd"
        , showButtonPanel: false
    });
    /** Functions */
    const chart1 = (date, lead_sayisi, maliyet, lead_maliyeti) => {

        var ctx = $('#3dChart');
        if (currentChart) {
            currentChart.destroy();
            currentChart = null;
        }
        setTimeout(() => {
            // Assuming ctx, date, lead_sayisi, maliyet, and lead_maliyeti are already defined

            currentChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: date,
                    datasets: [{
                        label: 'LEAD SAYISI',
                        data: lead_sayisi,
                        borderColor: 'rgb(255, 99, 132)',
                        borderWidth: 2,
                        yAxisID: 'y1',
                        tension: 0.4, // Smooths out the line
                        pointRadius: 3 // Point size
                    }, {
                        label: 'MALIYET',
                        data: maliyet,
                        borderColor: 'rgb(54, 162, 235)',
                        borderWidth: 2,
                        yAxisID: 'y2',
                        borderDash: [5, 5], // Dashed line
                        tension: 0.4,
                        pointRadius: 3
                    }, {
                        label: 'LEAD MALIYETI (Cost/Lead)',
                        data: lead_maliyeti,
                        borderColor: 'rgb(75, 192, 192)',
                        borderWidth: 2,
                        yAxisID: 'y3',
                        tension: 0.4,
                        pointRadius: 3
                    }]
                },
                options: {
                    scales: {
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            beginAtZero: true,
                            suggestedMin: 50, // Adjust minimum value
                            suggestedMax: 100, // Adjust maximum value
                        },
                        y2: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            beginAtZero: true,
                            grid: {
                                drawOnChartArea: false
                            },
                            suggestedMin: 30,
                            suggestedMax: 70,
                        },
                        y3: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            beginAtZero: true,
                            grid: {
                                drawOnChartArea: false
                            },
                            offset: true,
                            suggestedMin: 10,
                            suggestedMax: 40,
                        }
                    },
                    plugins: {
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        }
                    }
                }
            });

        }, 100);

    }
    const chart2 = (data) => {
        echarts.init(document.querySelector("#pieChart")).setOption({
            title: {
                text: 'Toplam'
                , subtext: ''
                , left: 'center'
            }
            , tooltip: {
                trigger: 'item'
            }
            , legend: {
                orient: 'vertical'
                , left: 'left'
            }
            , series: [{
                name: 'Access From'
                , type: 'pie'
                , radius: '50%'
                , data: data
                , emphasis: {
                    itemStyle: {
                        shadowBlur: 10
                        , shadowOffsetX: 0
                        , shadowColor: 'rgba(0, 0, 0, 0.5)'
                    }
                }
            }]
        });
    }

    function onSuccess(data) {
        chart2(data.data)
        var $accordion = $('#accordion-identification');
        $accordion.empty();
        if (Array.isArray(data.years)) {
            data.years.forEach((item, index) => {
                $accordion.append(
                    `
                    <div class="accordion-item">
                    <h2 class="accordion-header" id="heading${index}">
                        <button class="accordion-button collapsed record-button" type="button"
                                data-year="${item}" data-bs-toggle="collapse" 
                                data-bs-target="#collapse${index}" aria-expanded="false" 
                                aria-controls="collapse${index}">
                            Year : ${item}
                        </button>
                    </h2>
                    <div id="collapse${index}" class="accordion-collapse collapse" 
                         aria-labelledby="heading${index}" data-bs-parent="#accordion-identification">
                         <div class="accordion-body">
                         <div class="card" style="box-shadow:none;">
                             <div class="card-body">
                                 <!-- Navigation Tabs -->
                                 <ul class="nav nav-tabs nav-tabs-bordered d-flex" 
                                     id="months-tab" 
                                     role="tablist">
                                 </ul>
                     
                                 <!-- Tab Content -->
                                 <div class="tab-content pt-2" id="ListsAccordingMonth">
                                     <div class="card">
                                         <div class="card-body">
                                             <h5 class="card-title">Table with stripped rows</h5>
                     
                                             <!-- Table with stripped rows -->
                                             <table class="table table-striped">
                                                 <thead>
                                                     <tr>
                                                        <td>hesap</td>
                                                        <td>maliyet </td>
                                                        <td>lead_sayisi </td>
                                                        <td>lead_maliyeti</td>
                                                        <td>date</td>
                                                     </tr>
                                                 </thead>
                                                 <tbody id="month-lists-tbody">

                                                 </tbody>
                                             </table>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>
                     
                    </div>
                </div>
                
                    `
                );
            });
        }
        fetchData({
            type: 'GET'
            , url: `${dyUrl}/cat/company`
            , data: {
                startdate: $('#datepickerfrom').val()
                , enddate: $('#datepickerto').val(),
                company: $('#companySelector').val(),
            }
            , error: function (err) {
                console.error('AJAX request failed:', err);
            }
        }, onSuccessCompany);
    }

    const onSuccessCategorizationYear = (data) => {
        Waiting()
        chart2(data.data)
        const $monthsTab = $('#accordion-identification #months-tab');
        const $monthListsTbody = $('#accordion-identification #ListsAccordingMonth #month-lists-tbody');
        $monthsTab.empty();
        if (data.months && data.months.length > 0) {
            data.months.forEach((item, index) => {
                const isActive = index === 0; // First item is active
                $monthsTab.append(
                    `
                    <li class="nav-item flex-fill" role="presentation">
                        <button data-year=${data.year} data-month=${item} class="nav-link w-100 change-month ${isActive ? 'active' : ''}" id="month-tab-${index}" 
                                data-bs-toggle="tab" data-bs-target="#bordered-justified-${item}" 
                                type="button" role="tab" aria-controls="${item}" 
                                aria-selected="${isActive}">${item}</button>
                    </li>
                    `
                );
            });
        }
        $monthListsTbody.empty()
        if (data.oldestMonthRecords && data.oldestMonthRecords.length > 0) {
            data.oldestMonthRecords.forEach((item, index) => {
                $monthListsTbody.append(
                    `
                    <tr>
                        <td>${item.hesap}</td>
                        <td>${(parseFloat(item.maliyet)).toFixed(0).toLocaleString()}</td>
                        <td>${(parseFloat(item.lead_sayisi)).toFixed(0).toLocaleString()}</td>
                        <td>${(parseFloat(item.lead_maliyeti)).toFixed(0).toLocaleString()}</td>
                        <td>${item.date}</td>
                    </tr>
                    `
                );
            });
        }
        setTimeout(() => {
            CloseWaiting()
        }, 400)
    }
    const refreshTableYear = (data) => {
        chart2(data.data)
        const $monthListsTbody = $('#accordion-identification #ListsAccordingMonth #month-lists-tbody');
        $monthListsTbody.empty()
        if (data.oldestMonthRecords && data.oldestMonthRecords.length > 0) {
            data.oldestMonthRecords.forEach((item, index) => {
                $monthListsTbody.append(
                    `
                    <tr>
                        <td>${item.hesap}</td>
                        <td>${(parseFloat(item.maliyet)).toFixed(0).toLocaleString()}</td>
                        <td>${(parseFloat(item.lead_sayisi)).toFixed(0).toLocaleString()}</td>
                        <td>${(parseFloat(item.lead_maliyeti)).toFixed(0).toLocaleString()}</td>
                        <td>${item.date}</td>
                    </tr>
                    `
                );
            });
        }
        setTimeout(() => {
            CloseWaiting()
        }, 1000)
    }
    const onSuccessCompany = (response) => {
        $('#companySelector').empty()
        response.categorization !== undefined && response.categorization.map((item) => {
            $('#companySelector').append(
                `
                <option value="${item.company}" ${selectedCompany == item.company ? 'selected' : ''}>${item.company}</option
                `
            )
        })
        chart1(
            response.transformed.date,
            response.transformed.leadSayisiArray,
            response.transformed.maliyet,
            response.transformed.lead_maliyeti
        )
    }
    fetchData({
        type: 'GET'
        , url: `${dyUrl}/analytics/dashboard/google`
        , data: {
            startdate: $('#datepickerfrom').val()
            , enddate: $('#datepickerto').val()
            ,
        }
        , error: function (err) {
            console.error('AJAX request failed:', err);
        }
    }, onSuccess);
    // fetchData({
    //     type: 'GET'
    //     , url: `${dyUrl}/cat/company`
    //     , data: {
    //         startdate: $('#datepickerfrom').val()
    //         , enddate: $('#datepickerto').val()
    //     }
    //     , error: function (err) {
    //         console.error('AJAX request failed:', err);
    //     }
    // }, onSuccessCompany);
    const Waiting = () => {
        $('#page-google-per-month-page').css({
            'display': 'none',
        })
        $('.LockerActive').css({
            'display': 'block'
        })
    }
    const CloseWaiting = () => {
        $('#page-google-per-month-page').css({
            'display': 'block',
        })
        $('.LockerActive').css({
            'display': 'none'
        })
    }
    /** Listeners */
    $('#datepickerfrom , #datepickerto').on('change', function () {
        fetchData({
            type: 'GET'
            , url: `${dyUrl}/analytics/google/month`
            , data: {
                startdate: $('#datepickerfrom').val()
                , enddate: $('#datepickerto').val()
                ,
            }
            , error: function (err) {
                console.error('AJAX request failed:', err);
            }
        }, onSuccess);
        $('#accordion-identification .record-button').click();
    })
    $('#accordion-identification').on('click', '.record-button', function () {
        var year = $(this).data('year');
        fetchData({
            type: 'GET'
            , url: `${dyUrl}/analytics/google/month/cate`
            , data: {
                Year: year,
                startdate: $('#datepickerfrom').val()
                , enddate: $('#datepickerto').val()
            }
            , error: function (err) {
                console.error('AJAX request failed:', err);
            }
        }, onSuccessCategorizationYear);
        // Now you can call getRecords or any other function and pass the year as an argument
    });
    $(document).on('click', '.change-month', function () {
        Waiting()
        fetchData({
            type: 'GET'
            , url: `${dyUrl}/analytics/google/month/cate`
            , data: {
                Year: $(this).data('year'),
                startdate: $('#datepickerfrom').val()
                , enddate: $('#datepickerto').val(),
                Month: $(this).data('month'),
            }
            , error: function (err) {
                console.error('AJAX request failed:', err);
            }
        }, refreshTableYear);
    });
    $(document).on('change', '#companySelector', function () {
        selectedCompany = $(this).val();
        fetchData({
            type: 'GET'
            , url: `${dyUrl}/cat/company`
            , data: {
                startdate: $('#datepickerfrom').val()
                , enddate: $('#datepickerto').val(),
                company: $(this).val(),
            }
            , error: function (err) {
                console.error('AJAX request failed:', err);
            }
        }, onSuccessCompany);
    })
    /** execute functions */
    fetchData({
        type: 'GET'
        , url: `${dyUrl}/analytics/google/month`
        , data: {
            startdate: $('#datepickerfrom').val()
            , enddate: $('#datepickerto').val()
            ,
        }
        , error: function (err) {
            console.error('AJAX request failed:', err);
        }
    }, onSuccess);

})