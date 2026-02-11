<?php

$pageTitle = 'wallet';

?>

@if (empty(auth()->user()->pv))
    <?php
        header("Location: /user/deposit");
        exit;
    ?>
@elseif (in_array(auth()->user()->pv, ['rt']))
    <?php
        header("Location: /user/pending");
        exit;
    ?>
@endif

@php
    $kycInfo = getContent('kyc_info.content',true);
@endphp
@extends($activeTemplate.'layouts.master')

@section('content')


    <main>
        <section>
    <a href="home" class="h-44 flex items-center justify-center">
           <img src="https://fantaearn.com/Whats-App-Image-2024-12-01-at-23-09-41-14034985-removebg-preview.png" style="width:300px;height:150px;">
        </a>
    <div class="px-4 pt-10 mb-10 max-w-lg mx-auto">
        <h2 class="text-4xl font-bold text-center text-white mb-8">Fanta Users !

<strong>Here We Have Great Opportunity For You All to Achieve Your Level Without Adding Members.</strong>
.
.

How?
.
.

We have An OFFER system. In which You can Easily Achieve Level With Your Own money and you will get almost 100% Cashback sometime Less according to Offer In Our Official Channel  .

.

For Further Information about Offer System please contact Our staff and Join our Group In Contact US.</h2>
        <p class="text-white font-medium text-lg text-center">
            {{ __($kycInfo->data_values->verification_content) }} 
        </p>
    </div>
    

</section>
    </main>
@endsection