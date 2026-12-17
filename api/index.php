<?php
require_once __DIR__ . '/auth.php';
requireLogin(); // only logged-in users can see this page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="icon" type="image/png" href="logo.php">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- DataTables (Bootstrap 5 theme) + Responsive -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.3/css/responsive.bootstrap5.min.css">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-dark bg-primary shadow-sm">
    <div class="container-fluid">
        <span class="navbar-brand fw-semibold d-flex align-items-center">
            <img src="logo.php" alt="Qarshi University logo" width="36" height="36" class="bg-white rounded-circle p-1 me-2">
            Student Management System
        </span>
        <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-right me-1"></i> Logout</a>
    </div>
</nav>

<div class="container-fluid py-4">
    <!-- Alert area -->
    <div id="alertBox"></div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0"><i class="bi bi-table me-2 text-primary"></i>Students</h5>
            <button class="btn btn-success" id="btnAdd">
                <i class="bi bi-plus-circle me-1"></i> Add Student
            </button>
        </div>
        <div class="card-body">
            <table id="studentsTable" class="table table-striped table-hover table-bordered align-middle w-100">
                <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Roll No</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Gender</th>
                    <th>Date of Birth</th>
                    <th>Course</th>
                    <th>Semester</th>
                    <th>City</th>
                    <th class="text-center">Actions</th>
                </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add / Edit Modal -->
<div class="modal fade" id="studentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form class="modal-content needs-validation" id="studentForm" novalidate>
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTitle">Add Student</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="studentId">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Roll No</label>
                        <input type="text" class="form-control" name="roll_no" id="roll_no" maxlength="20" required>
                        <div class="invalid-feedback">Roll No is required.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="email" maxlength="100" required>
                        <div class="invalid-feedback">Enter a valid email.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">First Name</label>
                        <input type="text" class="form-control" name="first_name" id="first_name" maxlength="50" required>
                        <div class="invalid-feedback">First name is required.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Last Name</label>
                        <input type="text" class="form-control" name="last_name" id="last_name" maxlength="50" required>
                        <div class="invalid-feedback">Last name is required.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="tel" class="form-control" name="phone" id="phone" maxlength="20" required>
                        <div class="invalid-feedback">Phone is required.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Gender</label>
                        <select class="form-select" name="gender" id="gender" required>
                            <option value="">-- Select --</option>
                            <option>Male</option>
                            <option>Female</option>
                            <option>Other</option>
                        </select>
                        <div class="invalid-feedback">Select a gender.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" class="form-control" name="date_of_birth" id="date_of_birth" required>
                        <div class="invalid-feedback">Date of birth is required.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Course</label>
                        <select class="form-select" name="course" id="course" required>
                            <option value="">-- Select --</option>
                            <option>Computer Science</option>
                            <option>Software Engineering</option>
                            <option>Information Technology</option>
                            <option>Business Administration</option>
                            <option>Electrical Engineering</option>
                        </select>
                        <div class="invalid-feedback">Select a course.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Semester</label>
                        <select class="form-select" name="semester" id="semester" required>
                            <option value="">-- Select --</option>
                            <option>1</option><option>2</option><option>3</option><option>4</option>
                            <option>5</option><option>6</option><option>7</option><option>8</option>
                        </select>
                        <div class="invalid-feedback">Select a semester.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">City</label>
                        <input type="text" class="form-control" name="city" id="city" maxlength="50" required>
                        <div class="invalid-feedback">City is required.</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary" id="btnSave"><i class="bi bi-save me-1"></i> Save</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirm Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Delete Student</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete <strong id="deleteName"></strong>? This cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="btnConfirmDelete"><i class="bi bi-trash me-1"></i> Delete</button>
            </div>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.3/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.3/js/responsive.bootstrap5.min.js"></script>

<script>
$(function () {
    const studentModal = new bootstrap.Modal('#studentModal');
    const deleteModal  = new bootstrap.Modal('#deleteModal');
    let deleteId = null;

    // If the login has expired, go back to the login page
    $(document).ajaxError((e, xhr) => { if (xhr.status === 401) location.href = 'login.php'; });

    // ---------- Escape text for safe HTML output ----------
    const esc = s => $('<div>').text(s ?? '').html();

    // ---------- Alerts ----------
    function showAlert(type, msg) {
        const html = `<div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${esc(msg)}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`;
        $('#alertBox').html(html);
        setTimeout(() => $('#alertBox .alert').alert('close'), 3500);
    }

    // ---------- READ: DataTable ----------
    const table = $('#studentsTable').DataTable({
        ajax: { url: 'api.php?action=list', dataSrc: 'data',
                error: xhr => xhr.status === 401 ? location.href = 'login.php' : showAlert('danger', xhr.responseJSON?.message || 'Could not load students.') },
        responsive: true,
        order: [[0, 'desc']],
        pageLength: 10,
        columns: [
            { data: 'id' },
            { data: 'roll_no' },
            { data: 'first_name' },
            { data: 'last_name' },
            { data: 'email' },
            { data: 'phone' },
            { data: 'gender' },
            { data: 'date_of_birth' },
            { data: 'course' },
            { data: 'semester' },
            { data: 'city' },
            {
                data: null, orderable: false, searchable: false, className: 'text-center text-nowrap',
                render: row => `
                    <button class="btn btn-sm btn-warning btn-edit" data-id="${row.id}" title="Edit">
                        <i class="bi bi-pencil-square"></i></button>
                    <button class="btn btn-sm btn-danger btn-delete" data-id="${row.id}"
                        data-name="${esc(row.first_name + ' ' + row.last_name)}" title="Delete">
                        <i class="bi bi-trash"></i></button>`
            }
        ]
    });

    function resetForm() {
        const f = $('#studentForm');
        f[0].reset();
        f.removeClass('was-validated');
        $('#studentId').val('');
    }

    // ---------- CREATE: open empty modal ----------
    $('#btnAdd').on('click', function () {
        resetForm();
        $('#modalTitle').text('Add Student');
        studentModal.show();
    });

    // ---------- UPDATE: load row into modal ----------
    $('#studentsTable').on('click', '.btn-edit', function () {
        const id = $(this).data('id');
        $.getJSON('api.php', { action: 'get', id: id })
            .done(res => {
                resetForm();
                const s = res.data;
                $('#studentId').val(s.id);
                ['roll_no','first_name','last_name','email','phone','gender',
                 'date_of_birth','course','semester','city'].forEach(f => $('#' + f).val(s[f]));
                $('#modalTitle').text('Edit Student');
                studentModal.show();
            })
            .fail(xhr => showAlert('danger', xhr.responseJSON?.message || 'Could not load student.'));
    });

    // ---------- SAVE (create or update) ----------
    $('#studentForm').on('submit', function (e) {
        e.preventDefault();
        if (!this.checkValidity()) {
            $(this).addClass('was-validated');
            return;
        }
        const isEdit = $('#studentId').val() !== '';
        const data = $(this).serialize() + '&action=' + (isEdit ? 'update' : 'create');

        $('#btnSave').prop('disabled', true);
        $.post('api.php', data, null, 'json')
            .done(res => {
                studentModal.hide();
                table.ajax.reload(null, false);
                showAlert('success', res.message);
            })
            .fail(xhr => showAlert('danger', xhr.responseJSON?.message || 'Save failed.'))
            .always(() => $('#btnSave').prop('disabled', false));
    });

    // ---------- DELETE ----------
    $('#studentsTable').on('click', '.btn-delete', function () {
        deleteId = $(this).data('id');
        $('#deleteName').text($(this).data('name'));
        deleteModal.show();
    });

    $('#btnConfirmDelete').on('click', function () {
        $.post('api.php', { action: 'delete', id: deleteId }, null, 'json')
            .done(res => {
                deleteModal.hide();
                table.ajax.reload(null, false);
                showAlert('success', res.message);
            })
            .fail(xhr => {
                deleteModal.hide();
                showAlert('danger', xhr.responseJSON?.message || 'Delete failed.');
            });
    });
});
</script>
</body>
</html>
