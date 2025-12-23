@extends('layouts.admin')

@section('title', 'Categories Management - GiftShop')

@section('breadcrumb')
<li class="inline-flex items-center">
    <i class="fas fa-angle-right text-gray-400"></i>
    <span class="ml-1 text-sm text-gray-700">Categories</span>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold">Categories Management</h2>
            <p class="text-gray-600">Manage product categories</p>
        </div>
        <button onclick="openAddCategoryModal()" 
                class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-medium">
            <i class="fas fa-plus mr-2"></i> Add Category
        </button>
    </div>

    <!-- Categories Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($categories as $category)
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden hover:shadow-md transition">
            <div class="p-6">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-lg font-semibold">{{ $category->name }}</h3>
                        <p class="text-gray-600 text-sm mt-1">{{ $category->description }}</p>
                    </div>
                    <div class="flex space-x-2">
                        <button onclick="openEditCategoryModal({{ $category->id }})" 
                                class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form action="{{ route('admin.categories.delete', $category) }}" method="POST" 
                              onsubmit="return confirm('Are you sure you want to delete this category?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="p-2 text-red-600 hover:bg-red-50 rounded-lg">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="mt-4 flex items-center justify-between">
                    <div class="flex items-center">
                        @if($category->image)
                        <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" 
                             class="w-10 h-10 rounded-lg object-cover mr-3">
                        @else
                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-tag text-gray-400"></i>
                        </div>
                        @endif
                        <div>
                            <div class="text-sm text-gray-500">Products</div>
                            <div class="font-semibold">{{ $category->products_count ?? 0 }}</div>
                        </div>
                    </div>
                    
                    <div>
                        @if($category->status)
                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">
                            Active
                        </span>
                        @else
                        <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm">
                            Inactive
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($categories->hasPages())
    <div class="bg-white rounded-xl shadow-sm border p-6">
        {{ $categories->links() }}
    </div>
    @endif
</div>

<!-- Add Category Modal -->
<div id="addCategoryModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-md">
            <div class="p-6 border-b">
                <h3 class="text-xl font-bold">Add New Category</h3>
            </div>
            
            <form id="addCategoryForm" action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                <div class="space-y-4">
                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category Name *</label>
                        <input type="text" name="name" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>
                    
                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                    </div>
                    
                    <!-- Image -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Image</label>
                        <input type="file" name="image" accept="image/*"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>
                    
                    <!-- Status -->
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="status" value="1" checked
                                   class="mr-2 text-purple-600">
                            <span class="text-gray-700">Active Category</span>
                        </label>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeAddCategoryModal()"
                            class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                        Save Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div id="editCategoryModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-md">
            <div class="p-6 border-b">
                <h3 class="text-xl font-bold">Edit Category</h3>
            </div>
            
            <form id="editCategoryForm" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                @method('PUT')
                <div class="space-y-4">
                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category Name *</label>
                        <input type="text" name="name" id="editCategoryName" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>
                    
                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" id="editCategoryDescription" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                    </div>
                    
                    <!-- Current Image -->
                    <div id="currentImageContainer">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Current Image</label>
                        <img id="currentCategoryImage" src="" alt="" class="w-20 h-20 rounded-lg object-cover mb-2">
                    </div>
                    
                    <!-- New Image -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">New Image (optional)</label>
                        <input type="file" name="image" accept="image/*"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>
                    
                    <!-- Status -->
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="status" id="editCategoryStatus" value="1"
                                   class="mr-2 text-purple-600">
                            <span class="text-gray-700">Active Category</span>
                        </label>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeEditCategoryModal()"
                            class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                        Update Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Category Modal Functions
    function openAddCategoryModal() {
        document.getElementById('addCategoryModal').classList.remove('hidden');
    }
    
    function closeAddCategoryModal() {
        document.getElementById('addCategoryModal').classList.add('hidden');
    }
    
    function openEditCategoryModal(categoryId) {
        // Fetch category data via AJAX
        fetch(`/admin/categories/${categoryId}/edit`)
            .then(response => response.json())
            .then(data => {
                // Populate form
                document.getElementById('editCategoryName').value = data.name;
                document.getElementById('editCategoryDescription').value = data.description;
                document.getElementById('editCategoryStatus').checked = data.status;
                
                // Set form action
                document.getElementById('editCategoryForm').action = `/admin/categories/${categoryId}`;
                
                // Handle image
                const imageContainer = document.getElementById('currentImageContainer');
                const imageElement = document.getElementById('currentCategoryImage');
                
                if (data.image_url) {
                    imageElement.src = data.image_url;
                    imageContainer.classList.remove('hidden');
                } else {
                    imageContainer.classList.add('hidden');
                }
                
                // Show modal
                document.getElementById('editCategoryModal').classList.remove('hidden');
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to load category data');
            });
    }
    
    function closeEditCategoryModal() {
        document.getElementById('editCategoryModal').classList.add('hidden');
    }
    
    // Close modals on outside click
    document.addEventListener('click', function(event) {
        const addModal = document.getElementById('addCategoryModal');
        const editModal = document.getElementById('editCategoryModal');
        
        if (event.target === addModal) {
            closeAddCategoryModal();
        }
        if (event.target === editModal) {
            closeEditCategoryModal();
        }
    });
    
    // Prevent form submission from closing modals
    document.querySelectorAll('#addCategoryForm, #editCategoryForm').forEach(form => {
        form.addEventListener('submit', function(event) {
            // Let the form submit normally
        });
    });
</script>
@endpush