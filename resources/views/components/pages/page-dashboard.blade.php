@extends('master')
@section('title','dashboard')
@section('body')
<main id="main" class="main">
    <div class="container-fluid">
        <div class="row">
            <div style="display: none;" id="MetaDataSection" class="col-12" style="width: 100%;">
                <div id="MetaDataAlertDashboard" class="alert alert-danger alert-dismissible" style="display: none;"
                role="alert">
                Inputs Required
                <button type="button" class="btn-close btn-close-Meta"></button>
            </div>
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Meta Inputs</h5>

                    <!-- Floating Labels Form -->
                    <form class="row g-3">
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="MetaFloatingDate" placeholder="Date">
                                <label for="MetaFloatingDate">Date</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating mb-3">
                                <select class="form-select" id="FloatingSelect" aria-label="State">
                                    @foreach ($companies as $company)
                                    <option>{{ $company->company }}</option>
                                    @endforeach
                                </select>
                                <label for="FloatingSelect">Company</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="FloatingMaliyet" placeholder="Maliyet">
                                <label for="FloatingMaliyet">Maliyet</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="FloatingLeadSayisiZoho"
                                placeholder="Lead Sayisi Zoho">
                                <label for="FloatingLeadSayisiZoho">Lead Sayisi Zoho</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="col-md-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="FloatingLeadSayisi"
                                    placeholder="Lead Sayisi">
                                    <label for="FloatingLeadSayisi">Lead Sayisi</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="FloatingZohoMetaFarki"
                                placeholder="Zoho Meta Farki">
                                <label for="FloatingZohoMetaFarki">Zoho Meta Farki</label>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-floating h-100">
                                <div class="d-grid gap-2 h-100">
                                    <button id="AddMetaData" class="btn btn-primary" type="button">Add</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-floating h-100">
                                <div class="d-grid gap-2 h-100">
                                    <button id="server-sync-meta-data" class="btn btn-secondary"
                                    type="button">Sync</button>
                                </div>
                            </div>
                        </div>
                    </form><!-- End floating Labels Form -->

                </div>
                {{-- Find me --}}
                <div class="col-12 alignment-center pb-3">
                    <div class="col-11" id="MetaDataDashboardRender">

                    </div>
                </div>
                <div class="col-12">
                    <div class="card-body">

                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">Company</th>
                                    <th scope="col">Maliyet</th>
                                    <th scope="col">Lead Sayisi Zoho</th>
                                    <th scope="col">Lead Sayisi</th>
                                    <th scope="col">Zoho_Meta_Farki</th>
                                    <th scope="col">Cost / Lead</th>
                                    <th scope="col">Date</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($metaRecords as $item)
                                <tr>
                                    <td>{{ $item->hesap }}</td>
                                    <td>{{ $item->maliyet }}</td>
                                    <td>{{ $item->lead_sayisi_zoho }}</td>
                                    <td>{{ $item->lead_sayisi }}</td>
                                    <td>{{ $item->Zoho_Meta_Farki }}</td>
                                    <td>{{ $item->lead_maliyeti }}</td>
                                    <td>{{ $item->date }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <!-- End Table with stripped rows -->
                        {{ $metaRecords->appends(['cate' => 'meta'])->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12" id="DashboardGoogleListContainer" style="display: none;">
            <div id="DashBoardAlertGoogle"
            class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show"
            style="display: none;" role="alert">
            Oops! , Inputs are Required
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"
            aria-label="Close"></button>
        </div>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Google Inputs</h5>
                <form class="row g-3">
                    <div class="col-12 col-xl-2">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="FloatingDate" placeholder="yyyy-mm-dd">
                            <label for="FloatingDate">Date</label>
                        </div>
                    </div>
                    <div class="col-12 col-xl-4">
                        <div class="form-floating mb-3">
                            <select class="form-select" id="FloatingSelect" aria-label="Company">
                                @foreach ($companies as $company)
                                <option value="{{ $company->company }}">{{ $company->company }}</option>
                                @endforeach
                            </select>
                            <label for="FloatingSelect">Company</label>
                        </div>
                    </div>
                    <div class="col-12 col-xl-2">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="FloatingMaliyet" placeholder="Password">
                            <label for="FloatingMaliyet">Maliyet</label>
                        </div>
                    </div>
                    <div class="col-12 col-xl-2">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="FloatingLeadSayisi"
                            placeholder="Password">
                            <label for="FloatingLeadSayisi">Lead Sayisi</label>
                        </div>
                    </div>
                    <div class="col-12 col-xl-1">
                        <div class="form-floating" style="height: 100%;">
                            <div id="AddGoogle">
                                <img style="cursor: pointer;" width="30" src="{{ asset('img/plus.png') }}" />
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-xl-1">
                        <div class="form-floating" style="height: 100%;">
                            <div class="icon">
                                <img id="SyncDataGoogle" style="cursor: pointer;" width="55"
                                src="{{ asset('img/server.gif') }}" />
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="card-body">
                <div class="col-12">
                    <div class="card py-4">
                        <div class="card-body">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">id</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Company</th>
                                        <th scope="col">Maliyet</th>
                                        <th scope="col">Lead Sayisi</th>

                                    </tr>
                                </thead>
                                <tbody class="TableBodyDashboard">

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="col-12">
                    <div class="card py-4">
                        <div class="card-body">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col" style="text-align: center;">Company</th>
                                        <th scope="col" style="text-align: center;">Maliyet</th>
                                        <th scope="col" style="text-align: center;">Lead Sayisi</th>
                                        <th scope="col" style="text-align: center;">Lead Maliyeti{{ '
                                    (Cost/Lead)' }}</th>
                                    <th scope="col" style="text-align: center;">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($record as $item)
                                <tr>
                                    <td style="text-align: center;">{{ $item->hesap }}</td>
                                    <td style="text-align: center;">{{ number_format((float)$item->maliyet,
                                    0, '.', ',') }}</td>
                                    <td style="text-align: center;">{{
                                        number_format((float)$item->lead_sayisi, 0, '.', ',') }}</td>
                                        <td style="text-align: center;">{{
                                            number_format((float)$item->lead_maliyeti, 0, '.', ',') }}</td>
                                            <td style="text-align: center;">{{ $item->date }}</td>
                                        </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                                <nav aria-label="Page navigation example">
                                    {{ $record->appends(['cate' => 'google'])->links('pagination::bootstrap-4') }}
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12" id="DashboardLineChartContainer">
            <div class="card">
                <div class="card-bod"
                style="display: flex !important;justify-content: center !important;padding:20px 0;">
                <canvas id="LineChartDashboard" class="LineChartDashboardClass"></canvas>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="card" style="height: 94%;">
            <div class="card-body" style="height:100%;">
                <canvas id="eventTriggerChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6 DisplayChartStatus">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Google Data Per Day - {{ 'X (date:day) , Y (leadSayisi)' }} </h5>

                <!-- Area Chart -->
                <div id="areaChart" style="min-height: 400px; user-select: none;" class="echart"
                _echarts_instance_="ec_1704868822701">
                <div
                style="position: relative; width: 439px; height: 400px; padding: 0px; margin: 0px; border-width: 0px; cursor: default;">
                <canvas
                style="position: absolute; left: 0px; top: 0px; width: 439px; height: 400px; user-select: none; padding: 0px; margin: 0px; border-width: 0px;"
                data-zr-dom-id="zr_0" width="439" height="400"></canvas>
                <div
                style="position: absolute !important; visibility: hidden !important; padding: 0px !important; margin: 0px !important; border-width: 0px !important; user-select: none !important; width: 0px !important; height: 0px !important; inset: 0px auto auto 0px !important;">
            </div>
            <div
            style="position: absolute !important; visibility: hidden !important; padding: 0px !important; margin: 0px !important; border-width: 0px !important; user-select: none !important; width: 0px !important; height: 0px !important; inset: 0px 0px auto auto !important;">
        </div>
        <div
        style="position: absolute !important; visibility: hidden !important; padding: 0px !important; margin: 0px !important; border-width: 0px !important; user-select: none !important; width: 0px !important; height: 0px !important; inset: auto auto 0px 0px !important;">
    </div>
    <div
    style="position: absolute !important; visibility: hidden !important; padding: 0px !important; margin: 0px !important; border-width: 0px !important; user-select: none !important; width: 0px !important; height: 0px !important; inset: auto 0px 0px auto !important;">
</div>
</div>
</div>
</div>
</div>
</div>
<div class="col-lg-6 DisplayChartStatus">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Google Data Per Month - {{ 'X (date:month) , Y (leadSayisi)' }}</h5>
            <!-- Bar Chart -->
            <div id="barChart" style="min-height: 400px; user-select: none;" class="echart"
            _echarts_instance_="ec_1704868822702">
            <div
            style="position: relative; width: 439px; height: 400px; padding: 0px; margin: 0px; border-width: 0px; cursor: default;">
            <canvas
            style="position: absolute; left: 0px; top: 0px; width: 439px; height: 400px; user-select: none; padding: 0px; margin: 0px; border-width: 0px;"
            data-zr-dom-id="zr_0" width="439" height="400"></canvas>
            <div
            style="position: absolute !important; visibility: hidden !important; padding: 0px !important; margin: 0px !important; border-width: 0px !important; user-select: none !important; width: 0px !important; height: 0px !important; inset: 0px auto auto 0px !important;">
        </div>
        <div
        style="position: absolute !important; visibility: hidden !important; padding: 0px !important; margin: 0px !important; border-width: 0px !important; user-select: none !important; width: 0px !important; height: 0px !important; inset: 0px 0px auto auto !important;">
    </div>
    <div
    style="position: absolute !important; visibility: hidden !important; padding: 0px !important; margin: 0px !important; border-width: 0px !important; user-select: none !important; width: 0px !important; height: 0px !important; inset: auto auto 0px 0px !important;">
</div>
<div
style="position: absolute !important; visibility: hidden !important; padding: 0px !important; margin: 0px !important; border-width: 0px !important; user-select: none !important; width: 0px !important; height: 0px !important; inset: auto 0px 0px auto !important;">
</div>
</div>
</div>
</div>
</div>
</div>
{{-- Meta Per Day --}}
<div class="col-lg-6 DisplayChartStatus">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Meta Data Per Day - {{ 'X (date:day) , Y (leadSayisi)' }} </h5>

            <!-- Area Chart -->
            <div id="areaChart-meta" style="min-height: 400px; user-select: none;" class="echart"
            _echarts_instance_="ec_1704868822701">
            <div
            style="position: relative; width: 439px; height: 400px; padding: 0px; margin: 0px; border-width: 0px; cursor: default;">
            <canvas
            style="position: absolute; left: 0px; top: 0px; width: 439px; height: 400px; user-select: none; padding: 0px; margin: 0px; border-width: 0px;"
            data-zr-dom-id="zr_0" width="439" height="400"></canvas>
            <div
            style="position: absolute !important; visibility: hidden !important; padding: 0px !important; margin: 0px !important; border-width: 0px !important; user-select: none !important; width: 0px !important; height: 0px !important; inset: 0px auto auto 0px !important;">
        </div>
        <div
        style="position: absolute !important; visibility: hidden !important; padding: 0px !important; margin: 0px !important; border-width: 0px !important; user-select: none !important; width: 0px !important; height: 0px !important; inset: 0px 0px auto auto !important;">
    </div>
    <div
    style="position: absolute !important; visibility: hidden !important; padding: 0px !important; margin: 0px !important; border-width: 0px !important; user-select: none !important; width: 0px !important; height: 0px !important; inset: auto auto 0px 0px !important;">
</div>
<div
style="position: absolute !important; visibility: hidden !important; padding: 0px !important; margin: 0px !important; border-width: 0px !important; user-select: none !important; width: 0px !important; height: 0px !important; inset: auto 0px 0px auto !important;">
</div>
</div>
</div>
</div>
</div>
</div>
<div class="col-lg-6 DisplayChartStatus">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Meta Data Per Month - {{ 'X (date:month) , Y (leadSayisi)' }}</h5>
            <!-- Bar Chart -->
            <div id="barChart-meta" style="min-height: 400px; user-select: none;" class="echart"
            _echarts_instance_="ec_1704868822702">
            <div
            style="position: relative; width: 439px; height: 400px; padding: 0px; margin: 0px; border-width: 0px; cursor: default;">
            <canvas
            style="position: absolute; left: 0px; top: 0px; width: 439px; height: 400px; user-select: none; padding: 0px; margin: 0px; border-width: 0px;"
            data-zr-dom-id="zr_0" width="439" height="400"></canvas>
            <div
            style="position: absolute !important; visibility: hidden !important; padding: 0px !important; margin: 0px !important; border-width: 0px !important; user-select: none !important; width: 0px !important; height: 0px !important; inset: 0px auto auto 0px !important;">
        </div>
        <div
        style="position: absolute !important; visibility: hidden !important; padding: 0px !important; margin: 0px !important; border-width: 0px !important; user-select: none !important; width: 0px !important; height: 0px !important; inset: 0px 0px auto auto !important;">
    </div>
    <div
    style="position: absolute !important; visibility: hidden !important; padding: 0px !important; margin: 0px !important; border-width: 0px !important; user-select: none !important; width: 0px !important; height: 0px !important; inset: auto auto 0px 0px !important;">
</div>
<div
style="position: absolute !important; visibility: hidden !important; padding: 0px !important; margin: 0px !important; border-width: 0px !important; user-select: none !important; width: 0px !important; height: 0px !important; inset: auto 0px 0px auto !important;">
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</main>
@endsection
@section('scripts')
<script>
    const LineChart = () => {
        $.ajax({
            type: 'POST'
            , url: "{{ route('getGPD') }}"
            , success: function (res) {
                echarts.init(document.querySelector("#areaChart")).setOption({
                    xAxis: {
                        type: 'category'
                        , boundaryGap: false
                        , data: res.date
                    }
                    , yAxis: {
                        type: 'value'
                    }
                    , series: [{
                        data: res.leadSayisi
                        , type: 'line'
                        , smooth: true
                        , areaStyle: {}
                    }]
                });
            }
        });

    }
    const BarChart = () => {
        $.ajax({
            type: 'POST'
            , url: "{{ route('getGPD') }}"
            , success: function (res) {
                echarts.init(document.querySelector("#barChart")).setOption({
                    xAxis: {
                        type: 'category'
                        , data: res.month
                    }
                    , yAxis: {
                        type: 'value'
                    }
                    , series: [{
                        data: res.leadCount
                        , type: 'bar'
                    }]
                });
            }
        });
    }
        /* Meta Ajax */
    const LineChartMeta = () => {
        $.ajax({
            type: 'POST'
            , url: "{{ route('getMPD') }}"
            , success: function (res) {
                echarts.init(document.querySelector("#areaChart-meta")).setOption({
                    xAxis: {
                        type: 'category'
                        , boundaryGap: false
                        , data: res.date
                    }
                    , yAxis: {
                        type: 'value'
                    }
                    , series: [{
                        data: res.leadSayisi
                        , type: 'line'
                        , smooth: true
                        , areaStyle: {}
                    }]
                });
            }
        });

    }
    const BarChartMeta = () => {
        $.ajax({
            type: 'POST'
            , url: "{{ route('getMPD') }}"
            , success: function (res) {
                echarts.init(document.querySelector("#barChart-meta")).setOption({
                    xAxis: {
                        type: 'category'
                        , data: res.month
                    }
                    , yAxis: {
                        type: 'value'
                    }
                    , series: [{
                        data: res.leadCount
                        , type: 'bar'
                    }]
                });
            }
        });
    }
    const ProgrammaticEventTriggers = () =>{
        $.ajax({
            type: 'GET'
            , url: "{{ route('ProgrammaticEventTriggers') }}"
            , success: function (res) {
                console.log(res)
                var ctx = $('#eventTriggerChart').get(0).getContext('2d');
                var myChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: res.names,
                        datasets: [{
                            label: 'Leads Total',
                            data: res.counts,
                            backgroundColor: [
                                'rgba(255, 99, 132, 0.2)',
                                'rgba(54, 162, 235, 0.2)',
                                'rgba(255, 206, 86, 0.2)',
                                'rgba(75, 192, 192, 0.2)',
                                'rgba(153, 102, 255, 0.2)',
                                'rgba(255, 159, 64, 0.2)'
                                ],
                            borderColor: [
                                'rgba(255, 99, 132, 1)',
                                'rgba(54, 162, 235, 1)',
                                'rgba(255, 206, 86, 1)',
                                'rgba(75, 192, 192, 1)',
                                'rgba(153, 102, 255, 1)',
                                'rgba(255, 159, 64, 1)'
                                ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
                $('#triggerEventBtn').click(function() {
                    myChart.data.datasets[0].data[0] = Math.floor(Math.random() * 100);
                    myChart.update(); // Reflect changes in the chart
                });
            }
        });
    }
    $(document).ready(function () {
        var canvas = $('#eventTriggerChart');
        var container = canvas.parent(); 
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $('#FloatingDate').datepicker({
            dateFormat: "yy-mm-dd"
            , showButtonPanel: false
        });
        $('#MetaFloatingDate').datepicker({
            dateFormat: "yy-mm-dd"
            , showButtonPanel: false
        })

        canvas.prop('width', container.width()); 
        canvas.prop('height', container.height()); 
        LineChart()
        BarChart()
        ProgrammaticEventTriggers()
            /*--- Meta ---*/
        LineChartMeta()
        BarChartMeta()
        ProgrammaticEventTriggers()
    })
</script>
<script src="{{ asset('js/scripts/MetaData.js') }}"></script>
@endsection