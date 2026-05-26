@extends('admin.layouts.master')

@section('content')

<div class="page-title-box">
    <div class="row align-items-center">
        <div class="col-sm-6">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#" class="ic-javascriptVoid">{{ __('custom.product') }}</a></li>
                <li class="breadcrumb-item active">{{ __('custom.edit_product') }}</li>
            </ol>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title">{{ __('custom.edit_product') }}</h4>
                <form class="form-validate edit-font" action="{{ route('admin.products.update', $product->id) }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">

                        <div class="form-group col-sm-12">
                            <label for="">{{ __('custom.name') }} <span class="error">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
                            @error('name')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>



                        <div class="form-group col-sm-6">
                            <label for="">{{ __('custom.category') }} <span class="error">*</span></label>
                            <select name="category_id" class="form-control select2" required>
                                <option value="">{{ __('custom.select_category') }}</option>
                                @foreach ($categories as $item)
                                    <option {{ $product->category_id == $item->id ? 'selected' : '' }}
                                        value="{{ $item->id }}">{{ $item->name }}</option>
                                    @foreach ($item->subCategory as $subCategory)
                                        @include('admin.product_categories.child-categories', [
                                            'sub_category' => $subCategory,
                                        ])
                                    @endforeach
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group col-sm-6">
                            <label for="">{{ __('custom.brand') }}</label>
                            <select name="brand_id" class="form-control select2">
                                <option value="">{{ __('custom.select_brand') }}</option>
                                @foreach ($brands as $item)
                                    <option value="{{ $item->id }}" @if($item->id == $product->brand_id) selected @endif>{{ $item->name }}</option>
                                @endforeach
                            </select>
                            @error('brand_id')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group col-sm-6">
                            <label for="">{{ __('custom.manufacturer') }}</label>
                            <select name="manufacturer_id" class="form-control select2">
                                <option value="">{{ __('custom.select_manufacturer') }}</option>
                                @foreach ($manufacturers as $item)
                                    <option value="{{ $item->id }}" @if($item->id == $product->manufacturer_id) selected @endif>{{ $item->name }}</option>
                                @endforeach
                            </select>
                            @error('manufacturer_id')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group col-sm-6">
                            <label for="">{{ __('custom.model') }}</label>
                            <input type="text" name="model" class="form-control" value="{{ $product->model }}">
                            @error('model')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="form-group col-sm-6">
                            <label for="">{{ __('custom.parts_no') }}</label>
                            <input type="text" name="parts_no" class="form-control" value="{{ old('parts_no', $product->parts_no) }}">
                            @error('parts_no')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group col-sm-6">
                            <label for="">{{ __('custom.weight_unit') }}</label>
                            <select name="weight_unit_id" class="form-control select2">
                                <option value="">{{ __('custom.select_weight_unit') }}</option>
                                @foreach ($weight_units as $item)
                                    <option value="{{ $item->id }}" @if($item->id == $product->weight_unit_id) selected @endif>{{ $item->name }}</option>
                                @endforeach
                            </select>
                            @error('weight_unit_id')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group col-sm-6">
                            <label for="" >{{ __('custom.measurement_unit') }}</label>
                            <select name="measurement_unit_id" class="form-control select2">
                                <option value="">{{ __('custom.select_measurement_unit') }}</option>
                                @foreach ($measurement_units as $item)
                                    <option value="{{ $item->id }}" @if($item->id == $product->measurement_unit_id) selected @endif>{{ $item->name }}</option>
                                @endforeach
                            </select>
                            @error('measurement_unit_id')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group col-sm-6">
                            <label class="d-block mb-3">{{ __('custom.tax') }}</label>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="tax_include"
                                    value="{{ \App\Models\Product::TAX_INCLUDED }}" name="tax_status"
                                    class="custom-control-input" @if($product->tax_status == \App\Models\Product::TAX_INCLUDED) checked="" @endif>
                                <label class="custom-control-label"
                                    for="tax_include">{{ __('custom.include') }}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="tax_exclude"
                                    value="{{ \App\Models\Product::TAX_EXCLUDED }}" name="tax_status"
                                    class="custom-control-input" @if($product->tax_status == \App\Models\Product::TAX_EXCLUDED) checked="" @endif>
                                <label class="custom-control-label"
                                    for="tax_exclude">{{ __('custom.exclude') }}</label>
                            </div>

                            @error('tax_exclude')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div id="custom-tax" class="form-group col-sm-6">
                            <label for="">{{ __('custom.custom_tax_amount') }} (%)</label>
                            <input type="number" name="custom_tax" class="form-control"
                                value="{{ $product->custom_tax }}" min="0" step="any">
                            @error('custom_tax')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group col-sm-12">
                            <label for="">{{ __('custom.notes') }}</label>
                            <input type="text" name="notes" class="form-control" value="{{ $product->notes }}">
                            @error('notes')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group col-sm-12">
                            <label for="">{{ __('custom.desc') }}</label>
                            <textarea class="form-control summernote" name="desc">{{ $product->desc }}</textarea>
                            @error('desc')
                                <p class="error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group col-sm-12">
                           <input type="hidden" name="is_variant" value="{{ $product->is_variant ? 1 : 0 }}">

                           <div class="col-sm-12 attribute_section">
                                <product-attribute-edit
                                    :attributes="{{ $attributes->toJson() }}"
                                    :product="{{ $product->toJson() }}"
                                    :variants="{{ $variants->toJson() }}"
                                    :validation-errors="{{ json_encode((object) $errors->messages()) }}">
                                </product-attribute-edit>
                            </div>


                            @error('attribute_data')
                                <p class="error">{{ $message }}</p>
                            @enderror

                            <div id="normal-fields-wrapper">
                                <div class="row">

                                    <div class="form-group col-sm-6">
                                        <label for="">{{ __('custom.sku') }} <span class="error">*</span></label>
                                        <input type="text" name="sku" class="form-control" value="{{ $product->sku }}" required>
                                        @error('sku')
                                            <p class="error">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="form-group col-sm-6">
                                        <label for="">Selling Price({{ currencySymbol() }}) <span
                                                class="error">*</span></label>
                                        <input type="number" name="price" class="form-control" value="{{ $product->price }}"
                                            step="any" required>
                                        @error('price')
                                            <p class="error">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="form-group col-sm-6">
                                        <label for="">{{ __('custom.weight') }}</label>
                                        <input type="number" step="any" name="weight" class="form-control"
                                            value="{{ $product->weight }}" min="0">
                                        @error('weight')
                                            <p class="error">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="col-sm-6">
                                        <div class="row">
                                            <div class="form-group col-sm-3">
                                                <label for="" >{{ __('custom.length') }}</label>
                                                <input type="number" name="dimension_l" class="form-control" min="0"
                                                    step="any" value="{{ $product->dimension_l }}">
                                                @error('dimension_l')
                                                    <p class="error">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <div class="form-group col-sm-3">
                                                <label for="" >{{ __('custom.width') }}</label>
                                                <input type="number" name="dimension_w" class="form-control" min="0"
                                                    value="{{ $product->dimension_w }}" step="any">
                                                @error('dimension_w')
                                                    <p class="error">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <div class="form-group col-sm-3">
                                                <label for="" >{{ __('custom.depth') }}</label>
                                                <input type="number" name="dimension_d" class="form-control" min="0"
                                                    value="{{ $product->dimension_d }}" step="any">
                                                @error('dimension_d')
                                                    <p class="error">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="form-group col-sm-6">
                            <label class="d-block mb-3">{{ __('custom.status') }} <span class="error">*</span></label>
                            <div
                                class="custom-control custom-control custom-checkbox custom-radio custom-control-inline">
                                <input type="radio" id="status_yes" {{ old('status',$product->status) == \App\Models\Product::STATUS_ACTIVE ? 'checked' : '' }}  value="{{ \App\Models\Product::STATUS_ACTIVE }}"
                                    name="status" class="custom-control-input" checked="">
                                <label class="custom-control-label" for="status_yes">{{__('custom.active')}}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="status_no"
                                    value="{{ \App\Models\Product::STATUS_INACTIVE }}" name="status"
                                    class="custom-control-input" {{ old('status',$product->status) == \App\Models\Product::STATUS_INACTIVE ? 'checked' : '' }}>
                                <label class="custom-control-label"
                                    for="status_no">{{ __('custom.inactive') }}</label>
                            </div>

                            @error('status')
                                <p class="error">{{ $message }}</p>
                            @enderror

                            <label class="d-block mb-3 mt-3">{{ __('custom.available_for') }} <span
                                    class="error">*</span></label>

                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="available_for_customer"
                                    value="{{ \App\Models\Product::SALE_AVAILABLE_FOR['customer'] }}"
                                    name="available_for" class="custom-control-input" @if($product->available_for == \App\Models\Product::SALE_AVAILABLE_FOR['customer'] ) checked="" @endif>
                                <label class="custom-control-label"
                                    for="available_for_customer">{{ __('custom.customer') }}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="available_for_warehouse"
                                    value="{{ \App\Models\Product::SALE_AVAILABLE_FOR['warehouse'] }}"
                                    name="available_for" class="custom-control-input" @if($product->available_for == \App\Models\Product::SALE_AVAILABLE_FOR['warehouse'] ) checked="" @endif>
                                <label class="custom-control-label"
                                    for="available_for_warehouse">{{ __('custom.warehouse') }}</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="available_for_all"
                                    value="{{ \App\Models\Product::SALE_AVAILABLE_FOR['all'] }}" name="available_for"
                                    class="custom-control-input" @if($product->available_for == \App\Models\Product::SALE_AVAILABLE_FOR['all'] ) checked="" @endif>
                                <label class="custom-control-label"
                                    for="available_for_all">{{ __('custom.both') }}</label>
                            </div>

                            @error('available_for')
                                <p class="error">{{ $message }}</p>
                            @enderror

                            <div class="custom-control custom-checkbox">
                                <label for="" class=" "></label><br>
                                <input class="form-check-input custom-control-input" type="checkbox" value="1"
                                    id="split_sale" name="split_sale" {{ $product->split_sale ? 'checked' : '' }}>
                                <label class="form-check-label custom-control-label checkbox-label" for="split_sale">
                                    {{ __('custom.is_split_sale') }}
                                </label>
                            </div>

                            <input type="hidden" name="is_batch_product" value="{{ $product->is_batch_product ? 1 : 0 }}">
                        </div>

                        <div class="col-sm-6">
                            {{-- Sub Products --}}
                            @php $existingSubProducts = $product->subProducts ?? collect(); @endphp
                            <div class="card">
                                <div class="card-header">
                                    <input type="hidden" name="enable_sub_products" value="0">
                                    <div class="d-flex align-items-center">
                                        <label class="switch mb-0">
                                            <input type="checkbox" id="enableSubProducts" name="enable_sub_products" value="1"
                                                {{ $existingSubProducts->isNotEmpty() ? 'checked' : '' }}>
                                            <span class="slider"></span>
                                        </label>
                                        <label for="enableSubProducts" class="mb-0 ml-2 font-weight-bold">
                                            Enable Package
                                        </label>
                                    </div>
                                </div>
                                <div id="subProductsSection" style="{{ $existingSubProducts->isNotEmpty() ? '' : 'display:none;' }}">
                                    <div class="card-body">
                                        <table class="table table-bordered" id="subProductsTable">
                                            <thead>
                                                <tr>
                                                    <th>Sub Product</th>
                                                    <th style="width:120px">Qty to Deduct</th>
                                                    <th style="width:50px"></th>
                                                </tr>
                                            </thead>
                                            <tbody id="subProductsBody">
                                                @foreach($existingSubProducts as $i => $sub)
                                                <tr class="sub-product-row">
                                                    <td>
                                                        <select name="sub_products[{{ $i }}][product_id]" class="form-control sub-product-select" style="width:100%">
                                                            <option value="{{ $sub->id }}" selected>{{ $sub->name }} ({{ $sub->sku }})</option>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <input type="number" name="sub_products[{{ $i }}][quantity]" class="form-control" value="{{ $sub->pivot->quantity }}" min="1">
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-danger btn-sm remove-sub-product"><i class="fa fa-times"></i></button>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        <button type="button" class="btn btn-secondary btn-sm" id="addSubProduct">
                                            <i class="fa fa-plus"></i> Add Sub Product
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- Enable Carton --}}
                            @php $existingCarton = $product->carton; @endphp
                            <div class="card mt-2" style="box-shadow:none;">
                                <div class="card-header" style="border-bottom:none;background-color:transparent;">
                                    <input type="hidden" name="enable_carton" value="0">
                                    <div class="d-flex align-items-center">
                                        <label class="switch mb-0">
                                            <input type="checkbox" id="enableCarton" name="enable_carton" value="1"
                                                {{ $existingCarton ? 'checked' : '' }}>
                                            <span class="slider"></span>
                                        </label>
                                        <label for="enableCarton" class="mb-0 ml-2 font-weight-bold">
                                            Enable Carton
                                        </label>
                                    </div>
                                </div>
                                <div id="cartonSection" style="{{ $existingCarton ? '' : 'display:none;' }}">
                                    <div class="card-body pt-2">
                                        <div class="row">
                                            <div class="col-sm-5">
                                                <label class="mb-1" style="font-size:.8rem;font-weight:600;">Qty per Carton</label>
                                                <input type="number" name="carton_qty" id="cartonQty"
                                                       class="form-control form-control-sm"
                                                       value="{{ $existingCarton->qty_per_carton ?? 1 }}" min="1"
                                                       placeholder="e.g. 12">
                                            </div>
                                            <div class="col-sm-7">
                                                <label class="mb-1" style="font-size:.8rem;font-weight:600;">Carton Product</label>
                                                <select name="carton_product_id" id="cartonProductSelect" class="form-control form-control-sm" style="width:100%">
                                                    @if($existingCarton && $existingCarton->cartonProduct)
                                                        <option value="{{ $existingCarton->cartonProduct->id }}" selected>
                                                            {{ $existingCarton->cartonProduct->name }} ({{ $existingCarton->cartonProduct->sku }})
                                                        </option>
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="form-group mt-3">
                        <div>
                            <button class="btn btn-primary waves-effect waves-lightml-2" type="submit">
                                <i class="fa fa-save"></i> <span>{{ __('custom.submit') }}</span>
                            </button>
                            <a class="btn btn-danger waves-effect" href="{{ route('admin.products.index') }}">
                                <i class="fa fa-times"></i> <span>{{ __('custom.cancel') }}</span>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')

@endpush

@push('script')
<script>
$(document).ready(function () {

    let lastClicked = null; // track last clicked checkbox

    function toggleAttributeSection() {
        if (lastClicked === 'variant') {
            $('#isBatch').prop('checked', false); // uncheck batch
            $('.attribute_section').show();
            $('#normal-fields-wrapper').hide();
            $('#normal-fields-wrapper :input').prop('required', false);
        } else if (lastClicked === 'batch') {
            $('#isVariant').prop('checked', false); // uncheck variant
            $('.attribute_section').hide();
            $('#normal-fields-wrapper').show();
            $('#normal-fields-wrapper :input').prop('required', false);
        } else {
            $('.attribute_section').hide();
            $('#normal-fields-wrapper').show();
            $('#normal-fields-wrapper :input[data-required="true"]').prop('required', true);
        }
    }

    // Store which inputs are originally required
    $('#normal-fields-wrapper :input[required]').each(function () {
        $(this).attr('data-required', 'true');
    });

    // --- Set initial state based on existing product data ---
    @if($product->is_variant)
        lastClicked = 'variant';
        $('#isVariant').prop('checked', true);
    @elseif($product->is_batch_product)
        lastClicked = 'batch';
        $('#isBatch').prop('checked', true);
    @endif

    // Initial load
    toggleAttributeSection();

    // Track which checkbox is clicked last
    $('#isVariant').click(function () {
        lastClicked = $(this).is(':checked') ? 'variant' : null;
        toggleAttributeSection();
    });

    $('#isBatch').click(function () {
        lastClicked = $(this).is(':checked') ? 'batch' : null;
        toggleAttributeSection();
    });

    // Sub Products
    $('#enableSubProducts').on('change', function () {
        $('#subProductsSection').toggle(this.checked);
    });

    $('#addSubProduct').on('click', function () {
        addSubProductRow();
    });

    $(document).on('click', '.remove-sub-product', function () {
        $(this).closest('tr').remove();
        reindexSubProducts();
    });

    function addSubProductRow(productId, productLabel, qty) {
        var idx = $('#subProductsBody tr').length;
        var row = '<tr class="sub-product-row">' +
            '<td>' +
            '<select name="sub_products[' + idx + '][product_id]" class="form-control sub-product-select" style="width:100%">' +
            (productId ? '<option value="' + productId + '" selected>' + productLabel + '</option>' : '') +
            '</select>' +
            '</td>' +
            '<td><input type="number" name="sub_products[' + idx + '][quantity]" class="form-control" value="' + (qty || 1) + '" min="1"></td>' +
            '<td><button type="button" class="btn btn-danger btn-sm remove-sub-product"><i class="fa fa-times"></i></button></td>' +
            '</tr>';
        $('#subProductsBody').append(row);
        initSelect2OnRow($('#subProductsBody tr:last .sub-product-select'));
    }

    function reindexSubProducts() {
        $('#subProductsBody tr').each(function (i) {
            $(this).find('[name^="sub_products["]').each(function () {
                var name = $(this).attr('name').replace(/sub_products\[\d+\]/, 'sub_products[' + i + ']');
                $(this).attr('name', name);
            });
        });
    }

    function initSelect2OnRow(el) {
        el.select2({
            placeholder: 'Search product by name or SKU',
            allowClear: true,
            minimumInputLength: 1,
            ajax: {
                url: function (params) {
                    return '/admin/app/api/products/name-sku/search/' + encodeURIComponent(params.term) + '?exclude={{ $product->id }}&require_stock=0';
                },
                dataType: 'json',
                delay: 300,
                processResults: function (data) {
                    return {
                        results: $.map(data.data, function (p) {
                            return { id: p.id, text: p.name + ' (' + p.sku + ')' };
                        })
                    };
                }
            }
        });
    }

    // Init Select2 on pre-populated rows from existing relations
    $('.sub-product-select').each(function () { initSelect2OnRow($(this)); });

    // ── Enable Carton ──────────────────────────────────────
    $('#enableCarton').on('change', function () {
        $('#cartonSection').toggle(this.checked);
    });

    $('#cartonProductSelect').select2({
        placeholder: 'Search carton product by name or SKU',
        allowClear: true,
        minimumInputLength: 1,
        ajax: {
            url: function (params) {
                return '/admin/app/api/products/name-sku/search/' + encodeURIComponent(params.term) + '?exclude={{ $product->id }}&require_stock=0';
            },
            dataType: 'json',
            delay: 300,
            processResults: function (data) {
                return {
                    results: $.map(data.data, function (p) {
                        return { id: p.id, text: p.name + ' (' + p.sku + ')' };
                    })
                };
            }
        }
    });
});
</script>
@endpush
