$(document).ready(function () {
    /** Variables */
    var host = window.location.hostname;
    var port = window.location.port;
    var protocol = window.location.protocol;
    var dyUrl = protocol + '//' + host + (port ? ':' + port : '');
    var LineChartDashboard;
    var DataCacher = [];
    var TotalPage = [];
    var Array5Length = [];
    var PaginationIndex = 0;
    var BtnClick = 0;
    var BtnGlobalClick = 0;
    var activeBtn = 1;
    var BtnPreviousClick = 4;
    var StoreAllPage;
    let checkQuery = window.location.href.split('?')[1]
    let url = window.location.href;
    let params = new URLSearchParams(window.location.search);
    let cateValue = params.get('cate');
    console.log(cateValue)
    if (cateValue === 'google') {
        $('#DashboardLineChartContainer').css({
            'display': 'none',
        })
        $('#DashboardGoogleListContainer').css({
            'display': 'block',
        })
        $('.DisplayChartStatus').css({
            'display': 'none',
        })
        $('#MetaDataSection').css({
            'display': 'none',
        })
    }
    if (cateValue === 'meta') {
        $('#DashboardLineChartContainer').css({
            'display': 'none',
        })
        $('#DashboardGoogleListContainer').css({
            'display': 'none',
        })
        $('.DisplayChartStatus').css({
            'display': 'none',
        })
        $('#MetaDataSection').css({
            'display': 'block',
        })
    }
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
    const LineChartDashboardFunction = (date, LeadMaliyeti, Maliyet, LeadSayisi, LeadSayisiZoho, ZohoMetaFarki) => {
        var ctx = $('#LineChartDashboard');
        if (LineChartDashboard) {
            LineChartDashboard.destroy();
            LineChartDashboard = null;
        }
        setTimeout(() => {
            LineChartDashboard = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: date,
                    datasets: [
                        {
                            label: 'MALIYET',
                            data: Maliyet,
                            borderColor: 'rgba(255, 99, 132, 1)',
                            borderWidth: 2,
                            borderDash: [5, 5], // Dashed line for Product A
                            yAxisID: 'y1'
                        },
                        {
                            label: 'LEAD SAYISI',
                            data: LeadSayisi,
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 3, // Thicker line for Product B
                            yAxisID: 'y2'
                        },
                        {
                            label: 'LEAD MALIYETI (Cost/Lead)',
                            data: LeadMaliyeti,
                            borderColor: 'rgba(255, 206, 86, 1)',
                            borderWidth: 2,
                            borderDash: [1, 1], // Dotted line for Product C
                            yAxisID: 'y3'
                        },
                        {
                            label: 'LEAD SAYISI ZOHO',
                            data: LeadSayisiZoho,
                            borderColor: 'rgba(4, 90, 10, 1)',
                            borderWidth: 2,
                            borderDash: [6, 6], // Dotted line for Product C
                            yAxisID: 'y4'
                        },
                        {
                            label: 'ZOHO META FARKI',
                            data: ZohoMetaFarki,
                            borderColor: 'rgba(231, 117, 63, 4)',
                            borderWidth: 2,
                            borderDash: [7, 7], // Dotted line for Product C
                            yAxisID: 'y5'
                        },
                    ]
                },
                options: {
                    scales: {
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            beginAtZero: true,
                            grid: {
                                drawOnChartArea: false
                            }
                        },
                        y2: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            beginAtZero: true,
                            grid: {
                                drawOnChartArea: false
                            }
                        },
                        y3: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            beginAtZero: true,
                            grid: {
                                drawOnChartArea: false
                            }
                        },
                        y4: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            beginAtZero: true,
                            grid: {
                                drawOnChartArea: false
                            }
                        },
                        y5: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            beginAtZero: true,
                            grid: {
                                drawOnChartArea: false
                            }
                        },
                    }
                }
            });
        }, 100)
    }
    const onSuccessDefault = (res) => {
        LineChartDashboardFunction(
            res.date,
            res.LeadMaliyeti,
            res.Maliyet,
            res.LeadSayisi,
            res.LeadSayisiZoho,
            res.ZohoMetaFarki
        )
    }
    fetchData({
        type: 'GET'
        , url: `${dyUrl}/analytics/dashboard/google`
        , data: {
            startdate: $('#datepicker_start_dashboard').val()
            , enddate: $('#datepicker_end_dashboard').val()
        }
        , error: function (err) {
            console.error('AJAX request failed:', err);
        }
    }, onSuccessDefault);
    const Array5LengthPrepare = (data) => {
        for (i = 1; i <= data; i++) {
            TotalPage.push(i);
        }
        for (i = 0; i <= 4; i++) {
            Array5Length.push(TotalPage[PaginationIndex + i]);
        }
    }
    const onSuccessGetGoogleRecords = (res) => {
        StoreAllPage = res.AllPagesCount
        Array5Length.length = 0
        Array5LengthPrepare(res.AllPagesCount)
        sortPagination(Array5Length)
        $('#RenderElementGoogleDashboard').empty();
        res.Records.data.map((item, index) => {
            $('#RenderElementGoogleDashboard').append
                (`
            <tr>
                <td style="text-align: center;">${item.hesap}</td>
                <td style="text-align: center;">${(parseFloat(item.maliyet)).toFixed(0).toLocaleString()}</td>
                <td style="text-align: center;">${(parseFloat(item.lead_sayisi)).toFixed(0).toLocaleString()}</td>
                <td style="text-align: center;">${(parseFloat(item.lead_maliyeti)).toFixed(0).toLocaleString()}</td>
                <td style="text-align: center;">${item.date}</td>
            </tr>
            `)
        })
    }
    const GetGoogleRecords = (id) => {
        fetchData({
            type: 'GET'
            , url: `${dyUrl}/dashboard/list/google?page=${id}`
            , error: function (err) {
                console.error('AJAX request failed:', err);
            }
        }, onSuccessGetGoogleRecords);
    }
    function generateUniqueString() {
        // Create a timestamp to ensure uniqueness
        const timestamp = new Date().getTime();

        // Create a random number to further ensure uniqueness
        const randomNumber = Math.floor(Math.random() * 1000);

        // Combine the timestamp and random number to create a unique string
        const uniqueString = `unique_${timestamp}_${randomNumber}`;

        return uniqueString;
    }
    // Listener
    $("#datepicker_start_dashboard").datepicker({
        dateFormat: "yy-mm-dd"
        , showButtonPanel: false
    });
    $("#datepicker_end_dashboard").datepicker({
        dateFormat: "yy-mm-dd"
        , showButtonPanel: false
    });
    $("#datepicker_start_dashboard").on('change', function () {
        $("#RefreshBtnDashboard").addClass('active');
    })
    $("#datepicker_end_dashboard").on('change', function () {
        $("#RefreshBtnDashboard").addClass('active');
    })
    $("#CompanyIdDashboard").on('change', function () {
        $("#RefreshBtnDashboard").addClass('active');
    })
    $("#RefreshBtnDashboard").on('click', function () {
        $("#RefreshBtnDashboard").removeClass('active');
    })
    $('#RefreshBtnDashboard').on('click', function () {
        let link;
        $(this).css({
            'display': 'none',
        })
        $('.spinnerLoading').css({
            'display': 'block',
        })
        if ($('#TypeMethodDashboard').val() === 'Google') {
            link = `${dyUrl}/analytics/dashboard/google`
        } else {
            link = `${dyUrl}/analytics/dashboard/meta`
        }
        fetchData({
            type: 'GET'
            , url: link
            , data: {
                startdate: $('#datepicker_start_dashboard').val()
                , enddate: $('#datepicker_end_dashboard').val()
                , company: $('#CompanyIdDashboard').val()
            }
            , error: function (err) {
                console.error('AJAX request failed:', err);
            }
        }, onSuccessDefault);
        setTimeout(() => {
            $(this).css({
                'display': 'block',
            })
            $('.spinnerLoading').css({
                'display': 'none',
            })
        }, 1000)
    })
    $('#google-process').on('click', function () {
        $('#DashboardLineChartContainer').css({
            'display': 'none',
        })
        $('#DashboardGoogleListContainer').css({
            'display': 'block',
        })
        $('.DisplayChartStatus').css({
            'display': 'none',
        })
        $('#MetaDataSection').css({
            'display': 'none',
        })
    })
    $('#meta-proccess').on('click', function () {
        $('#DashboardLineChartContainer').css({
            'display': 'none',
        })
        $('#DashboardGoogleListContainer').css({
            'display': 'none',
        })
        $('.DisplayChartStatus').css({
            'display': 'none',
        })
        $('#MetaDataSection').css({
            'display': 'block',
        })
    })
    $('#chart-process-dashboard').on('click', function () {
        if (checkQuery !== undefined) {
            window.location.replace('/dashboard')
        }

        $('#DashboardLineChartContainer').css({
            'display': 'block',
        })
        $('#DashboardGoogleListContainer').css({
            'display': 'none',
        })
        $('.DisplayChartStatus').css({
            'display': 'block',
        })
        $('#MetaDataSection').css({
            'display': 'none',
        })
    })
    $('#AddGoogle').on('click', function () {
        const uniqueValue = generateUniqueString();
        let IdCounter = 0;
        if (
            $('#FloatingDate').val() &&
            $('#FloatingSelect').val() &&
            $('#FloatingMaliyet').val() &&
            $('#FloatingLeadSayisi').val()) {
            if (DataCacher.push({
                "id": uniqueValue,
                "date": $('#FloatingDate').val(),
                "company": $('#FloatingSelect').val(),
                "maliyet": $('#FloatingMaliyet').val(),
                "leadSayisi": $('#FloatingLeadSayisi').val(),
            })) {
                $('.TableBodyDashboard').empty();
                DataCacher = [...new Set(DataCacher)]
                DataCacher.map((item, index) => {
                    $('.TableBodyDashboard').append(
                        `
                        <tr>
                            <td>${IdCounter += 1}</td>
                            <td>${item.date}</td>
                            <td>${item.company}</td>
                            <td>${item.maliyet}</td>
                            <td>${item.leadSayisi}</td>
                            <td><img class="trash-class" style="cursor:pointer !important;" data-identifier=${item.id} width="20" src="${dyUrl}/img/delete.png"/></td>
                        </tr>
                        `
                    )
                })
            }
        } else {
            $('#DashBoardAlertGoogle').css({
                'display': 'block',
            })
        }
    })
    const onSuccessSyncGoogle = (res) => {
        if (res.status == 'success') {
            Swal.fire({
                title: 'Success!',
                text: 'Your action has been completed.',
                icon: 'success',
                confirmButtonText: 'Great!'
            });
            $('.TableBodyDashboard').empty();
            DataCacher.length = 0;
        } else {
            Swal.fire({
                title: 'Error!',
                text: 'Something went wrong.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
        GetGoogleRecords(1)
    }

    const sortPagination = (data) => {
        $('#googlpaginationdashboard').empty();
        let li = `<li class="page-item previous-pagination" style="cursor:pointer !important;"><a class="page-link">Previous</a></li>`;
        for (let i = 0; i < Array5Length.length; i++) {
            li += `<li data-item="${Array5Length[i]}" data-index="${i == 4 ? true : false}" class="page-item ${Array5Length[i] == activeBtn ? 'active' : ''}" style="cursor:pointer !important;">
                        <a class="page-link" >${Array5Length[i]}</a>
                    </li>`;
        }
        li += `<li class="page-item next-pagination" style="cursor:pointer !important;"><a class="page-link">Next</a></li>`;
        $('#googlpaginationdashboard').append(li);
    }

    $(document).on('click', '.trash-class', function () {
        const identifier = $(this).data('identifier');

        // Use filter to remove the item from DataCacher
        DataCacher = DataCacher.filter(item => item.id !== identifier);

        // Update the table after removing the item
        $('.TableBodyDashboard').empty();
        DataCacher.forEach((item, index) => {
            $('.TableBodyDashboard').append(
                `
                <tr>
                    <td>${index + 1}</td>
                    <td>${item.date}</td>
                    <td>${item.company}</td>
                    <td>${item.maliyet}</td>
                    <td>${item.leadSayisi}</td>
                    <td><img class="trash-class" style="cursor:pointer !important;" data-identifier=${item.id} width="20" src="${dyUrl}/img/delete.png"/></td>
                </tr>
                `
            );
        });
    });
    $('#SyncDataGoogle').on('click', function () {
        fetchData({
            type: 'GET'
            , url: `${dyUrl}/dashboard/store/google`
            , data: { data: DataCacher }
            , error: function (err) {
                console.error('AJAX request failed:', err);
            }
        }, onSuccessSyncGoogle);
    })
    $(document).on('click', '.BtnPaginationButton', function () {
        activeBtn = parseInt($(this).data('item')) + 1;
        BtnStatus = $(this).data('index');
        GetGoogleRecords($(this).data('item'))
    })
    const onSuccessGetGoogleRecordsNext = (res, page) => {
        for (i = 1; i <= res.AllPagesCount; i++) {
            TotalPage.push(i);
        }
        for (i = 0; i <= 4; i++) {
            Array5Length.push(TotalPage[PaginationIndex + i]);
        }
        $('#googlpaginationdashboard').empty();
        let li = `<li class="page-item previous-pagination" style="cursor:pointer !important;"><a class="page-link">Previous</a></li>`;
        for (let i = 0; i < Array5Length.length; i++) {

            li += `<li data-item="${i}" data-index="${i == 4 ? true : false}" class="page-item  ${i + 1 == activeBtn ? 'active' : ''}" style="cursor:pointer !important;">
                        <a class="page-link" >${Array5Length[i]}</a>
                    </li>`;
        }
        li += `<li class="page-item next-pagination" style="cursor:pointer !important;"><a class="page-link">Next</a></li>`;
        $('#googlpaginationdashboard').append(li);
        fetchData({
            type: 'GET'
            , url: `${dyUrl}/dashboard/list/google?page=${page}`
            , error: function (err) {
                console.error('AJAX request failed:', err);
            }
        }, onSuccessGetGoogleRecords);

    }
    const onSuccessGetGooglePreviousRecordsRefresh = (res) => {
        StoreAllPage = res.AllPagesCount
        Array5Length.length = 0
        Array5LengthPrepare(res.AllPagesCount)
        sortPagination(Array5Length)
        $('#RenderElementGoogleDashboard').empty();
        res.Records.data.map((item, index) => {
            $('#RenderElementGoogleDashboard').append
                (`
            <tr>
                <td style="text-align: center;">${item.hesap}</td>
                <td style="text-align: center;">${(parseFloat(item.maliyet)).toFixed(0).toLocaleString()}</td>
                <td style="text-align: center;">${(parseFloat(item.lead_sayisi)).toFixed(0).toLocaleString()}</td>
                <td style="text-align: center;">${(parseFloat(item.lead_maliyeti)).toFixed(0).toLocaleString()}</td>
                <td style="text-align: center;">${item.date}</td>
            </tr>
            `)
        })
    }
    const onSuccessGetGoogleRecordsPrevious = (res, page) => {
        fetchData({
            type: 'GET'
            , url: `${dyUrl}/dashboard/list/google?page=${page}`
            , error: function (err) {
                console.error('AJAX request failed:', err);
            }
        }, onSuccessGetGooglePreviousRecordsRefresh);
    }
    $(document).on('click', '.next-pagination', function () {
        BtnClick += 1;
        BtnGlobalClick += 1;
        if (BtnGlobalClick < 11) {
            if (BtnClick == 4) {
                PaginationIndex = PaginationIndex + 3
                BtnClick = 0;
            }
        }
        activeBtn++
        Array5Length.length = 0;
        TotalPage.length = 0;
        BtnGlobalClick < 11 && fetchData({
            type: 'GET'
            , url: `${dyUrl}/dashboard/list/google?page=${activeBtn}`
            , error: function (err) {
                console.error('AJAX request failed:', err);
            }
        }, function (res) { onSuccessGetGoogleRecordsNext(res, activeBtn) });
        BtnGlobalClick < 11 && GetGoogleRecords(activeBtn)
    })
    $(document).on('click', '.previous-pagination', function () {
        // BtnPreviousClick -= 1;
        // if (BtnPreviousClick == 1) {
        //     PaginationIndex = PaginationIndex - 3
        //     BtnPreviousClick = 4;
        // }
        // if (activeBtn > 1) {
        //     activeBtn--
        // }
        // Array5Length.length = 0;
        // TotalPage.length = 0;

        // fetchData({
        //     type: 'GET'
        //     , url: `${dyUrl}/dashboard/list/google?page=${activeBtn}`
        //     , error: function (err) {
        //         console.error('AJAX request failed:', err);
        //     }
        // }, function (res) {
        //     onSuccessGetGoogleRecordsPrevious(res, activeBtn)
        // });
    })
    // execute functions
    GetGoogleRecords(1)

});