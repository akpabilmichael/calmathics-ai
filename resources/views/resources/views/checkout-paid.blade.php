```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payment Successful | CalMathics</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-900">

    <div class="max-w-3xl mx-auto px-6 py-16">

        <div class="bg-white rounded-2xl shadow-lg p-8 md:p-10">

            <div class="text-center">

                <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-green-100 flex items-center justify-center">
                    <svg
                        class="w-10 h-10 text-green-600"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M5 13l4 4L19 7"
                        />
                    </svg>
                </div>

                <h1 class="text-3xl font-extrabold text-green-600">
                    Payment Successful!
                </h1>

                <p class="mt-3 text-gray-600">
                    Thank you for your purchase. Your CalMathics Toolkit order has been received.
                </p>

            </div>

            <div class="mt-8 bg-gray-50 rounded-xl p-6">

                <h2 class="text-lg font-bold mb-5">
                    Order Details
                </h2>

                <div class="mt-8 bg-gray-50 rounded-xl p-6">

                    <h2 class="text-lg font-bold mb-5">
                        Order Details
                    </h2>

                    <div class="grid grid-cols-[140px_1fr] gap-y-4 text-sm">

                        <div class="text-gray-500">Order Number</div>
                        <div class="font-semibold">{{ $order->order_number }}</div>

                        <div class="text-gray-500">Product</div>
                        <div class="font-semibold">{{ $order->product }}</div>

                        <div class="text-gray-500">Quantity</div>
                        <div class="font-semibold">{{ $order->quantity }}</div>

                        <div class="text-gray-500">Amount Paid</div>
                        <div class="font-bold text-green-600">
                            GHS {{ number_format($order->amount, 2) }}
                        </div>

                        <div class="text-gray-500">Payment Status</div>
                        <div class="font-semibold text-green-600">Paid</div>

                    </div>

                </div>
            
            </div>

            <div class="mt-6 p-4 bg-blue-50 rounded-xl text-sm text-blue-800">
                We will process your order and arrange delivery using the information you provided during checkout.
            </div>

            <a
                href="{{ url('/') }}"
                class="block w-full mt-8 bg-blue-600 hover:bg-blue-700 text-white text-center font-bold py-4 rounded-xl transition"
            >
                Return to CalMathics
            </a>

        </div>

    </div>

</body>
</html>
```
