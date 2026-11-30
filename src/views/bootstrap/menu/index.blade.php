@extends('laravelMain::' . $layout_file)
@section('title', 'Menu List')
@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
@endpush
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Menu Management</h4>
            <div>
                @if(Route::has('useraccess.setting'))
                    <a href="{{ route('useraccess.setting') }}" class="btn btn-sm btn-secondary me-2"><i class="fa fa-cog"></i> Settings</a>
                @endif
                @if (Route::has('useraccess.menu.bulkDelete'))
                    <button id="deleteSelectedBtn" class="btn btn-sm btn-danger me-2" style="display: none;"><i class="fa fa-trash"></i> Delete Selected</button>
                @endif
            @if (Route::has('useraccess.menu.sequence'))
                <a href="{{ route('useraccess.menu.sequence') }}" class="btn btn-sm btn-outline-primary me-2">Menu Sequence</a>
            @endif
                @if (Route::has('useraccess.menu.create') && Route::has('useraccess.menu.store'))
                    <a href="{{ route('useraccess.menu.create') }}" class="btn btn-sm btn-primary">Create Menu</a>
                @endif
            </div>
        </div>
        <!-- create.blade.php -->
        @if(session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        <table class="table table-striped" id="menuTable">
            <thead>
                <tr>
                    <th width="30px" class="text-center">
                        <input type="checkbox" id="selectAllCheckbox" class="form-check-input">
                    </th>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Action URL</th>
                    <th>Route Name</th>
                    <th>Prefix</th>
                    <th>Auth</th>
                    <th>Contoller Name</th>
                    <th>Method</th>
                    <th>Route Type</th>
                    <th>Menu Type</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($menus as $menu) { ?>
                    <tr>
                        <td class="text-center">
                            <input type="checkbox" class="form-check-input menu-checkbox" value="<?php echo $menu['id']; ?>">
                        </td>
                        <td><?php echo $menu['id']; ?></td>
                        <td><?php echo $menu['name']; ?></td>
                        <td width="150px"><?php echo $menu['action']; ?></td>
                        <td><?php echo json_decode($menu['extra_options'], true)['route_name'] ?? ''; ?></td>
                        <td><?php echo json_decode($menu['extra_options'], true)['prefix'] ?? ''; ?></td>
                        <td>
                            <?php 
                                $filters = json_decode($menu['extra_options'], true)['filters'] ?? '';
                                $filterArr = explode(',', str_replace(' ', '', $filters));
                                echo in_array('auth', $filterArr) 
                                    ? '<span class="badge bg-success text-white"> Yes </span>' 
                                    : '<span class="badge bg-secondary text-white"> No </span>'; 
                            ?>
                        </td>
                        <td><?php echo $menu['controller']; ?></td>
                        <td><?php echo $menu['method']; ?></td>
                        <td><?php echo $menu['route_type']; ?></td>
                        <td width="100px"><?php echo implode(',', $menu['access_types']); ?></td>
                        <td><?php echo ($menu['status'] == 1 || $menu['status'] == "1") ? '<span class="badge bg-success text-white"> Active </span>' : '<span class="badge bg-danger text-white"> Deactive </span>'; ?></td>
                        <td width="80px">
                            @if (Route::has('useraccess.menu.edit') && Route::has('useraccess.menu.update'))
                                <a href="<?php echo route("useraccess.menu.edit", $menu['id']) ?>" class="editBtn px-2 btn btn-warning btn-sm me-1"><i class="fa fa-pencil"></i></a>
                            @endif
                            @if (Route::has('useraccess.menu.delete'))
                                <form action="<?php echo route('useraccess.menu.delete', $menu['id']); ?>" method="POST" style="display:inline" class="delete-menu-form">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="delectBtn px-2 btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                <?php } ?>
            </tbody>

        </table>
    </div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        $('#menuTable').DataTable({
            order: [
                [1, 'desc']
            ],
            columnDefs: [
                {
                    orderable: false,
                    targets: 0 // Checkbox column
                },
                {
                    orderable: true,
                    className: 'reorder',
                    targets: 1 // ID column
                },
                {
                    orderable: false,
                    targets: '_all'
                }
            ],
            language: {
                lengthMenu: "_MENU_ Rows per page"
            },
            lengthMenu: [[ 10, 20, 50], [ 10, 20, 50]],
        });

        // SweetAlert2 Delete Confirmation
        $(document).on('submit', '.delete-menu-form', function(e) {
            e.preventDefault();
            var form = this;
            Swal.fire({
                title: 'Are you sure?',
                text: "You are about to delete this menu.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        // Select All Checkbox Logic
        $('#selectAllCheckbox').on('change', function() {
            $('.menu-checkbox').prop('checked', $(this).prop('checked'));
            toggleDeleteSelectedButton();
        });

        // Individual Checkbox Logic
        $(document).on('change', '.menu-checkbox', function() {
            if ($('.menu-checkbox:checked').length === $('.menu-checkbox').length) {
                $('#selectAllCheckbox').prop('checked', true);
            } else {
                $('#selectAllCheckbox').prop('checked', false);
            }
            toggleDeleteSelectedButton();
        });

        function toggleDeleteSelectedButton() {
            if ($('.menu-checkbox:checked').length > 0) {
                $('#deleteSelectedBtn').show();
            } else {
                $('#deleteSelectedBtn').hide();
            }
        }

        // Bulk Delete Logic
        $('#deleteSelectedBtn').on('click', function() {
            var selectedIds = [];
            $('.menu-checkbox:checked').each(function() {
                selectedIds.push($(this).val());
            });

            if(selectedIds.length === 0) {
                return;
            }

            Swal.fire({
                title: 'Are you sure?',
                text: "You are about to delete " + selectedIds.length + " selected menus.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete them!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Deleting...',
                        text: 'Please wait while menus are being deleted',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    let bulkDeleteUrl = "<?php echo route('useraccess.menu.bulkDelete') ?? '/useraccess/menu/bulk-delete'; ?>";
                    
                    $.ajax({
                        url: bulkDeleteUrl,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            ids: selectedIds
                        },
                        success: function(response) {
                            Swal.fire('Deleted!', response.message || 'Selected menus have been deleted.', 'success').then(() => {
                                window.location.reload();
                            });
                        },
                        error: function(xhr) {
                            let msg = 'An error occurred while deleting the menus.';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                msg = xhr.responseJSON.message;
                            }
                            Swal.fire('Error', msg, 'error').then(() => {
                                window.location.reload();
                            });
                        }
                    });
                }
            });
        });
    });
</script>
@endpush
