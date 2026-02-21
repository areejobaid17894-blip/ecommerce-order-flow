<!DOCTYPE html>
<html>
<head>
    <title>Admin Orders</title>
</head>
<body>
    <h1>All Orders</h1>

    @if(session('message'))
        <p style="color: green">{{ session('message') }}</p>
    @endif

    @if(session('error'))
        <p style="color: red">{{ session('error') }}</p>
    @endif

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Status</th>
                <th>Total Amount</th>
                <th>Items</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->status }}</td>
                    <td>${{ $order->total_amount }}</td>
                    <td>
                        <ul>
                            @foreach($order->items as $item)
                                <li>{{ $item->product->name }} x {{ $item->quantity }} = ${{ $item->price * $item->quantity }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>
                        @if($order->status !== 'refunded')
                            <form action="{{ url('/admin/orders/' . $order->id . '/refund') }}" method="POST">
                                @csrf
                                <button type="submit">Refund</button>
                            </form>
                        @else
                            Refunded
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
