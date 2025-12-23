@extends('layouts.admin')

@section('title', 'Settings - GiftShop')

@section('breadcrumb')
<li class="inline-flex items-center">
    <i class="fas fa-angle-right text-gray-400"></i>
    <span class="ml-1 text-sm text-gray-700">Settings</span>
</li>
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border">
        <div class="p-6 border-b">
            <h2 class="text-2xl font-bold">Store Settings</h2>
            <p class="text-gray-600">Configure your store settings</p>
        </div>

        <form action="{{ route('admin.settings.update') }}" method="POST" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-8">
                <!-- Store Information -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Store Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Store Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Store Name *</label>
                            <input type="text" name="store_name" value="{{ old('store_name', 'GiftShop') }}" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>

                        <!-- Store Email -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Store Email *</label>
                            <input type="email" name="store_email" value="{{ old('store_email', 'info@giftshop.com') }}" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>

                        <!-- Store Phone -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Store Phone</label>
                            <input type="tel" name="store_phone" value="{{ old('store_phone', '+1 (555) 123-4567') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>

                        <!-- Store Address -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Store Address</label>
                            <textarea name="store_address" rows="2"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">{{ old('store_address', '123 Gift Street, New York, NY 10001') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Currency & Tax -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Currency & Tax Settings</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Currency -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Currency *</label>
                            <select name="currency" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="USD" selected>US Dollar ($)</option>
                                <option value="EUR">Euro (€)</option>
                                <option value="GBP">British Pound (£)</option>
                                <option value="INR">Indian Rupee (₹)</option>
                            </select>
                        </div>

                        <!-- Tax Rate -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tax Rate (%) *</label>
                            <input type="number" name="tax_rate" value="{{ old('tax_rate', 8) }}" step="0.01" min="0" max="100" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>

                        <!-- Timezone -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Timezone</label>
                            <select name="timezone" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="America/New_York" selected>Eastern Time (ET)</option>
                                <option value="America/Chicago">Central Time (CT)</option>
                                <option value="America/Denver">Mountain Time (MT)</option>
                                <option value="America/Los_Angeles">Pacific Time (PT)</option>
                                <option value="UTC">UTC</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Shipping Settings -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Shipping Settings</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Shipping Fee -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Shipping Fee ($) *</label>
                            <input type="number" name="shipping_fee" value="{{ old('shipping_fee', 5.99) }}" step="0.01" min="0" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>

                        <!-- Free Shipping Threshold -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Free Shipping Threshold ($) *</label>
                            <input type="number" name="free_shipping_threshold" value="{{ old('free_shipping_threshold', 35) }}" step="0.01" min="0" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                    </div>
                </div>

                <!-- Payment Methods -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Payment Methods</h3>
                    <div class="space-y-3">
                        <label class="flex items-center p-4 border border-gray-300 rounded-lg hover:bg-gray-50">
                            <input type="checkbox" name="payment_methods[]" value="razorpay" checked
                                   class="mr-3 text-purple-600">
                            <div>
                                <div class="font-medium">Razorpay</div>
                                <div class="text-sm text-gray-600">Accept credit/debit card payments</div>
                            </div>
                        </label>
                        
                        <label class="flex items-center p-4 border border-gray-300 rounded-lg hover:bg-gray-50">
                            <input type="checkbox" name="payment_methods[]" value="cod" checked
                                   class="mr-3 text-purple-600">
                            <div>
                                <div class="font-medium">Cash on Delivery</div>
                                <div class="text-sm text-gray-600">Accept cash payments on delivery</div>
                            </div>
                        </label>
                        
                        <label class="flex items-center p-4 border border-gray-300 rounded-lg hover:bg-gray-50">
                            <input type="checkbox" name="payment_methods[]" value="stripe"
                                   class="mr-3 text-purple-600">
                            <div>
                                <div class="font-medium">Stripe</div>
                                <div class="text-sm text-gray-600">Accept payments via Stripe</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Notification Settings -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Notification Settings</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" name="email_notifications" value="1" checked
                                       class="mr-2 text-purple-600">
                                <span class="text-gray-700">Email Notifications</span>
                            </label>
                            <p class="text-sm text-gray-500 mt-1">Receive email notifications for new orders</p>
                        </div>
                        
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" name="low_stock_alerts" value="1" checked
                                       class="mr-2 text-purple-600">
                                <span class="text-gray-700">Low Stock Alerts</span>
                            </label>
                            <p class="text-sm text-gray-500 mt-1">Get alerts when products are low in stock</p>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-4 pt-6 border-t">
                    <button type="button" onclick="resetForm()" 
                            class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                        Reset
                    </button>
                    <button type="submit" 
                            class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-medium">
                        Save Settings
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Danger Zone -->
    <div class="mt-8 bg-white rounded-xl shadow-sm border border-red-200">
        <div class="p-6 border-b border-red-200">
            <h3 class="text-lg font-semibold text-red-700">Danger Zone</h3>
            <p class="text-red-600 text-sm">Irreversible actions - proceed with caution</p>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                <!-- Clear Cache -->
                <div class="flex items-center justify-between">
                    <div>
                        <div class="font-medium">Clear Cache</div>
                        <div class="text-sm text-gray-600">Clear application cache and refresh data</div>
                    </div>
                    <button onclick="clearCache()"
                            class="px-4 py-2 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 font-medium">
                        Clear Cache
                    </button>
                </div>
                
                <!-- Reset Demo Data -->
                <div class="flex items-center justify-between">
                    <div>
                        <div class="font-medium">Reset Demo Data</div>
                        <div class="text-sm text-gray-600">Reset all data to demo state (Admin only)</div>
                    </div>
                    <button onclick="resetDemoData()"
                            class="px-4 py-2 bg-orange-100 text-orange-700 rounded-lg hover:bg-orange-200 font-medium">
                        Reset Data
                    </button>
                </div>
                
                <!-- Export Data -->
                <div class="flex items-center justify-between">
                    <div>
                        <div class="font-medium">Export All Data</div>
                        <div class="text-sm text-gray-600">Export products, orders, and customers to CSV</div>
                    </div>
                    <button onclick="exportData()"
                            class="px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 font-medium">
                        Export Data
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function resetForm() {
        if (confirm('Reset all settings to default values?')) {
            document.querySelector('form').reset();
        }
    }
    
    function clearCache() {
        if (confirm('Clear application cache? This will refresh cached data.')) {
            fetch('/admin/settings/clear-cache', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Cache cleared successfully');
                } else {
                    alert('Failed to clear cache');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to clear cache');
            });
        }
    }
    
    function resetDemoData() {
        if (confirm('WARNING: This will reset all data to demo state. This action cannot be undone. Are you sure?')) {
            if (prompt('Type "RESET" to confirm:') === 'RESET') {
                fetch('/admin/settings/reset-demo', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Demo data reset successfully');
                        location.reload();
                    } else {
                        alert('Failed to reset demo data');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to reset demo data');
                });
            }
        }
    }
    
    function exportData() {
        if (confirm('Export all data to CSV files?')) {
            fetch('/admin/settings/export-data', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.blob())
            .then(blob => {
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'giftshop-data-export.zip';
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(url);
                document.body.removeChild(a);
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to export data');
            });
        }
    }
</script>
@endpush