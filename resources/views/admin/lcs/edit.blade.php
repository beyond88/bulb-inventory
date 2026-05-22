@extends('admin.layouts.master')

@section('content')
    <div class="page-title-box">
        <div class="row align-items-center">
            <div class="col-sm-6">
                <h4 class="page-title">{{ __('custom.edit_lc') }}</h4>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">{{ __('custom.dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.lcs.index') }}">{{ __('custom.lcs') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('custom.edit_lc') }}</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <form action="{{ route('admin.lcs.update', $lc->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="mt-0 header-title mb-4">{{ __('custom.lc_information') }}</h4>
                                
                                <div class="form-group">
                                    <label for="name">{{ __('custom.lc_name') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $lc->name) }}" required>
                                    @error('name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="dollar_price">{{ __('custom.price_usd') }} <span class="text-danger">*</span></label>
                                            <input type="number" step="0.01" min="0" class="form-control calc-input @error('dollar_price') is-invalid @enderror" 
                                                   id="dollar_price" name="dollar_price" value="{{ old('dollar_price', $lc->dollar_price) }}" required>
                                            @error('dollar_price')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="usd_rate">{{ __('custom.usd_rate') }} <span class="text-danger">*</span></label>
                                            <input type="number" step="0.0001" min="0" class="form-control calc-input @error('usd_rate') is-invalid @enderror" 
                                                   id="usd_rate" name="usd_rate" value="{{ old('usd_rate', $lc->usd_rate) }}" required>
                                            @error('usd_rate')
                                                <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <hr>
                                <h4 class="mt-0 header-title mb-4">{{ __('custom.expenses') }}</h4>
                                
                                <div id="expense-repeater">
                                    @php 
                                        $oldExpenses = old('expenses', $lc->expenses->toArray()); 
                                        if (empty($oldExpenses)) {
                                            $oldExpenses = [['expense_name' => '', 'amount' => 0]];
                                        }
                                    @endphp
                                    @foreach($oldExpenses as $index => $expense)
                                        <div class="row expense-row mb-2">
                                            <div class="col-md-6">
                                                <input type="text" name="expenses[{{$index}}][expense_name]" value="{{ $expense['expense_name'] ?? '' }}" class="form-control" placeholder="{{ __('custom.expense_name') }}" required>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="number" step="0.01" min="0" name="expenses[{{$index}}][amount]" value="{{ $expense['amount'] ?? 0 }}" class="form-control calc-input expense-amount" placeholder="{{ __('custom.amount_bdt') }}" required>
                                            </div>
                                            <div class="col-md-2">
                                                <button type="button" class="btn btn-danger remove-expense"><i class="mdi mdi-delete"></i></button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                
                                <button type="button" class="btn btn-success mt-2" id="add-expense"><i class="mdi mdi-plus"></i> {{ __('custom.add_expense') }}</button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body bg-light">
                                <h4 class="mt-0 header-title mb-4">{{ __('custom.calculation_breakdown') }}</h4>
                                
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td>{{ __('custom.usd_rate') }}</td>
                                        <td class="text-right"><strong id="calc-usd-rate-display">0.0000</strong></td>
                                    </tr>
                                    <tr>
                                        <td>{{ __('custom.lc_amount_bdt') }}</td>
                                        <td class="text-right"><strong id="calc-lc-amount">0.00</strong></td>
                                    </tr>
                                    <tr>
                                        <td>{{ __('custom.total_expense') }}</td>
                                        <td class="text-right"><strong id="calc-total-expense">0.00</strong></td>
                                    </tr>
                                    <tr class="border-top">
                                        <td><h5>{{ __('custom.final_cost') }}</h5></td>
                                        <td class="text-right"><h5 id="calc-final-cost" class="text-primary">0.00</h5></td>
                                    </tr>
                                    <tr>
                                        <td>{{ __('custom.per_dollar_actual_cost') }}</td>
                                        <td class="text-right"><strong id="calc-per-dollar-cost" class="text-success">0.0000</strong></td>
                                    </tr>
                                </table>
                                
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary btn-block">{{ __('custom.update') }}</button>
                                    <a href="{{ route('admin.lcs.index') }}" class="btn btn-secondary btn-block mt-2">{{ __('custom.cancel') }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            let expenseIndex = {{ count($oldExpenses) }};
            
            // Add repeater
            $('#add-expense').on('click', function() {
                const html = `
                    <div class="row expense-row mb-2">
                        <div class="col-md-6">
                            <input type="text" name="expenses[${expenseIndex}][expense_name]" class="form-control" placeholder="{{ __('custom.expense_name') }}" required>
                        </div>
                        <div class="col-md-4">
                            <input type="number" step="0.01" min="0" name="expenses[${expenseIndex}][amount]" value="0" class="form-control calc-input expense-amount" placeholder="{{ __('custom.amount_bdt') }}" required>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger remove-expense"><i class="mdi mdi-delete"></i></button>
                        </div>
                    </div>
                `;
                $('#expense-repeater').append(html);
                expenseIndex++;
                calculateBreakdown();
            });
            
            // Remove repeater
            $(document).on('click', '.remove-expense', function() {
                if ($('.expense-row').length > 1) {
                    $(this).closest('.expense-row').remove();
                    calculateBreakdown();
                } else {
                    alert("{{ __('custom.at_least_one_expense_required') }}");
                }
            });
            
            // Trigger calculation
            $(document).on('input', '.calc-input', function() {
                calculateBreakdown();
            });
            
            function calculateBreakdown() {
                let dollarPrice = parseFloat($('#dollar_price').val()) || 0;
                let usdRate = parseFloat($('#usd_rate').val()) || 0;
                
                let lcAmountBdt = dollarPrice * usdRate;
                
                let totalExpense = 0;
                $('.expense-amount').each(function() {
                    totalExpense += parseFloat($(this).val()) || 0;
                });
                
                let finalCost = lcAmountBdt + totalExpense;
                let perDollarCost = dollarPrice > 0 ? (totalExpense / dollarPrice) : 0;
                
                $('#calc-usd-rate-display').text(usdRate.toFixed(4));
                $('#calc-lc-amount').text(lcAmountBdt.toFixed(2));
                $('#calc-total-expense').text(totalExpense.toFixed(2));
                $('#calc-final-cost').text(finalCost.toFixed(2));
                $('#calc-per-dollar-cost').text(perDollarCost.toFixed(4));
            }
            
            // Init
            calculateBreakdown();
        });
    </script>
@endpush
