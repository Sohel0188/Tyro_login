@extends('layouts.admin')

@section('content')
    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold text-gray-900">Orders</h2>
        </div>

        <div class="overflow-x-auto">
            <table id="ordersTable" class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200"></tbody>
            </table>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            var table = $('#ordersTable').DataTable({
                processing: true,
                serverSide: false,
                ajax: "{{ route('orders.data') }}",
                order: [[0, 'desc']],
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'customer_name', name: 'customer_name' },
                    { data: 'customer_phone', name: 'customer_phone' },
                    {
                        data: 'total_amount',
                        name: 'total_amount',
                        render: function (data) { return parseFloat(data).toFixed(2) + '৳'; }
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
                        render: function (data) { return new Date(data).toLocaleDateString(); }
                    },
                    {
                        data: 'id',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        render: function (data, type, row) {
                            return `
                                <a href="/orders/${data}/invoice" target="_blank" class="text-blue-600 hover:text-blue-900 mr-2">Invoice</a>
                                ${row.status === 'pending' ? `
                                <button onclick="updateStatus(${data}, 'completed')" class="text-green-600 hover:text-green-900 mr-2">Complete</button>
                                <button onclick="updateStatus(${data}, 'cancelled')" class="text-red-600 hover:text-red-900 mr-2">Cancel</button>
                                ` : ''}
                                <button onclick="deleteOrder(${data})" class="text-gray-600 hover:text-gray-900">Delete</button>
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