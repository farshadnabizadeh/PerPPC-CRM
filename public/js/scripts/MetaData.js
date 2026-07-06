$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    const fetchData = (config, successCallback) => {
        $.ajax({
            type: config.type,
            url: config.url,
            data: config.data,
            success: successCallback,
            error: config.error || function (err) {
                console.error('AJAX request failed:', err);
            }
        });
    };
    // Cache the jQuery selectors
    var $metaDataDashboardRender = $('#MetaDataDashboardRender');
    var $metaFloatingDate = $('#MetaFloatingDate');
    var $floatingSelect = $('#FloatingSelect');
    var $floatingMaliyet = $('#FloatingMaliyet');
    var $floatingLeadSayisiZoho = $('#FloatingLeadSayisiZoho');
    var $floatingLeadSayisi = $('#FloatingLeadSayisi');
    var $floatingZohoMetaFarki = $('#FloatingZohoMetaFarki');

    var dyUrl = window.location.protocol + '//' + window.location.hostname + (window.location.port ? ':' + window.location.port : '');
    var dataCache = [];

    function generateUniqueString() {
        const timestamp = new Date().getTime();
        const randomNumber = Math.floor(Math.random() * 1000);
        return `unique_${timestamp}_${randomNumber}`;
    }

    $('#AddMetaData').on('click', function () {
        $metaDataDashboardRender.empty();
        if (
            $metaFloatingDate.val()
            && $floatingSelect.val()
            && $floatingMaliyet.val()
            && $floatingLeadSayisiZoho.val()
            && $floatingLeadSayisi.val()
            && $floatingZohoMetaFarki.val()
        ) {
            var itemData = {
                id: generateUniqueString(),
                'MetaFloatingDate': $metaFloatingDate.val(),
                'FloatingSelect': $floatingSelect.val(),
                'FloatingMaliyet': $floatingMaliyet.val(),
                'FloatingLeadSayisiZoho': $floatingLeadSayisiZoho.val(),
                'FloatingLeadSayisi': $floatingLeadSayisi.val(),
                'FloatingZohoMetaFarki': $floatingZohoMetaFarki.val(),
            };
            dataCache.push(itemData);
            renderDataCache();

        } else {
            $('#MetaDataAlertDashboard').css('display', 'block')
        }
    });
    $('.btn-close-Meta').on('click', function () {
        $('#MetaDataAlertDashboard').css('display', 'none')
    })
    function renderDataCache() {
        var htmlString = dataCache.map(function (item) {
            return `
            <div class="col-12 row border-style mt-2">
                <div class="col-md-1"><div class="form-floating h-100"><div class="d-grid gap-2 h-100">${item.FloatingSelect}</div></div></div>
                <div class="col-md-1"><div class="form-floating h-100"><div class="d-grid gap-2 h-100">${item.FloatingMaliyet}</div></div></div>
                <div class="col-md-1"><div class="form-floating h-100"><div class="d-grid gap-2 h-100">${item.FloatingLeadSayisiZoho}</div></div></div>
                <div class="col-md-1"><div class="form-floating h-100"><div class="d-grid gap-2 h-100">${item.FloatingLeadSayisi}</div></div></div>
                <div class="col-md-1"><div class="form-floating h-100"><div class="d-grid gap-2 h-100">${item.FloatingZohoMetaFarki}</div></div></div>
                <div class="col-md-1"><div class="form-floating h-100"><div class="d-grid gap-2 h-100">${item.MetaFloatingDate}</div></div></div>
                <div class="col-md-1">
                    <div class="form-floating h-100">
                        <div class="d-grid gap-2 h-100">
                            <img style="cursor:pointer;" data-del="${item.id}" class="remove-del" width="20" src="${dyUrl}/img/delete.png"/>
                        </div>
                    </div>
                </div>
            </div>`;
        }).join('');
        $(document).on('click', '.remove-del', function () {
            var idToRemove = $(this).data('del');
            dataCache = dataCache.filter(item => item.id !== idToRemove);
            renderDataCache(); // Rerender to reflect the removal in the UI
        });
        $metaDataDashboardRender.html(htmlString);
    }
    const onSuccessCompany = (res) => {
        console.log(res)
        Swal.fire({
            title: res.title,
            text: res.text,
            icon: res.icon,
        });
        if (res.title === 'Success!') {
            $('#MetaDataDashboardRender').empty()
            dataCache.length = 0;
            window.location.replace('?' + window.location.href.split('?')[1])
        }
    }
    $('#server-sync-meta-data').on('click', function () {

        fetchData({
            type: 'GET'
            , url: `${dyUrl}/meta/create`
            , data: { data: dataCache }
            , error: function (err) {
                console.error('AJAX request failed:', err);
            }
        }, onSuccessCompany);
    })
});
