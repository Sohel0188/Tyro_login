@extends('layouts.admin')

@section('content')
    <!-- Page Header -->
    <div class="mb-8">
        <div class="page-header flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-5xl font-bold text-white drop-shadow-lg">Orders Management</h2>
                <p class="text-white text-opacity-90 mt-2 flex items-center text-lg">
                    <i class="fas fa-shopping-cart mr-2"></i>
                    Manage and track all your orders
                </p>
            </div>
            
            <!-- Status Filter -->
            <div class="vibrant-card rounded-xl p-4 w-full md:w-auto">
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
                    <label for="status_filter" class="text-sm font-medium text-white flex items-center whitespace-nowrap">
                        <i class="fas fa-filter mr-2"></i>
                        Filter by Status:
                    </label>
                    <select id="status_filter" onchange="filterByStatus(this.value)" 
                            class="w-full sm:w-auto px-4 py-2 border-2 border-white border-opacity-30 rounded-lg focus:ring-2 focus:ring-white focus:border-white bg-white bg-opacity-20 text-white transition duration-200"
                            style="color: white;">
                        <option value="all" {{ $status == 'all' ? 'selected' : '' }} style="background-color: #1e293b; color: white;">All Orders</option>
                        <option value="pending" {{ $status == 'pending' ? 'selected' : '' }} style="background-color: #1e293b; color: white;">⏳ Pending</option>
                        <option value="completed" {{ $status == 'completed' ? 'selected' : '' }} style="background-color: #1e293b; color: white;">✅ Completed</option>
                        <option value="cancelled" {{ $status == 'cancelled' ? 'selected' : '' }} style="background-color: #1e293b; color: white;">❌ Cancelled</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders Table Card -->
    <div class="vibrant-card rounded-2xl p-4 md:p-6 hover-lift">
        <div class="table-container overflow-x-auto"></div>
            <table id="ordersTable" class="min-w-full divide-y divide-white divide-opacity-10">
                <thead>
                    <tr class="border-b border-white border-opacity-10">
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                            <i class="fas fa-hashtag mr-1"></i> ID
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                            <i class="fas fa-user mr-1"></i> Customer
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                            <i class="fas fa-phone mr-1"></i> Phone
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                            <i class="fas fa-money-bill mr-1"></i> Total
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                            <i class="fas fa-info-circle mr-1"></i> Status
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                            <i class="fas fa-calendar mr-1"></i> Date
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                            <i class="fas fa-cog mr-1"></i> Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white divide-opacity-10"></tbody>
            </table>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        let currentStatus = '{{ $status }}';

        function filterByStatus(status) {
            currentStatus = status;
            $('#ordersTable').DataTable().ajax.reload();
        }

        $(document).ready(function () {
            // Custom DataTables styling for dark theme
            $.extend($.fn.dataTable.defaults, {
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search orders...",
                    lengthMenu: "Show _MENU_ orders",
                    info: "Showing _START_ to _END_ of _TOTAL_ orders",
                    infoEmpty: "No orders found",
                    infoFiltered: "(filtered from _MAX_ total orders)",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next",
                        previous: "Previous"
                    }
                }
            });

            var table = $('#ordersTable').DataTable({
                processing: true,
                serverSide: false,
                ajax: {
                    url: "{{ route('orders.data') }}",
                    data: function(d) {
                        d.status = currentStatus;
                    }
                },
                order: [[0, 'desc']],
                columns: [
                    { 
                        data: 'id', 
                        name: 'id',
                        render: function(data) {
                            return '<span class="text-white font-semibold">#' + data + '</span>';
                        }
                    },
                    { 
                        data: 'customer_name', 
                        name: 'customer_name',
                        render: function(data) {
                            return '<span class="text-white">' + data + '</span>';
                        }
                    },
                    { 
                        data: 'customer_phone', 
                        name: 'customer_phone',
                        render: function(data) {
                            return '<span class="text-white text-opacity-80">' + data + '</span>';
                        }
                    },
                    {
                        data: 'total_amount',
                        name: 'total_amount',
                        render: function (data) { 
                            return '<span class="text-green-300 font-semibold">৳' + parseFloat(data).toFixed(2) + '</span>'; 
                        }
                    },
                    {
                        data: 'status',
                        name: 'status',
                        render: function (data) {
                            let color = 'gray';
                            if (data === 'completed') color = 'green';
                            if (data === 'cancelled') color = 'red';
                            if (data === 'pending') color = 'yellow';
                            return `<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-${color}-100 text-${color}-800 capitalize">${data}</span>`;
                        }
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                        render: function (data) { 
                            return '<span class="text-white text-opacity-80">' + new Date(data).toLocaleDateString() + '</span>'; 
                        }
                    },
                    {
                        data: 'id',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        render: function (data, type, row) {
                            return `
                                <div class="flex items-center space-x-2">
                                    <a href="/orders/${data}/invoice" target="_blank" 
                                       class="inline-flex items-center px-3 py-1.5 bg-blue-500 bg-opacity-20 text-blue-300 rounded-lg hover:bg-opacity-30 transition duration-200"
                                       title="View Invoice">
                                        <i class="fas fa-file-invoice mr-1"></i>
                                        <span class="text-xs">Invoice</span>
                                    </a>
                                    ${row.status === 'pending' ? `
                                    <button onclick="updateStatus(${data}, 'completed')" 
                                            class="inline-flex items-center px-3 py-1.5 bg-green-500 bg-opacity-20 text-green-300 rounded-lg hover:bg-opacity-30 transition duration-200"
                                            title="Mark as Completed">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        <span class="text-xs">Complete</span>
                                    </button>
                                    <button onclick="updateStatus(${data}, 'cancelled')" 
                                            class="inline-flex items-center px-3 py-1.5 bg-red-500 bg-opacity-20 text-red-300 rounded-lg hover:bg-opacity-30 transition duration-200"
                                            title="Cancel Order">
                                        <i class="fas fa-times-circle mr-1"></i>
                                        <span class="text-xs">Cancel</span>
                                    </button>
                                    ` : ''}
                                    <button onclick="deleteOrder(${data})" 
                                            class="inline-flex items-center px-3 py-1.5 bg-red-500 bg-opacity-100 text-gray-300 rounded-lg hover:bg-opacity-30 transition duration-200"
                                            title="Delete Order">
                                        <i class="fas fa-trash-alt mr-1"></i>
                                        <span class="text-xs">Delete</span>
                                    </button>
                                </div>
                            `;
                        }
                    }
                ]
            });
        });

        function updateStatus(id, status) {
            Swal.fire({
                title: 'Update Status?',
                text: `Mark this order as ${status}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post(`/orders/${id}/status`, {
                        _token: "{{ csrf_token() }}",
                        status: status
                    }, function (data) {
                        $('#ordersTable').DataTable().ajax.reload();
                        Swal.fire('Updated!', data.success, 'success');
                    });
                }
            });
        }

        function deleteOrder(id) {
            Swal.fire({
                title: 'Are you sure?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "DELETE",
                        url: "/orders/" + id,
                        data: { _token: "{{ csrf_token() }}" },
                        success: function (data) {
                            $('#ordersTable').DataTable().ajax.reload();
                            Swal.fire('Deleted!', data.success, 'success');
                        }
                    });
                }
            });
        }
    </script>
@endsection