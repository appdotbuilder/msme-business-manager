import React from 'react';
import { AppShell } from '@/components/app-shell';
import { AppSidebar } from '@/components/app-sidebar';
import { AppContent } from '@/components/app-content';
import { SidebarInset } from '@/components/ui/sidebar';
import { Heading } from '@/components/heading';
import { Button } from '@/components/ui/button';
import { router } from '@inertiajs/react';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';

interface Transaction {
    id: number;
    transaction_number: string;
    type: string;
    customer: {
        name: string;
    };
    total_amount: string;
    transaction_date: string;
    status: string;
}

interface Product {
    id: number;
    name: string;
    sku: string;
    stock_quantity: number;
    min_stock: number;
}

interface Stats {
    total_customers: number;
    total_suppliers: number;
    total_products: number;
    low_stock_count: number;
    today_sales: string;
    month_sales: string;
    month_income: string;
    month_expenses: string;
}

interface MonthlySales {
    months: string[];
    sales: number[];
}

interface Props {
    stats: Stats;
    recentTransactions: Transaction[];
    lowStockProducts: Product[];
    monthlySales: MonthlySales;
    [key: string]: unknown;
}

export default function BusinessDashboard({ 
    stats, 
    recentTransactions, 
    lowStockProducts
}: Props) {
    const formatCurrency = (amount: string | number) => {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD'
        }).format(Number(amount));
    };

    const formatDate = (date: string) => {
        return new Date(date).toLocaleDateString();
    };

    const getStatusColor = (status: string) => {
        switch (status) {
            case 'completed':
                return 'text-green-600 bg-green-100';
            case 'pending':
                return 'text-yellow-600 bg-yellow-100';
            case 'cancelled':
                return 'text-red-600 bg-red-100';
            default:
                return 'text-gray-600 bg-gray-100';
        }
    };

    const getTransactionTypeColor = (type: string) => {
        return type === 'sale' ? 'text-green-600' : 'text-blue-600';
    };

    return (
        <AppShell variant="sidebar">
            <AppSidebar />
            <SidebarInset>
                <AppContent>
                    <div className="space-y-6">
                <div className="flex items-center justify-between">
                    <Heading>📊 Business Dashboard</Heading>
                    <div className="flex gap-2">
                        <Button 
                            onClick={() => router.get('/transactions/create?type=sale')}
                            className="bg-green-600 hover:bg-green-700"
                        >
                            💰 New Sale
                        </Button>
                        <Button 
                            onClick={() => router.get('/transactions/create?type=purchase')}
                            variant="outline"
                        >
                            🛒 New Purchase
                        </Button>
                    </div>
                </div>

                {/* Stats Grid */}
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <Card>
                        <CardHeader className="pb-2">
                            <CardTitle className="text-sm font-medium text-gray-600">Today's Sales</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-green-600">
                                {formatCurrency(stats.today_sales)}
                            </div>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="pb-2">
                            <CardTitle className="text-sm font-medium text-gray-600">Monthly Sales</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-blue-600">
                                {formatCurrency(stats.month_sales)}
                            </div>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="pb-2">
                            <CardTitle className="text-sm font-medium text-gray-600">Net Income</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-purple-600">
                                {formatCurrency(Number(stats.month_income) - Number(stats.month_expenses))}
                            </div>
                            <p className="text-xs text-gray-500 mt-1">This month</p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="pb-2">
                            <CardTitle className="text-sm font-medium text-gray-600">Low Stock Alert</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-red-600">
                                {stats.low_stock_count}
                            </div>
                            <p className="text-xs text-gray-500 mt-1">Products need restocking</p>
                        </CardContent>
                    </Card>
                </div>

                {/* Quick Stats */}
                <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <Card className="cursor-pointer hover:shadow-md transition-shadow"
                          onClick={() => router.get('/customers')}>
                        <CardHeader>
                            <CardTitle className="flex items-center gap-2">
                                🤝 Customers & Suppliers
                            </CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div className="space-y-2">
                                <div className="flex justify-between">
                                    <span>Customers</span>
                                    <span className="font-semibold">{stats.total_customers}</span>
                                </div>
                                <div className="flex justify-between">
                                    <span>Suppliers</span>
                                    <span className="font-semibold">{stats.total_suppliers}</span>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <Card className="cursor-pointer hover:shadow-md transition-shadow"
                          onClick={() => router.get('/products')}>
                        <CardHeader>
                            <CardTitle className="flex items-center gap-2">
                                📦 Inventory
                            </CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div className="space-y-2">
                                <div className="flex justify-between">
                                    <span>Total Products</span>
                                    <span className="font-semibold">{stats.total_products}</span>
                                </div>
                                <div className="flex justify-between">
                                    <span>Low Stock</span>
                                    <span className="font-semibold text-red-600">{stats.low_stock_count}</span>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <Card className="cursor-pointer hover:shadow-md transition-shadow"
                          onClick={() => router.get('/finance')}>
                        <CardHeader>
                            <CardTitle className="flex items-center gap-2">
                                💳 Finance
                            </CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div className="space-y-2">
                                <div className="flex justify-between">
                                    <span>Income</span>
                                    <span className="font-semibold text-green-600">
                                        {formatCurrency(stats.month_income)}
                                    </span>
                                </div>
                                <div className="flex justify-between">
                                    <span>Expenses</span>
                                    <span className="font-semibold text-red-600">
                                        {formatCurrency(stats.month_expenses)}
                                    </span>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </div>

                {/* Recent Transactions and Low Stock */}
                <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <Card>
                        <CardHeader>
                            <CardTitle className="flex items-center justify-between">
                                📈 Recent Transactions
                                <Button 
                                    variant="outline" 
                                    size="sm"
                                    onClick={() => router.get('/transactions')}
                                >
                                    View All
                                </Button>
                            </CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div className="space-y-3">
                                {recentTransactions.length > 0 ? (
                                    recentTransactions.map((transaction) => (
                                        <div key={transaction.id} 
                                             className="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                            <div>
                                                <div className="font-medium">
                                                    {transaction.transaction_number}
                                                </div>
                                                <div className="text-sm text-gray-600">
                                                    {transaction.customer.name} • {formatDate(transaction.transaction_date)}
                                                </div>
                                            </div>
                                            <div className="text-right">
                                                <div className={`font-semibold ${getTransactionTypeColor(transaction.type)}`}>
                                                    {formatCurrency(transaction.total_amount)}
                                                </div>
                                                <span className={`text-xs px-2 py-1 rounded-full ${getStatusColor(transaction.status)}`}>
                                                    {transaction.status}
                                                </span>
                                            </div>
                                        </div>
                                    ))
                                ) : (
                                    <p className="text-gray-500 text-center py-4">No transactions yet</p>
                                )}
                            </div>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle className="flex items-center justify-between">
                                ⚠️ Low Stock Alert
                                <Button 
                                    variant="outline" 
                                    size="sm"
                                    onClick={() => router.get('/products')}
                                >
                                    View All
                                </Button>
                            </CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div className="space-y-3">
                                {lowStockProducts.length > 0 ? (
                                    lowStockProducts.map((product) => (
                                        <div key={product.id} 
                                             className="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                                            <div>
                                                <div className="font-medium">{product.name}</div>
                                                <div className="text-sm text-gray-600">SKU: {product.sku}</div>
                                            </div>
                                            <div className="text-right">
                                                <div className="font-semibold text-red-600">
                                                    {product.stock_quantity} left
                                                </div>
                                                <div className="text-xs text-gray-500">
                                                    Min: {product.min_stock}
                                                </div>
                                            </div>
                                        </div>
                                    ))
                                ) : (
                                    <p className="text-green-600 text-center py-4">✅ All products well stocked!</p>
                                )}
                            </div>
                        </CardContent>
                    </Card>
                </div>

                {/* Quick Actions */}
                <Card>
                    <CardHeader>
                        <CardTitle>🚀 Quick Actions</CardTitle>
                        <CardDescription>
                            Common tasks to manage your business
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <Button 
                                variant="outline" 
                                className="h-auto p-4 flex flex-col gap-2"
                                onClick={() => router.get('/customers/create')}
                            >
                                <span className="text-xl">👤</span>
                                <span>Add Customer</span>
                            </Button>
                            <Button 
                                variant="outline" 
                                className="h-auto p-4 flex flex-col gap-2"
                                onClick={() => router.get('/products/create')}
                            >
                                <span className="text-xl">📦</span>
                                <span>Add Product</span>
                            </Button>
                            <Button 
                                variant="outline" 
                                className="h-auto p-4 flex flex-col gap-2"
                                onClick={() => router.get('/finance/create?type=income')}
                            >
                                <span className="text-xl">💰</span>
                                <span>Add Income</span>
                            </Button>
                            <Button 
                                variant="outline" 
                                className="h-auto p-4 flex flex-col gap-2"
                                onClick={() => router.get('/reports?type=daily')}
                            >
                                <span className="text-xl">📊</span>
                                <span>Daily Report</span>
                            </Button>
                        </div>
                    </CardContent>
                </Card>
                    </div>
                </AppContent>
            </SidebarInset>
        </AppShell>
    );
}