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
                        <h5 class="card-title">Google Inputs</h5>
                        <!-- General Form Elements -->
                        <div class="col-lg-12 googlePerMonthAlert" style="display: none;">
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <h4 class="alert-heading">Errors Report</h4>
                                <hr>
                                <ol class="col-lg-12" id="errorList"></ol>
                                <button type="button" class="btn-close"></button>
                            </div>
                        </div>
                        <form id="googlepermonthform">
                            <div class="row mb-3">
                                <label for="inputDate" class="col-sm-2 col-form-label">Date</label>
                                <div class="col-sm-10">
                                    <input type="text" placeholder="yyyy-mm-dd" name="date" id="Form1DatePicker"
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
                                <label for="inputNumber" class="col-sm-2 col-form-label">{{ 'Maliyet (TL)' }}</label>
                                <div class="col-sm-10">
                                    <input type="text" id="harcama_turk_lirasi__gpm" name="maliyet"
                                        class="form-control">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputNumber" class="col-sm-2 col-form-label">Lead Sayısı</label>
                                <div class="col-sm-10">
                                    <input type="text" id="lead_sayisi__gpm" name="lead_sayisi" class="form-control">
                                </div>
                            </div>
                            {{--  <div class="row mb-3">
                                <label for="inputNumber" class="col-sm-2 col-form-label">{{ 'Lead Maliyeti (TL)'
                                    }}</label>
                                <div class="col-sm-10">
                                    <input type="text" id="lead_maliyeti__gpm" name="lead_maliyeti"
                                        class="form-control">
                                </div>
                            </div>  --}}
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
                        <h5 class="card-title">Google Data</h5>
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
                                            <th data-sortable="true" style="width: 27.331887201735356%;">
                                                <button class="">
                                                    <b>Hesap</b>
                                                </button>
                                            </th>
                                            <th data-sortable="true" style="width: 29.067245119305856%;">
                                                <button class="">
                                                    {{ 'Maliyet (TL)' }}
                                                </button>
                                            </th>
                                            <th data-sortable="true" style="width: 16.594360086767896%;">
                                                <button class="">
                                                    Lead Sayısı
                                                </button>
                                            </th>
                                            <th data-sortable="true" style="width: 16.594360086767896%;">
                                                <button class="">
                                                    {{ 'Lead Maliyeti (Cost/Lead-TL)' }}
                                                </button>
                                            </th>
                                            <th data-sortable="true" style="width: 16.594360086767896%;">
                                                <button class="">
                                                    Date
                                                </button>
                                            </th>
                                            @if(auth()->user()->userPermissionsRules[0]->permission_id !== 0)
                                            <th data-sortable="true" style="width: 16.594360086767896%;">
                                                <button class="">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            </th>
                                            <th data-sortable="true" style="width: 16.594360086767896%;">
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
        <div class="modal fade show bg-shadow" id="ModalGooglePerDay" tabindex="-1" style="display: none;"
            aria-modal="true" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Update Google Data</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <form id="updategoogleperdayform">
                                    <div class="row mb-3">
                                        <label for="inputDate" class="col-sm-5 col-form-label">Date</label>
                                        <div class="col-sm-7">
                                            <input type="text" id="date-gpd" name="date" class="form-control">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label for="inputText" class="col-sm-5 col-form-label">Hesap</label>
                                        <div class="col-sm-7">
                                            <input type="text" id="hesap-gpd" name="hesap" class="form-control">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label for="inputNumber" class="col-sm-5 col-form-label">{{ 'Maliyet (TL)'
                                            }}</label>
                                        <div class="col-sm-7">
                                            <input type="text" id="maliyet-gpd" name="maliyet" class="form-control">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label for="inputNumber" class="col-sm-5 col-form-label">Lead Sayısı</label>
                                        <div class="col-sm-7">
                                            <input type="text" id="lead_sayisi-gpd" name="lead_sayisi"
                                                class="form-control">
                                        </div>
                                    </div>
                                    {{--  <div class="row mb-3">
                                        <label for="inputNumber" class="col-sm-5 col-form-label">{{ 'Lead Maliyeti (TL)'
                                            }}</label>
                                        <div class="col-sm-7">
                                            <input type="text" id="lead_maliyeti-gpd" name="lead_maliyeti"
                                                class="form-control">
                                        </div>
                                    </div>  --}}
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" id="close-btn-google-per-day"
                            data-bs-dismiss="modal">Close
                        </button>
                        <button type="button" class="btn btn-primary" id="SaveGooglePerDay">Save changes</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
@section('scripts')
<script>
    $(document).ready(function () {
            var pagination_index = 20;
            var getId = null;
            $("#Form1DatePicker").datepicker({
                dateFormat: "yy-mm-dd"
                , showButtonPanel: false
            });
            $("#date-gpd").datepicker({
                dateFormat: "yy-mm-dd"
                , showButtonPanel: false
            });
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $('#close-btn-google-per-day').on('click', function () {
                $('#ModalGooglePerDay').hide();
            })

            function getGooglePerMonth(id) {
                $.ajax({
                    type: 'POST'
                    , url: "{{ route('getGooglePerDay')}}"
                    , data: {
                        id: id
                    }
                    , dataType: 'json'
                    , success: handleGooglePerMonthSuccess
                    , error: handleAjaxError
                });
            }

            getGooglePerMonth(20);

            $('#saveForm').click(function () {
                showLoadingIcon();

                var formData = $('#googlepermonthform').serialize();

                $.ajax({
                    type: 'POST'
                    , url: "{{ route('createGooglePerDay') }}"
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
                getGooglePerMonth(pagination_index); // Now, it should work fine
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

            function del(data) {
                $.ajax({
                    type: 'POST'
                    , url: "{{ route('delGooglePerDay') }}"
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
                $('#ModalGooglePerDay').show();
                getId = $(data).attr('id')
                $.ajax({
                    type: 'POST'
                    , url: "{{ route('editGooglePerDay') }}"
                    , data: {
                        id: $(data).attr('id')
                    }
                    , success: function (res) {
                        $('#date-gpd').val(res.date)
                        $('#hesap-gpd').val(res.hesap)
                        $('#maliyet-gpd').val(res.maliyet)
                        $('#lead_sayisi-gpd').val(res.lead_sayisi)
                    }
                });
            }

            $('#SaveGooglePerDay').on('click', function () {
                $.ajax({
                    type: 'POST'
                    , url: "{{ route('updateGooglePerDay') }}"
                    , data: {
                        getId: getId
                        , date: $('#date-gpd').val()
                        , hesapgped: $('#hesap-gpd').val()
                        , maliyetgpd: $('#maliyet-gpd').val()
                        , lead_sayisigpd: $('#lead_sayisi-gpd').val()
                    }
                    , success: function (res) {
                        console.log('responsive', res)
                        $('#ModalGooglePerDay').hide();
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
                        '<td>' + (parseFloat(item.lead_sayisi)).toFixed(0).toLocaleString() + '</td>' +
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
                console.log(response)
                var id = 20;
                var paginationList = $('.datatable-pagination-list');
                paginationList.empty();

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
        });

</script>
@endsection