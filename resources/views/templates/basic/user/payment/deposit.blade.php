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
</style>
<?php
use App\Models\Plan;

$user = auth()->user();
$plans = Plan::where('status', 1)->get();
$runningPlanId = $user->plan_id;
?>

<div class="absolute right-4 top-4 rounded-full w-12 h-12 flex items-center justify-center bg-pink-702">
    <form action="{{ route('user.logout') }}" >
        <input type="hidden" name="_token" value="C7mmnuhghG38VhET78N2WLItazl10cCCtLJqSux9">            <a onclick="event.preventDefault();this.closest('form').submit();"
            class="text-white font-extrabold text-3xl flex items-center cursor-pointer justify-center w-full h-full">
            <i class="bi bi-box-arrow-right mb-2"></i>
        </a>
    </form>
</div>
    
<form action="{{ route('user.deposit.insert') }}" method="post">
  @csrf

<div class="form-group" style="display: none;">
  <label class="form-label">@lang('Amount')</label>
  <div class="input-group">
    <input type="number" step="any" name="amount" class="form-control" value="{{ old('amount') }}" autocomplete="off" required>
    <span class="input-group-text">{{ $general->cur_text }}</span>
  </div>
</div>



  <main>
    <section>
        <a href="home" class="h-44 flex items-center justify-center">
           <img src="https://fantaearn.com/Whats-App-Image-2024-12-01-at-23-09-41-14034985-removebg-preview.png" style="width:300px;height:150px;">
        </a>
@auth
    @if(auth()->user()->pv === 're')
<style>
  .text-4xl {
    margin-top: 40px; /* Adjust the value as per your preference */
  }
</style>

<h2 class="text-4xl font-bold text-center" style="color: red;">We Have Reviewed Your Trx Id. But Your Trx Id is Not Correct. Please Put Correct Trx Id And Submit Again.</h2>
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
    
        <h2 class="underline text-2xl font-bold text-center text-white mb-8">
          Select Package 
        </h2>
<div class="grid grid-cols-1 place-items-center gap-6">
  @foreach($plans as $plan)
    <div onclick="{{ $user->plan_id == $plan->id ? '' : 'setAmount('.$plan->price.', this)' }}" style="background-color: #ff6c00;" class="flex flex-col items-center justify-center gap-2 w-48 py-4 bg-[#81007f] rounded-xl cursor-pointer {{ $user->plan_id == $plan->id ? 'selected' : '' }}">
      <!-- Removed the stars code -->
      <h1 class="underline text-xl font-bold text-center text-white">{{ __($plan->name) }}</h1>
      <h2 class="text-xl font-bold text-center text-white">{{ showAmount($plan->price) }} {{ $general->cur_text }}</h2>
      <h2 class="text-xl font-bold text-center text-white"></span>
      @if ($user->plan_id == $plan->id)
        <!-- Show running plan content here -->
        <p class="text-sm text-white">Running Plan</p>
      @endif
    </div>
  @endforeach
</div>
</div>
</section>

<div class="flex justify-center">
    <button type="submit" class="text-white bg-pink hover:bg-purple-800 focus:outline-none focus:ring-4 focus:ring-purple-300 font-bold rounded-full text-xl px-5 py-2.5 text-center mb-2 dark:bg-purple-600 dark:hover:bg-purple-700 dark:focus:ring-purple-900">Submit</button>
</div>

</main>
<script>
function setAmount(value, element) {
  if (element.classList.contains("disabled")) {
    return; // Do nothing if the plan box is disabled
  }
  
  // Remove "selected" class from all plan boxes
  var planBoxes = document.getElementsByClassName("w-48");
  for (var i = 0; i < planBoxes.length; i++) {
    planBoxes[i].classList.remove("selected");
  }

  // Add "selected" class to the clicked plan box
  element.classList.add("selected");

  document.getElementsByName("amount")[0].value = value;
  $('.btn-group .btn').removeClass('active');
  $('.btn-group .btn').each(function () {
    if ($(this).text().trim() === value.toString()) {
      $(this).addClass('active');
    }
  });
  $('select[name=gateway]').change();
}
</script>

<style>
.selected {
  background: linear-gradient(to right, #0038b8, #0055c9, #0072da, #0090eb, #00adfc);
  background-color: blue;
}

.disabled {
  opacity: 0.5;
  cursor: not-allowed;
}
</style>




  <main>
                          <input type="hidden" name="method_code">
                    <input type="hidden" name="currency">
    <section>
      <div class="px-4 pt-10 mb-20 max-w-lg mx-auto">
        <label for="method_code" class="block mb-2 text-xl font-bold text-white">Method</label>
        <select name="method_code" id="method_code" class="bg-pink text-black-100 text-xl rounded-lg focus:ring-0 focus:border-0 border-0 placeholder:text-gray-100 block w-full p-2.5" required>
                                    <option value=""> @lang('Select One')</option>

                     @foreach($gatewayCurrency as $data)
                                        <option value="{{$data->method_code}}" @selected(old('gateway') == $data->method_code) data-gateway="{{ $data }}">{{$data->name}}</option>
                                        @endforeach
                    
                    </select>
                    
      </div>
      <!--<div class="mb-4 flex justify-center">-->
      <!--  <button type="submit" class="text-white bg-pink hover:bg-purple-800 focus:outline-none focus:ring-4 focus:ring-purple-300 font-bold rounded-full text-xl px-5 py-2.5 text-center mb-2 dark:bg-purple-600 dark:hover:bg-purple-700 dark:focus:ring-purple-900">Submit</button>-->
      <!--</div>-->
    </section>
  </main>
</form>



@endsection

@push('script')
<script>
    (function ($) {
        "use strict";
        $('select[name=gateway]').change(function(){
            if(!$('select[name=gateway]').val()){
                $('.preview-details').addClass('d-none');
                return false;
            }
            var resource = $('select[name=gateway] option:selected').data('gateway');
            var fixed_charge = parseFloat(resource.fixed_charge);
            var percent_charge = parseFloat(resource.percent_charge);
            var rate = parseFloat(resource.rate)
            if(resource.method.crypto == 1){
                var toFixedDigit = 8;
                $('.crypto_currency').removeClass('d-none');
            }else{
                var toFixedDigit = 2;
                $('.crypto_currency').addClass('d-none');
            }
            $('.min').text(parseFloat(resource.min_amount).toFixed(2));
            $('.max').text(parseFloat(resource.max_amount).toFixed(2));
            var amount = parseFloat($('input[name=amount]').val());
            if (!amount) {
                amount = 0;
            }
            if(amount <= 0){
                $('.preview-details').addClass('d-none');
                return false;
            }
            $('.preview-details').removeClass('d-none');
            var charge = parseFloat(fixed_charge + (amount * percent_charge / 100)).toFixed(2);
            $('.charge').text(charge);
            var payable = parseFloat((parseFloat(amount) + parseFloat(charge))).toFixed(2);
            $('.payable').text(payable);
            var final_amo = (parseFloat((parseFloat(amount) + parseFloat(charge)))*rate).toFixed(toFixedDigit);
            $('.final_amo').text(final_amo);
            if (resource.currency != '{{ $general->cur_text }}') {
                var rateElement = '<span class="fw-bold">@lang('Conversion Rate')</span> <span><span  class="fw-bold">1 {{__($general->cur_text)}} = <span class="rate">'+rate+'</span>  <span class="base-currency">'+resource.currency+'</span></span></span>';
                $('.rate-element').html(rateElement)
                $('.rate-element').removeClass('d-none');
                $('.in-site-cur').removeClass('d-none');
                $('.rate-element').addClass('d-flex');
                $('.in-site-cur').addClass('d-flex');
            }else{
                $('.rate-element').html('')
                $('.rate-element').addClass('d-none');
                $('.in-site-cur').addClass('d-none');
                $('.rate-element').removeClass('d-flex');
                $('.in-site-cur').removeClass('d-flex');
            }
            $('.base-currency').text(resource.currency);
            $('.method_currency').text(resource.currency);
            $('input[name=currency]').val(resource.currency);
            $('input[name=method_code]').val(resource.method_code);
            $('input[name=amount]').on('input');
        });
        $('input[name=amount]').on('input',function(){
            $('.amount').text(parseFloat($(this).val()).toFixed(2));
            $('select[name=gateway]').change();
        });
        $('.btn-group .btn').click(function() {
            $('.btn-group .btn').removeClass('active');
            $(this).addClass('active');
        });
    })(jQuery);
</script>
@endpush
