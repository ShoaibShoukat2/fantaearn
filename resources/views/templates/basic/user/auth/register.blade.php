@extends($activeTemplate . 'layouts.frontend')
@section('content')

<style>
    .alert {
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 15px;
    }

    .alert-success {
        color: #155724;
        background-color: #d4edda;
        border-color: #c3e6cb;
    }

    .alert-danger {
        color: #721c24;
        background-color: #f8d7da;
        border-color: #f5c6cb;
    }

    .bg-333 {
        background: linear-gradient(to right, #ff6c00, #ff6c00);
    }

    .my-element {
        margin: 20px;
    }
</style>

<main>
    <section>
        <a href="home" class="h-44 flex items-center justify-center">
            <img src="https://fantaearn.com/Whats-App-Image-2024-12-01-at-23-09-41-14034985-removebg-preview.png" style="width:300px;height:150px;">
        </a>
        <div class="px-4 py-10 max-w-lg mx-auto">
            <h2 class="text-4xl font-bold text-center text-white mb-8">Signup</h2>

            <form class="action-form verify-gcaptcha loginForm" action="{{ route('user.register') }}" method="post">
                @csrf

                @php
                    $referralCode = session()->get('ref');
                    $displayInput = !empty($referralCode);
                    
                    // Debug: Also check if ref is in request
                    if (!$referralCode && request()->has('ref')) {
                        $referralCode = request()->get('ref');
                    }
                @endphp

                <!-- Referral Code -->
                <div class="mb-4">
                    <label for="Refferal" class="block mb-2 text-xl font-bold text-white">Referral Code</label>
                    <input type="text" id="Refferal" name="inviter_code" placeholder="Enter Referral Code here" required autocomplete
                        class="bg-333 text-gray-100 text-l rounded-lg focus:ring-0 focus:border-0 border-0 placeholder:text-gray-100 block w-full p-2.5"
                        value="{{ $referralCode }}" {{ $referralCode ? 'readonly' : '' }} />
                    
                    @if($referralCode)
                        <!-- Hidden field to ensure referral code is submitted -->
                        <input type="hidden" name="referral_backup" value="{{ $referralCode }}" />
                        <small class="text-green-400 mt-1 block">✓ Referral code automatically applied</small>
                    @endif
                </div>

                <!-- Username (Hidden Auto-generated) -->
                <input type="hidden" id="username" name="username" 
                       value="{{ old('username') }}" required autocomplete="username"
                       class="bg-333 text-gray-100 text-l rounded-lg focus:ring-0 focus:border-0 border-0 placeholder:text-gray-100 block w-full p-2.5" />

                <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        // Handle username generation
                        function generateRandomString(length) {
                            const characters = 'abcdefghijklmnopqrstuvwxyz';
                            let result = '';
                            for (let i = 0; i < length; i++) {
                                result += characters.charAt(Math.floor(Math.random() * characters.length));
                            }
                            return result;
                        }

                        const usernameInput = document.getElementById('username');
                        if (!usernameInput.value) {
                            usernameInput.value = generateRandomString(15);
                        }
                        
                        // Handle referral code from URL as backup
                        const urlParams = new URLSearchParams(window.location.search);
                        const refParam = urlParams.get('ref');
                        const referralInput = document.getElementById('Refferal');
                        
                        // If referral input is empty but URL has ref parameter, fill it
                        if (refParam && (!referralInput.value || referralInput.value.trim() === '')) {
                            referralInput.value = refParam;
                        }
                        
                        // Also check if URL path contains /ref/ pattern (in case of direct access)
                        const pathMatch = window.location.pathname.match(/\/ref\/([^\/]+)/);
                        if (pathMatch && pathMatch[1] && (!referralInput.value || referralInput.value.trim() === '')) {
                            referralInput.value = pathMatch[1];
                        }
                    });
                </script>

                <!-- Country (Hidden) -->
                <div class="form-group" style="display: none;">
                    <label class="form-label">@lang('Country')</label>
                    <select name="country" class="form-select form--select" required>
                        @foreach ($countries as $key => $country)
                            <option data-mobile_code="{{ $country->dial_code }}" value="{{ $country->country }}" data-code="{{ $key }}" {{ $country->country === 'Pakistan' ? 'selected' : '' }}>
                                {{ __($country->country) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- First Name -->
                <div class="mb-6">
                    <label for="firstname" class="block mb-2 text-xl font-bold text-white">First Name</label>
                    <input type="text" id="firstname" name="first_name" value="{{ old('first_name') }}" required autocomplete="given-name"
                        class="bg-333 text-gray-100 text-l rounded-lg focus:ring-0 focus:border-0 border-0 placeholder:text-gray-100 block w-full p-2.5"
                        placeholder="Enter Your First Name..." />
                </div>

                <!-- Last Name -->
                <div class="mb-6">
                    <label for="lastname" class="block mb-2 text-xl font-bold text-white">Last Name</label>
                    <input type="text" id="lastname" name="last_name" value="{{ old('last_name') }}" required autocomplete="family-name"
                        class="bg-333 text-gray-100 text-l rounded-lg focus:ring-0 focus:border-0 border-0 placeholder:text-gray-100 block w-full p-2.5"
                        placeholder="Enter Your Last Name..." />
                </div>

                <!-- Email -->
                <div class="mb-6">
                    <label for="email" class="block mb-2 text-xl font-bold text-white">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                        class="bg-333 text-gray-100 text-l rounded-lg focus:ring-0 focus:border-0 border-0 placeholder:text-gray-100 block w-full p-2.5"
                        placeholder="Enter Your Email..." />
                </div>

                <!-- Phone Number -->
                <input type="hidden" name="mobile_code">
                <input type="hidden" name="country_code">
                <div class="mb-6">
                    <label for="mobile" class="block mb-2 text-xl font-bold text-white">Phone Number</label>
                    <input type="number" id="mobile" name="mobile" value="{{ old('mobile') }}" required autocomplete="tel"
                        placeholder="Enter Your Phone Number..."
                        class="bg-333 text-gray-100 text-l rounded-lg focus:ring-0 focus:border-0 border-0 placeholder:text-gray-100 block w-full p-2.5" />
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label for="password" class="block mb-2 text-xl font-bold text-white">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="new-password"
                        placeholder="Enter Your Password..."
                        class="bg-333 text-gray-100 text-l rounded-lg focus:ring-0 focus:border-0 border-0 placeholder:text-gray-100 block w-full p-2.5" />
                </div>

                <!-- Confirm Password -->
                <div class="mb-6">
                    <label for="password_confirmation" class="block mb-2 text-xl font-bold text-white">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                        placeholder="Confirm Your Password..."
                        class="bg-333 text-gray-100 text-l rounded-lg focus:ring-0 focus:border-0 border-0 placeholder:text-gray-100 block w-full p-2.5" />
                </div>

                <!-- Back to login -->
                <p class="text-white font-medium text-l text-center mb-4">
                    Back To Login <a href="/user/login" class="underline underline-offset-1">Here</a>
                </p>

                <!-- Submit Button -->
                <div class="my-element mb-6">
                    <span class="flex items-center justify-center">
                        <button type="submit"
                            class="text-white bg-333 hover:bg-purple-800 focus:outline-none focus:ring-4 focus:ring-purple-300 font-bold rounded-full text-xl px-5 py-2.5 text-center mb-2">
                            Sign Up
                        </button>
                    </span>
                </div>
            </form>
        </div>
    </section>
</main>
@endsection

@push('script-lib')
<script src="{{ asset('assets/global/js/secure_password.js') }}"></script>
@endpush

@push('script')
<script>
    "use strict";
    (function($) {
        @if ($mobileCode)
            $(`option[data-code={{ $mobileCode }}]`).attr('selected', '');
        @endif

        $('select[name=country]').change(function() {
            $('input[name=mobile_code]').val($('select[name=country] :selected').data('mobile_code'));
            $('input[name=country_code]').val($('select[name=country] :selected').data('code'));
            $('.mobile-code').text('+' + $('select[name=country] :selected').data('mobile_code'));
        });
        $('input[name=mobile_code]').val($('select[name=country] :selected').data('mobile_code'));
        $('input[name=country_code]').val($('select[name=country] :selected').data('code'));
        $('.mobile-code').text('+' + $('select[name=country] :selected').data('mobile_code'));

        @if ($general->secure_password)
            $('input[name=password]').on('input', function() {
                secure_password($(this));
            });

            $('[name=password]').focus(function() {
                $(this).closest('.form-group').addClass('hover-input-popup');
            });

            $('[name=password]').focusout(function() {
                $(this).closest('.form-group').removeClass('hover-input-popup');
            });
        @endif

        $('.checkUser').on('focusout', function(e) {
            var url = '{{ route('user.checkUser') }}';
            var value = $(this).val();
            var token = '{{ csrf_token() }}';
            var data = {};

            if ($(this).attr('name') === 'mobile') {
                data.mobile = `${$('.mobile-code').text().substr(1)}${value}`;
            } else if ($(this).attr('name') === 'email') {
                data.email = value;
            } else if ($(this).attr('name') === 'username') {
                data.username = value;
            }
            data._token = token;

            $.post(url, data, function(response) {
                if (response.data != false && response.type == 'email') {
                    $('#existModalCenter').modal('show');
                } else if (response.data != false) {
                    $(`.${response.type}Exist`).text(`${response.type} already exists`);
                } else {
                    $(`.${response.type}Exist`).text('');
                }
            });
        });
    })(jQuery);
</script>
@endpush
