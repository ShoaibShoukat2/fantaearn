@extends('admin.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        @lang('Balance Details for') 
                        @if($user->firstname || $user->lastname)
                            {{ $user->firstname }} {{ $user->lastname }}
                        @else
                            {{ $user->username }}
                        @endif
                        <small class="text-muted">({{ $user->username }})</small>
                        @if($user->refBy)
                            <br>
                            <small class="text-info">
                                <i class="la la-user-plus"></i> @lang('Referred by'): 
                                <a href="{{ route('admin.users.detail', $user->refBy->id) }}" class="text-primary">
                                    {{ $user->refBy->email }}
                                </a>
                            </small>
                        @endif
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Balance Summary -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h4 class="text-white">{{ showAmount($user->balance ?? 0) }} {{ $general->cur_text }}</h4>
                                    <p class="mb-0">@lang('Current Balance')</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <h4 class="text-white">{{ showAmount($totalCredits ?? 0) }} {{ $general->cur_text }}</h4>
                                    <p class="mb-0">@lang('Total Credits')</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body text-center">
                                    <h4 class="text-white">{{ showAmount($totalDebits ?? 0) }} {{ $general->cur_text }}</h4>
                                    <p class="mb-0">@lang('Total Debits')</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <h4 class="text-white">{{ $transactions->total() ?? 0 }}</h4>
                                    <p class="mb-0">@lang('Total Transactions')</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Balance Breakdown by Transaction Type -->
                    <div class="row mb-4">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">@lang('Balance Breakdown by Transaction Type')</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>@lang('Transaction Type')</th>
                                                    <th>@lang('Type')</th>
                                                    <th>@lang('Count')</th>
                                                    <th>@lang('Total Amount')</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($balanceByType as $type)
                                                    <tr>
                                                        <td>
                                                            <span class="badge badge--{{ $type->remark == 'balance_add' ? 'success' : ($type->remark == 'balance_subtract' ? 'danger' : 'primary') }}">
                                                                {{ ucwords(str_replace('_', ' ', $type->remark)) }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            @if($type->trx_type == '+')
                                                                <span class="badge badge--success">@lang('Credit')</span>
                                                            @else
                                                                <span class="badge badge--danger">@lang('Debit')</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ $type->count }}</td>
                                                        <td>
                                                            <span class="fw-bold @if($type->trx_type == '+') text--success @else text--danger @endif">
                                                                {{ $type->trx_type }}{{ showAmount($type->total_amount) }} {{ $general->cur_text }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="4" class="text-center text-muted">@lang('No transaction types found')</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction History -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-header">
                    <h6 class="card-title mb-0">@lang('Complete Transaction History')</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('TRX')</th>
                                    <th>@lang('Transacted')</th>
                                    <th>@lang('Amount')</th>
                                    <th>@lang('Post Balance')</th>
                                    <th>@lang('Detail')</th>
                                    <th>@lang('Date')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $trx)
                                    <tr>
                                        <td>
                                            <strong>{{ getNumericTrx($trx) }}</strong>
                                        </td>
                                        <td>
                                            @if($trx->trx_type == '+')
                                                <span class="badge badge--success">@lang('Credit')</span>
                                            @else
                                                <span class="badge badge--danger">@lang('Debit')</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="fw-bold @if($trx->trx_type == '+') text--success @else text--danger @endif">
                                                {{ $trx->trx_type }} {{ showAmount($trx->amount) }} {{ $general->cur_text }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="fw-bold">{{ showAmount($trx->post_balance) }} {{ $general->cur_text }}</span>
                                        </td>
                                        <td>
                                            <span class="badge badge--{{ $trx->remark == 'balance_add' ? 'success' : ($trx->remark == 'balance_subtract' ? 'danger' : 'primary') }}">
                                                {{ ucwords(str_replace('_', ' ', $trx->remark)) }}
                                            </span>
                                            @if($trx->details)
                                                <br><small class="text-muted">{{ $trx->details }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            {{ showDateTime($trx->created_at) }}<br>
                                            <small class="text-muted">{{ diffForHumans($trx->created_at) }}</small>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">{{ $emptyMessage }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($transactions->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($transactions) }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <div class="d-flex flex-wrap justify-content-end gap-2 align-items-center">
        <a href="{{ route('admin.report.transaction') }}" class="btn btn--secondary">
            <i class="la la-arrow-left"></i> @lang('Back to Transactions')
        </a>
        <a href="{{ route('admin.users.detail', $user->id) }}" class="btn btn--primary">
            <i class="la la-user"></i> @lang('View User Profile')
        </a>
    </div>
@endpush