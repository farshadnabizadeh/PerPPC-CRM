@extends('master')
@section('title','dashboard')
@section('body')
<main id="main" class="main">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Şirket Ekle</h5>
                        <form class="row g-3">
                            <div class="col-12 col-xl-5">
                                <div class="form-floating">
                                    <input type="text" id="gettingCompany" class="form-control" id="FloatingCompany"
                                        placeholder="Password">
                                    <label for="FloatingCompany">Company</label>
                                </div>
                            </div>
                            <div class="col-12 col-xl-5">
                                <div class="form-floating mb-3">
                                    <select id="CompanyDisplay" class="form-select" aria-label="Company">

                                    </select>
                                    <label for="FloatingSelect">Company</label>
                                </div>
                            </div>
                            <div class="col-12 col-xl-1">
                                <div class="form-floating" style="height: 100%;">
                                    <div id="AddGoogle">
                                        <img class="AddCompany" style="cursor: pointer;" width="30"
                                            src="{{ asset('img/plus.png') }}" />
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-xl-1">
                                <div class="form-floating" style="height: 100%;">
                                    <div class="icon">
                                        <img id="SyncDataCompany" style="cursor: pointer;" width="55"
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
                                                <th style="text-align:center;" scope="col">Company</th>
                                                <th style="text-align:center;" scope="col">Delete</th>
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
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">id</th>
                                    <th scope="col">Company</th>
                                </tr>
                            </thead>
                            <tbody id="CompanyRecords">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

@endsection
@section('scripts')
<script type="module" src="{{ asset('js/scripts/company.js') }}"></script>
@endsection