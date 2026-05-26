@extends('admin.layouts.master')

@section('content')
    <div class="page-title-box">
        <div class="row align-items-center">
            <div class="col-sm-6">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#" class="ic-javascriptVoid">{{ __('custom.product') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('custom.add_product') }}</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title">{{ __('custom.add_product') }}</h4>
                    <form class="form-validate edit-font" action="{{ route('admin.products.store') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="row">

                            <div class="form-group col-sm-12">
                                <label for="">{{ __('custom.name') }} <span class="error">*</span></label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                                    required>
                                @error('name')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>



                            {{-- <div class="form-group col-sm-6">
                            <label for="">{{__('custom.sku')}} <span class="error">*</span></label>
                            <input type="text"
                                   name="sku"
                                   class="form-control" value="{{ $skuSetting['auto'] == 'yes' ? $skuSetting['generated_sku'] : '' }}"
                                   {{ $skuSetting['editable'] == 'no' ? 'readonly' : '' }}
                                   required>
                            @error('sku')
                            <p class="error">{{ $message }}</p>
                            @enderror
                        </div> --}}

                            <div class="form-group col-sm-6">
                                <label for="">{{ __('custom.category') }} <span class="error">*</span></label>
                                <select name="category_id" class="form-control select2" required>
                                    <option value="">{{ __('custom.select_category') }}</option>
                                    @foreach ($categories as $item)
                                        <option {{ old('category_id') == $item->id ? 'selected' : '' }}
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
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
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
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                                @error('manufacturer_id')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group col-sm-6">
                                <label for="">{{ __('custom.model') }}</label>
                                <input type="text" name="model" class="form-control" value="{{ old('model') }}">
                                @error('model')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group col-sm-6">
                                <label for="">{{ __('custom.parts_no') }}</label>
                                <input type="text" name="parts_no" class="form-control" value="{{ old('parts_no') }}">
                                @error('parts_no')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group col-sm-6">
                                <label for="">{{ __('custom.weight_unit') }}</label>
                                <select name="weight_unit_id" class="form-control select2">
                                    <option value="">{{ __('custom.select_weight_unit') }}</option>
                                    @foreach ($weight_units as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                                @error('weight_unit_id')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group col-sm-6">
                                        <label for=""
                                            >{{ __('custom.measurement_unit') }}</label>
                                        <select name="measurement_unit_id" class="form-control select2">
                                            <option value="">{{ __('custom.select_measurement_unit') }}</option>
                                            @foreach ($measurement_units as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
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
                                        class="custom-control-input" checked="">
                                    <label class="custom-control-label"
                                        for="tax_include">{{ __('custom.include') }}</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="tax_exclude"
                                        value="{{ \App\Models\Product::TAX_EXCLUDED }}" name="tax_status"
                                        class="custom-control-input">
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
                                    value="{{ old('custom_tax') }}" min="0" step="any">
                                @error('custom_tax')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group col-sm-12">
                                <label for="">{{ __('custom.notes') }}</label>
                                <input type="text" name="notes" class="form-control" value="{{ old('notes') }}">
                                @error('notes')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group col-sm-12">
                                <label for="">{{ __('custom.desc') }}</label>
                                <textarea class="form-control summernote" name="desc">{{ old('desc') }}</textarea>
                                @error('desc')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                           <div class="form-group col-sm-12">
                            <input type="hidden" name="is_variant" value="0">

                                <div class="d-flex align-items-center">
                                    <label class="switch mb-0">
                                        <input type="checkbox" id="isVariant" name="is_variant" value="1"
                                            {{ old('is_variant', 0) == 1 ? 'checked' : '' }}>
                                        <span class="slider"></span>
                                    </label>
                                    <label for="isVariant" class="mb-0 ml-2">
                                        {{ __('custom.is_variant_product') }}
                                    </label>
                                </div>

                                @error('is_variant')
                                    <p class="error">{{ $message }}</p>
                                @enderror



                            <div class="col-sm-12 attribute_section">
                                {{-- <label for="">{{ __('custom.attributes') }}</label> --}}
                            <product-attribute-add
                            :attributes="{{ $attributes }}"
                            :product-id="{{ $nextId }}"
                            :validation-errors="{{json_encode((object) $errors->messages()) }}"
                            :old-variants="{{ json_encode(old('variants', [])) }}"
                        ></product-attribute-add>




                            </div>
                            @error('attribute_data')
                            <p class="error">{{ $message }}</p>
                            @enderror

                        <div id="normal-fields-wrapper">
                         <div class="row">

                             <div class="form-group col-sm-6">
                                <label for="">{{ __('custom.sku') }} <span class="error">*</span></label>
                                <input type="text" name="sku" class="form-control"
                                    value="{{ $skuSetting['auto'] == 'yes' ? $skuSetting['generated_sku'] : '' }}"
                                    {{ $skuSetting['editable'] == 'no' ? 'readonly' : '' }} required>
                                @error('sku')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>



                            <div class="form-group col-sm-6">
                                <label for="">Selling Price({{ currencySymbol() }}) <span
                                        class="error">*</span></label>
                                <input type="number" name="price" class="form-control" value="{{ old('price') }}"
                                    step="any" required>
                                @error('price')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group col-sm-6">
                                <label for="">{{ __('custom.weight') }}</label>
                                <input type="number" step="any" name="weight" class="form-control"
                                    value="{{ old('weight') }}" min="0">
                                @error('weight')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                             <div class="col-sm-6">

                                <div class="row">
                                    <div class="form-group col-sm-3">
                                        <label for="" >{{ __('custom.length') }}</label>
                                        <input type="number" name="dimension_l" class="form-control" min="0"
                                            step="any" value="{{ old('dimension_l') }}">
                                        @error('dimension_l')
                                            <p class="error">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="form-group col-sm-3">
                                        <label for="" >{{ __('custom.width') }}</label>
                                        <input type="number" name="dimension_w" class="form-control" min="0"
                                            value="{{ old('dimension_w') }}" step="any">
                                        @error('dimension_w')
                                            <p class="error">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="form-group col-sm-3">
                                        <label for="" >{{ __('custom.depth') }}</label>
                                        <input type="number" name="dimension_d" class="form-control" min="0"
                                            value="{{ old('dimension_d') }}" step="any">
                                        @error('dimension_d')
                                            <p class="error">{{ $message }}</p>
                                        @enderror
                                    </div>
                           </div>


                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="form-group col-sm-6 mt-3">


                            <div class="form-group col-sm-6">
                                <label class="d-block mb-3">{{ __('custom.status') }} <span
                                        class="error">*</span></label>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="status_yes"
                                        value="{{ \App\Models\Product::STATUS_ACTIVE }}" name="status"
                                        class="custom-control-input" checked="">
                                    <label class="custom-control-label"
                                        for="status_yes">{{ __('custom.active') }}</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="status_no"
                                        value="{{ \App\Models\Product::STATUS_INACTIVE }}" name="status"
                                        class="custom-control-input">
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
                                        name="available_for" class="custom-control-input">
                                    <label class="custom-control-label"
                                        for="available_for_customer">{{ __('custom.customer') }}</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="available_for_warehouse"
                                        value="{{ \App\Models\Product::SALE_AVAILABLE_FOR['warehouse'] }}"
                                        name="available_for" class="custom-control-input">
                                    <label class="custom-control-label"
                                        for="available_for_warehouse">{{ __('custom.warehouse') }}</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="available_for_all"
                                        value="{{ \App\Models\Product::SALE_AVAILABLE_FOR['all'] }}" name="available_for"
                                        class="custom-control-input" checked="">
                                    <label class="custom-control-label"
                                        for="available_for_all">{{ __('custom.both') }}</label>
                                </div>

                                @error('available_for')
                                    <p class="error">{{ $message }}</p>
                                @enderror


                                <div class="custom-control custom-checkbox">
                                    <label for="" class=" "></label><br>
                                    <input class="form-check-input custom-control-input" type="checkbox" value="1"
                                        id="split_sale" name="split_sale">
                                    <label class="form-check-label custom-control-label checkbox-label" for="split_sale">
                                        {{ __('custom.is_split_sale') }}
                                    </label>
                                </div>



                                <input type="hidden" name="is_batch_product" value="0">
                                <div class="custom-control custom-checkbox">
                                    <label for="" class=" "></label><br>
                                    <input class="form-check-input custom-control-input" type="checkbox" value="1"
                                        id="isBatch" name="is_batch_product"  {{ old('is_batch_product', 0) == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label custom-control-label checkbox-label" for="isBatch">
                                        {{ __('custom.is_batch_product') }}
                                    </label>
                                </div>

                                @error('is_batch_product')
                                    <p class="error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="col-sm-6 mt-3">
                            {{-- Sub Products --}}
                            <div class="card" style="box-shadow: none;">
                                <div class="card-header" style="border-bottom: none;background-color: transparent;">
                                    <input type="hidden" name="enable_sub_products" value="0">
                                    <div class="d-flex align-items-center">
                                        <label class="switch mb-0">
                                            <input type="checkbox" id="enableSubProducts" name="enable_sub_products" value="1"
                                                {{ old('enable_sub_products') ? 'checked' : '' }}>
                                            <span class="slider"></span>
                                        </label>
                                        <label for="enableSubProducts" class="mb-0 ml-2 font-weight-bold">
                                            Enable Package
                                        </label>
                                    </div>
                                </div>
                                <div id="subProductsSection" style="{{ old('enable_sub_products') ? '' : 'display:none;' }}">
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
                                                @foreach(old('sub_products', []) as $i => $sp)
                                                @php $oldSubProduct = \App\Models\Product::find($sp['product_id']); @endphp
                                                <tr class="sub-product-row">
                                                    <td>
                                                        <select name="sub_products[{{ $i }}][product_id]" class="form-control sub-product-select" style="width:100%">
                                                            @if($oldSubProduct)
                                                                <option value="{{ $oldSubProduct->id }}" selected>{{ $oldSubProduct->name }} ({{ $oldSubProduct->sku }})</option>
                                                            @endif
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <input type="number" name="sub_products[{{ $i }}][quantity]" class="form-control" value="{{ $sp['quantity'] ?? 1 }}" min="1">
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
                            <div class="card mt-2" style="box-shadow:none;">
                                <div class="card-header" style="border-bottom:none;background-color:transparent;">
                                    <input type="hidden" name="enable_carton" value="0">
                                    <div class="d-flex align-items-center">
                                        <label class="switch mb-0">
                                            <input type="checkbox" id="enableCarton" name="enable_carton" value="1"
                                                {{ old('enable_carton') ? 'checked' : '' }}>
                                            <span class="slider"></span>
                                        </label>
                                        <label for="enableCarton" class="mb-0 ml-2 font-weight-bold">
                                            Enable Carton
                                        </label>
                                    </div>
                                </div>
                                <div id="cartonSection" style="{{ old('enable_carton') ? '' : 'display:none;' }}">
                                    <div class="card-body pt-2">
                                        <div class="row">
                                            <div class="col-sm-5">
                                                <label class="mb-1" style="font-size:.8rem;font-weight:600;">Qty per Carton</label>
                                                <input type="number" name="carton_qty" id="cartonQty"
                                                       class="form-control form-control-sm"
                                                       value="{{ old('carton_qty', 1) }}" min="1"
                                                       placeholder="e.g. 12">
                                            </div>
                                            <div class="col-sm-7">
                                                <label class="mb-1" style="font-size:.8rem;font-weight:600;">Carton Product</label>
                                                <select name="carton_product_id" id="cartonProductSelect" class="form-control form-control-sm" style="width:100%">
                                                    @if(old('carton_product_id'))
                                                        @php $oldCarton = \App\Models\Product::find(old('carton_product_id')); @endphp
                                                        @if($oldCarton)
                                                            <option value="{{ $oldCarton->id }}" selected>{{ $oldCarton->name }} ({{ $oldCarton->sku }})</option>
                                                        @endif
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

                                <input type="hidden" id="is_submit_with_stock" name="is_submit_with_stock">
                                <button class="btn btn-info waves-effect waves-lightml-2" type="submit"
                                    id="submit_with_stock">
                                    <i class="fa fa-save"></i> <span>{{ __('custom.submit_with_stock') }}</span>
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

    // --- Restore old values on page load ---
    @if(old('is_variant'))
        lastClicked = 'variant';
        $('#isVariant').prop('checked', true);
    @elseif(old('is_batch_product'))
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
                    return '/admin/app/api/products/name-sku/search/' + encodeURIComponent(params.term) + '?require_stock=0';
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

    // Init Select2 on any rows restored via old()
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
                return '/admin/app/api/products/name-sku/search/' + encodeURIComponent(params.term) + '?require_stock=0';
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

