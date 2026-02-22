@extends($activeTemplate.'layouts.master')
@section('content')

@if (in_array(auth()->user()->pv, ['1r','2r','3r','4r','5r','6r','7r','8r','9r','10r']))
    <?php
        header("Location: /user/pending");
        exit;
    ?>
@endif

<style>
    .bg-pink {
        --tw-bg-opacity: 1;
        background: linear-gradient(to right, #ff6c00, #ff6c00, #ff6c00, #ff6c00, #ff6c00);
    }
    .bg-pink-702 {
        --tw-bg-opacity: 1;
        background: linear-gradient(to right, #ff6c00, #ff6c00, #ff6c00, #ff6c00, #ff6c00);
    }
    .selected {
        background: linear-gradient(to right, #0038b8, #0055c9, #0072da, #0090eb, #00adfc);
        background-color: blue;
    }
    .disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
</style>

<?php
use App\Models\Plan;

$user = auth()->user();
$plans = Plan::where('status', 1)->get();
?>

<!-- Logout Button -->
<div class="absolute right-4 top-4 rounded-full w-12 h-12 flex items-center justify-center bg-pink-702">
    <form action="{{ route('user.logout') }}" method="POST">
        @csrf
        <a onclick="event.preventDefault();this.closest('form').submit();"
            class="text-white font-extrabold text-3xl flex items-center cursor-pointer justify-center w-full h-full">
            <i class="bi bi-box-arrow-right mb-2"></i>
        </a>
    </form>
</div>

<main>
    <section>
        <!-- Logo -->
        <a href="home" class="h-44 flex items-center justify-center">
           <img src="https://fantaearn.com/Whats-App-Image-2024-12-01-at-23-09-41-14034985-removebg-preview.png" style="width:300px;height:150px;">
        </a>

        @auth
            @if(auth()->user()->pv === 're')
                <h2 class="text-4xl font-bold text-center mt-10" style="color: red;">
                    We Have Reviewed Your Trx Id. But Your Trx Id is Not Correct. Please Put Correct Trx Id And Submit Again.
                </h2>
            @endif
        @endauth 

        <div class="px-4 py-10 max-w-lg mx-auto">
            @auth
                @if(auth()->user()->plan_id != '0')
                    <h2 class="underline text-2xl font-bold text-center text-white mb-8">
                        Login session is expired please logout and login again! 
                    </h2>
                @endif
            @endauth 

            <!-- Package Selection -->
            <h2 class="underline text-2xl font-bold text-center text-white mb-8">
                Select Package 
            </h2>

            <form action="{{ route('user.deposit.qr.submit') }}" method="post" enctype="multipart/form-data" id="qrPaymentForm">
                @csrf
                
                <input type="hidden" name="amount" id="selectedAmount" required>
                <input type="hidden" name="plan_id" id="selectedPlanId" required>

                <div class="grid grid-cols-1 place-items-center gap-6 mb-8">
                    @foreach($plans as $plan)
                        <div onclick="{{ $user->plan_id == $plan->id ? '' : 'selectPlan('.$plan->id.', '.$plan->price.', this)' }}" 
                             style="background-color: #ff6c00;" 
                             class="flex flex-col items-center justify-center gap-2 w-48 py-4 rounded-xl cursor-pointer {{ $user->plan_id == $plan->id ? 'disabled' : '' }}"
                             data-plan-id="{{ $plan->id }}">
                            <h1 class="underline text-xl font-bold text-center text-white">{{ __($plan->name) }}</h1>
                            <h2 class="text-xl font-bold text-center text-white">{{ showAmount($plan->price) }} {{ $general->cur_text }}</h2>
                            @if ($user->plan_id == $plan->id)
                                <p class="text-sm text-white">Running Plan</p>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- QR Code Payment Section -->
                <div id="qrPaymentSection" style="display: none;">
                    <!-- QR Code Display -->
                    <div style="background: linear-gradient(135deg, #FDD835 0%, #F9A825 100%); padding: 25px; border-radius: 20px; text-align: center; margin: 20px auto;">
                        <div style="background: white; padding: 15px; border-radius: 15px; margin-bottom: 20px;">
                            <h2 style="margin: 0; color: #000; font-size: 28px; font-weight: bold;">JazzCash | Raast</h2>
                        </div>
                        
                        <h3 style="color: #000; font-size: 24px; margin: 15px 0; font-weight: bold;">a4 mobile</h3>
                        
                        <div style="background: white; padding: 20px; border-radius: 15px; margin: 20px 0;">
                            <img src="/assets/QRcode.jpeg" alt="Scan QR Code" style="max-width: 280px; width: 100%; border: 3px solid #000; border-radius: 10px;">
                            <p style="margin: 10px 0 0 0; color: #666;">Scan to Pay</p>
                        </div>
                        
                        <div style="background: #D32F2F; padding: 20px; border-radius: 15px; margin: 20px 0;">
                            <h2 style="color: white; margin: 0 0 10px 0;">TILL ID</h2>
                            <h1 style="color: white; margin: 0; font-size: 42px; letter-spacing: 8px;">9826134117</h1>
                        </div>
                        
                        <div style="background: rgba(0,0,0,0.1); padding: 15px; border-radius: 10px; margin: 15px 0;">
                            <p style="color: #000; margin: 0;">📱 Dial <strong>*786*10#</strong><br>Enter TILL ID to pay via <strong>JazzCash</strong></p>
                        </div>
                        
                        <div style="background: #000; color: #FDD835; padding: 18px; border-radius: 15px; margin-top: 20px;">
                            <h3 style="margin: 0; font-size: 22px;">✓ QR PAYMENTS ACCEPTED HERE</h3>
                        </div>
                    </div>

                    <!-- Payment Screenshot Upload -->
                    <div class="mt-6 space-y-4">
                        <div>
                            <label class="block text-xl font-bold text-white mb-2">Upload Payment Screenshot *</label>
                            <input type="file" name="payment_screenshot" accept="image/jpeg,image/jpg,image/png" required
                                   class="block w-full text-white bg-pink rounded-lg cursor-pointer focus:outline-none p-2.5">
                            <p class="text-sm text-gray-300 mt-1">Accepted formats: JPG, JPEG, PNG</p>
                        </div>

                        <div>
                            <label class="block text-xl font-bold text-white mb-2">Transaction ID (Optional)</label>
                            <input type="text" name="transaction_id" placeholder="Enter Transaction ID"
                                   class="bg-pink text-white text-xl rounded-lg focus:ring-0 focus:border-0 border-0 placeholder:text-gray-300 block w-full p-2.5">
                        </div>

                        <div style="background: rgba(255,255,255,0.3); padding: 15px; border-radius: 10px;">
                            <p style="color: #D32F2F; margin: 0; font-weight: bold;">⚠️ After payment, upload screenshot for verification</p>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-center mt-6">
                        <button type="submit" class="text-white bg-pink hover:bg-orange-600 focus:outline-none focus:ring-4 focus:ring-orange-300 font-bold rounded-full text-xl px-8 py-3">
                            Submit Payment
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>
</main>

<script>
function selectPlan(planId, amount, element) {
    if (element.classList.contains("disabled")) {
        return;
    }
    
    // Remove selected class from all plans
    document.querySelectorAll('[data-plan-id]').forEach(el => {
        el.classList.remove('selected');
    });
    
    // Add selected class to clicked plan
    element.classList.add('selected');
    
    // Set hidden form values
    document.getElementById('selectedAmount').value = amount;
    document.getElementById('selectedPlanId').value = planId;
    
    // Show QR payment section
    document.getElementById('qrPaymentSection').style.display = 'block';
    
    // Scroll to QR section
    document.getElementById('qrPaymentSection').scrollIntoView({ behavior: 'smooth', block: 'start' });
}
</script>

@endsection
