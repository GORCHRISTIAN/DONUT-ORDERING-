@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<h1 class="text-3xl font-bold mb-8">Dashboard</h1>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-gray-500 text-sm">Total Donuts</div>
        <div class="text-3xl font-bold text-pink-600">{{ $totalDonuts }}</div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-gray-500 text-sm">Total Orders</div>
        <div class="text-3xl font-bold text-blue-600">{{ $totalOrders }}</div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-gray-500 text-sm">Total Revenue</div>
        <div class="text-3xl font-bold text-green-600">${{ number_format($totalRevenue, 2) }}</div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-gray-500 text-sm">Categories</div>
        <div class="text-3xl font-bold text-purple-600">{{ $totalCategories }}</div>
    </div>
</div>

<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-xl font-bold mb-4">Recent Orders</h2>
    <table class="w-full">
        <thead>
            <tr class="border-b">
                <th class="text-left py-2">Order ID</th>
                <th class="text-left py-2">Customer</th>
                <th class="text-left py-2">Total</th>
                <th class="text-left py-2">Status</th>
                <th class="text-left py-2">Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentOrders as $order)
            <tr class="border-b">
                <td class="py-2">#{{ $order->id }}</td>
                <td class="py-2">{{ $order->customer_name }}</td>
                <td class="py-2">${{ number_format($order->total_amount, 2) }}</td>
                <td class="py-2">
                    <span class="px-2 py-1 rounded text-sm bg-yellow-100 text-yellow-800">{{ $order->status }}</span>
                </td>
                <td class="py-2">{{ $order->created_at->format('M d, Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection