@extends('layouts.admin')

@section('title', 'Add New Product - GiftShop')

@section('breadcrumb')
<li class="inline-flex items-center">
    <i class="fas fa-angle-right text-gray-400"></i>
    <a href="{{ route('admin.products') }}" class="ml-1 text-sm text-gray-700 hover:text-purple-600">Products</a>
</li>
<li class="inline-flex items-center">
    <i class="fas fa-angle-right text-gray-400"></i>
    <span class="ml-1 text-sm text-gray-700">Add New</span>
</li>
@endsection

@section('styles')
<style>
    .image-preview {
        border: 2px dashed #d1d5db;
        border-radius: 0.5rem;
        padding: 1rem;
        min-height: 150px;
    }
    .image-preview img {
        max-width: 100%;
        max-height: 200px;
    }
</style>
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border">
        <div class="p-6 border-b">
            <h2 class="text-2xl font-bold">Add New Product</h2>
            <p class="text-gray-600">Fill in the details below to add a new product</p>
        </div>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            
            <div class="space-y-6">
                <!-- Basic Information -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Basic Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Product Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Product Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- SKU -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">SKU *</label>
                            <input type="text" name="sku" value="{{ old('sku') }}" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('sku')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
                            <select name="category_id" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Price -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Price *</label>
                            <input type="number" name="price" value="{{ old('price') }}" step="0.01" min="0" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('price')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Compare Price -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Compare Price</label>
                            <input type="number" name="compare_price" value="{{ old('compare_price') }}" step="0.01" min="0"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('compare_price')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Stock Quantity -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Stock Quantity *</label>
                            <input type="number" name="stock_quantity" value="{{ old('stock_quantity', 0) }}" min="0" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('stock_quantity')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Description</h3>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Product Description *</label>
                        <textarea name="description" rows="4" required
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Images -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Product Images</h3>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Upload Images *</label>
                        <div class="image-preview mb-4" id="imagePreview">
                            <div class="text-center text-gray-500">
                                <i class="fas fa-image text-3xl mb-2"></i>
                                <p>No images selected</p>
                            </div>
                        </div>
                        <input type="file" name="images[]" id="imageInput" multiple accept="image/*"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <p class="mt-2 text-sm text-gray-500">Upload multiple images. The first image will be used as primary.</p>
                        @error('images')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Customization Options -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Customization Options</h3>
                    <div class="mb-4">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_giftable" value="1" {{ old('is_giftable') ? 'checked' : '' }}
                                   class="mr-2 text-purple-600">
                            <span class="text-gray-700">This product can be customized as a gift</span>
                        </label>
                    </div>
                    <div id="customizationOptions" class="space-y-4 {{ old('is_giftable') ? '' : 'hidden' }}">
                        <!-- Customization fields will be added dynamically -->
                    </div>
                </div>

                <!-- Additional Options -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Additional Options</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Featured Product -->
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                                       class="mr-2 text-purple-600">
                                <span class="text-gray-700">Featured Product</span>
                            </label>
                        </div>

                        <!-- Product Status -->
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" name="status" value="1" {{ old('status', true) ? 'checked' : '' }}
                                       class="mr-2 text-purple-600">
                                <span class="text-gray-700">Active Product</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-4 pt-6 border-t">
                    <a href="{{ route('admin.products') }}" 
                       class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-medium">
                        Save Product
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Image Preview
    document.getElementById('imageInput').addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        
        const files = e.target.files;
        if (files.length === 0) {
            preview.innerHTML = `
                <div class="text-center text-gray-500">
                    <i class="fas fa-image text-3xl mb-2"></i>
                    <p>No images selected</p>
                </div>
            `;
            return;
        }
        
        for (let i = 0; i < Math.min(files.length, 5); i++) {
            const file = files[i];
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'rounded-lg shadow-sm mb-2';
                img.style.maxHeight = '150px';
                
                const container = document.createElement('div');
                container.className = 'text-center';
                container.appendChild(img);
                preview.appendChild(container);
            }
            
            reader.readAsDataURL(file);
        }
        
        if (files.length > 5) {
            const extra = document.createElement('div');
            extra.className = 'text-center text-gray-500 mt-2';
            extra.textContent = `+ ${files.length - 5} more images`;
            preview.appendChild(extra);
        }
    });

    // Toggle Customization Options
    document.querySelector('input[name="is_giftable"]').addEventListener('change', function(e) {
        const optionsDiv = document.getElementById('customizationOptions');
        if (e.target.checked) {
            optionsDiv.classList.remove('hidden');
            if (optionsDiv.children.length === 0) {
                addCustomizationOption();
            }
        } else {
            optionsDiv.classList.add('hidden');
        }
    });

    function addCustomizationOption() {
        const optionsDiv = document.getElementById('customizationOptions');
        const index = optionsDiv.children.length;
        
        const optionDiv = document.createElement('div');
        optionDiv.className = 'border border-gray-300 rounded-lg p-4';
        optionDiv.innerHTML = `
            <div class="flex justify-between items-center mb-3">
                <h4 class="font-medium">Customization Option ${index + 1}</h4>
                <button type="button" onclick="removeCustomizationOption(this)" class="text-red-600 hover:text-red-800">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Field Name</label>
                    <input type="text" name="customization_options[${index}][label]" placeholder="e.g., Engraved Name"
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Field Type</label>
                    <select name="customization_options[${index}][type]" 
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="text">Text Input</option>
                        <option value="select">Dropdown</option>
                        <option value="textarea">Text Area</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Placeholder</label>
                    <input type="text" name="customization_options[${index}][placeholder]" placeholder="e.g., Enter name here"
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
            </div>
            <div class="mt-3" id="options-${index}" style="display: none;">
                <label class="block text-sm font-medium text-gray-700 mb-1">Dropdown Options (comma separated)</label>
                <input type="text" name="customization_options[${index}][options]" placeholder="e.g., Small, Medium, Large"
                       class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>
        `;
        
        optionsDiv.appendChild(optionDiv);
        
        // Show/hide options field based on type
        const typeSelect = optionDiv.querySelector(`select[name="customization_options[${index}][type]"]`);
        typeSelect.addEventListener('change', function() {
            const optionsDiv = document.getElementById(`options-${index}`);
            optionsDiv.style.display = this.value === 'select' ? 'block' : 'none';
        });
    }

    function removeCustomizationOption(button) {
        const optionDiv = button.closest('.border');
        optionDiv.remove();
        
        // Update indices
        const optionsDiv = document.getElementById('customizationOptions');
        const children = optionsDiv.children;
        for (let i = 0; i < children.length; i++) {
            const child = children[i];
            child.querySelector('h4').textContent = `Customization Option ${i + 1}`;
            
            // Update input names
            const inputs = child.querySelectorAll('input, select');
            inputs.forEach(input => {
                const name = input.getAttribute('name');
                if (name) {
                    const newName = name.replace(/\[\d+\]/, `[${i}]`);
                    input.setAttribute('name', newName);
                }
            });
        }
    }

    // Add initial customization option if is_giftable is checked
    document.addEventListener('DOMContentLoaded', function() {
        if (document.querySelector('input[name="is_giftable"]').checked) {
            addCustomizationOption();
        }
        
        // Add button to add more customization options
        const addButton = document.createElement('button');
        addButton.type = 'button';
        addButton.className = 'mt-4 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200';
        addButton.innerHTML = '<i class="fas fa-plus mr-2"></i> Add Customization Option';
        addButton.onclick = addCustomizationOption;
        
        document.getElementById('customizationOptions').appendChild(addButton);
    });
</script>
@endpush