<template>
    <div class="col-sm-12">
    <div class="table-responsive">
        <table class="table table-bordered mb-4">
            <tr>
                <th colspan="5">
                    <img class="img-100-60" :src="product.thumb_url" :alt="product.name" />
                    <span class="ml-4">
                        <small>{{ __("custom.product_name") }}: </small>
                        {{ product.name }}
                    </span>
                </th>
                <th colspan="2">
                    {{ __("custom.alert_quantity") }}
                    <input type="number" class="form-control" name="alert_quantity" required v-model="stock_alert_quantity" :placeholder='__("custom.alert_quantity")'>
                </th>
            </tr>
            <tr style="white-space: nowrap;">
                <th>{{ __("custom.warehouse_name") }}</th>
                <th>{{ __("custom.current_stock") }} <small v-if="product.weight_unit">({{ product.weight_unit.name }})</small></th>
                <th>{{ __("custom.qty") }} <small v-if="product.weight_unit">({{ product.weight_unit.name }})</small></th>
                <th>{{ __("custom.price") }}</th>
                <th>{{ __("custom.customer_buying_price") }}</th>
                <th>{{ __("custom.adjust_type") }} <small>({{ __("custom.stock")}})</small></th>
                <th></th>
            </tr>
            <tr v-for="(item, index) in items" :key="index">
                <td>
                    <select
                        @change="checkDuplicate(index, $event)"
                        class="form-control"
                        v-model="item.warehouse"
                        :name="'warehouse_stock[' + index + '][warehouse]'"
                    >
                        <option value="" selected>{{ __("custom.select_warehouse") }}</option>
                        <option
                            v-for="(item, index) in warehouses"
                            :key="index"
                            :value="item.id"
                        >
                            {{ item.name }}
                        </option>
                    </select>

                </td>
                <td>
                    <input
                        readonly="1"
                        type="number"
                        class="form-control"
                        :name="'warehouse_stock[' + index + '][stock]'"
                        v-model="item.stock"
                    />
                </td>
                <td>
                    <input
                        min="0"
                        width="30px"
                        type="number"
                        class="form-control"
                        :name="'warehouse_stock[' + index + '][quantity]'"
                        v-model.number="item.quantity"
                        @input="clampQty(item, 'quantity')"
                    />
                </td>
                <td>
                    <input
                        min="0"
                        width="30px"
                        type="number"
                        class="form-control"
                        :name="'warehouse_stock[' + index + '][price]'"
                        v-model="item.price"
                    />
                </td>
                <td>
                    <input
                        min="0"
                        width="30px"
                        type="number"
                        class="form-control"
                        :name="'warehouse_stock[' + index + '][customer_buying_price]'"
                        v-model="item.customer_buying_price"
                    />
                </td>
                <td v-if="old_stocks.length >0">
                    <select class="form-control" v-model="item.adjust_type" :name="'warehouse_stock[' + index + '][adjust_type]'">
                        <option value="" selected>{{ __("custom.select_adjust_type") }}</option>
                        <option v-for="(item, index) in adjust_type" :key="index" :value="item">{{ item }}</option>
                    </select>
                </td>
                <td v-else>
                    <select class="form-control" v-model="item.adjust_type" :name="'warehouse_stock[' + index + '][adjust_type]'">
                        <option value="" selected>{{ __("custom.select_adjust_type") }}</option>
                        <option value="Add" selected>Add</option>
                    </select>
                </td>
                <!-- Hidden Manage Stock & Backorder Inputs -->
                  <input
                    type="hidden"
                    :name="'warehouse_stock[' + index + '][manage_stock]'"
                    v-model="item.manage_stock"
                    />
                    <input
                    type="hidden"
                    :name="'warehouse_stock[' + index + '][backorders_allowed]'"
                    v-model="item.backorders_allowed"
                    />
                <td>
                    <button v-if="item.id"
                            @click="deleteItem(index)"
                            type="button" disabled
                            class="btn btn-sm btn-outline-danger"
                    >
                        <i class="fa fa-trash"></i>
                    </button>

                    <button v-else
                            @click="deleteItem(index)"
                            type="button"
                            class="btn btn-sm btn-outline-danger"
                    >
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>

            <tfoot>
            <tr>
                <td colspan="7">
                    <button @click="addItem" type="button" class="btn btn-sm btn-info float-right"
                            :title="__('custom.add_warehouse')">
                        <i class="fa fa-plus"></i>
                    </button>
                </td>
            </tr>
            </tfoot>
        </table>
    </div>
    </div>
</template>

<script>
export default {
    props: ["product", "warehouses", "old_stocks"],
    data() {
        return {
            items: [
                {
                    id:'',
                    warehouse: "",
                    stock: 0,
                    quantity: 0,
                    customer_buying_price: 0,
                    price: 0,
                    adjust_type: '',
                    manage_stock: false,
                    backorders_allowed: false,
                },
            ],
            adjust_type:['Add', 'Subtract'],
            stock_alert_quantity: 0
        };
    },
    mounted() {
        if (this.old_stocks.length > 0) {
            this.items = [];
            this.old_stocks.map((item) => {
                this.items.push({
                    id: item.id,
                    warehouse: item.warehouse_id,
                    stock: item.quantity,
                    quantity: 0,
                    adjust_type: '',
                    customer_buying_price: item.customer_buying_price,
                    price: item.price,
                    manage_stock: item.manage_stock ?? false,
                    backorders_allowed: item.backorders_allowed ?? false,
                });
            });
        }

        this.stock_alert_quantity = this.product.stock_alert_quantity
    },
    methods: {
        clampQty(item, key) {
            if (item[key] < 0) item[key] = 0;
        },
        checkDuplicate(index, e) {
            let id = e.target.value;
            let is_duplicate = this.items.filter((item) => item.warehouse == id);
            if (is_duplicate.length > 1) {
                this.$swal.fire({
                    icon: "error",
                    text: "Duplicate warehouse selected!",
                });
                this.items.splice(index, 1);
            }
        },
        addItem() {
            this.items.push({
                id:'',
                warehouse: "",
                stock: 0,
                quantity: 0,
                customer_buying_price: this.product.customer_buying_price,
                price: this.product.price,
                adjust_type: '',
                manage_stock: false,
               backorders_allowed: false,
            });
        },
        deleteItem(index) {
            this.items.splice(index, 1);
        },
    },
};
</script>
