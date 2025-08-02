import React from 'react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { router } from '@inertiajs/react';
import { AppLogo } from '@/components/app-logo';

export default function Welcome() {
    const features = [
        {
            icon: '💰',
            title: 'Sales & Purchase Management',
            description: 'Track all your sales and purchase transactions with detailed records and automatic stock updates.'
        },
        {
            icon: '📦',
            title: 'Inventory & Stock Control',
            description: 'Manage your product inventory with real-time stock levels and low stock alerts.'
        },
        {
            icon: '💳',
            title: 'Finance Tracking',
            description: 'Record income and expenses with categorization and generate financial reports.'
        },
        {
            icon: '🤝',
            title: 'Customer & Supplier Management',
            description: 'Maintain detailed records of your customers and suppliers with transaction history.'
        },
        {
            icon: '📊',
            title: 'Business Reports',
            description: 'Generate daily and monthly sales reports with visual charts and insights.'
        },
        {
            icon: '⚡',
            title: 'Real-time Dashboard',
            description: 'Get instant overview of your business performance with key metrics and alerts.'
        }
    ];

    const benefits = [
        '📈 Increase sales visibility and tracking',
        '🎯 Reduce stock-outs with automated alerts',
        '💡 Make data-driven business decisions',
        '⏰ Save time with automated calculations',
        '📱 Access from anywhere, anytime',
        '🔒 Secure and reliable data storage'
    ];

    return (
        <div className="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50">
            {/* Header */}
            <header className="bg-white/80 backdrop-blur-sm border-b border-gray-200 sticky top-0 z-50">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="flex justify-between items-center py-4">
                        <div className="flex items-center gap-3">
                            <AppLogo className="h-8 w-8" />
                            <span className="text-xl font-bold text-gray-900">BusinessPro</span>
                        </div>
                        <div className="flex gap-3">
                            <Button 
                                variant="outline"
                                onClick={() => router.get('/login')}
                            >
                                Sign In
                            </Button>
                            <Button 
                                onClick={() => router.get('/register')}
                                className="bg-blue-600 hover:bg-blue-700"
                            >
                                Get Started Free
                            </Button>
                        </div>
                    </div>
                </div>
            </header>

            {/* Hero Section */}
            <section className="relative overflow-hidden py-20 sm:py-32">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="text-center">
                        <h1 className="text-4xl sm:text-6xl font-bold text-gray-900 mb-6">
                            🚀 Complete Business
                            <span className="text-blue-600"> Management</span>
                            <br />for MSMEs
                        </h1>
                        <p className="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                            Streamline your micro, small, and medium enterprise with our all-in-one business management platform. 
                            Track sales, manage inventory, monitor finances, and grow your business with confidence.
                        </p>
                        <div className="flex flex-col sm:flex-row gap-4 justify-center">
                            <Button 
                                size="lg"
                                onClick={() => router.get('/register')}
                                className="bg-blue-600 hover:bg-blue-700 text-lg px-8 py-3"
                            >
                                🎯 Start Managing Your Business
                            </Button>
                            <Button 
                                variant="outline" 
                                size="lg"
                                onClick={() => router.get('/login')}
                                className="text-lg px-8 py-3"
                            >
                                📊 View Demo Dashboard
                            </Button>
                        </div>
                    </div>
                </div>
            </section>

            {/* Features Grid */}
            <section className="py-20 bg-white">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="text-center mb-16">
                        <h2 className="text-3xl font-bold text-gray-900 mb-4">
                            ✨ Everything Your Business Needs
                        </h2>
                        <p className="text-lg text-gray-600 max-w-2xl mx-auto">
                            Comprehensive tools designed specifically for small and medium businesses
                        </p>
                    </div>
                    
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        {features.map((feature, index) => (
                            <Card key={index} className="hover:shadow-lg transition-shadow duration-300 border-0 shadow-md">
                                <CardHeader>
                                    <div className="text-4xl mb-2">{feature.icon}</div>
                                    <CardTitle className="text-xl">{feature.title}</CardTitle>
                                </CardHeader>
                                <CardContent>
                                    <CardDescription className="text-gray-600 leading-relaxed">
                                        {feature.description}
                                    </CardDescription>
                                </CardContent>
                            </Card>
                        ))}
                    </div>
                </div>
            </section>

            {/* Benefits Section */}
            <section className="py-20 bg-gradient-to-r from-blue-600 to-purple-600">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="text-center mb-16">
                        <h2 className="text-3xl font-bold text-white mb-4">
                            🌟 Why Choose BusinessPro?
                        </h2>
                        <p className="text-xl text-blue-100 max-w-2xl mx-auto">
                            Join thousands of successful businesses that trust our platform
                        </p>
                    </div>
                    
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto">
                        {benefits.map((benefit, index) => (
                            <div key={index} className="flex items-center gap-3 text-white text-lg">
                                <span className="text-2xl">{benefit.split(' ')[0]}</span>
                                <span>{benefit.substring(benefit.indexOf(' ') + 1)}</span>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            {/* Demo Preview */}
            <section className="py-20 bg-gray-50">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="text-center mb-16">
                        <h2 className="text-3xl font-bold text-gray-900 mb-4">
                            📱 Beautiful & Intuitive Interface
                        </h2>
                        <p className="text-lg text-gray-600 max-w-2xl mx-auto">
                            Modern, clean design that makes business management a pleasure
                        </p>
                    </div>
                    
                    <div className="bg-white rounded-2xl shadow-2xl p-8 max-w-5xl mx-auto">
                        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div className="bg-green-50 p-6 rounded-lg">
                                <div className="text-3xl mb-3">💰</div>
                                <h3 className="font-semibold text-lg mb-2">Today's Sales</h3>
                                <div className="text-2xl font-bold text-green-600">$2,450</div>
                                <p className="text-sm text-gray-500">+15% from yesterday</p>
                            </div>
                            <div className="bg-blue-50 p-6 rounded-lg">
                                <div className="text-3xl mb-3">📦</div>
                                <h3 className="font-semibold text-lg mb-2">Products</h3>
                                <div className="text-2xl font-bold text-blue-600">127</div>
                                <p className="text-sm text-gray-500">3 need restocking</p>
                            </div>
                            <div className="bg-purple-50 p-6 rounded-lg">
                                <div className="text-3xl mb-3">🤝</div>
                                <h3 className="font-semibold text-lg mb-2">Customers</h3>
                                <div className="text-2xl font-bold text-purple-600">89</div>
                                <p className="text-sm text-gray-500">5 new this week</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* CTA Section */}
            <section className="py-20 bg-white">
                <div className="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
                    <h2 className="text-3xl font-bold text-gray-900 mb-4">
                        🚀 Ready to Transform Your Business?
                    </h2>
                    <p className="text-xl text-gray-600 mb-8">
                        Join the growing community of successful MSME owners who trust BusinessPro 
                        to manage and grow their businesses.
                    </p>
                    <div className="flex flex-col sm:flex-row gap-4 justify-center">
                        <Button 
                            size="lg"
                            onClick={() => router.get('/register')}
                            className="bg-blue-600 hover:bg-blue-700 text-lg px-8 py-3"
                        >
                            🎯 Start Your Free Trial
                        </Button>
                        <Button 
                            variant="outline" 
                            size="lg"
                            onClick={() => router.get('/login')}
                            className="text-lg px-8 py-3"
                        >
                            💼 I Already Have an Account
                        </Button>
                    </div>
                    <p className="text-sm text-gray-500 mt-4">
                        No credit card required • Setup in 5 minutes • Cancel anytime
                    </p>
                </div>
            </section>

            {/* Footer */}
            <footer className="bg-gray-900 text-white py-12">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="text-center">
                        <div className="flex items-center justify-center gap-3 mb-4">
                            <AppLogo className="h-8 w-8 text-blue-400" />
                            <span className="text-xl font-bold">BusinessPro</span>
                        </div>
                        <p className="text-gray-400 mb-4">
                            Empowering MSMEs with smart business management tools
                        </p>
                        <div className="text-sm text-gray-500">
                            © 2024 BusinessPro. Built with ❤️ for small businesses.
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    );
}