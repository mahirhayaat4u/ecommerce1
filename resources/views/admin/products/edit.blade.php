@extends('layouts.admin')

@section('title', 'Edit Product - GiftShop')

@section('breadcrumb')
<li class="inline-flex items-center">
    <i class="fas fa-angle-right text-gray-400"></i>
    <a href="{{ route('admin.products') }}" class="ml-1 text-sm text-gray-700 hover:text-purple-600">Products</a>
</li>
<li class="inline-flex items-center">
    <i class="fas fa-angle-right text-gray-400"></i>
    <span class="ml-1 text-sm text-gray-700">Edit {{ $product->name }}</span>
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
    .current-images {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .current-image {
        position: relative;
        border-radius: 0.5rem;
        overflow: hidden;
    }
    .current-image img {
        width: 100%;
        height: 100px;
        object-fit: cover;
    }
    .image-actions {
        position: absolute;
        top: 0.25rem;
        right: 0.25rem;
        display: flex;
        gap: 0.25rem;
    }
    .primary-badge {
        position: absolute;
        top: 0.25rem;
        left: 0.25rem;
        background: #10b981;
        color: white;
        padding: 0.125rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
    }
</style>
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border">
        <div class="p-6 border-b">
            <h2 class="text-2xl font-bold">Edit Product: {{ $product->name }}</h2>
            <p class="text-gray-600">Update product details below</p>
        </div>

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <!-- Basic Information -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Basic Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Product Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Product Name *</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- SKU -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">SKU *</label>
                            <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required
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
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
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
                            <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('price')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Compare Price -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Compare Price</label>
                            <input type="number" name="compare_price" value="{{ old('compare_price', $product->compare_price) }}" step="0.01" min="0"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('compare_price')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Stock Quantity -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Stock Quantity *</label>
                            <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" min="0" required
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
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Current Images -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Current Images</h3>
                    @if($product->images->count() > 0)
                    <div class="current-images">
                        @foreach($product->images as $image)
                        <div class="current-image">
                            <img src="{{ Storage::url($image->image_path) }}" alt="Product Image">
                            @if($image->is_primary)
                            <div class="primary-badge">Primary</div>
                            @endif
                            <div class="image-actions">
                                <button type="button" 
                                        onclick="setPrimaryImage({{ $image->id }})"
                                        class="p-1 bg-blue-600 text-white rounded hover:bg-blue-700 {{ $image->is_primary ? 'hidden' : '' }}">
                                    <i class="fas fa-star text-xs"></i>
                                </button>
                                <button type="button" 
                                        onclick="deleteImage({{ $image->id }})"
                                        class="p-1 bg-red-600 text-white rounded hover:bg-red-700">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center text-gray-500 p-4 border-2 border-dashed rounded-lg">
                        <i class="fas fa-image text-3xl mb-2"></i>
                        <p>No images uploaded yet</p>
                    </div>
                    @endif
                </div>

                <!-- Add New Images -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Add New Images</h3>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Upload New Images</label>
                        <div class="image-preview mb-4" id="imagePreview">
                            <div class="text-center text-gray-500">
                                <i class="fas fa-image text-3xl mb-2"></i>
                                <p>No images selected</p>
                            </div>
                        </div>
                        <input type="file" name="images[]" id="imageInput" multiple accept="image/*"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <p class="mt-2 text-sm text-gray-500">Select new images to add to this product</p>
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
                            <input type="checkbox" name="is_giftable" value="1" 
                                   {{ old('is_giftable', $product->is_giftable) ? 'checked' : '' }}
                                   id="isGiftableCheckbox"
                                   class="mr-2 text-purple-600">
                            <span class="text-gray-700">This product can be customized as a gift</span>
                        </label>
                    </div>
                    
                    <div id="customizationOptions" class="space-y-4 {{ old('is_giftable', $product->is_giftable) ? '' : 'hidden' }}">
                        @php
                            $customizationOptions = json_decode($product->customization_options, true) ?? [];
                        @endphp
                        
                        @if(!empty($customizationOptions))
                            @foreach($customizationOptions as $index => $option)
                            <div class="border border-gray-300 rounded-lg p-4">
                                <div class="flex justify-between items-center mb-3">
                                    <h4 class="font-medium">Customization Option {{ $index + 1 }}</h4>
                                    <button type="button" onclick="removeCustomizationOption(this)" class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Field Name</label>
                                        <input type="text" name="customization_options[{{ $index }}][label]" 
                                               value="{{ $option['label'] }}" placeholder="e.g., Engraved Name"
                                               class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-purple-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Field Type</label>
                                        <select name="customization_options[{{ $index }}][type]" 
                                                class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-purple-500">
                                            <option value="text" {{ $option['type'] == 'text' ? 'selected' : '' }}>Text Input</option>
                                            <option value="select" {{ $option['type'] == 'select' ? 'selected' : '' }}>Dropdown</option>
                                            <option value="textarea" {{ $option['type'] == 'textarea' ? 'selected' : '' }}>Text Area</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Placeholder</label>
                                        <input type="text" name="customization_options[{{ $index }}][placeholder]" 
                                               value="{{ $option['placeholder'] ?? '' }}" placeholder="e.g., Enter name here"
                                               class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-purple-500">
                                    </div>
                                </div>
                                @if(isset($option['type']) && $option['type'] == 'select')
                                <div class="mt-3" id="options-{{ $index }}">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Dropdown Options (comma separated)</label>
                                    <input type="text" name="customization_options[{{ $index }}][options]" 
                                           value="{{ is_array($option['options'] ?? '') ? implode(', ', $option['options']) : ($option['options'] ?? '') }}" 
                                           placeholder="e.g., Small, Medium, Large"
                                           class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-purple-500">
                                </div>
                                @endif
                            </div>
                            @endforeach
                        @endif
                    </div>
                    
                    <button type="button" onclick="addCustomizationOption()" 
                            class="mt-4 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                        <i class="fas fa-plus mr-2"></i> Add Customization Option
                    </button>
                </div>

                <!-- Additional Options -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Additional Options</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Featured Product -->
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" name="is_featured" value="1" 
                                       {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                                       class="mr-2 text-purple-600">
                                <span class="text-gray-700">Featured Product</span>
                            </label>
                        </div>

                        <!-- Product Status -->
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" name="status" value="1" 
                                       {{ old('status', $product->status) ? 'checked' : '' }}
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
                        Update Product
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
    document.getElementById('isGiftableCheckbox').addEventListener('change', function(e) {
        const optionsDiv = document.getElementById('customizationOptions');
        if (e.target.checked) {
            optionsDiv.classList.remove('hidden');
            if (optionsDiv.children.length === 1) { // Only the add button
                addCustomizationOption();
            }
        } else {
            optionsDiv.classList.add('hidden');
        }
    });

    let customizationIndex = {{ count($customizationOptions) }};
    
    function addCustomizationOption() {
        const optionsDiv = document.getElementById('customizationOptions');
        
        // Remove the add button temporarily
        const addButton = optionsDiv.querySelector('button');
        if (addButton) {
            addButton.remove();
        }
        
        const optionDiv = document.createElement('div');
        optionDiv.className = 'border border-gray-300 rounded-lg p-4';
        optionDiv.innerHTML = `
            <div class="flex justify-between items-center mb-3">
                <h4 class="font-medium">Customization Option ${customizationIndex + 1}</h4>
                <button type="button" onclick="removeCustomizationOption(this)" class="text-red-600 hover:text-red-800">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Field Name</label>
                    <input type="text" name="customization_options[${customizationIndex}][label]" placeholder="e.g., Engraved Name"
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Field Type</label>
                    <select name="customization_options[${customizationIndex}][type]" 
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="text">Text Input</option>
                        <option value="select">Dropdown</option>
                        <option value="textarea">Text Area</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Placeholder</label>
                    <input type="text" name="customization_options[${customizationIndex}][placeholder]" placeholder="e.g., Enter name here"
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
            </div>
            <div class="mt-3" id="options-${customizationIndex}" style="display: none;">
                <label class="block text-sm font-medium text-gray-700 mb-1">Dropdown Options (comma separated)</label>
                <input type="text" name="customization_options[${customizationIndex}][options]" placeholder="e.g., Small, Medium, Large"
                       class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>
        `;
        
        optionsDiv.appendChild(optionDiv);
        
        // Add the add button back
        optionsDiv.appendChild(addButton);
        
        // Show/hide options field based on type
        const typeSelect = optionDiv.querySelector(`select[name="customization_options[${customizationIndex}][type]"]`);
        typeSelect.addEventListener('change', function() {
            const optionsDiv = document.getElementById(`options-${customizationIndex}`);
            optionsDiv.style.display = this.value === 'select' ? 'block' : 'none';
        });
        
        customizationIndex++;
    }

    function removeCustomizationOption(button) {
        const optionDiv = button.closest('.border');
        optionDiv.remove();
        
        // Re-index remaining options
        const optionsDiv = document.getElementById('customizationOptions');
        const optionDivs = optionsDiv.querySelectorAll('.border');
        
        customizationIndex = 0;
        optionDivs.forEach((div, index) => {
            div.querySelector('h4').textContent = `Customization Option ${index + 1}`;
            
            // Update input names
            const inputs = div.querySelectorAll('input, select');
            inputs.forEach(input => {
                const name = input.getAttribute('name');
                if (name) {
                    const newName = name.replace(/\[\d+\]/, `[${index}]`);
                    input.setAttribute('name', newName);
                    
                    // Update ID for options div
                    if (input.name && input.name.includes('[type]')) {
                        const selectIndex = input.name.match(/\[(\d+)\]/)[1];
                        const optionsDiv = div.querySelector(`#options-\\d+`);
                        if (optionsDiv) {
                            optionsDiv.id = `options-${index}`;
                        }
                    }
                }
            });
            
            customizationIndex++;
        });
    }

    // Set image as primary
    function setPrimaryImage(imageId) {
        if (confirm('Set this image as primary?')) {
            fetch(`/admin/products/{{ $product->id }}/images/${imageId}/set-primary`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Failed to set primary image');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to set primary image');
            });
        }
    }

    // Delete image
    function deleteImage(imageId) {
        if (confirm('Are you sure you want to delete this image?')) {
            fetch(`/admin/products/{{ $product->id }}/images/${imageId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Failed to delete image');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to delete image');
            });
        }
    }

    // Initialize type change listeners for existing options
    document.addEventListener('DOMContentLoaded', function() {
        const typeSelects = document.querySelectorAll('select[name^="customization_options"]');
        typeSelects.forEach(select => {
            const index = select.name.match(/\[(\d+)\]/)[1];
            select.addEventListener('change', function() {
                const optionsDiv = document.getElementById(`options-${index}`);
                if (optionsDiv) {
                    optionsDiv.style.display = this.value === 'select' ? 'block' : 'none';
                }
            });
            
            // Trigger change to set initial state
            if (select.value === 'select') {
                const optionsDiv = document.getElementById(`options-${index}`);
                if (optionsDiv) {
                    optionsDiv.style.display = 'block';
                }
            }
        });
    });
</script>
@endpush