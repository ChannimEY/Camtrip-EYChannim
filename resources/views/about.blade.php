@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Hero Section -->
    <div class="text-center mb-16">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">About Us</h1>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
            Discover the story behind Cambodia Travel Explorer and our mission to help travelers experience the beauty of the Kingdom of Wonder.
        </p>
    </div>

    <!-- Mission Section -->
    <div class="bg-white rounded-2xl shadow-lg p-8 mb-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Our Mission</h2>
                <p class="text-gray-600 mb-4">
                    At Cambodia Travel Explorer, we believe that travel has the power to transform lives and create lasting memories. Our mission is to make exploring Cambodia accessible, enjoyable, and unforgettable for travelers from around the world.
                </p>
                <p class="text-gray-600 mb-4">
                    We are dedicated to showcasing the rich cultural heritage, stunning natural landscapes, and warm hospitality that make Cambodia a truly unique destination. Through our platform, we aim to connect travelers with authentic experiences that go beyond typical tourist attractions.
                </p>
                <p class="text-gray-600">
                    Whether you're planning your first visit to Angkor Wat or seeking hidden gems off the beaten path, we're here to guide you every step of the way.
                </p>
            </div>
            <div class="bg-gradient-to-br from-purple-500 to-indigo-600 rounded-2xl p-8 text-white">
                <div class="text-center">
                    <i class="fas fa-globe-asia text-6xl mb-6 opacity-80"></i>
                    <h3 class="text-2xl font-bold mb-4">Kingdom of Wonder</h3>
                    <p class="text-lg opacity-90">
                        "Cambodia is not just a destination; it's an experience that stays with you forever."
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Story Section -->
    <div class="mb-16">
        <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">Our Story</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-xl shadow-lg p-6 text-center card-hover">
                <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-lightbulb text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">The Beginning</h3>
                <p class="text-gray-600">
                    Founded in 2024 by a group of passionate travelers and tech enthusiasts who fell in love with Cambodia's beauty and wanted to share it with the world.
                </p>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-6 text-center card-hover">
                <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-rocket text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Growth & Impact</h3>
                <p class="text-gray-600">
                    What started as a simple idea has grown into a comprehensive platform helping thousands of travelers plan their perfect Cambodian adventure.
                </p>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-6 text-center card-hover">
                <div class="w-16 h-16 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-heart text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Our Commitment</h3>
                <p class="text-gray-600">
                    We're committed to sustainable tourism, supporting local communities, and preserving Cambodia's cultural and natural heritage for future generations.
                </p>
            </div>
        </div>
    </div>

    <!-- Values Section -->
    <div class="bg-white rounded-2xl shadow-lg p-8 mb-16">
        <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">Our Values</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="w-20 h-20 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-star text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Excellence</h3>
                <p class="text-gray-600">We strive for excellence in everything we do, from the accuracy of our information to the quality of our user experience.</p>
            </div>
            <div class="text-center">
                <div class="w-20 h-20 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-handshake text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Authenticity</h3>
                <p class="text-gray-600">We promote authentic experiences that respect local culture and traditions, connecting travelers with the real Cambodia.</p>
            </div>
            <div class="text-center">
                <div class="w-20 h-20 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-leaf text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Sustainability</h3>
                <p class="text-gray-600">We advocate for responsible tourism that benefits local communities and protects the environment.</p>
            </div>
            <div class="text-center">
                <div class="w-20 h-20 gradient-bg rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-white text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Community</h3>
                <p class="text-gray-600">We build a community of travelers who share their experiences and help each other discover the best of Cambodia.</p>
            </div>
        </div>
    </div>

    <!-- Team Section -->
    <div class="mb-16">
        <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">Meet Our Team</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                <div class="h-48 gradient-bg flex items-center justify-center">
                    <i class="fas fa-user text-white text-6xl opacity-50"></i>
                </div>
                <div class="p-6 text-center">
                    <h3 class="text-xl font-bold text-gray-900 mb-1">Sophea Chan</h3>
                    <p class="text-purple-600 font-medium mb-2">Founder & CEO</p>
                    <p class="text-gray-600 text-sm">Passionate about technology and travel, Sophea leads our vision to make Cambodia accessible to all.</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                <div class="h-48 gradient-bg flex items-center justify-center">
                    <i class="fas fa-user text-white text-6xl opacity-50"></i>
                </div>
                <div class="p-6 text-center">
                    <h3 class="text-xl font-bold text-gray-900 mb-1">Dara Kim</h3>
                    <p class="text-purple-600 font-medium mb-2">Head of Content</p>
                    <p class="text-gray-600 text-sm">A native Cambodian with deep knowledge of local culture and hidden gems across the country.</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                <div class="h-48 gradient-bg flex items-center justify-center">
                    <i class="fas fa-user text-white text-6xl opacity-50"></i>
                </div>
                <div class="p-6 text-center">
                    <h3 class="text-xl font-bold text-gray-900 mb-1">Vicheka Sok</h3>
                    <p class="text-purple-600 font-medium mb-2">Lead Developer</p>
                    <p class="text-gray-600 text-sm">Tech enthusiast dedicated to creating seamless digital experiences for travelers worldwide.</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                <div class="h-48 gradient-bg flex items-center justify-center">
                    <i class="fas fa-user text-white text-6xl opacity-50"></i>
                </div>
                <div class="p-6 text-center">
                    <h3 class="text-xl font-bold text-gray-900 mb-1">Bopha Men</h3>
                    <p class="text-purple-600 font-medium mb-2">Community Manager</p>
                    <p class="text-gray-600 text-sm">Connects travelers with local experiences and manages our growing community of explorers.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="gradient-bg rounded-2xl p-8 mb-16 text-white">
        <h2 class="text-3xl font-bold text-center mb-12">Our Impact in Numbers</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="text-5xl font-bold mb-2">500+</div>
                <div class="text-lg opacity-90">Destinations</div>
            </div>
            <div class="text-center">
                <div class="text-5xl font-bold mb-2">10K+</div>
                <div class="text-lg opacity-90">Happy Travelers</div>
            </div>
            <div class="text-center">
                <div class="text-5xl font-bold mb-2">25K+</div>
                <div class="text-lg opacity-90">Reviews</div>
            </div>
            <div class="text-center">
                <div class="text-5xl font-bold mb-2">24</div>
                <div class="text-lg opacity-90">Provinces Covered</div>
            </div>
        </div>
    </div>

    <!-- Why Choose Us Section -->
    <div class="bg-white rounded-2xl shadow-lg p-8 mb-16">
        <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">Why Choose Cambodia Travel Explorer?</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="flex items-start space-x-4">
                <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-check text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Comprehensive Information</h3>
                    <p class="text-gray-600">Detailed guides, high-quality photos, and insider tips for every destination in Cambodia.</p>
                </div>
            </div>
            <div class="flex items-start space-x-4">
                <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-check text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">User-Friendly Platform</h3>
                    <p class="text-gray-600">Intuitive trip planning tools that make organizing your Cambodian adventure effortless.</p>
                </div>
            </div>
            <div class="flex items-start space-x-4">
                <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-check text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Authentic Reviews</h3>
                    <p class="text-gray-600">Real experiences from real travelers to help you make informed decisions.</p>
                </div>
            </div>
            <div class="flex items-start space-x-4">
                <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-check text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Local Expertise</h3>
                    <p class="text-gray-600">Insider knowledge from locals who know Cambodia's best-kept secrets.</p>
                </div>
            </div>
            <div class="flex items-start space-x-4">
                <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-check text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Free to Use</h3>
                    <p class="text-gray-600">All our features are completely free, making travel planning accessible to everyone.</p>
                </div>
            </div>
            <div class="flex items-start space-x-4">
                <div class="w-12 h-12 gradient-bg rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-check text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">24/7 Support</h3>
                    <p class="text-gray-600">Our team is always ready to help you with any questions or concerns.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">Ready to Explore Cambodia?</h2>
        <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
            Join thousands of travelers who have discovered the magic of Cambodia with us.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('explore') }}" class="gradient-bg text-white px-8 py-4 rounded-lg font-semibold hover:opacity-90 transition transform hover:scale-105">
                <i class="fas fa-compass mr-2"></i> Start Exploring
            </a>
            <a href="{{ route('contact') }}" class="bg-white text-purple-600 border-2 border-purple-600 px-8 py-4 rounded-lg font-semibold hover:bg-purple-50 transition">
                <i class="fas fa-envelope mr-2"></i> Contact Us
            </a>
        </div>
    </div>
</div>
@endsection
