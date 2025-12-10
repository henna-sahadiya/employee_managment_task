<?php $__env->startSection('title'); ?>
    <?php echo app('translator')->get('translation.dashboards'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('css'); ?>
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <link href="<?php echo e(URL::asset('build/libs/jsvectormap/jsvectormap.min.css')); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo e(URL::asset('build/libs/swiper/swiper-bundle.min.css')); ?>" rel="stylesheet" type="text/css" />
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col">

            <div class="h-100">
                <div class="row mb-3 pb-1">
                    <div class="col-12">
                        <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                            <div class="flex-grow-1">
                                <h4 class="fs-16 mb-1">Good Morning, Anna!</h4>
                                <p class="text-muted mb-0">Here's what's happening with your store
                                    today.</p>
                            </div>
                            <div class="mt-3 mt-lg-0">
                                <form action="javascript:void(0);">
                                    <div class="row g-3 mb-0 align-items-center">
                                        <div class="col-sm-auto">
                                            <div class="input-group">
                                                <input type="text"
                                                    class="form-control border-0 dash-filter-picker shadow"
                                                    data-provider="flatpickr" data-range-date="true"
                                                    data-date-format="d M, Y"
                                                    data-deafult-date="01 Jan 2022 to 31 Jan 2022">
                                                <div class="input-group-text bg-primary border-primary text-white">
                                                    <i class="ri-calendar-2-line"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <!--end col-->
                                        <div class="col-auto">
                                            <!-- Header Add Employee button (opens modal) -->
                                            <button type="button" id="addEmployeeBtn" class="btn btn-soft-info btn-sm" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                                                <i class="ri-add-circle-line align-middle"></i> Add Employee
                                            </button>
                                        </div>
                                        <!--end col-->
                                        <div class="col-auto">
                                            <button type="button"
                                                class="btn btn-soft-info btn-icon waves-effect waves-light layout-rightside-btn"><i
                                                    class="ri-pulse-line"></i></button>
                                        </div>
                                        <!--end col-->
                                    </div>
                                    <!--end row-->
                                </form>
                            </div>
                        </div><!-- end card header -->
                    </div>
                    <!--end col-->
                </div>
                <!--end row-->

                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-header align-items-center d-flex">
                                <h4 class="card-title mb-0 flex-grow-1">Employee Details</h4>
                            </div><!-- end card header -->

                            <div class="card-body">
                                <div class="table-responsive table-card">
                                    <table class="table table-borderless table-centered align-middle table-nowrap mb-0" id="employeeTable">
                                        <thead class="text-muted table-light">
                                            <tr>
                                                <th>Full Name</th>
                                                <th>Email</th>
                                                <th>Mobile</th>
                                                <th>Department</th>
                                                <th>Designation</th>
                                                <th>Avatar</th>
                                                <th>Created At</th>
                                                <th>Updated At</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div> <!-- .card-->
                    </div> <!-- .col-->
                </div>

                
                <div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-labelledby="addEmployeeLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <form id="employeeForm" enctype="multipart/form-data">
                                                  <?php echo csrf_field(); ?>

                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="addEmployeeLabel">Add Employee</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <input type="hidden" name="id" id="id">
                          <input type="text" id="full_name" name="full_name" placeholder="Full Name" class="form-control mb-3" required>
                          <input type="email" id="email" name="email" placeholder="Email" class="form-control mb-3" required>
                          <input type="text" id="mobile" name="mobile" placeholder="Mobile" class="form-control mb-3" required>
                          <input type="text" id="department" name="department" placeholder="Department" class="form-control mb-3">
                          <input type="text" id="designation" name="designation" placeholder="Designation" class="form-control mb-3">
                          <input type="file" id="avatar" name="avatar" accept="image/*" class="form-control mb-3">
                          <img id="avatarPreview" class="d-none" width="80" alt="avatar preview">
                        </div>
                        <div class="modal-footer">
                          <!-- The button that opens modal is the header button; modal only needs Save/Cancel -->
                          <button id="saveBtn" type="submit" class="btn btn-success">Save</button>
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
                <!-- end modal -->

            </div> <!-- end .h-100-->

        </div> <!-- end col -->
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
    <!-- apexcharts -->
    <script src="<?php echo e(URL::asset('build/libs/apexcharts/apexcharts.min.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/libs/jsvectormap/jsvectormap.min.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/libs/jsvectormap/maps/world-merc.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/libs/swiper/swiper-bundle.min.js')); ?>"></script>
    <!-- dashboard init -->
    <script src="<?php echo e(URL::asset('build/js/pages/dashboard-ecommerce.init.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/js/app.js')); ?>"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>


<script>
$(function () {

    // FIX 1: CSRF for all AJAX
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
        }
    });

    // FIX 2: Load DataTable
    let table = $('#employeeTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: "<?php echo e(route('employees.list')); ?>",
    columns: [
        { data: 'full_name', name: 'full_name' },
        { data: 'email', name: 'email' },
        { data: 'mobile', name: 'mobile' },
        { data: 'department', name: 'department' },
        { data: 'designation', name: 'designation' },
        { data: 'avatar', name: 'avatar', orderable: false, searchable: false },
        { data: 'created_at', name: 'created_at' },
        { data: 'updated_at', name: 'updated_at' },
        { data: 'actions', name: 'actions', orderable: false, searchable: false },
    ]
});


    // FIX 3: Open Modal
    $(document).on('click', '#addEmployeeBtn', function () {
        $('#employeeForm')[0].reset();
        $('#id').val("");
        $('#avatarPreview').addClass('d-none');
        $('#addEmployeeModal').modal('show');
    });

    let employeeModal = new bootstrap.Modal(document.getElementById('addEmployeeModal'));

    // FIX 4: SAVE EMPLOYEE WITH FILE UPLOAD
    $('#employeeForm').on('submit', function (e) {
        e.preventDefault();

        let id = $('#id').val();
        let url = id ? "/employees/" + id : "/employees";
        let method = id ? "POST" : "POST"; // Laravel needs method spoofing
        let formData = new FormData(this);

        if (id) formData.append('_method', 'PUT');

        $.ajax({
            url: url,
            method: method,
            data: formData,
            contentType: false,
            processData: false,
            success: function (res) {
                $('#addEmployeeModal').modal('hide');
                table.ajax.reload();
                Swal.fire("Success", res.message, "success");
            },
            error: function (xhr) {
                console.log(xhr.responseText);
                Swal.fire("Error", "Validation failed", "error");
            }
        });
    });
   

    // FIX 5: EDIT EMPLOYEE
    $(document).on('click', '.editEmployee', function () {
        let id = $(this).data('id');

        $.get("/employees/" + id, function (data) {
            $('#id').val(data.id);
            $('#full_name').val(data.full_name);
            $('#email').val(data.email);
            $('#mobile').val(data.mobile);
            $('#department').val(data.department);
            $('#designation').val(data.designation);

            if (data.avatar) {
                $('#avatarPreview')
                    .attr('src', "/uploads/avatars/" + data.avatar)
                    .removeClass('d-none');
            }

            $('#addEmployeeModal').modal('show');
        });
    });

    // FIX 6: DELETE EMPLOYEE
    $(document).on('click', '.deleteEmployee', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: "Delete?",
            icon: "warning",
            showCancelButton: true
        }).then((result) => {
            if (result.isConfirmed) {

                $.ajax({
                    url: "/employees/" + id,
                    method: "POST",
                    data: { _method: "DELETE" ,
                        _token: $('meta[name="csrf-token"]').attr("content")
                    },
                    success: function () {
                        table.ajax.reload();
                        Swal.fire("Deleted", "Employee removed", "success");
                    }
                });

            }
        });
    });

});

</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\henna\Downloads\default 1\default\resources\views/index.blade.php ENDPATH**/ ?>