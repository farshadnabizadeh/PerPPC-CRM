@extends('master')
@section('title', 'dashboard')
@section('body')
<main id="main" class="main">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="col-12 row">
                            <div class="col-12 col-lg-3 row">
                                <div class="col-3 alignment"><img class="w-30" src="{{ asset('img/calendar.png') }}" />
                                </div>
                                <div class="col-9"><input type="text" id="datepicker_start" class="form-control text-14"
                                        placeholder="start : yyyy-mm-dd"></div>
                            </div>
                            <div class="col-12 col-lg-3 mt-3 mt-lg-0 row">
                                <div class="col-3 alignment"><img class="w-30" src="{{ asset('img/calendar.png') }}" />
                                </div>
                                <div class="col-9"><input type="text" id="datepicker_end" class="form-control text-14"
                                        placeholder="end : yyyy-mm-dd"></div>
                            </div>
                            <div class="col-12 col-lg-3 mt-3 mt-lg-0 row">
                                <div class="col-3 alignment"><img class="w-30" src="{{ asset('img/company.png') }}" />
                                </div>
                                <div class="col-9">
                                    <select id="company_id" class="form-select">
                                        @foreach ($company as $item)
                                        <option class="text-14" value="{{ $item->company }}">{{ $item->company }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-lg-1 mt-3 mt-lg-0 alignment">
                                <button type="button" id="FilteringChart" class="btn btn-light"><img class="w-30"
                                        src="{{ asset('img/refresh.png') }}" /></button>
                            </div>
                            <div class="col-12 col-lg-1 mt-3 mt-lg-0 alignment">
                                <button type="button" id="FilteringTable" class="btn btn-light"><img class="w-30"
                                        src="{{ asset('img/table.png') }}" /></button>
                            </div>
                            <div class="col-12 col-lg-1 mt-3 mt-lg-0 alignment">
                                <button type="button" id="FilteringChart-btn" class="btn btn-light"><img class="w-30"
                                        src="{{ asset('img/bar-graph.png') }}" /></button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="col-12 alignment ChartDisplay">
                            <canvas class="w-full h-auto" id="chart3d"></canvas>
                        </div>
                        <div class="col-12 TableDisplay hidden">
                            <div class="col-lg-12 mt-5" id="TableContainer">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">Default Accordion</h5>
                                        <!-- Default Accordion -->
                                        <div class="accordion" id="YearCategorization">
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 mt-5 hidden" id="WaitingLoader">
                                <div class="card">
                                    <div class="card-body alignment-center py-5">
                                        <div class="spinner-grow" style="width: 5rem; height: 5rem;" role="status"></div>
                                    </div>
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
<script src="{{ asset('js/scripts/metaAnalytics.js') }}"></script>
@endsection