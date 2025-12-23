@extends('layouts.admin')

@section('title', 'Customer Details - GiftShop')

@section('breadcrumb')
<li class="inline-flex items-center">
    <i class="fas fa-angle-right text-gray-400"></i>
    <a href="{{ route('admin.customers') }}" class="ml-1 text-sm text-gray-700 hover:text-purple-600">Customers</a>
</li>
<li class="inline-flex items-center">
    <i class="fas fa-angle-right text-gray-400"></i>
    <span class="ml-1 text-sm text-gray-700">{{ $user->name }}</span>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold">Customer Details</h2>
            <p class="text-gray-600">Customer ID: {{ $user->id }}</p>
        </div>
        <div class="flex space-x-3">
            @if($user->status == 'active')
            <span class="px-4 py-2 bg-green-100 text-green-800 rounded-lg font-medium">
                <i class="fas fa-check-circle mr-2"></i> Active
            </span>
            @else
            <span class="px-4 py-2 bg-red-100 text-red-800 rounded-lg font-medium">
                <i class="fas fa-times-circle mr-2"></i> Suspended
            </span>
            @endif
            <button onclick="openStatusModal()"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                <i class="fas fa-edit mr-2"></i> Update Status
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Customer Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Personal Information -->
            <div class="bg-white rounded-xl shadow-sm border">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold">Personal Information</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                            <div class="p-3 bg-gray-50 rounded-lg font-medium">{{ $user->name }}</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                            <div class="p-3 bg-gray-50 rounded-lg font-medium">{{ $user->email }}</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                            <div class="p-3 bg-gray-50 rounded-lg font-medium">{{ $user->phone ?? 'Not provided' }}</div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Account Created</label>
                            <div class="p-3 bg-gray-50 rounded-lg">
                                <div class="font-medium">{{ $user->created_at->format('F d, Y') }}</div>
                                <div class="text-sm text-gray-600">{{ $user->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order History -->
            <div class="bg-white rounded-xl shadow-sm border">
                <div class="p-6 border-b">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold">Order History</h3>
                        <div class="text-sm text-gray-600">
                            {{ $totalOrders }} total orders
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    @if($user->orders->count() > 0)
                    <div class="space-y-4">
                        @foreach($user->orders as $order)
                        <div class="flex items-center justify-between border border-gray-200 rounded-lg p-4">
                            <div>
                                <a href="{{ route('admin.orders.show', $order) }}" 
                                   class="font-medium text-purple-600 hover:text-purple-800">
                                    {{ $order->order_number }}
                                </a>
                                <div class="text-sm text-gray-600">{{ $order->created_at->format('M d, Y \\a\\t h:i A') }}</div>
                            </div>
                            <div class="text-right">
                                <div class="font-semibold">${{ number_format($order->total, 2) }}</div>
                                @php
                                    $statusColors = [
                                        'pending' => 'text-yellow-600',
                                        'processing' => 'text-blue-600',
                                        'shipped' => 'text-purple-600',
                                        'delivered' => 'text-green-600',
                                        'cancelled' => 'text-red-600'
                                    ];
                                @endphp
                                <div class="text-sm font-medium {{ $statusColors[$order->status] }}">
                                    {{ ucfirst($order->status) }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    @if($totalOrders > 10)
                    <div class="text-center mt-4">
                        <a href="{{ route('admin.orders') }}?search={{ $user->email }}" 
                           class="text-purple-600 hover:text-purple-800 font-medium">
                            View all orders →
                        </a>
                    </div>
                    @endif
                    @else
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-shopping-bag text-3xl mb-3"></i>
                        <p>No orders yet</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Statistics & Actions -->
        <div class="space-y-6">
            <!-- Statistics -->
            <div class="bg-white rounded-xl shadow-sm border">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold">Customer Statistics</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <div class="text-gray-600">Total Orders</div>
                            <div class="font-bold text-lg">{{ $totalOrders }}</div>
                        </div>
                        <div class="flex justify-between items-center">
                            <div class="text-gray-600">Total Spent</div>
                            <div class="font-bold text-lg">${{ number_format($totalSpent, 2) }}</div>
                        </div>
                        <div class="flex justify-between items-center">
                            <div class="text-gray-600">Average Order</div>
                            <div class="font-bold text-lg">
                                @if($totalOrders > 0)
                                ${{ number_format($totalSpent / $totalOrders, 2) }}
                                @else
                                $0.00
                                @endif
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <div class="text-gray-600">Last Order</div>
                            <div class="font-medium">
                                @if($user->orders->count() > 0)
                                {{ $user->orders->first()->created_at->diffForHumans() }}
                                @else
                                Never
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Actions -->
            <div class="bg-white rounded-xl shadow-sm border">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold">Account Actions</h3>
                </div>
                <div class="p-6 space-y-3">
                    <button onclick="resetPassword({{ $user->id }})"
                            class="w-full px-4 py-2 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 font-medium text-left">
                        <i class="fas fa-key mr-2"></i> Reset Password
                    </button>
                    
                    <button onclick="sendEmail({{ $user->id }})"
                            class="w-full px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 font-medium text-left">
                        <i class="fas fa-envelope mr-2"></i> Send Email
                    </button>
                    
                    @if($user->status == 'active')
                    <button onclick="suspendAccount({{ $user->id }})"
                            class="w-full px-4 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 font-medium text-left">
                        <i class="fas fa-ban mr-2"></i> Suspend Account
                    </button>
                    @else
                    <button onclick="activateAccount({{ $user->id }})"
                            class="w-full px-4 py-2 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 font-medium text-left">
                        <i class="fas fa-check mr-2"></i> Activate Account
                    </button>
                    @endif
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-xl shadow-sm border">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold">Recent Activity</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <div class="text-sm">
                            <div class="font-medium">Account Created</div>
                            <div class="text-gray-600">{{ $user->created_at->format('M d, Y \\a\\t h:i A') }}</div>
                        </div>
                        
                        @if($user->orders->count() > 0)
                        <div class="text-sm">
                            <div class="font-medium">Last Order Placed</div>
                            <div class="text-gray-600">{{ $user->orders->first()->created_at->format('M d, Y \\a\\t h:i A') }}</div>
                        </div>
                        @endif
                        
                        <div class="text-sm">
                            <div class="font-medium">Last Login</div>
                            <div class="text-gray-600">
                                @if($user->last_login_at)
                                {{ $user->last_login_at->diffForHumans() }}
                                @else
                                Never logged in
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Status Update Modal -->
<div id="statusModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-md">
            <div class="p-6 border-b">
                <h3 class="text-xl font-bold">Update Customer Status</h3>
            </div>
            
            <form action="{{ route('admin.customers.update-status', $user) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option value="active" {{ $user->status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="suspended" {{ $user->status == 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                </div>
                
                <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-yellow-600 mr-3"></i>
                        <p class="text-sm text-yellow-700">
                            Suspending a customer will prevent them from placing new orders.
                        </p>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 mt-6">
                    <button type="button" onclick="closeStatusModal()"
                            class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700">
                        Update Status
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openStatusModal() {
        document.getElementById('statusModal').classList.remove('hidden');
    }
    
    function closeStatusModal() {
        document.getElementById('statusModal').classList.add('hidden');
    }
    
    function resetPassword(userId) {
        if (confirm('Send password reset email to this customer?')) {
            fetch(`/admin/customers/${userId}/reset-password`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Password reset email sent successfully');
                } else {
                    alert('Failed to send password reset email');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to send password reset email');
            });
        }
    }
    
    function sendEmail(userId) {
        const subject = prompt('Enter email subject:');
        if (!subject) return;
        
        const message = prompt('Enter email message:');
        if (!message) return;
        
        fetch(`/admin/customers/${userId}/send-email`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ subject, message })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Email sent successfully');
            } else {
                alert('Failed to send email');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to send email');
        });
    }
    
    function suspendAccount(userId) {
        if (confirm('Are you sure you want to suspend this account? The customer will not be able to place new orders.')) {
            fetch(`/admin/customers/${userId}/suspend`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Account suspended successfully');
                    location.reload();
                } else {
                    alert('Failed to suspend account');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to suspend account');
            });
        }
    }
    
    function activateAccount(userId) {
        if (confirm('Are you sure you want to activate this account?')) {
            fetch(`/admin/customers/${userId}/activate`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Account activated successfully');
                    location.reload();
                } else {
                    alert('Failed to activate account');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to activate account');
            });
        }
    }
    
    // Close modal on outside click
    document.addEventListener('click', function(event) {
        if (event.target === document.getElementById('statusModal')) {
            closeStatusModal();
        }
    });
</script>
@endpush