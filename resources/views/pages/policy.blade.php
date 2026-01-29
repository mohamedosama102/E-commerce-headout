@extends('layouts.test')

@section('title', 'policy')

@section('content')
<div class="bg-white min-h-screen flex flex-col items-center justify-center font-sans p-5 text-center">

    <div class="w-full max-w-3xl">
        <h1 class="text-3xl font-bold mb-6">Return & Exchange Policy</h1>

        <!-- Return & Exchange Time Frame -->
        <section class="mb-8">
            <h2 class="text-xl font-semibold mb-4">Return & Exchange Time Frame</h2>
            <ul class="list-disc list-inside space-y-2 text-sm">
                <li>Return, refund, and size exchange must be processed within a maximum of 5 days after receiving the goods.</li>
                <li>Due to courier policy, we cannot open the package, but you can contact us within 5 days if there are any issues.</li>
            </ul>
        </section>

        <!-- How to Request -->
        <section class="mb-8">
            <h2 class="text-xl font-semibold mb-4">How to Request Return or Exchange</h2>
            <ul class="list-disc list-inside space-y-2 text-sm">
                <li>You can contact us through DM or email to apply for return or exchange.</li>
                <li>Please provide your order number and reason for return/exchange.</li>
            </ul>
        </section>

        <!-- Item Condition Requirements -->
        <section class="mb-8">
            <h2 class="text-xl font-semibold mb-4">Item Condition Requirements</h2>
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 text-sm mb-4">
                <p class="font-semibold">Important:</p>
                <p>Returned or exchanged items must be new, unused, and with tags attached. Otherwise, we will not process the return or exchange.</p>
            </div>
        </section>

        <!-- Shipping Fees -->
        <section class="mb-8">
            <h2 class="text-xl font-semibold mb-4">Shipping Fees</h2>
            <ul class="list-disc list-inside space-y-2 text-sm">
                <li>For returns: Customer bears the shipping fee for sending back the item.</li>
                <li>For exchanges: Customer bears the round-trip shipping fees (sending back and receiving the new item).</li>
            </ul>
        </section>

        <!-- International Orders -->
        <section class="mb-8">
            <h2 class="text-xl font-semibold mb-4">International Orders</h2>
            <ul class="list-disc list-inside space-y-2 text-sm">
                <li>Customs duties, taxes, and other additional charges are the responsibility of the recipient.</li>
            </ul>
        </section>

        <!-- Contact Info -->
        <section class="p-6 mb-8">
            <h2 class="text-xl font-semibold mb-3">Contact Information</h2>
            <p class="mb-2 text-sm">If you have any questions about our return and exchange policy, please contact us:</p>
            <ul class="list-disc list-inside space-y-1 text-sm">
                <li>Email: support@example.com</li>
                <li>Phone: +20 123 456 789</li>
                <li>Available: Sunday - Thursday, 9 AM - 6 PM</li>
            </ul>
        </section>

        <p class="text-center text-gray-500 text-xs mt-8">
            Last updated: January 2025
        </p>
    </div>

</div>
@endsection
