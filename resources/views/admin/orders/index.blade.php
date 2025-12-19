@extends('admin.layout')
@section('title', 'Manage Orders')
@section('content')
<h1 class="text-3xl font-bold mb-8">Order History</h1>
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="text-left py-3 px-4">Order ID</th>
                <th class="text-left py-3 px-4">Customer</th>
                <th class="text-left py-3 px-4">Email</th>
                <th class="text-left py-3 px-4">Phone</th>
                <th class="text-left py-3 px-4">Total</th>
                <th class="text-left py-3 px-4">Status</th>
                <th class="text-left py-3 px-4">Date</th>
                <th class="text-left py-3 px-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr class="border-b hover:bg-gray-50">
                <td class="py-3 px-4 font-bold">#{{ $order->id }}</td>
                <td class="py-3 px-4">{{ $order->customer_name }}</td>
                <td class="py-3 px-4 text-sm">{{ $order->customer_email }}</td>
                <td class="py-3 px-4 text-sm">{{ $order->customer_phone }}</td>
                <td class="py-3 px-4 font-semibold">${{ number_format($order->total_amount, 2) }}</td>
                <td class="py-3 px-4">
                    <span class="px-2 py-1 rounded text-sm bg-yellow-100 text-yellow-800">{{ $order->status }}</span>
                </td>
                <td class="py-3 px-4 text-sm">{{ $order->created_at->format('M d, Y H:i') }}</td>
                <td class="py-3 px-4">
                    <a href="{{ route('admin.orders.show', $order->id) }}" class="text-blue-600 hover:text-blue-800">View</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="p-4">
        {{ $orders->links() }}
    </div>
</div>
@endsection