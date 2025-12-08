@extends('layouts.admin')

@section('content')
    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold text-gray-900">Products</h2>
            <button onclick="openModal()" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Add Product
            </button>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table id="productsTable" class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Size</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Description</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Default</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <!-- DataTables will populate this -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal -->
        <div id="productModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <div class="mt-3 text-center">
                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modalTitle">Add Product</h3>
                    <form id="productForm" class="mt-4 text-left" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" id="productId" name="id">

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="name">Name</label>
                            <input type="text" id="name" name="name"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="size">Size</label>
                            <input type="text" id="size" name="size"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="description">Description</label>
                            <textarea id="description" name="description"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="price">Price</label>
                            <input type="number" step="0.01" id="price" name="price"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2" for="image">Image</label>
                            <input type="file" id="image" name="image"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            <div id="imagePreview" class="mt-2 hidden">
                                <img src="" alt="Preview" class="w-20 h-20 object-cover rounded">
                            </div>
                        </div>

                        <div class="flex items-center justify-between mt-4">
                            <button type="button" onclick="closeModal()"
                                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Cancel
                            </button>
                            <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            // Initialize DataTable
            var table = $('#productsTable').DataTable({
                processing: true,
                serverSide: false, // Using client-side processing for simplicity with JSON data
                ajax: "{{ route('products.data') }}",
                columns: [
                    { data: 'id', name: 'id' },
                    {
                        data: 'image',
                        name: 'image',
                        render: function (data) {
                            return data ? '<img src="/images/' + data + '" class="w-12 h-12 object-cover rounded">' : 'No Image';
                        }
                    },
                    { data: 'name', name: 'name' },
                    { data: 'size', name: 'size' },
                    { data: 'description', name: 'description' },
                    { data: 'price', name: 'price' },
                    { 
                        data: 'is_active', 
                        name: 'is_active',
                        render: function(data, type, row) {
                            return `
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" value="" class="sr-only peer" onchange="toggleStatus(${row.id}, this)" ${data == 1 ? 'checked' : ''}>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            `;
                        }
                    },
                    {
                        data: 'is_default',
                        name: 'is_default',
                        render: function(data, type, row) {
                            // Star icon: Solid yellow if default, outline gray if not
                            let colorClass = data == 1 ? 'text-yellow-400' : 'text-gray-300';
                            let fill = data == 1 ? 'currentColor' : 'none';
                            return `
                                <button onclick="setDefault(${row.id})" class="${colorClass} hover:text-yellow-500 focus:outline-none transition-colors duration-200" title="Set as Default">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="${fill}" viewBox="0 0 24 24" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                    </svg>
                                </button>
                            `;
                        }
                    },
                    {
                        data: 'id',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        render: function (data) {
                            return `
                                <button onclick="editProduct(${data})" class="text-blue-600 hover:text-blue-900 mr-2">Edit</button>
                                <button onclick="deleteProduct(${data})" class="text-red-600 hover:text-red-900">Delete</button>
                            `;
                        }
                    }
                ]
            });

            // Form Submit
            $('#productForm').submit(function (e) {
                e.preventDefault();
                var formData = new FormData(this);
                var id = $('#productId').val();
                var url = id ? "/products/update/" + id : "{{ route('products.store') }}";

                $.ajax({
                    type: 'POST',
                    url: url,
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function (data) {
                        closeModal();
                        table.ajax.reload();
                        Swal.fire('Success', data.success, 'success');
                    },
                    error: function (data) {
                        console.log('Error:', data);
                        var errors = data.responseJSON && data.responseJSON.errors ? Object.values(data.responseJSON.errors).join('\n') : 'Something went wrong';
                        Swal.fire('Error', errors, 'error');
                    }
                });
            });
        });

        function toggleStatus(id, checkbox) {
            let status = checkbox.checked ? 1 : 0;
            $.post(`{{ url('/products/status') }}/${id}`, {
                _token: "{{ csrf_token() }}",
                active: status
            }, function(data) {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
                Toast.fire({
                    icon: 'success',
                    title: 'Product status updated'
                });
                $('#productsTable').DataTable().ajax.reload(null, false); // Reload without resetting paging
            });
        }

        function setDefault(id) {
            $.post(`{{ url('/products/default') }}/${id}`, {
                _token: "{{ csrf_token() }}"
            }, function(data) {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
                Toast.fire({
                    icon: 'success',
                    title: data.success
                });
                $('#productsTable').DataTable().ajax.reload(null, false);
            });
        }

        function openModal() {
            $('#productForm')[0].reset();
            $('#productId').val('');
            $('#modalTitle').text('Add Product');
            $('#imagePreview').addClass('hidden');
            $('#productModal').removeClass('hidden');
        }

        function closeModal() {
            $('#productModal').addClass('hidden');
        }

        function editProduct(id) {
            $.get('/products/edit/' + id, function (data) {
                $('#productId').val(data.id);
                $('#name').val(data.name);
                $('#size').val(data.size);
                $('#description').val(data.description);
                $('#price').val(data.price);
                $('#modalTitle').text('Edit Product');

                if (data.image) {
                    $('#imagePreview').removeClass('hidden');
                    $('#imagePreview img').attr('src', '/images/' + data.image);
                } else {
                    $('#imagePreview').addClass('hidden');
                }

                $('#productModal').removeClass('hidden');
            });
        }

        function deleteProduct(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "DELETE",
                        url: "/products/destroy/" + id,
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function (data) {
                            $('#productsTable').DataTable().ajax.reload();
                            Swal.fire('Deleted!', data.success, 'success');
                        },
                        error: function (data) {
                            console.log('Error:', data);
                        }
                    });
                }
            })
        }
    </script>
@endsection