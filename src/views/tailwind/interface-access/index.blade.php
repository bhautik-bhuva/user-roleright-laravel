@extends('laravelMain::' . $layout_file)
@section('title', 'Access Types')
@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.8/css/dataTables.tailwindcss.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- Tailwind compatible styles for DataTables wrapper -->
    <style>
        .dt-container .dt-search input {
            border-radius: 0.375rem;
            border-color: #d1d5db;
            padding: 0.25rem 0.75rem;
        }
        .dt-container .dt-length select {
            border-radius: 0.375rem;
            border-color: #d1d5db;
            padding: 0.25rem 1.5rem 0.25rem 0.5rem;
        }
    </style>
@endpush
@section('content')
    <div class="container mx-auto px-4 py-6">
        <div class="flex justify-between items-center mb-6">
            <h4 class="text-xl font-bold text-gray-900 dark:text-gray-100">Access Type Management</h4>
            <div class="flex items-center space-x-2">
                @if(Route::has('useraccess.setting'))
                    <a href="{{ route('useraccess.setting') }}" class="px-3 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-md text-sm font-medium transition flex items-center"><i class="fa fa-cog mr-1"></i> Settings</a>
                @endif
                @if (Route::has('useraccess.interface-access.create') && Route::has('useraccess.interface-access.store'))
                    <a href="{{ route('useraccess.interface-access.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md text-sm transition font-medium">Create Access For</a>
                @endif
            </div>
        </div>

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-md" role="alert">{{ session('success') }}</div>
        @endif

        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 display" id="accessForTable">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">ID</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Allowed Access Types</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-sm text-gray-700 dark:text-gray-350">
                        @foreach($accessForItems as $accessFor)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-750 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap">{{ $accessFor->id }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $accessFor->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $accessFor->access_type ?: '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap flex items-center space-x-2">
                                @if (Route::has('useraccess.interface-access.edit') && Route::has('useraccess.interface-access.update'))
                                    <a href="{{ route('useraccess.interface-access.edit', $accessFor) }}" class="p-1.5 bg-yellow-500 hover:bg-yellow-600 text-white rounded transition text-xs flex items-center justify-center w-8 h-8"><i class="fa fa-pencil"></i></a>
                                @endif
                                @if (Route::has('useraccess.interface-access.delete'))
                                    <form class="inline delete-confirm-form" method="POST" action="{{ route('useraccess.interface-access.delete', $accessFor) }}" style="display:inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="p-1.5 bg-red-600 hover:bg-red-700 text-white rounded transition text-xs flex items-center justify-center w-8 h-8"><i class="fa fa-trash"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.8/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.8/js/dataTables.tailwindcss.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            $('#accessForTable').DataTable({
                order: [
                    [0, 'desc']
                ],
                columnDefs: [{
                        orderable: true,
                        className: 'reorder',
                        targets: 0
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

            $(document).on('submit', '.delete-confirm-form', function(e) {
                e.preventDefault();
                var form = this;
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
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
        });
    </script>
@endpush