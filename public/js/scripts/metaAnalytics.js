$(document).ready(function () {
    /** Variables */
    var host = window.location.hostname;
    var port = window.location.port;
    var protocol = window.location.protocol;
    var dyUrl = protocol + '//' + host + (port ? ':' + port : '');
    var Chart5Line;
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
    /** Chart */
    const Chart3d = (dates, maliyet, lead_sayisi_zoho, lead_sayisi, Zoho_Meta_Farki, lead_maliyeti) => {
        var ctx = document.getElementById('chart3d').getContext('2d');
        if (Chart5Line) {
            Chart5Line.destroy();
            Chart5Line = null;
        }
        setTimeout(() => {
            Chart5Line = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: dates,
                    datasets: [
                        {
                            label: 'MALIYET',
                            data: maliyet,
                            borderColor: 'rgba(255, 99, 132, 1)',
                            borderWidth: 2,
                            yAxisID: 'y-maliyet',
                        },
                        {
                            label: 'LEAD SAYISI ZOHO',
                            data: lead_sayisi_zoho,
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 2,
                            borderDash: [5, 5], // Makes this line dashed
                            yAxisID: 'y-leadSayisiZoho',
                        },
                        {
                            label: 'LEAD SAYISI',
                            data: lead_sayisi,
                            borderColor: 'rgba(75, 192, 192, 1)',
                            borderWidth: 2,
                            borderDash: [10, 5], // Different dash style
                            yAxisID: 'y-leadSayisi',
                        },
                        {
                            label: 'LEAD MALIYETI (Cost/Lead)',
                            data: lead_maliyeti,
                            borderColor: 'rgba(153, 102, 255, 1)',
                            borderWidth: 2,
                            yAxisID: 'y-leadMaliyeti',
                        },
                        {
                            label: 'ZOHO META FARKI',
                            data: Zoho_Meta_Farki,
                            borderColor: 'rgba(255, 159, 64, 1)',
                            borderWidth: 2,
                            borderDash: [15, 5], // Another different dash style
                            yAxisID: 'y-zohoMetaFarki',
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        'y-maliyet': {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            id: 'y-maliyet',
                            grid: {
                                drawOnChartArea: true, // Only this Y axis will draw grid lines
                            }
                        },
                        'y-leadSayisiZoho': {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            id: 'y-leadSayisiZoho',
                            grid: {
                                drawOnChartArea: false,
                            }
                        },
                        'y-leadSayisi': {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            id: 'y-leadSayisi',
                            grid: {
                                drawOnChartArea: false,
                            }
                        },
                        'y-leadMaliyeti': {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            id: 'y-leadMaliyeti',
                            grid: {
                                drawOnChartArea: false,
                            }
                        },
                        'y-zohoMetaFarki': {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            id: 'y-zohoMetaFarki',
                            grid: {
                                drawOnChartArea: false,
                            }
                        },
                    }
                }
            });

        }, 100)
    }
    /** Functions */
    const onSuccessChartActivator = (response) => {
        Chart3d(
            response.dates,
            response.maliyet,
            response.lead_sayisi_zoho,
            response.lead_sayisi,
            response.Zoho_Meta_Farki,
            response.lead_maliyeti
        )
    }
    const ChartActivator = () => {
        fetchData({
            type: 'GET'
            , url: `${dyUrl}/analytics/meta/chart/filter`
            , data: {
                startdate: $('#datepicker_start').val()
                , enddate: $('#datepicker_end').val(),
                company: $('#company_id').val()
            }
            , error: function (err) {
                console.error('AJAX request failed:', err);
            }
        }, onSuccessChartActivator);
    }
    const onSuccessListsActivator = (response) => {
        const yearCategorization = $('#YearCategorization');
        yearCategorization.empty();

        const accordionWrapper = $('<div class="accordion" id="accordionExample"></div>');

        const accordionItems = response.map((item, index) => {
            const collapseId = `collapse_${index}`;
            const headingId = `heading_${index}`;

            return `
                <div class="accordion-item">
                    <h2 class="accordion-header" id="${headingId}">
                        <button data-year="${item.year}" class="accordion-button collapsed YearButtonForMetaPerMonth" type="button"
                                data-bs-toggle="collapse" data-bs-target="#${collapseId}"
                                aria-expanded="false" aria-controls="${collapseId}">
                            ${item.year}
                        </button>
                    </h2>
                    <div id="${collapseId}" class="accordion-collapse collapse"
                         aria-labelledby="${headingId}" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <ul class="nav nav-tabs nav-tabs-bordered d-flex" id="borderedTabJustified-${item.year}" role="tablist">
                                <!-- Tabs will be inserted here -->
                            </ul>
                            <div class="card">
                            <div class="card-body">
                              <h5 class="card-title">Table with stripped rows</h5>
                          
                              <!-- Table with stripped rows -->
                              <table class="table table-striped">
                                <thead id="TableMeta-${item.year}">
                                  <tr>
                                    <th scope="col">HESAP</th>
                                    <th scope="col">MALIYET</th>
                                    <th scope="col">LEAD SAYISI ZOHO</th>
                                    <th scope="col">LEAD SAYISI</th>
                                    <th scope="col">ZOHO META FARKI</th>
                                    <th scope="col">LEAD MALIYETI (Cost/Lead)</th>
                                    <th scope="col">Date</th>
                                  </tr>
                                </thead>
                                <tbody id="TableMetaRows-${item.year}">
                                  
                                </tbody>
                              </table>
                              <!-- End Table with stripped rows -->
                            </div>
                          </div>
                          
                        </div>
                    </div>
                </div>
            `;
        });

        accordionWrapper.append(accordionItems.join(''));
        yearCategorization.append(accordionWrapper);
    };
    const Lists = () => {
        fetchData({
            type: 'GET'
            , url: `${dyUrl}/analytics/meta/list/filter`
            , data: {
                startdate: $('#datepicker_start').val()
                , enddate: $('#datepicker_end').val(),
                company: $('#company_id').val()
            }
            , error: function (err) {
                console.error('AJAX request failed:', err);
            }
        }, onSuccessListsActivator);
    }
    const onSuccessYearCategorizationForMetaPerMonth = (response) => {
        console.log(response.monthRecords);
        // Make sure to target the correct year when appending tabs
        const selectedYear = $('.YearButtonForMetaPerMonth.active').data('year');
        let tabsHtml = '';
        response.months.forEach((month, index) => {

            // Set the first tab as active and the rest as inactive
            const isActive = index === 0 ? 'active' : '';
            const tabId = `tab-${index}`;
            const targetId = `bordered-justified-${tabId}`;

            tabsHtml += `
                <li class="nav-item flex-fill" role="presentation">
                    <button class="nav-link w-100 btn-getter ${isActive}" data-year=${selectedYear} data-month=${month} id="${tabId}" data-bs-toggle="tab" data-bs-target="#${targetId}" type="button" role="tab" aria-controls="${targetId}" aria-selected="${isActive ? 'true' : 'false'}">${month}</button>
                </li>
            `;
        });


        $(`#borderedTabJustified-${selectedYear}`).empty().append(tabsHtml);
        $(`#TableMetaRows-${selectedYear}`).empty();
        response.monthRecords.map((item, index) => {
            $(`#TableMetaRows-${selectedYear}`).append(`
                <tr>
                    <td>${item.hesap}</td>
                    <td>${(parseFloat(item.maliyet)).toFixed(0).toLocaleString()}</td>
                    <td>${(parseFloat(item.lead_sayisi_zoho)).toFixed(0).toLocaleString()}</td>
                    <td>${(parseFloat(item.lead_sayisi)).toFixed(0).toLocaleString()}</td>
                    <td>${(parseFloat(item.Zoho_Meta_Farki)).toFixed(0).toLocaleString()}</td>
                    <td>${(parseFloat(item.lead_maliyeti)).toFixed(0).toLocaleString()}</td>
                    <td>${item.date}</td>
                </tr>
            `)
        })
        setTimeout(() => {
            $('#TableContainer').css({ 'display': 'block' });
            $('#WaitingLoader').css({ 'display': 'none' });
        }, 2000);
    };
    const updateTableRows = (response) => {
        const selectedYear = $('.YearButtonForMetaPerMonth.active').data('year');
        $(`#TableMetaRows-${selectedYear}`).empty();
        response.monthRecords.map((item, index) => {
            $(`#TableMetaRows-${selectedYear}`).append(`
                <tr>
                    <td>${item.hesap}</td>
                    <td>${(parseFloat(item.maliyet)).toFixed(0).toLocaleString()}</td>
                    <td>${(parseFloat(item.lead_sayisi_zoho)).toFixed(0).toLocaleString()}</td>
                    <td>${(parseFloat(item.lead_sayisi)).toFixed(0).toLocaleString()}</td>
                    <td>${(parseFloat(item.Zoho_Meta_Farki)).toFixed(0).toLocaleString()}</td>
                    <td>${(parseFloat(item.lead_maliyeti)).toFixed(0).toLocaleString()}</td>
                    <td>${item.date}</td>
                </tr>
            `)
        })
    }
    /** Listeners */
    $("#datepicker_start").datepicker({
        dateFormat: "yy-mm-dd"
        , showButtonPanel: false
    });
    $("#datepicker_end").datepicker({
        dateFormat: "yy-mm-dd"
        , showButtonPanel: false
    });
    $("#FilteringChart").on('click', function () {
        $(".ChartDisplay").css({
            'display': 'block',
        })
        $(".TableDisplay").css({
            'display': 'none',
        })
        setTimeout(() => {
            ChartActivator()
        }, 500)

    })
    $("#FilteringTable").on('click', function () {
        $(".ChartDisplay").css({
            'display': 'none',
        })
        $(".TableDisplay").css({
            'display': 'block',
        })
    });
    $("#FilteringChart-btn").on('click', function () {
        $(".ChartDisplay").css({
            'display': 'block',
        })
        $(".TableDisplay").css({
            'display': 'none',
        })
    });
    $(document).on('click', '.YearButtonForMetaPerMonth', function () {
        const year = $(this).data('year');

        // Remove active class from all buttons and then add it to the clicked one
        $('.YearButtonForMetaPerMonth').removeClass('active');
        $(this).addClass('active');

        $('#TableContainer').css({
            'display': 'none',
        });
        $('#WaitingLoader').css({
            'display': 'block',
        });

        fetchData({
            type: 'GET'
            , url: `${dyUrl}/analytics/meta/year/categorization`
            , data: {
                startdate: $('#datepicker_start').val()
                , enddate: $('#datepicker_end').val(),
                year: year // Use the year from the clicked button
            }
            , error: function (err) {
                console.error('AJAX request failed:', err);
            }
        }, onSuccessYearCategorizationForMetaPerMonth);
    });
    $(document).on('click', '.btn-getter', function () {
        fetchData({
            type: 'GET'
            , url: `${dyUrl}/analytics/meta/year/categorization`
            , data: {
                startdate: $('#datepicker_start').val()
                , enddate: $('#datepicker_end').val(),
                year: $(this).data('year'),
                month: $(this).data('month'),
            }
            , error: function (err) {
                console.error('AJAX request failed:', err);
            }
        }, updateTableRows);
    })
    /** execute */
    ChartActivator()
    Lists();
})
