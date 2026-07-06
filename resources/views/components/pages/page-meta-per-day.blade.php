@extends('master')
@section('title','dashboard')
@section('body')
<main id="main" class="main">
    <section class="section">
        <div class="row">
            @if(auth()->user()->userPermissionsRules[0]->permission_id !== 0)
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Meta Inputs</h5>
                        <!-- General Form Elements -->
                        <div class="col-lg-12 googlePerMonthAlert" style="display: none;">
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <h4 class="alert-heading">Errors Report</h4>
                                <hr>
                                <ol class="col-lg-12" id="errorList"></ol>
                                <button type="button" class="btn-close"></button>
                            </div>
                        </div>
                        {{-- find me --}}
                        <form id="googlepermonthform">
                            <div class="row mb-3">
                                <label for="inputDate" class="col-sm-2 col-form-label">Date</label>
                                <div class="col-sm-10">
                                    <input type="text" placeholder="yyyy-mm-dd" name="date" id="date-mpd"
                                        class="form-control">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">Hesap</label>
                                <div class="col-sm-10">
                                    <select name="hesap" class="form-select" aria-label="Default select example">
                                        @foreach ($data as $item)
                                        <option>{{ $item->company }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">{{ 'maliyet(TL)' }}</label>
                                <div class="col-sm-10">
                                    <input type="text" id="harcama_turk_lirasi__gpm" name="maliyet"
                                        class="form-control">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputNumber" class="col-sm-2 col-form-label">{{ 'Lead Sayısı (Zoho)'
                                    }}</label>
                                <div class="col-sm-10">
                                    <input type="text" id="lead_sayisi__gpm" name="lead_sayisi_zoho"
                                        class="form-control">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputNumber" class="col-sm-2 col-form-label">{{ 'Lead Sayısı' }}</label>
                                <div class="col-sm-10">
                                    <input type="text" name="lead_sayisi" class="form-control">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputNumber" class="col-sm-2 col-form-label">{{ 'Zoho-Meta Farkı' }}</label>
                                <div class="col-sm-10">
                                    <input type="text" name="Zoho_Meta_Farki" class="form-control">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label"></label>
                                <div class="col-sm-10">
                                    <button type="button" id="saveForm" class="btn btn-primary">Save Form
                                    </button>
                                    <button id="proccessing-btn" class="btn btn-primary" type="button"
                                        style="display: none;" disabled="">
                                        <span class="spinner-grow spinner-grow-sm" role="status"
                                            aria-hidden="true"></span>
                                        <span class="visually-hidden">Loading...</span>
                                    </button>
                                </div>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
            @endif
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Meta Data</h5>
                        <!-- Table with stripped rows -->
                        <div class="datatable-wrapper datatable-loading no-footer sortable searchable fixed-columns">
                            <div class="datatable-top">
                                {{-- <div class="datatable-search">
                                    <input class="datatable-input" placeholder="Search..." type="search"
                                        title="Search within table">
                                </div> --}}
                            </div>
                            <div class="datatable-container" style="overflow-x: auto !important;">
                                <table id="googlePerMonth" class="table datatable datatable-table">
                                    <thead>
                                        <tr>
                                            <th data-sortable="true" style="width: 12.331887201735356%;">
                                                <button class="">
                                                    <b>Hesap</b>
                                                </button>
                                            </th>
                                            <th data-sortable="true" style="width: 16.067245119305856%;">
                                                <button class="">
                                                    {{ 'maliyet (TL)' }}
                                                </button>
                                            </th>
                                            <th data-sortable="true" style="width: 16.594360086767896%;">
                                                <button class="">
                                                    {{ 'Lead Sayısı (Zoho)' }}
                                                </button>
                                            </th>
                                            <th data-sortable="true" style="width: 10.594360086767896%;">
                                                <button class="">
                                                    {{ 'Lead Sayısı' }}
                                                </button>
                                            </th>
                                            <th data-sortable="true" style="width: 16.594360086767896%;">
                                                <button class="">
                                                    Zoho-Meta Farkı
                                                </button>
                                            </th>
                                            <th data-sortable="true" style="width: 10.594360086767896%;">
                                                <button class="">
                                                    Lead Maliyeti{{ ' (Cost/Lead)' }}
                                                </button>
                                            </th>
                                            <th data-sortable="true" style="width: 16.594360086767896%;">
                                                <button class="">
                                                    Date
                                                </button>
                                            </th>
                                            @if(auth()->user()->userPermissionsRules[0]->permission_id !== 0)
                                            <th data-sortable="true" style="width: 10.594360086767896%;">
                                                <button class="">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            </th>
                                            <th data-sortable="true" style="width: 10.594360086767896%;">
                                                <button class="">
                                                    <i class="ri ri-edit-box-line"></i>
                                                </button>
                                            </th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                            <div class="datatable-bottom">
                                <div class="datatable-info"></div>
                                <nav class="datatable-pagination">
                                    <ul class="datatable-pagination-list">

                                    </ul>
                                </nav>
                            </div>
                        </div>
                        <!-- End Table with stripped rows -->

                    </div>
                </div>

            </div>
        </div>
    </section>
    <div class="modal fade show bg-shadow" id="modal-metaperday" tabindex="-1" style="display: hidden;"
        aria-modal="true" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"> Formunu güncelle</h5>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            {{-- find me --}}
                            <form id="metaperdayform">
                                <div class="row mb-3">
                                    <label for="inputDate" class="col-sm-5 col-form-label">Date</label>
                                    <div class="col-sm-7">
                                        <input type="text" placeholder="yyyy-mm-dd" name="date" id="date-mpd-meta"
                                            class="form-control">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputText" class="col-sm-5 col-form-label">Hesap</label>
                                    <div class="col-sm-7">
                                        <select id="hesap-mpd" name="hesap" class="form-select"
                                            aria-label="Default select example">
                                            @foreach ($data as $item)
                                            <option>{{ $item->company }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputText" class="col-sm-5 col-form-label">{{ 'maliyet(TL)' }}</label>
                                    <div class="col-sm-7">
                                        <input type="text" id="maliyet-mpd" name="maliyet" class="form-control">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputNumber" class="col-sm-5 col-form-label">{{ 'Lead Sayısı (Zoho)'
                                        }}</label>
                                    <div class="col-sm-7">
                                        <input type="text" id="lead_sayisi_zoho-mpd" name="lead_sayisi_zoho"
                                            class="form-control">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputNumber" class="col-sm-5 col-form-label">{{ 'Lead Sayısı' }}</label>
                                    <div class="col-sm-7">
                                        <input type="text" id="lead_sayisi-mpd" name="lead_sayisi" class="form-control">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputNumber" class="col-sm-5 col-form-label">{{ 'Zoho-Meta Farkı'
                                        }}</label>
                                    <div class="col-sm-7">
                                        <input type="text" id="Zoho_Meta_Farki-mpd" name="Zoho_Meta_Farki"
                                            class="form-control">
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="close-btn" data-bs-dismiss="modal">Close
                    </button>
                    <button type="button" class="btn btn-primary" id="SaveMetaPerDay">Save changes</button>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
@section('scripts')
<script>
    $(document).ready(function () {
            var pagination_index = 20;
            var getId = null
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $('#close-btn').on('click', function () {
                $('#modal-metaperday').hide();
            })
            $("#date-mpd").datepicker({
                dateFormat: "yy-mm-dd"
                , showButtonPanel: false
            });
            $("#date-mpd-meta").datepicker({
                dateFormat: "yy-mm-dd"
                , showButtonPanel: false
            })
            function getGooglePerMonth(id) {
                $.ajax({
                    type: 'POST'
                    , url: "{{ route('getMetaPerDay')}}"
                    , data: {
                        id: id
                    }
                    , dataType: 'json'
                    , success: handleGooglePerMonthSuccess
                    , error: handleAjaxError
                });
            }

            getGooglePerMonth(5);

            $('#saveForm').click(function () {
                showLoadingIcon();

                var formData = $('#googlepermonthform').serialize();

                $.ajax({
                    type: 'POST'
                    , url: "{{ route('createMetaPerDay') }}"
                    , data: formData
                    , success: handleAjaxSuccess
                    , error: handleAjaxError
                });
            });

            $('.btn-close').on('click', function () {
                $('.googlePerMonthAlert').fadeOut(500);
            });

            function showLoadingIcon() {
                $('#proccessing-btn').show();
                $('#saveForm').hide();
            }

            function hideLoadingIcon() {
                $('#proccessing-btn').hide();
                $('#saveForm').show();
            }

            function handleAjaxSuccess(data) {
                console.log(data);
                hideLoadingIcon();
                Swal.fire({
                    icon: data.icon
                    , title: data.title
                    , text: data.text
                });
                getGooglePerMonth(); // Now, it should work fine
            }

            function handleAjaxError(jqXHR, textStatus, errorThrown) {
                hideLoadingIcon();
                try {
                    var errorData = jqXHR.responseJSON;
                    if (errorData && errorData.errors) {
                        displayErrors(errorData.errors);
                    } else {
                        console.log('Unexpected error:', errorData);
                    }
                } catch (e) {
                    console.log('Error parsing JSON response:', e);
                }
            }

            // Define del function in the global scope
            function del(data) {
                $.ajax({
                    type: 'POST'
                    , url: "{{ route('delMetaPerDay') }}"
                    , data: {
                        id: $(data).attr('id')
                    }
                    , success: function (res) {
                        getGooglePerMonth(pagination_index);
                        Swal.fire({
                            icon: 'success'
                            , title: 'Success!'
                            , text: 'Row deleted Successfully'
                        });
                    }
                });
            }

            function edit(data) {
                getId = $(data).attr('id')
                $('#modal-metaperday').show();
                $.ajax({
                    type: 'POST'
                    , url: "{{ route('editMetaPerDay') }}"
                    , data: {
                        id: $(data).attr('id')
                    }
                    , success: function (res) {
                        console.log(res)
                        $('#date-mpd-meta').val(res.date)
                        $('#hesap-mpd').val(res.hesap)
                        $('#maliyet-mpd').val(res.maliyet)
                        $('#lead_sayisi_zoho-mpd').val(res.lead_sayisi_zoho)
                        $('#lead_sayisi-mpd').val(res.lead_sayisi)
                        $('#Zoho_Meta_Farki-mpd').val(res.Zoho_Meta_Farki)
                        
                    }
                });
            }

            $('#SaveMetaPerDay').on('click', function () {
                $.ajax({
                    type: 'POST'
                    , url: "{{ route('updateMetaPerDay') }}"
                    , data: {
                        getId: getId
                        , date: $('#date-mpd-meta').val()
                        , hesap: $('#hesap-mpd').val()
                        , maliyet: $('#maliyet-mpd').val()
                        , lead_sayisi_zoho: $('#lead_sayisi_zoho-mpd').val()
                        , lead_sayisi: $('#lead_sayisi-mpd').val()
                        , Zoho_Meta_Farki: $('#Zoho_Meta_Farki-mpd').val()
                    }
                    , success: function (res) {
                        $('#modal-metaperday').hide();
                        Swal.fire({
                            icon: 'success'
                            , title: 'Success!'
                            , text: 'Informations Updated Successfully'
                        });
                        getGooglePerMonth(pagination_index)

                    }
                    , error: function (xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            })

            function handleGooglePerMonthSuccess(response) {
                var hasPermission = {{ auth()->user()->userPermissionsRules[0]->permission_id !== 0 ? 'true' : 'false' }};
                var table = $('#googlePerMonth').find('tbody');
                table.empty();

                $.each(response.optimizer, function (index, item) {
                    var row = '<tr>' +
                        '<td>' + item.hesap + '</td>' +
                        '<td>' + (parseFloat(item.maliyet)).toFixed(0).toLocaleString() + '</td>' +
                        '<td>' + (parseFloat(item.lead_sayisi_zoho)).toFixed(0).toLocaleString() + '</td>' +
                        '<td>' + (parseFloat(item.lead_sayisi)).toFixed(0).toLocaleString() + '</td>' +
                        '<td>' + (parseFloat(item.Zoho_Meta_Farki)).toFixed(0).toLocaleString() + '</td>' +
                        '<td>' + (parseFloat(item.lead_maliyeti)).toFixed(0).toLocaleString() + '</td>' +
                        '<td>' + item.date + '</td>';
                    if (hasPermission) {
                        row += `<td><i id="${item.id}" class="bx bx-trash del-button"></i></td>` +
                                `<td><i id="${item.id}" class="ri ri-edit-box-line edit-button"></i></td>`;
                    } else {
                        row += '<td></td><td></td>'; // Empty cells or some placeholder
                    }

                    row += '</tr>';
                    table.append(row);
                });
                updatePagination(response);
            }

            $('#googlePerMonth').on('click', '.del-button', function () {
                del(this);
            });
            $('#googlePerMonth').on('click', '.edit-button', function () {
                edit(this);
            });

            function updatePagination(response) {
                var id = 20;
                var paginationList = $('.datatable-pagination-list');
                paginationList.empty();

                // Add the previous page button
                /*
                if (response.packages.current_page > 1) {
                    var prevButton = '<li class="datatable-pagination-list-item"><button data-page="' + (response.packages.current_page - 1) + '" class="datatable-pagination-list-item-link" aria-label="Previous Page">‹</button></li>';
                    paginationList.append(prevButton);
                }
                */
                // Add each page button
                for (var i = 1; i <= response.packages.last_page; i++) {
                    var listItemClass = id === pagination_index ? 'datatable-pagination-list-item datatable-active' : 'datatable-pagination-list-item';
                    var pageButton = '<li class="' + listItemClass + '"><button data-page="' + (id) + '" class="datatable-pagination-list-item-link" aria-label="Page ' + i + '">' + i + '</button></li>';
                    var $pageButton = $(pageButton); // Convert the string to a jQuery object
                    $pageButton.find('button').on('click', function () {
                        pager($(this).data('page'));
                    });
                    paginationList.append($pageButton);
                    id += 20
                }
                // Add the next page button
                /*
                if (response.packages.current_page < response.packages.last_page) {
                    var nextButton = '<li class="datatable-pagination-list-item"><button data-page="' + (response.packages.current_page + 1) + '" class="datatable-pagination-list-item-link" aria-label="Next Page">›</button></li>';
                    paginationList.append(nextButton);
                }
                */


                // Add ellipsis if needed
                // ...
            }

            function pager(data) {
                getGooglePerMonth(data);
                pagination_index = data;
            }

            function displayErrors(errors) {
                var errorList = $('#errorList');
                errorList.empty();

                if (Object.keys(errors).length > 0) {
                    $('.googlePerMonthAlert').css({
                        'display': 'block'
                    });

                    $.each(errors, function (index, error) {
                        errorList.append('<li style="margin-top:5px;">' + error + '</li>');
                    });
                }
            }

            function updateLeadMaliyeti(input1Selector, inpute2Selector, outputSelector) {
                var harcamaTurkLirasi = parseFloat($(input1Selector).val());
                var leadSayisi = parseFloat($(inpute2Selector).val()); // Avoid division by zero
                $(outputSelector).val(harcamaTurkLirasi / leadSayisi);
            }

            $('#harcama_turk_lirasi__gpm, #lead_sayisi__gpm').change(function () {
                updateLeadMaliyeti('#harcama_turk_lirasi__gpm', '#lead_sayisi__gpm', '#lead_maliyeti__gpm');
            });
            $('#maliyet-mpd, #lead_sayisi_zoho-mpd').change(function () {
                updateLeadMaliyeti('#maliyet-mpd', '#lead_sayisi_zoho-mpd', '#lead_maliyeti-mpd');
            });
        });

</script>
@endsection