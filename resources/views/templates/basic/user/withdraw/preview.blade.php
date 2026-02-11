@extends($activeTemplate.'layouts.master')
<style>
    .bg-111 {
        --tw-bg-opacity: 1;
        background: linear-gradient(to right, #ff6c00, #ff6c00, #ff6c00, #ff6c00, #00adfc);
    }

    .bg-pink {
        --tw-bg-opacity: 1;
        background: linear-gradient(to right, #ff6c00, #ff6c00, #ff6c00, #ff6c00, #ff6c00);
    }
</style>
</head>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Fonts -->
<link rel="stylesheet" href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="/assets/output.css">
<!--<script src="https://cdn.tailwindcss.com"></script>-->
<!--<script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp"></script>-->
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    oranagish: "#f57224",
                    grayish: "#f5f5f5",
                    bluish: "#2abbe8",
                },
            }
        }
    }
</script>

<!-- Scripts -->
<style>
    [wire\:loading], [wire\:loading\.delay], [wire\:loading\.inline-block], [wire\:loading\.inline], [wire\:loading\.block], [wire\:loading\.flex], [wire\:loading\.table], [wire\:loading\.grid], [wire\:loading\.inline-flex] {
        display: none;
    }

    [wire\:loading\.delay\.shortest], [wire\:loading\.delay\.shorter], [wire\:loading\.delay\.short], [wire\:loading\.delay\.long], [wire\:loading\.delay\.longer], [wire\:loading\.delay\.longest] {
        display:none;
    }

    [wire\:offline] {
        display: none;
    }

    [wire\:dirty]:not(textarea):not(input):not(select) {
        display: none;
    }

    input:-webkit-autofill, select:-webkit-autofill, textarea:-webkit-autofill {
        animation-duration: 50000s;
        animation-name: livewireautofill;
    }

    @keyframes livewireautofill { from {} }
</style>

<main>
    <section class="pb-20"> <!-- Added padding-bottom to create space at the bottom -->
        <div class="flex justify-center">
            <img src="https://fantaearn.com/Whats-App-Image-2024-12-01-at-23-09-41-14034985-removebg-preview.png" style="width:300px;height:150px;">
        </div>

        <div class="px-4 py-10 max-w-lg mx-auto space-y-6">
            <h8 class="text-center text-white">The withdrawal time of FANTA EARN is usually within 2 ~ 24 hours, and there was no service fee for withdrawal. The terms and conditions contained herein may be changed or modified at any time. Your continued participation in the program means that you accept any changes or modifications to these terms and conditions. In the event of fraud or other related behaviors, including but not limited to the above examples, FANTA EARN reserves the right to warn or freeze your account</h8>
        </div>
        
        <div class="px-4 max-w-lg mx-auto">
            <form action="{{ route('user.withdraw.submit') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <x-viser-form identifier="id" identifierValue="{{ $withdraw->method->form_id }}"></x-viser-form>
                <div class="flex items-center justify-start mt-6 mb-10"> <!-- Added margin top and bottom -->
                    <button type="submit" 
                        style="background-color: #ff6c00; color: white;" 
                        class="hover:bg-purple-800 focus:outline-none focus:ring-4 focus:ring-purple-300 font-bold rounded-full text-xl px-5 py-2.5 mb-2 dark:bg-purple-600 dark:hover:bg-purple-700 dark:focus:ring-purple-900 text-left block">
                        Submit
                    </button>
                </div>
            </form>
        </div>
    </section>
</main>

@push('script')
<script type="text/javascript">
    (function ($) {
            "use strict";
            $('select[name=method_code]').change(function(){
                if(!$('select[name=method_code]').val()){
                    $('.preview-details').addClass('d-none');
                    return false;
                }
                var resource = $('select[name=method_code] option:selected').data('resource');
                var fixed_charge = parseFloat(resource.fixed_charge);
                var percent_charge = parseFloat(resource.percent_charge);
                var rate = parseFloat(resource.rate)
                var toFixedDigit = 2;
                $('.min').text(parseFloat(resource.min_limit).toFixed(2));
                $('.max').text(parseFloat(resource.max_limit).toFixed(2));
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
                if (resource.currency != '{{ $general->cur_text }}') {
                    var rateElement = `<span>@lang('Conversion Rate')</span> <span class="fw-bold">1 {{__($general->cur_text)}} = <span class="rate">${rate}</span>  <span class="base-currency">${resource.currency}</span></span>`;
                    $('.rate-element').html(rateElement);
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
                var receivable = parseFloat((parseFloat(amount) - parseFloat(charge))).toFixed(2);
                $('.receivable').text(receivable);
                var final_amo = parseFloat(parseFloat(receivable)*rate).toFixed(toFixedDigit);
                $('.final_amo').text(final_amo);
                $('.base-currency').text(resource.currency);
                $('.method_currency').text(resource.currency);
                $('input[name=amount]').on('input');
            });
            $('input[name=amount]').on('input',function(){
                var data = $('select[name=method_code]').change();
                $('.amount').text(parseFloat($(this).val()).toFixed(2));
            });
        })(jQuery);
</script>
@endpush