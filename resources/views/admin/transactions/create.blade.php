@extends('admin.layouts.master')

@section('content')
    <div class="page-title-box">
        <div class="row align-items-center">
            <div class="col-sm-6">
                <h4 class="page-title">{{ __('custom.add_transaction') }}</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#" class="ic-javascriptVoid">{{ __('custom.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.transactions.index') }}">{{ __('custom.transactions') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('custom.add_transaction') }}</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="mt-0 header-title">{{ __('custom.transaction_information') }}</h4>
                    
                    <form action="{{ route('admin.transactions.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="type">{{ __('custom.transaction_type') }} <span class="text-danger">*</span></label>
                                    <select class="form-control @error('type') is-invalid @enderror" 
                                            id="type" name="type" required>
                                        <option value="">{{ __('custom.select_transaction_type') }}</option>
                                        <option value="add" {{ old('type') == 'add' ? 'selected' : '' }}>
                                            {{ __('custom.add_balance') }}
                                        </option>
                                        <option value="reduce" {{ old('type') == 'reduce' ? 'selected' : '' }}>
                                            {{ __('custom.reduce_balance') }}
                                        </option>
                                        <option value="transfer" {{ old('type') == 'transfer' ? 'selected' : '' }}>
                                            {{ __('custom.transfer_balance') }}
                                        </option>
                                    </select>
                                    @error('type')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="account_id" id="account_label">{{ __('custom.select_account') }} <span class="text-danger">*</span></label>
                                    <select class="form-control select2 @error('account_id') is-invalid @enderror" 
                                            id="account_id" name="account_id" required>
                                        <option value="">{{ __('custom.select_account') }}</option>
                                        @foreach($accounts as $account)
                                            <option value="{{ $account->id }}" 
                                                    data-balance="{{ $account->current_balance }}"
                                                    {{ old('account_id') == $account->id ? 'selected' : '' }}>
                                                {{ $account->name }} ({{ number_format($account->current_balance, 2) }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('account_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small id="current-balance-display" class="form-text text-muted" style="display: none;">
                                        {{ __('custom.current_balance') }}: <span id="balance-amount"></span>
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="row" id="to_account_wrapper" style="display: none;">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="to_account_id">{{ __('custom.to_account') }} <span class="text-danger">*</span></label>
                                    <select class="form-control select2 @error('to_account_id') is-invalid @enderror" 
                                            id="to_account_id" name="to_account_id">
                                        <option value="">{{ __('custom.select_to_account') }}</option>
                                        @foreach($accounts as $account)
                                            <option value="{{ $account->id }}" 
                                                    {{ old('to_account_id') == $account->id ? 'selected' : '' }}>
                                                {{ $account->name }} ({{ number_format($account->current_balance, 2) }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('to_account_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small id="to-account-validation" class="form-text text-danger" style="display: none;">
                                        {{ __('custom.cannot_transfer_to_same_account') }}
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="amount">{{ __('custom.amount') }} <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0.01" 
                                           class="form-control @error('amount') is-invalid @enderror" 
                                           id="amount" name="amount" value="{{ old('amount') }}" 
                                           placeholder="{{ __('custom.enter_amount') }}" required>
                                    @error('amount')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    <small id="balance-validation" class="form-text text-danger" style="display: none;">
                                        {{ __('custom.insufficient_balance') }}
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="note">{{ __('custom.note') }}</label>
                                    <textarea class="form-control @error('note') is-invalid @enderror" 
                                              id="note" name="note" rows="3" 
                                              placeholder="{{ __('custom.enter_note') }}">{{ old('note') }}</textarea>
                                    @error('note')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="mdi mdi-save"></i> {{ __('custom.save') }}
                                    </button>
                                    <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary">
                                        <i class="mdi mdi-arrow-left"></i> {{ __('custom.cancel') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                width: '100%'
            });

            // Show/Hide To Account based on type
            $('#type').on('change', function() {
                if ($(this).val() === 'transfer') {
                    $('#to_account_wrapper').show();
                    $('#to_account_id').prop('required', true);
                    $('#account_label').text('{{ __("custom.from_account") }}');
                } else {
                    $('#to_account_wrapper').hide();
                    $('#to_account_id').prop('required', false);
                    $('#account_label').text('{{ __("custom.select_account") }}');
                }
                validateForm();
            });

            // Validate form on changes
            $('#account_id, #to_account_id, #amount').on('change input', function() {
                validateForm();
            });

            function validateForm() {
                var type = $('#type').val();
                var fromId = $('#account_id').val();
                var toId = $('#to_account_id').val();
                var amount = parseFloat($('#amount').val()) || 0;
                var balance = parseFloat($('#account_id').find('option:selected').data('balance')) || 0;
                var isValid = true;

                // Transfer validation
                if (type === 'transfer' && fromId && toId && fromId === toId) {
                    $('#to-account-validation').show();
                    isValid = false;
                } else {
                    $('#to-account-validation').hide();
                }

                // Balance validation (for reduce and transfer)
                if ((type === 'reduce' || type === 'transfer') && amount > balance) {
                    $('#balance-validation').show();
                    isValid = false;
                } else {
                    $('#balance-validation').hide();
                }

                $('button[type="submit"]').prop('disabled', !isValid);
            }

            // Trigger initial state
            if ($('#type').val()) {
                $('#type').trigger('change');
            }
            if ($('#account_id').val()) {
                $('#account_id').trigger('change');
            }
        });
    </script>
@endpush
