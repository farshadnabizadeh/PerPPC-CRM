@extends('master')
@section('title','dashboard')
@section('body')
    <main id="main" class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body" style="overflow: auto !important;">
                            <h5 class="card-title">Users List</h5>
                            <!-- Small tables -->
                            <table class="table table-sm">
                                <thead>
                                <tr>
                                    <th scope="col">Name</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Level</th>
                                    <th scope="col">Password</th>
                                    <th scope="col"><i class="ri ri-edit-2-line"></i></th>
                                    <th scope="col"><i class="ri ri-delete-bin-6-line"></i></th>
                                </tr>
                                </thead>
                                <tbody id="tbody">

                                </tbody>
                            </table>
                            <!-- End small tables -->

                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Permissions and Rules</h5>
                            <table class="table table-striped">
                                <thead>
                                <tr>
                                    <th scope="col">Rule</th>
                                    <th scope="col">Permission Id</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>Admin</td>
                                    <td>15</td>
                                </tr>
                                <tr>
                                    <td>User</td>
                                    <td>0</td>
                                </tr>
                                <tr>
                                    <td>Editor</td>
                                    <td>10</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">

                </div>
                <div class="col-lg-6">
                    <div class="col-lg-12">
                        <div class="alert alert-danger alert-dismissible fade show" id="alert-displayer"
                             style="display: none !important;" role="alert">
                            <div class="name-warning"></div>
                            <div class="email-warning mt-1"></div>
                            <div class="password-warning mt-1"></div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Create User</h5>

                            <!-- General Form Elements -->
                            <form id="createUserForm">
                                <div class="row mb-3">
                                    <label for="inputText" class="col-sm-5 col-form-label">Full Name</label>
                                    <div class="col-sm-7">
                                        <input type="text" id="create-name" name="name" class="form-control">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputEmail" class="col-sm-5 col-form-label">Email</label>
                                    <div class="col-sm-7">
                                        <input type="email" id="create-email" name="email" class="form-control">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputPassword" class="col-sm-5 col-form-label">Password</label>
                                    <div class="col-sm-7">
                                        <input type="password" id="create-password" name="password"
                                               class="form-control">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-6 col-form-label"></label>
                                    <div class="col-sm-7">
                                        <button type="button" id="submitBtn" class="btn btn-primary">Create User
                                        </button>
                                    </div>
                                </div>
                            </form><!-- End General Form Elements -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--User Editing Modal -->
        <div style="background-color: rgba(0,0,0,0.7) !important;display: none;" class="modal fade show"
             id="UserListModa" tabindex="-1" aria-modal="true" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edite User</h5>
                    </div>
                    <div class="modal-body">
                        <form id="UpdateUserForm">
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-5 col-form-label">Full Name</label>
                                <div class="col-sm-7">
                                    <input type="text" id="update-name" name="name" class="form-control">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="inputPassword" class="col-sm-5 col-form-label">Password</label>
                                <div class="col-sm-7">
                                    <input type="password" id="update-password" name="password" class="form-control">
                                </div>
                            </div>
                            <div class="row mb-3" style="display: none !important;">
                                <label for="inputEmail" class="col-sm-5 col-form-label">Email</label>
                                <div class="col-sm-7">
                                    <input type="email" id="update-email" name="email" class="form-control">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-5 col-form-label">Set Permission</label>
                                <div class="col-sm-7">
                                    <select id="update-permission" name="permission" class="form-select"
                                            aria-label="Permission">

                                    </select>
                                </div>
                            </div>

                        </form><!-- End General Form Elements -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="close_btn" class="btn btn-secondary" data-bs-dismiss="modal">Close
                        </button>
                        <button type="button" class="btn btn-primary" id="EditeUserInformation">Save changes</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
@section('scripts')
    <script>
        $(document).ready(function () {
            const permissions = [0, 10, 15]
            const $tbody = $('#tbody');
            const $userListModal = $('#UserListModa'); // Ensure correct ID is used
            const $updateName = $('#update-name');
            const $updateEmail = $('#update-email');
            const $updatePassword = $('#update-password');
            const $updatePermission = $('#update-permission');
            $('#close_btn').on('click', function () {
                $('#UserListModa').css({
                    'display': 'none',
                })
            })
            $("#submitBtn").click(function () {
                // Get CSRF token
                var csrfToken = $('meta[name="csrf-token"]').attr('content');

                // Serialize form data and include CSRF token
                var formData = $("#createUserForm").serialize() + "&_token=" + csrfToken;

                // Make AJAX request
                $.ajax({
                    type: "POST"
                    , url: "{{ route('createUser') }}"
                    , data: formData
                    , dataType: "json"
                    , success: function (response) {
                        Swal.fire({
                            title: 'Success!',
                            text: 'Your action has been completed successfully.',
                            icon: 'success',
                        });
                        userManagementTable();
                    }
                    , error: function (xhr, status, error) {
                        $('#alert-displayer').show()
                        // Handle error response
                        var errors = xhr.responseJSON.errors;
                        if (errors['name']) {
                            $('.name-warning').html(`${errors['name']}`)
                            $('.display-error-name').css({
                                'display': 'block'
                            })
                            $('.display-error-name').fadeOut(4000)
                        } else {
                            $('.name-warning').html(``)
                        }
                        if (errors['email']) {
                            $('.email-warning').html(`${errors['email']}`)
                            $('.display-error-email').css({
                                'display': 'block'
                            })
                            $('.display-error-email').fadeOut(4000)
                        } else {
                            $('.email-warning').html(``)
                        }
                        if (errors['password']) {
                            $('.password-warning').html(`${errors['password']}`)
                            $('.display-error-password').css({
                                'display': 'block'
                            })
                            $('.display-error-password').fadeOut(4000)
                        } else {
                            $('.password-warning').html(``)
                        }
                        console.log(errors);

                        // You can display the errors to the user
                    }
                });
            });
            const userManagementTable = () => {
                $('#tbody').empty()
                $.ajax({
                    type: "GET"
                    , url: "{{ route('userListTable') }}"
                    , dataType: "json"
                    , success: function (response) {

                        response.data.map((item, indx) => {

                            $('#tbody').append(`
                              <tr>
                                    <td>${item.name}</td>
                                    <td>${item.email}</td>
                                    <td>${item.user_permissions_rules[0]?.rule}</td>
                                    <td><i> * * * * * * * * </i></td>
                                    <td><i id="editUser" class="ri ri-edit-2-line" data-user=${item.email} style="cursor: pointer;"></i></td>
                                    <td><i id="deleteUser" class="ri ri-delete-bin-6-line" data-user=${item.email} style="cursor: pointer;"></i></td>
                                </tr>
                            `)
                        })
                    }
                })
            }
            userManagementTable()
            $('#tbody').on('click', '#getPermission', function () {
                $.ajax({
                    type: "GET"
                    , url: "{{ route('UserPermissionUpdate') }}"
                    , data: {
                        email: $(this).data('user')
                    }
                    , dataType: "json"
                    , success: function (response) {
                        console.log(response)
                    }
                })
            })
            $tbody.on('click', '#editUser', function () {
                $userListModal.show();
                $.ajax({
                    type: "GET",
                    url: "{{ route('EditingUser') }}",
                    data: {email: $(this).data('user')},
                    dataType: "json",
                    success: function (response) {
                        const userData = response.data[0];
                        $updateName.val(userData.name);
                        $updateEmail.val(userData.email);
                        $updatePassword.val(userData.password);

                        $updatePermission.empty();
                        permissions.forEach((item) => {
                            const isSelected = response.permission.permission_id === item ? 'selected' : '';
                            const permissionName = item === 0 ? 'User' : (item === 10 ? 'Editor' : 'Admin');
                            $updatePermission.append(`<option value="${item}" ${isSelected}>${permissionName}</option>`);
                        });

                        console.log(response.permission);
                    }
                });
            });
            $tbody.on('click','#deleteUser',function(){
                $.ajax({
                    type: "GET",
                    url: "{{ route('DeleteUserForm') }}",
                    data: {email: $(this).data('user')},
                    dataType: "json",
                    success:function (response){
                        userManagementTable()
                        popupAlert(['Success','User Deleted Successfully','success'])
                    }
                })
            })
            const popupAlert = (data) => {
                Swal.fire({
                    title: data[0],
                    text: data[1],
                    icon: data[2],
                });
            }
            $('#EditeUserInformation').on('click', function () {
                // Get CSRF token
                var csrfToken = $('meta[name="csrf-token"]').attr('content');

                // Serialize form data and include CSRF token
                var formData = $("#UpdateUserForm").serialize() + "&_token=" + csrfToken;

                // Make AJAX request
                $.ajax({
                    type: "GET"
                    , url: "{{ route('UpdateUserForm') }}"
                    , data: formData
                    , dataType: "json"
                    , success: function (response) {
                        popupAlert([
                            'Success', 'user updated Successfully', 'success'
                        ])
                        $('#UserListModa').hide()
                        userManagementTable();
                    }
                    , error: function (xhr, status, error) {
                        // Handle error response
                        var errors = xhr.responseJSON.errors;
                        console.log(errors['email']);
                        if (errors['name']) {
                            popupAlert([
                                'Error', errors['name'], 'error'
                            ])
                        }
                        if (errors['email']) {
                            popupAlert([
                                'Error', errors['email'], 'error'
                            ])
                        }
                        if (errors['password']) {
                            popupAlert([
                                'Error', errors['password'], 'error'
                            ])
                        }
                    }
                });
            })
        });

    </script>
@endsection
