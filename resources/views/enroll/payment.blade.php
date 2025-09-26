<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Payment - {{ $enrollment->program->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Complete Your Payment</h3>
                    
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <p class="text-green-800">🎉 Great news! Your enrollment has been approved.</p>
                    </div>

                    <div class="mb-6">
                        <h4 class="font-semibold text-lg mb-2">Enrollment Details</h4>
                        <ul class="space-y-2 text-gray-700">
                            <li><strong>Student:</strong> {{ $enrollment->student_name }}</li>
                            <li><strong>Program:</strong> {{ $enrollment->program->name }}</li>
                            <li><strong>Amount:</strong> ${{ $enrollment->program->price ?? '299' }}</li>
                        </ul>
                    </div>

                    <form method="POST" action="{{ route('enroll.processPayment', $enrollment) }}">
                        @csrf
                        
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-3">Payment Method</label>
                            <div class="space-y-3">
                                <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                    <input type="radio" name="payment_method" value="stripe" class="mr-3" checked>
                                    <div>
                                        <div class="font-medium">💳 Credit/Debit Card (Stripe)</div>
                                        <div class="text-sm text-gray-500">Pay securely with your card</div>
                                    </div>
                                </label>
                                <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                                    <input type="radio" name="payment_method" value="cash" class="mr-3">
                                    <div>
                                        <div class="font-medium">💵 Cash Payment</div>
                                        <div class="text-sm text-gray-500">Pay in person at our office</div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div id="stripe-form" class="mb-6">
                            <div id="card-element" class="p-3 border border-gray-300 rounded-md">
                                <!-- Stripe Elements will create form elements here -->
                            </div>
                            <div id="card-errors" role="alert" class="text-red-600 text-sm mt-2"></div>
                        </div>

                        <div id="cash-info" class="mb-6 hidden">
                            <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                                <h4 class="font-medium text-blue-900 mb-2">Cash Payment Instructions</h4>
                                <p class="text-blue-800 text-sm">Please visit our office to complete your cash payment:</p>
                                <p class="text-blue-800 text-sm mt-1"><strong>Address:</strong> 123 Gateway Street, City, State 12345</p>
                                <p class="text-blue-800 text-sm"><strong>Hours:</strong> Mon-Fri 9AM-5PM</p>
                            </div>
                        </div>

                        <button type="submit" id="submit-button" class="w-full bg-green-600 text-white py-3 px-4 rounded-md hover:bg-green-700 transition">
                            <span id="button-text">Pay ${{ $enrollment->program->price ?? '299' }}</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://js.stripe.com/v3/"></script>
    <script>
        const stripe = Stripe('{{ env("STRIPE_KEY") }}');
        const elements = stripe.elements();
        const cardElement = elements.create('card');
        cardElement.mount('#card-element');

        // Toggle payment method forms
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const stripeForm = document.getElementById('stripe-form');
                const cashInfo = document.getElementById('cash-info');
                const buttonText = document.getElementById('button-text');
                
                if (this.value === 'stripe') {
                    stripeForm.classList.remove('hidden');
                    cashInfo.classList.add('hidden');
                    buttonText.textContent = 'Pay ${{ $enrollment->program->price ?? "299" }}';
                } else {
                    stripeForm.classList.add('hidden');
                    cashInfo.classList.remove('hidden');
                    buttonText.textContent = 'Confirm Cash Payment';
                }
            });
        });

        // Handle form submission
        document.getElementById('submit-button').addEventListener('click', async (event) => {
            event.preventDefault();
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
            
            if (paymentMethod === 'cash') {
                document.querySelector('form').submit();
                return;
            }

            const {token, error} = await stripe.createToken(cardElement);
            if (error) {
                document.getElementById('card-errors').textContent = error.message;
            } else {
                const hiddenInput = document.createElement('input');
                hiddenInput.setAttribute('type', 'hidden');
                hiddenInput.setAttribute('name', 'stripeToken');
                hiddenInput.setAttribute('value', token.id);
                document.querySelector('form').appendChild(hiddenInput);
                document.querySelector('form').submit();
            }
        });
    </script>
</x-app-layout>