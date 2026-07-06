@extends('master')
@section('title','dashboard')
@section('body')
<main id="main" class="main">
    <div class="Locker LockerActive">
        <div class="waiting">
            <div class="waiting-fram">
                <span class="loader"></span>
            </div>
        </div>
    </div>
    <div class="container-fluid" id="page-google-per-month-page">
        <div class="col-12 col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 col-lg-4 row">
                            {{-- datepicker from  --}}
                            <div class="col-12 col-lg-6 mt-3">
                                <div class="col-sm-12 col-lg-12">
                                    <div class="col-12 row datepickerContainer">
                                        <div class="col-3 p-2" style="display: flex;justify-content: center;align-items: center;"><img style="width: 30px;" src="{{asset('img/schedule.png')}}" /></div>
                                        <div class="col-9"><input class="datePickerInput" placeholder="Start" style="width: 100%;height: 100%;display:flex;" type="text" id="datepickerfrom"></div>
                                    </div>
                                </div>
                            </div>
                            {{-- datepicker to  --}}
                            <div class="col-12 col-lg-6 mt-3 mb-3">
                                <div class="col-sm-12 col-lg-12">
                                    <div class="col-12 row datepickerContainer">
                                        <div class="col-3 p-2" style="display: flex;justify-content: center;align-items: center;"><img style="width: 30px;" src="{{asset('img/schedule.png')}}" /></div>
                                        <div class="col-9"><input class="datePickerInput" placeholder="End" style="width: 100%;height: 100%;display:flex;" type="text" id="datepickerto"></div>
                                    </div>
                                </div>
                            </div>
                            {{-- pieChart  --}}
                            <div class="col-12 col-lg-12 mt-5 mb-3">
                                <div id="pieChart" class="echart" style="min-height: 400px; user-select: none; position: relative;">
                                    <div style="position: relative; width: 466px; height: 400px; padding: 0px; margin: 0px; border-width: 0px; cursor: default;">
                                        <canvas style="position: absolute; left: 0px; top: 0px; width: 466px; height: 400px; user-select: none; padding: 0px; margin: 0px; border-width: 0px;" data-zr-dom-id="zr_0" width="466" height="400"></canvas>
                                    </div>
                                    <div class="" style="position: absolute; display: block; border-style: solid; white-space: nowrap; z-index: 9999999; box-shadow: rgba(0, 0, 0, 0.2) 1px 2px 10px; transition: opacity 0.2s cubic-bezier(0.23, 1, 0.32, 1) 0s, visibility 0.2s cubic-bezier(0.23, 1, 0.32, 1) 0s, transform 0.4s cubic-bezier(0.23, 1, 0.32, 1) 0s; background-color: rgb(255, 255, 255); border-width: 1px; border-radius: 4px; color: rgb(102, 102, 102); font: 14px / 21px sans-serif; padding: 10px; top: 0px; left: 0px; transform: translate3d(99px, 167px, 0px); border-color: rgb(84, 112, 198); pointer-events: none; visibility: hidden; opacity: 0;">
                                        <div style="margin: 0px 0 0;line-height:1;">
                                            <div style="font-size:14px;color:#666;font-weight:400;line-height:1;">
                                                Access From
                                            </div>
                                            <div style="margin: 10px 0 0;line-height:1;">
                                                <div style="margin: 0px 0 0;line-height:1;">
                                                    <span style="display:inline-block;margin-right:4px;border-radius:10px;width:10px;height:10px;background-color:#5470c6;"></span>
                                                    <span style="font-size:14px;color:#666;font-weight:400;margin-left:2px">Search Engine</span>
                                                    <span style="float:right;margin-left:20px;font-size:14px;color:#666;font-weight:900">1,048</span>
                                                    <div style="clear:both"></div>
                                                </div>
                                                <div style="clear:both"></div>
                                            </div>
                                            <div style="clear:both"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- 3dChart  --}}
                        <div class="col-12 col-lg-8">
                            <div class="col-12 col-lg-12 mt-3 mb-3">
                                <select id="companySelector" class="form-select">
                                    
                                </select>
                            </div>
                            <canvas id="3dChart" style="width: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">DATA ANALYTICS RESULTS</h5>

                    <!-- Default Accordion -->
                    <div class="accordion" id="accordion-identification">

                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- template engine  --}}
</main>

@endsection
@section('scripts')
<script src="{{ asset('js/scripts/googleAnalytics.js') }}"></script>
@endsection
