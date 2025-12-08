@extends('layouts.admin')

@section('content')
    <!-- Page Header -->
    <div class="mb-8">
        <div class="page-header flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-5xl font-bold text-white drop-shadow-lg">Products Management</h2>
                <p class="text-white text-opacity-90 mt-2 flex items-center text-lg">
                    <i class="fas fa-box mr-2"></i>
                    Manage your product inventory
                </p>
            </div>
            <button onclick="openModal()" class="vibrant-card px-6 py-3 rounded-xl hover-lift transition duration-200 flex items-center space-x-2">
                <i class="fas fa-plus-circle text-white"></i>
                <span class="text-white font-semibold">Add Product</span>
            </button>
        </div>
    </div>

    <!-- Products Table Card -->
    <div class="vibrant-card rounded-2xl p-4 md:p-6 hover-lift">
        <div class="table-container overflow-x-auto">
            <table id="productsTable" class="min-w-full divide-y divide-white divide-opacity-10">
                <thead>
                    <tr class="border-b border-white border-opacity-10">
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                            <i class="fas fa-hashtag mr-1"></i> ID
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                            <i class="fas fa-image mr-1"></i> Image
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                            <i class="fas fa-tag mr-1"></i> Name
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                            <i class="fas fa-ruler mr-1"></i> Size
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                            <i class="fas fa-align-left mr-1"></i> Description
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                            <i class="fas fa-money-bill mr-1"></i> Price
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                            <i class="fas fa-toggle-on mr-1"></i> Status
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                            <i class="fas fa-star mr-1"></i> Default
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                            <i class="fas fa-cog mr-1"></i> Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white divide-opacity-10">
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
                    { 
                        data: 'id', 
                        name: 'id',
                        render: function(data) {
                            return '<span class="text-white font-semibold">#' + data + '</span>';
                        }
                    },
                    {
                        data: 'image',
                        name: 'image',
                        render: function (data) {
                            return data ? '<img src="/images/' + data + '" class="w-12 h-12 object-cover rounded shadow-lg">' : '<span class="text-white text-opacity-50">No Image</span>';
                        }
                    },
                    { 
                        data: 'name', 
                        name: 'name',
                        render: function(data) {
                            return '<span class="text-white font-medium">' + data + '</span>';
                        }
                    },
                    { 
                        data: 'size', 
                        name: 'size',
                        render: function(data) {
                            return '<span class="text-white text-opacity-80">' + data + '</span>';
                        }
                    },
                    { 
                        data: 'description', 
                        name: 'description',
                        render: function(data) {
                            return '<span class="text-white text-opacity-70 text-sm">' + (data || 'N/A') + '</span>';
                        }
                    },
                    { 
                        data: 'price', 
                        name: 'price',
                        render: function(data) {
                            return '<span class="text-green-300 font-semibold">৳' + parseFloat(data).toFixed(2) + '</span>';
                        }
                    },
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
                                <div class="flex items-center space-x-2">
                                    <button onclick="editProduct(${data})" 
                                            class="inline-flex items-center px-3 py-1.5 bg-blue-500 bg-opacity-20 text-blue-300 rounded-lg hover:bg-opacity-30 transition duration-200"
                                            title="Edit Product">
                                        <i class="fas fa-edit mr-1"></i>
                                        <span class="text-xs">Edit</span>
                                    </button>
                                    <button onclick="deleteProduct(${data})" 
                                            class="inline-flex items-center px-3 py-1.5 bg-red-500 bg-opacity-100 text-red-300 rounded-lg hover:bg-opacity-30 transition duration-200"
                                            title="Delete Product">
                                        <i class="fas fa-trash-alt mr-1"></i>
                                        <span class="text-xs">Delete</span>
                                    </button>
                                </div>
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