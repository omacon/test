<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP MySQL CRUD App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>
                            PHP MySQL CRUD App
                            <button type="button" class="btn btn-primary float-end" data-bs-toggle="modal" data-bs-target="#addUserModal">
                                Add User
                            </button>
                        </h4>
                    </div>
                    <div class="card-body">
                        <table id="usersTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Photo</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Age</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="usersTableBody">
                                <!-- User data will be loaded here dynamically -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserModalLabel">Add User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="addUserForm">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="age" class="form-label">Age</label>
                            <input type="number" class="form-control" id="age" name="age" required>
                        </div>
                        <div class="mb-3">
                            <label for="photo" class="form-label">Photo</label>
                            <div id="drop-zone" class="border rounded p-5 text-center" style="cursor: pointer;">
                                <p>Drag and drop a photo here, or click to select one.</p>
                                <input type="file" class="form-control-file" id="photo" name="photo" accept="image/*" style="display: none;">
                                <img id="preview" src="" alt="Photo preview" class="img-fluid mt-2" style="display: none;">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="addUserBtn">Save User</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editUserForm">
                        <input type="hidden" id="editUserId" name="id">
                        <div class="mb-3">
                            <label for="editName" class="form-label">Name</label>
                            <input type="text" class="form-control" id="editName" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="editEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="editEmail" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="editAge" class="form-label">Age</label>
                            <input type="number" class="form-control" id="editAge" name="age" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="updateUserBtn">Update User</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete User Modal -->
    <div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteUserModalLabel">Delete User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this user?</p>
                    <input type="hidden" id="deleteUserId">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="deleteUserBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            // Fetch and display users on page load
            getUsers();

            // Function to get all users
            function getUsers() {
                $.ajax({
                    url: 'read.php',
                    type: 'GET',
                    success: function(response) {
                        $('#usersTableBody').html(response);
                    }
                });
            }

            // Drag and drop
            var dropZone = $('#drop-zone');
            var photoInput = $('#photo');
            var preview = $('#preview');

            dropZone.on('click', function() {
                photoInput.click();
            });

            dropZone.on('dragover', function(e) {
                e.preventDefault();
                dropZone.addClass('border-primary');
            });

            dropZone.on('dragleave', function(e) {
                e.preventDefault();
                dropZone.removeClass('border-primary');
            });

            dropZone.on('drop', function(e) {
                e.preventDefault();
                dropZone.removeClass('border-primary');
                var file = e.originalEvent.dataTransfer.files[0];
                photoInput.prop('files', e.originalEvent.dataTransfer.files);
                var reader = new FileReader();
                reader.onload = function(e) {
                    preview.attr('src', e.target.result);
                    preview.show();
                }
                reader.readAsDataURL(file);
            });

            photoInput.on('change', function() {
                var file = this.files[0];
                var reader = new FileReader();
                reader.onload = function(e) {
                    preview.attr('src', e.target.result);
                    preview.show();
                }
                reader.readAsDataURL(file);
            });

            // Add user
            $('#addUserBtn').on('click', function() {
                var formData = new FormData($('#addUserForm')[0]);
                $.ajax({
                    url: 'create.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#addUserModal').modal('hide');
                        $('#addUserForm')[0].reset();
                        preview.hide();
                        getUsers();
                    }
                });
            });

            // Edit user - show modal with data
            $(document).on('click', '.editBtn', function() {
                var userId = $(this).data('id');
                $.ajax({
                    url: 'get_user.php', // I'll need to create this file
                    type: 'GET',
                    data: { id: userId },
                    dataType: 'json',
                    success: function(response) {
                        $('#editUserId').val(response.id);
                        $('#editName').val(response.name);
                        $('#editEmail').val(response.email);
                        $('#editAge').val(response.age);
                        $('#editUserModal').modal('show');
                    }
                });
            });

            // Update user
            $('#updateUserBtn').on('click', function() {
                $.ajax({
                    url: 'update.php',
                    type: 'POST',
                    data: $('#editUserForm').serialize(),
                    success: function(response) {
                        $('#editUserModal').modal('hide');
                        getUsers();
                    }
                });
            });

            // Delete user - show confirmation
            $(document).on('click', '.deleteBtn', function() {
                var userId = $(this).data('id');
                $('#deleteUserId').val(userId);
                $('#deleteUserModal').modal('show');
            });

            // Confirm delete
            $('#deleteUserBtn').on('click', function() {
                var userId = $('#deleteUserId').val();
                $.ajax({
                    url: 'delete.php',
                    type: 'POST',
                    data: { id: userId },
                    success: function(response) {
                        $('#deleteUserModal').modal('hide');
                        getUsers();
                    }
                });
            });
        });
    </script>
</body>
</html>
