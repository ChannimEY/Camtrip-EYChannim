@extends('layouts.auth')

@section('content')
<div class="min-h-screen flex">
    <!-- Left Side - Image -->
    <div class="hidden lg:flex lg:w-1/2 relative bg-secondary">
        <img src="https://images.unsplash.com/photo-1534351590666-13e3e96b5017?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" 
             alt="Angkor Wat Temple" 
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/40"></div>
        <div class="absolute inset-0 flex flex-col justify-center items-center text-white p-12">
            <div class="text-center">
                <i class="fas fa-plane-departure text-7xl mb-6 text-primary"></i>
                <h2 class="text-5xl font-bold mb-4">Cambodia Travel</h2>
                <p class="text-xl opacity-90 max-w-md">Discover the beauty of Cambodia. Start your adventure today.</p>
            </div>
        </div>
    </div>

    <!-- Right Side - Login Form -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-gray-50">
        <div class="w-full max-w-md">
            <div class="bg-white rounded-2xl shadow-2xl p-10">
                <div class="text-center mb-8">
                    <div class="w-20 h-20 bg-primary rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg">
                        <i class="fas fa-user text-white text-3xl"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-secondary">Welcome Back</h2>
                    <p class="text-gray-500 mt-2 text-lg">Sign in to continue your journey</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="email" class="block text-base font-medium text-gray-700 mb-2">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                                class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition text-lg @error('email') border-red-500 @enderror"
                                placeholder="you@example.com">
                        </div>
                        @error('email')
                            <p class="mt-2 text-base text-red-500">{{ $message }}</p>
                        @enderror

                        @error('password')
                            <p class="mt-2 text-base text-red-500">{{ $message }}</p>
                        @enderror

                        @if($errors->has('error'))
                            <p class="mt-2 text-base text-red-500">{{ $errors->first('error') }}</p>
                        @endif
                    </div>

                    <div>
                        <label for="password" class="block text-base font-medium text-gray-700 mb-2">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input type="password" name="password" id="password" required
                                class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-primary transition text-lg @error('password') border-red-500 @enderror"
                                placeholder="Enter your password">
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center">
                            <input type="checkbox" name="remember" class="w-5 h-5 text-primary border-gray-300 rounded focus:ring-primary">
                            <span class="ml-3 text-base text-gray-600">Remember me</span>
                        </label>
                        <a href="#" class="text-base text-primary hover:text-primary-hover font-medium">Forgot password?</a>
                    </div>

                    <button type="submit" class="w-full bg-primary text-white py-4 rounded-xl font-semibold text-lg hover:bg-primary-hover transition transform hover:scale-[1.02] shadow-lg">
                        Sign In
                    </button>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-base text-gray-600">Don't have an account?
                        <a href="{{ route('register') }}" class="text-primary font-semibold hover:text-primary-hover ml-1">Create one</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection