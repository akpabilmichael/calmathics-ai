<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Order CalMathics toolkits in bulk for schools, organisations and classrooms. Request discounted institutional pricing and delivery across Ghana.">

    <title>Bulk & School Orders | CalMathics</title>

    <x-seo
        title="Bulk & School Orders"
        description="Order CalMathics toolkits in bulk for schools, organisations and classrooms. Request discounted institutional pricing and delivery across Ghana."
        :keywords="['bulk CalMathics toolkit order', 'school calculator order Ghana', 'institutional pricing', 'CalMathics for schools']"
    />

    <script src="https://cdn.tailwindcss.com"></script>
    @include('components.mobile-styles')
</head>

<body class="bg-gray-50 text-gray-900">

    <!-- Navbar -->
    <nav class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <a href="/" class="text-2xl font-bold">
                <span class="text-blue-600">Cal</span><span class="text-yellow-500">Mathics</span>
            </a>

            <a href="/checkout"
               class="text-sm font-medium text-gray-600 hover:text-blue-600">
                ← Back to Checkout
            </a>

        </div>
    </nav>


    <!-- Main -->
    <main class="max-w-5xl mx-auto px-6 py-16">

        <div class="text-center max-w-3xl mx-auto">

            <p class="text-sm font-semibold text-blue-600 uppercase tracking-wide">
                Bulk & Institutional Orders
            </p>

            <h1 class="text-4xl md:text-5xl font-bold mt-3">
                Ordering for a School or Organisation?
            </h1>

            <p class="text-gray-600 text-lg mt-5 leading-relaxed">
                If you need several CalMathics Toolkits for students, teachers,
                schools or an organisation, contact us directly for bulk orders,
                special pricing and delivery arrangements.
            </p>

        </div>


        <!-- Benefits -->
        <div class="grid md:grid-cols-3 gap-6 mt-12">

            <div class="bg-white border rounded-2xl p-6 shadow-sm">
                <div class="text-3xl mb-4">📦</div>

                <h2 class="font-bold text-lg">
                    Large Quantities
                </h2>

                <p class="text-gray-600 text-sm mt-2">
                    Order Toolkits for a class, school, district,
                    organisation or programme.
                </p>
            </div>


            <div class="bg-white border rounded-2xl p-6 shadow-sm">
                <div class="text-3xl mb-4">💰</div>

                <h2 class="font-bold text-lg">
                    Bulk Pricing
                </h2>

                <p class="text-gray-600 text-sm mt-2">
                    Discuss pricing based on your order quantity
                    and requirements.
                </p>
            </div>


            <div class="bg-white border rounded-2xl p-6 shadow-sm">
                <div class="text-3xl mb-4">🚚</div>

                <h2 class="font-bold text-lg">
                    Delivery Arrangements
                </h2>

                <p class="text-gray-600 text-sm mt-2">
                    We can discuss delivery arrangements for
                    larger orders.
                </p>
            </div>

        </div>


        <!-- Contact Card -->
        <div class="bg-white border rounded-2xl shadow-sm p-8 md:p-10 mt-10">

            <h2 class="text-2xl font-bold">
                Request a Bulk Order
            </h2>

            <p class="text-gray-600 mt-2">
                Contact CalMathics with your requirements and we will
                get back to you.
            </p>


            <div class="grid md:grid-cols-2 gap-6 mt-8">

                <!-- Email -->
                <a
                    href="mailto:info@calmathics.com"
                    class="border rounded-xl p-5 hover:border-blue-500 transition"
                >
                    <p class="text-sm text-gray-500">
                        Email
                    </p>

                    <p class="font-semibold text-blue-600 mt-1">
                        info@calmathics.com
                    </p>
                </a>


                <!-- Phone -->
                <div class="border rounded-xl p-5">

                    <p class="text-sm text-gray-500">
                        Phone / WhatsApp
                    </p>

                    <p class="font-semibold mt-1">
                        055 639 1176
                    </p>

                    <p class="font-semibold">
                        050 554 5723
                    </p>

                </div>

            </div>


            <div class="mt-8">

                <a
                    href="mailto:info@calmathics.com?subject=CalMathics%20Bulk%20Order%20Request"
                    class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold px-7 py-4 rounded-xl transition"
                >
                    Request Bulk Order
                </a>

            </div>

        </div>


        <!-- Normal Checkout -->
        <div class="text-center mt-10">

            <p class="text-gray-600 text-sm">
                Buying a smaller quantity?
            </p>

            <a
                href="/checkout"
                class="inline-block mt-2 font-semibold text-blue-600 hover:underline"
            >
                Return to normal checkout →
            </a>

        </div>

    </main>


    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 mt-16">

        <div class="max-w-7xl mx-auto px-6 py-8 text-center text-sm">

            © {{ date('Y') }} CalMathics EdTech Ltd. All rights reserved.

        </div>

    </footer>

    @include('components.cookie-consent')
</body>
</html>