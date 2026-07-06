@if(auth()->check())
<!-- ======= Header ======= -->
<header id="header" class="header fixed-top d-flex align-items-center">
    <div class="container-fluid">
        <div class="row" style="align-items: center;">
            <div class="col-2">
                <div class="d-flex align-items-center justify-content-between">
                    <a href="{{ route('dashboard') }}" class="logo d-flex align-items-center">
                        <img src="{{ asset('img/renkli.png') }}" alt="">
                    </a>
                    <i class="bi bi-list toggle-sidebar-btn d-block d-xl-none"></i>
                </div>
            </div>

            <div class="col-8 d-none d-lg-block" style="transform:translateX(30px);" class="col-12">
                <div class="col-12 row">
                    @if(request()->path() === 'dashboard')
                    <div class="col-12 col-lg-3 row">
                        <div class="col-3 alignment"><img class="w-30" src="{{ asset('img/calendar.png') }}" />
                        </div>
                        <div class="col-9"><input type="text" id="datepicker_start_dashboard"
                            class="form-control text-14" placeholder="start : yyyy-mm-dd"></div>
                        </div>
                        <div class="col-12 col-lg-3 mt-3 mt-lg-0 row">
                            <div class="col-3 alignment"><img class="w-30" src="{{ asset('img/calendar.png') }}" />
                            </div>
                            <div class="col-9"><input type="text" id="datepicker_end_dashboard" class="form-control text-14"
                                placeholder="end : yyyy-mm-dd"></div>
                            </div>
                            <div class="col-12 col-lg-3 mt-3 mt-lg-0 row">
                                <div class="col-2 alignment"><img class="w-30" src="{{ asset('img/company.png') }}" />
                                </div>
                                <div class="col-10">
                                    <select id="CompanyIdDashboard" class="form-select text-14">
                                        @foreach ($companies as $company)
                                        <option @if($companies[0]->company===$company->company) selected @endif>{{
                                            $company->company }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-2 mt-3 mt-lg-0 row">
                                    <div class="col-10">
                                        <select id="TypeMethodDashboard" class="form-select text-14">
                                            <option><span>Google</span></option>
                                            <option><span>Meta</span></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-1 mt-3 mt-lg-0 row">
                                    <div class="col-12 FClass">
                                        <div class="spinner-grow text-primary spinnerLoading" role="status"></div>
                                        <img id="RefreshBtnDashboard" style="cursor: pointer;" width="25"
                                        src="{{ asset('img/refresh.png') }}" />
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-2 d-none d-lg-block">
                            <nav class="header-nav ms-auto">
                                <ul class="d-flex align-items-center" style="justify-content: end !important;">
                                    @if(request()->path() === 'dashboard')
                                    <li class="nav-item mx-3">
                                        {{-- module place --}}
                                    </li>
                                    <li class="nav-item mx-1 AddIcon">
                                        <img id="meta-proccess" style="cursor: pointer;" width="25" src="{{ asset('img/meta.png') }}" />
                                        <span class="adding-section"><img width="15" src="{{ asset('img/plus33.png') }}"/></span>
                                    </li>
                                    <li class="nav-item mx-3 AddIcon" id="google-process" style="cursor: pointer !important;">
                                        <img width="25" src="{{ asset('img/google-symbol.png') }}" />
                                        <span class="adding-section"><img width="15" src="{{ asset('img/plus33.png') }}"/></span>
                                    </li>
                                    <li class="nav-item mx-3" id="chart-process-dashboard" style="cursor: pointer !important;">
                                        <img width="25" src="{{ asset('img/bar-graph.png') }}" />
                                    </li>
                                    @endif
                                    <li class="nav-item mx-3">
                                        <a href="{{ route('logOut') }}">
                                            <i class="ri ri-logout-circle-r-line" style="font-size: 30px;cursor: pointer;"></i>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>

                    </div>
                </div>
            </header>

            <!-- ======= Sidebar ======= -->

            <aside id="sidebar" class="sidebar">
                <ul class="sidebar-nav" id="sidebar-nav">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->path() == 'dashboard' ? 'ActiveBtn' : 'collapsed' }}"
                            href="{{ route('dashboard') }}">
                            <i class="bi bi-grid"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    @if(auth()->user()->userPermissionsRules[0]->permission_id !== 0 &&
                    auth()->user()->userPermissionsRules[0]->permission_id !== 10)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->path() == 'user/permission/view' ? 'ActiveBtn' : 'collapsed' }}"
                            href="{{ route('userPermission') }}">
                            <i class="bx bx-user-pin"></i>
                            <span>Users Management</span>
                        </a>
                    </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link {{ request()->path() == 'google/month' ? 'ActiveBtn' : 'collapsed' }}"
                            href="{{ route('googlePerMonth') }}">
                            <i class="ri ri-chrome-line"></i>
                            <span>Google Data</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->path() == 'google/day' ? 'ActiveBtn' : 'collapsed' }}"
                            href="{{ route('googlePerDay') }}">
                            <i class="ri ri-chrome-fill"></i>
                            <span>Google Inputs</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->path() == 'meta/month' ? 'ActiveBtn' : 'collapsed' }}"
                            href="{{ route('metaPerMonth') }}">
                            <i class="ri ri-facebook-circle-line"></i>
                            <span>Meta Data</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->path() == 'meta/day' ? 'ActiveBtn' : 'collapsed' }}"
                            href="{{ route('metaPerDay') }}">
                            <i class="ri ri-facebook-circle-fill"></i>
                            <span>Meta Inputs</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->path() == 'company/view' ? 'ActiveBtn' : 'collapsed' }}"
                            href="{{ route('CompanyViwe') }}">
                            <i class="ri ri-building-2-fill"></i>
                            <span>Add Company</span>
                        </a>
                    </li>
                    <li class="nav-item" style="display:none;">
                        <a class="nav-link {{ 
                            request()->path() == 'company/view'
                            || request()->path() == 'lead/view/country'
                            || request()->path() == 'lead/view/language'
                            || request()->path() == 'lead/view/mobile'
                            | request()->path() == 'lead/view/leadsource' 
                            ? 
                            'ActiveBtn' : 'collapsed' }}" data-bs-target="#forms-nav" data-bs-toggle="collapse"  aria-expanded="false">
                            <i class="bi bi-journal-text"></i><span>Leads</span><i class="bi bi-chevron-down ms-auto"></i>
                        </a>
                        <ul id="forms-nav" class="nav-content {{ 
                            request()->path() == 'company/view'
                            || request()->path() == 'lead/view/country'
                            || request()->path() == 'lead/view/language'
                            || request()->path() == 'lead/view/mobile'
                            | request()->path() == 'lead/view/leadsource'  
                            ? 
                            'collapsed' : 'collapse' }}" data-bs-parent="#sidebar-nav" style="">
                            <li>
                                <a href="{{ route('LeadCountry') }}">
                                    <i class="bi bi-circle"></i><span>Country</span>
                                </a>
                            </li>
                            <li>
                               <a href="{{ route('LeadLanguage') }}">
                                  <i class="bi bi-circle"></i><span>Language</span>
                              </a>
                          </li>
                          <li>
                            <a href="{{ route('LeadMobile') }}">
                              <i class="bi bi-circle"></i><span>Mobile</span>
                          </a>
                      </li>
                      <li>
                        <a href="{{ route('LeadSource') }}">
                            <i class="bi bi-circle"></i><span>Lead Source</span>
                        </a>
                    </li>
                    <li style="display:none;">
                        <a href="{{ route('LeadInterest') }}">
                            <i class="bi bi-circle"></i><span>Lead Interest</span>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </aside>
    @endif