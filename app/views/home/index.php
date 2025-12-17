<?php
?>

<section class="relative min-h-screen flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0">
        <img src="<?= APP_URL ?>/images/hero-beach.jpg" alt="Travel Background" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-black/30 to-black/60"></div>
    </div>
    
        <div class="relative z-10 max-w-7xl mx-auto px-4 text-center py-20">
        <h1 class="text-5xl md:text-7xl font-bold mb-6 text-white drop-shadow-2xl"><?= $message ?></h1>
        <p class="text-xl md:text-2xl mb-10 text-white/90 drop-shadow-lg">Discover amazing hotels, flights, and experiences around the world</p>
        
                <div class="bg-white/95 backdrop-blur-sm rounded-3xl shadow-2xl p-8 max-w-5xl mx-auto">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                                <a href="<?= APP_URL ?>/hotels" class="group">
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-4 hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border-2 border-transparent hover:border-blue-400">
                        <div class="w-24 h-24 mx-auto mb-3 rounded-2xl overflow-hidden shadow-lg ring-4 ring-white">
                            <img src="<?= APP_URL ?>/images/icons/hotel.png" alt="Hotels" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                        </div>
                        <span class="block text-blue-800 font-bold text-lg">Find Hotels</span>
                        <span class="text-blue-600 text-sm">Best prices</span>
                    </div>
                </a>
                
                                <a href="<?= APP_URL ?>/flights" class="group">
                    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-4 hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border-2 border-transparent hover:border-green-400">
                        <div class="w-24 h-24 mx-auto mb-3 rounded-2xl overflow-hidden shadow-lg ring-4 ring-white">
                            <img src="<?= APP_URL ?>/images/icons/plane.png" alt="Flights" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                        </div>
                        <span class="block text-green-800 font-bold text-lg">Search Flights</span>
                        <span class="text-green-600 text-sm">500+ airlines</span>
                    </div>
                </a>
                
                                <a href="<?= APP_URL ?>/activities" class="group">
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-4 hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border-2 border-transparent hover:border-purple-400">
                        <div class="w-24 h-24 mx-auto mb-3 rounded-2xl overflow-hidden shadow-lg ring-4 ring-white">
                            <img src="<?= APP_URL ?>/images/icons/activity.png" alt="Activities" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                        </div>
                        <span class="block text-purple-800 font-bold text-lg">Explore Activities</span>
                        <span class="text-purple-600 text-sm">Unique experiences</span>
                    </div>
                </a>
                
                                <a href="<?= APP_URL ?>/packages" class="group">
                    <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-xl p-4 hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border-2 border-transparent hover:border-orange-400">
                        <div class="w-24 h-24 mx-auto mb-3 rounded-2xl overflow-hidden shadow-lg ring-4 ring-white">
                            <img src="<?= APP_URL ?>/images/icons/package.png" alt="Packages" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                        </div>
                        <span class="block text-orange-800 font-bold text-lg">Travel Packages</span>
                        <span class="text-orange-600 text-sm">Save up to 30%</span>
                    </div>
                </a>
            </div>
        </div>
        
                <div class="mt-12 animate-bounce">
            <svg class="w-8 h-8 mx-auto text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </div>
</section>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Why Choose <?= APP_NAME ?>?</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center p-6">
                <div class="mb-4"><?= icon('money', 'w-16 h-16 mx-auto') ?></div>
                <h3 class="text-xl font-semibold mb-2">Best Prices</h3>
                <p class="text-gray-600">We guarantee the best rates for hotels and flights worldwide.</p>
            </div>
            <div class="text-center p-6">
                <div class="mb-4"><?= icon('star', 'w-16 h-16 mx-auto') ?></div>
                <h3 class="text-xl font-semibold mb-2">Loyalty Rewards</h3>
                <p class="text-gray-600">Earn points on every booking and unlock exclusive discounts.</p>
            </div>
            <div class="text-center p-6">
                <div class="mb-4"><?= icon('check', 'w-16 h-16 mx-auto') ?></div>
                <h3 class="text-xl font-semibold mb-2">Secure Booking</h3>
                <p class="text-gray-600">Your data is protected with industry-standard security.</p>
            </div>
        </div>
    </div>
</section>

<section class="bg-gray-100 py-16">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Popular Destinations</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <a href="<?= APP_URL ?>/packages" class="group">
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 group-hover:-translate-y-2">
                    <div class="h-56 overflow-hidden relative">
                        <img src="<?= APP_URL ?>/images/dest-paris.jpg" alt="Paris, France" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <div class="absolute bottom-4 left-4 text-white">
                            <h3 class="font-bold text-2xl drop-shadow-lg">Paris, France</h3>
                            <p class="text-white/90">City of Light</p>
                        </div>
                    </div>
                    <div class="p-4 flex justify-between items-center">
                        <div>
                            <p class="text-gray-500 text-sm">Starting from</p>
                            <p class="text-2xl font-bold text-blue-600">€299<span class="text-sm text-gray-500">/person</span></p>
                        </div>
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">Popular</span>
                    </div>
                </div>
            </a>
            
                        <a href="<?= APP_URL ?>/packages" class="group">
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 group-hover:-translate-y-2">
                    <div class="h-56 overflow-hidden relative">
                        <img src="<?= APP_URL ?>/images/dest-bali.jpg" alt="Bali, Indonesia" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <div class="absolute bottom-4 left-4 text-white">
                            <h3 class="font-bold text-2xl drop-shadow-lg">Bali, Indonesia</h3>
                            <p class="text-white/90">Island Paradise</p>
                        </div>
                    </div>
                    <div class="p-4 flex justify-between items-center">
                        <div>
                            <p class="text-gray-500 text-sm">Starting from</p>
                            <p class="text-2xl font-bold text-green-600">€499<span class="text-sm text-gray-500">/person</span></p>
                        </div>
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">Best Seller</span>
                    </div>
                </div>
            </a>
            
                        <a href="<?= APP_URL ?>/packages" class="group">
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 group-hover:-translate-y-2">
                    <div class="h-56 overflow-hidden relative">
                        <img src="<?= APP_URL ?>/images/dest-tokyo.jpg" alt="Tokyo, Japan" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <div class="absolute bottom-4 left-4 text-white">
                            <h3 class="font-bold text-2xl drop-shadow-lg">Tokyo, Japan</h3>
                            <p class="text-white/90">Modern & Traditional</p>
                        </div>
                    </div>
                    <div class="p-4 flex justify-between items-center">
                        <div>
                            <p class="text-gray-500 text-sm">Starting from</p>
                            <p class="text-2xl font-bold text-red-600">€699<span class="text-sm text-gray-500">/person</span></p>
                        </div>
                        <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-medium">Trending</span>
                    </div>
                </div>
            </a>
        </div>
    </div>
</section>