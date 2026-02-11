@extends('admin.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10 ">
                <div class="card-body p-0">
                    <div class="table-responsive--md  table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                            <tr>
                                <th>@lang('User')</th>
                                <th>@lang('TRX / ID')</th>
                                <th>@lang('Transacted')</th>
                                <th>@lang('Amount')</th>
                                <th>@lang('Post Balance')</th>
                                <th>@lang('Referred By')</th>
                                <th>@lang('Detail')</th>
                                <th>@lang('Date')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($transactions as $trx)
                                <tr>
                                    <td>
                                        @if($trx->user)
                                            <span class="fw-bold">{{ $trx->user->firstname }} {{ $trx->user->lastname }}</span>
                                            <br>
                                            <span class="small">
                                                <a href="{{ route('admin.users.detail', $trx->user_id) }}"><span>@</span>{{ $trx->user->username }}</a>
                                            </span>
                                        @else
                                            <span class="text-muted">@lang('User not found')</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex flex-column">
                                            <div class="d-flex align-items-center">
                                                <strong class="text-primary me-2">{{ getNumericTrx($trx) }}</strong>
                                                <button class="btn btn-sm btn-outline-secondary copy-btn" 
                                                        onclick="copyToClipboard('{{ getNumericTrx($trx) }}')" 
                                                        title="Copy TRX">
                                                    <i class="la la-copy"></i>
                                                </button>
                                            </div>
                                            <small class="text-muted">ID: {{ $trx->id }}</small>
                                        </div>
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
                                            {{ $trx->trx_type }} {{showAmount($trx->amount)}} {{ $general->cur_text }}
                                        </span>
                                    </td>

                                    <td>
                                        @if($trx->user)
                                            <a href="{{ route('admin.report.balance.details', $trx->user_id) }}" class="fw-bold text-primary" title="View Balance Details">
                                                {{ showAmount($trx->post_balance) }} {{ $general->cur_text }}
                                            </a>
                                        @else
                                            <span class="fw-bold">{{ showAmount($trx->post_balance) }} {{ $general->cur_text }}</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($trx->user && $trx->user->refBy)
                                            <div>
                                                <a href="{{ route('admin.users.detail', $trx->user->refBy->id) }}" class="text-primary fw-bold" title="View Referrer Details">
                                                    {{ $trx->user->refBy->email }}
                                                </a>
                                                <br>
                                                <small class="text-muted">
                                                    <i class="la la-user"></i> {{ $trx->user->refBy->username }}
                                                </small>
                                            </div>
                                        @else
                                            <span class="text-muted">
                                                <i class="la la-minus"></i> @lang('No Referrer')
                                            </span>
                                        @endif
                                    </td>

                                    <td>{{ $trx->details }}</td>
                                    <td>
                                        {{ showDateTime($trx->created_at) }}<br>{{ diffForHumans($trx->created_at) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="8">{{ $emptyMessage }}</td>
                                </tr>
                            @endforelse

                            </tbody>
                        </table><!-- table end -->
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
        <form action="" method="GET" class="d-flex gap-2">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="@lang('Email/Username/TRX/ID')" value="{{ request()->search }}">
                <button class="btn btn--primary" type="submit"><i class="la la-search"></i></button>
            </div>
        </form>
    </div>
@endpush

@push('script')
<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Show success notification
        iziToast.success({
            message: 'TRX copied to clipboard: ' + text,
            position: 'topRight'
        });
    }).catch(function(err) {
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        
        iziToast.success({
            message: 'TRX copied to clipboard: ' + text,
            position: 'topRight'
        });
    });
}
</script>

<style>
.copy-btn {
    padding: 2px 6px;
    font-size: 12px;
    border: none;
    background: transparent;
    color: #6c757d;
    transition: all 0.3s ease;
}

.copy-btn:hover {
    color: #007bff;
    background: rgba(0, 123, 255, 0.1);
}

.copy-btn:active {
    transform: scale(0.95);
}
</style>
@endpush