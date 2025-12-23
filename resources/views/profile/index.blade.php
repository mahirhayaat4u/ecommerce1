@extends('layouts.app')

@section('title', 'My Profile - GiftShop')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">My Profile</h1>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar -->
        <div>
            <div class="bg-white rounded-xl card-shadow p-6">
                <div class="flex items-center mb-6">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-user-circle text-purple-600 text-3xl"></i>
                    </div>
                    <div>
                        <div class="font-bold text-lg">{{ Auth::user()->name }}</div>
                        <div class="text-gray-600 text-sm">{{ Auth::user()->email }}</div>
                    </div>
                </div>

                <div class="space-y-2">
                    <a href="{{ route('profile') }}" 
                       class="flex items-center p-3 bg-purple-100 text-purple-600 rounded-lg font-medium">
                        <i class="fas fa-user mr-3"></i>
                        Personal Info
                    </a>
                    <a href="{{ route('orders.index') }}" 
                       class="flex items-center p-3 text-gray-600 hover:bg-gray-100 rounded-lg font-medium">
                        <i class="fas fa-shopping-bag mr-3"></i>
                        My Orders
                    </a>
                    <a href="#" 
                       class="flex items-center p-3 text-gray-600 hover:bg-gray-100 rounded-lg font-medium">
                        <i class="fas fa-heart mr-3"></i>
                        Wishlist
                    </a>
                    <a href="#" 
                       class="flex items-center p-3 text-gray-600 hover:bg-gray-100 rounded-lg font-medium">
                        <i class="fas fa-map-marker-alt mr-3"></i>
                        Addresses
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" 
                                class="flex items-center p-3 text-gray-600 hover:bg-gray-100 rounded-lg font-medium w-full text-left">
                            <i class="fas fa-sign-out-alt mr-3"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="lg:col-span-3">
            <div class="bg-white rounded-xl card-shadow p-6">
                <h2 class="text-xl font-semibold mb-6">Personal Information</h2>
                
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-gray-700 mb-2">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('name')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Phone Number</label>
                            <input type="tel" name="phone" value="{{ old('phone', Auth::user()->phone) }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('phone')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 mb-2">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        @error('email')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                        <div class="text-gray-600 text-sm mt-2">
                            Member Since: {{ Auth::user()->created_at->format('F d, Y') }}
                        </div>
                    </div>

                    <h3 class="text-lg font-semibold mb-4">Change Password</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-gray-700 mb-2">Current Password</label>
                            <input type="password" name="current_password"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('current_password')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">New Password</label>
                            <input type="password" name="new_password"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('new_password')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Confirm New Password</label>
                            <input type="password" name="new_password_confirmation"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" 
                                class="bg-purple-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-purple-700 transition">
                            Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection