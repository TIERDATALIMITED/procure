<template>
    <div>
        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

        <form action="#"  v-on:submit.prevent="validateBeforeSubmit" class="form-horizontal" method="post" id="lpo_form" enctype="multipart/form-data">

            <input type="hidden" name="_token" :value="csrf" />

            <div class="form-body">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3"><strong>Customer: </strong></label>
                            <div class="col-md-6">

                                <multiselect name="company_name" v-validate="'required'"  v-model="salesOrder.customer" :options="customers" :custom-label="nameWithLang2" placeholder="Search customer" label="company_name" track-by="company_name"></multiselect> <br/>

                                <span class="label label-danger">{{ errors.first('company_name') }}</span>

                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3"><strong>Warehouse: </strong></label>
                            <div class="col-md-6">

                                <multiselect name="name" v-validate="'required'"  v-model="salesOrder.warehouse" :options="warehouses" :custom-label="nameWithLang" placeholder="Search warehouse" label="name" track-by="name"></multiselect> <br/>

                                <span class="label label-danger">{{ errors.first('name') }}</span>

                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>
                </div>

                <br/>

                <div class="row">
                    <div class="col-md-12">
                        <h3 style="font-weight: 700;">ITEM(S)</h3>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <table class="table color-table muted-table">
                            <thead>
                                <tr>
                                    <th style="font-weight: 700;">Material <br/> Description</th>
                                    <th style="font-weight: 700;">Pack <br/> Size</th>
                                    <th style="font-weight: 700;">Qty</th>
                                    <th style="font-weight: 700;">Net <br/> Price</th>
                                    <th style="font-weight: 700;">Unit <br/> Cost</th>
                                     <th style="font-weight: 700;"> Gross <br/> Price</th>
                                    <th style="font-weight: 700;">Tax <br/>Rate</th>
                                    <th style="font-weight: 700;">Price (VAT <br/>Incl.)/Pack</th>
                                    <th style="font-weight: 700;">Total <br/>Net Price</th>
                                    <th style="font-weight: 700;">Total <br/>Tax</th>
                                    <th style="font-weight: 700;">Total <br/>Sales Value</th>
                                    <th style="font-weight: 700;">Margin / <br/> LTR (Kes)</th>
                                    <th style="font-weight: 700;">Volume <br/>Sold (L/KG)</th>
                                    <th style="font-weight: 700;">Total <br/>Margin (Kshs)</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>

                            <tr v-for="(orderItem, index) in salesOrder.orderItems">
                              <td style="padding: 10px;">
                                <multiselect
                                    name="company_name"
                                    v-validate="'required'"
                                    v-model="orderItem.item"
                                    :options="items"
                                    :custom-label="nameWithLang"
                                    placeholder="Search item"
                                    label="item_name"
                                    track-by="item_name"
                                ></multiselect>
                                <br />
                              </td>

                              <td>
                                <span v-if="orderItem.item">{{ orderItem.item.pack_size }}</span>
                              </td>

                              <td style="padding: 10px;">
                                <input
                                    step=".01"
                                    v-model="orderItem.qty"
                                    :name="'qty' + index"
                                    type="number"
                                    class="form-control"
                                />
                                <span class="text-danger">{{ orderItem.error }}</span>
                              </td>

                              <td>
                                <input
                                    step=".00001"
                                    :name="'price' + index"
                                    v-validate="'required'"
                                    type="number"
                                    class="form-control"
                                    v-model="orderItem.unit_price"
                                />
                              </td>

                              <td>
                                <input
                                    step=".00001"
                                    :name="'cost' + index"
                                    v-validate="'required'"
                                    type="number"
                                    class="form-control"
                                    v-model="orderItem.unit_cost"
                                />
                              </td>

                              <td>
                                {{ formatNumber(getFinalPrice(orderItem)) }}
                              </td>

                              <td>
                                <select v-validate="'required'" class="form-control" v-model="orderItem.taxRate">
                                  <option :value="tax" v-for="tax in taxRates">{{ tax.name }} - {{ tax.value }}%</option>
                                </select>
                                <br />
                                <span v-if="orderItem.taxRate && orderItem.unit_price">
      {{ formatNumber(calculateLineItemTax(orderItem)) }}
    </span>
                              </td>

                              <td>
                                {{ formatNumber(getPriceInclusive(orderItem)) }}
                              </td>

                              <td>
    <span v-if="orderItem.qty && orderItem.unit_price">
      {{ formatNumber(parseFloat(orderItem.unit_price) * parseInt(orderItem.qty)) }}
    </span>
                              </td>

                              <td>
    <span v-if="orderItem.taxRate && orderItem.unit_price && orderItem.qty">
      {{ formatNumber(calculateLineItemTax(orderItem) * parseInt(orderItem.qty)) }}
    </span>
                              </td>

                              <td>
    <span v-if="orderItem.taxRate && orderItem.unit_price && orderItem.qty">
      {{
        formatNumber(
            calculateLineItemTax(orderItem) * parseInt(orderItem.qty) +
            parseFloat(orderItem.unit_price) * parseInt(orderItem.qty)
        )
      }}
    </span>
                              </td>

                              <td>
    <span v-if="orderItem.unit_price && orderItem.final_price && orderItem.item.pack_size">
      {{
        formatNumber(
            ((parseFloat(orderItem.unit_price) - parseFloat(orderItem.unit_cost)) /
                parseInt(orderItem.item.pack_size)).toFixed(2)
        )
      }}
    </span>
                              </td>

                              <td>
    <span v-if="orderItem.item && orderItem.qty">
      {{ formatNumber(orderItem.item.pack_size * orderItem.qty) }}
    </span>
                              </td>

                              <td>
    <span
        v-if="
        orderItem.unit_price &&
        orderItem.final_price &&
        orderItem.item.pack_size &&
        orderItem.item &&
        orderItem.qty
      "
    >
      {{
        formatNumber(
            (
                ((parseFloat(orderItem.unit_price) - parseFloat(orderItem.unit_cost)) /
                    parseInt(orderItem.item.pack_size)) *
                (orderItem.item.pack_size * orderItem.qty)
            ).toFixed(2)
        )
      }}
    </span>
                              </td>

                              <td>
                                <button
                                    style="margin-top: 10px"
                                    v-on:click="deleteRow(index)"
                                    type="button"
                                    class="btn btn-danger btn-circle btn-sm"
                                >
                                  <i class="fa fa-times"></i>
                                </button>
                              </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="col-md-12" style="margin-top: 50px;">
                        <a @click="addNewRow" href="#" class="btn btn-info btn-lg float-right"><i class="fa fa-plus"></i> ADD ITEM</a>
                    </div>


                    <div class="col-md-12">
                            <hr/>
                    </div>



                    <div class="col-md-12">
                        <div class="pull-right m-t-30 ">

                            <table class="table">
                                <tr>
                                    <td>
                                        <b>Delivery Cost (KES):</b>
                                    <td>                                        
                                    </td>
                                        <input step=".01" :name="delivery_cost" v-validate="'required'" type="number" class="form-control" v-model="salesOrder.delivery_cost" />
                                    </td>
                                </tr>
                                <!-- cash or credit -->
                                <tr>
                                    <td>
                                        <b>Payment Terms:</b>
                                    </td>
                                    <td>
                                        <select v-validate="'required'" class="form-control" v-model="salesOrder.payment_method"  >
                                            <option value="cash">Cash</option>
                                            <option value="credit">Credit</option>
                                        </select>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <b>KEBS Standards Levy (0.2%)</b>
                                    </td>
                                    <td>
                                        <input type="checkbox" v-model="salesOrder.kebs_checked" />
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Gross Margin:</b>
                                    </td>
                                    <td>
                                        <b>{{ totalGrossMargin }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Net Margin:</b>
                                    </td>
                                    <td>
                                        <b>{{ netMargin }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Total Margin:</b>
                                    </td>
                                    <td>
                                        <b>{{ marginPercentage }}%</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Gross Total:</b>
                                    </td>
                                    <td>
                                        <b>{{ grossAmount }}</b>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        Total Tax
                                    </td>
                                    <td>
                                        <b>{{ total_tax_rates }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        Net total
                                    </td>
                                    <td>
                                        <b>{{ (grossAmount + total_tax_rates) }}</b>
                                    </td>
                                </tr>
                            </table>

                        </div>
                        <div class="clearfix"></div>
                    </div>


                </div>

                <div class="col-md-12">
                    <hr>
                    <div class="text-right">
                        <button class="btn btn-danger" type="submit"> Submit </button>
                    </div>
                </div>

            </div>

        </form>

        <sweet-modal ref="successlpo" icon="success">
            Sales order generated
        </sweet-modal>

        <sweet-modal ref="errorlpo" icon="error">
            {{ error_message }}
        </sweet-modal>
    </div>
</template>

<script>

    import Vue2Filters from 'vue2-filters';
    import Loading from 'vue-loading-overlay';
    import {SweetModal} from 'sweet-modal-vue';
    import Multiselect from 'vue-multiselect';
    import 'vue-loading-overlay/dist/vue-loading.css';
    import Toastr from 'vue-toastr';
    import vueFilePond from 'vue-filepond';
    import 'filepond/dist/filepond.min.css';
    import DatePicker from 'vue2-datepicker';
    import 'vue2-datepicker/index.css';
    import 'filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.css';
    import FilePondPluginFileValidateType from 'filepond-plugin-file-validate-type';
    import FilePondPluginImagePreview from 'filepond-plugin-image-preview';

    const FilePond = vueFilePond(FilePondPluginFileValidateType, FilePondPluginImagePreview);

    require('vue-toastr/src/vue-toastr.scss');


    Vue.use(Toastr);

    Vue.use(Vue2Filters);


    export default {
        name: 'create-po-form',
        data: () => ({
            lang: {
                days: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                months: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                pickers: ['next 7 days', 'next 30 days', 'previous 7 days', 'previous 30 days'],
                placeholder: {
                    date: 'Select Date',
                    dateRange: 'Select Date Range'
                }
            },
            customers:[],
            warehouses: [],
            items:[],
            allItems: [],
            custom_fields:[],
            defaultCurrency:{},
            error_message:"",
            myFiles: [],
            salesOrder:{
              customer:"",
              warehouse:null,
              delivery_cost:"",
              payment_method:"",
              kebs_checked:false,
              orderItems:[
                {
                  item:"",
                  qty:1,
                  unit_price:"",
                  unit_cost:"", 
                  final_price:"",
                  taxRate:""
                }
              ]
            },
            

            supplier_files:[],
            selected_approvers:[],

            selected_budgets:[],
            irf_no:"",
            isLoading: false,
            fullPage: true,
            departments:[],
            selected_currency:"KES",
            currencies:[],
            selected_items:[],

            items_selected:"",
            internal_notes:"",
            suppliers:[],
            supplier_id:"",
            irf_items:[],
            irfs:[],
            mandatory_approvers:[],
            tax:0,
            total:0,
            budgets:[],
            approvers:[],
            taxRates:[],
            checked_taxRates:[],
            notes:"",
            row_count:0,
            row_bind_action:"",
            allSelected: false,
            showTaxRates: false,
            row_id:"purchase-order-row-0",
            purchase_order_settings:{
                budget_approvers:"no"
            },
            custom_field_values:{

            },
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {

            this.getTaxRates();
            this.getCustomers();
            this.getInventoryItems();
            this.getWarehouses();
        },
        methods:{
          formatNumber(value) {
            return value ? Number(value).toLocaleString() : "0";
          },
          getPriceInclusive(orderItem){
            if(orderItem.taxRate && orderItem.unit_price){
              let tax = this.calculateLineItemTax(orderItem);
              return tax + parseFloat(orderItem.unit_price).toFixed(2);
            }
            else{
              return 0;
            }

          },

          getFinalPrice(orderItem) {
                if (orderItem.taxRate && orderItem.unit_price) {
                    let tax = this.calculateLineItemTax(orderItem);
                    let finalPrice = tax + parseFloat(orderItem.unit_price);
                    orderItem.final_price = finalPrice;
                    return finalPrice.toFixed(2);
                } else {
                    orderItem.final_price = 0;
                    return 0;
                }
            },

          calculateLineItemTax(orderItem){
            if(orderItem.taxRate && orderItem.unit_price){
                return (parseFloat(orderItem.taxRate.value) / 100) * parseFloat(orderItem.unit_price).toFixed(2);
            }
            else{
              return 0;
            }
          },
          getInventoryItems(){
            var self = this;

            axios.get('/getUnpaginatedInventoryItems')
                .then(
                    function(response){
                      self.items = response.data;
                      self.allItems = response.data;

                    // self.items = response.data.filter(item => item.warehouse_id === self.salesOrder.warehouse.id);
                    }
                )
                .catch(
                    function(error){
                      console.log(error);
                    });
          },
          getCustomers(){
            var self = this;

            axios.get('/getCustomers')
                .then(
                    function(response){
                      self.customers = response.data;

                    }
                )
                .catch(
                    function(error){
                      console.log(error);
                    });
          },

          getWarehouses(){
            var self = this;
            axios.get('/getWarehouses')
                .then(
                    function(response){
                        self.warehouses = response.data
                        console.log(self.warehouses)
                    }
                )
                .catch(
                    function(error){
                      console.log(error);
                    });
          },


          nameWithLang(option) {
            if (option.item_name !== undefined) {
                return option.item_name;
            } else if (option.name !== undefined) {
                return option.name;
            } else {
                return '';
            }
        },
            nameWithLang2({company_name}){
                return `${company_name}`
            },
            // nameWithLang(name) {
            //     return `${name}`;
            // },

          validateBeforeSubmit(event) {
            // Check if a customer is selected
            if (!this.salesOrder.customer) {
              alert("Please select a customer.");
              return;
            }

            // Check if a warehouse is selected
            if (!this.salesOrder.warehouse) {
              alert("Please select a warehouse.");
              return;
            }

            // Loop through order items and check if quantity exceeds available balance
            for (let index = 0; index < this.salesOrder.orderItems.length; index++) {
              const orderItem = this.salesOrder.orderItems[index];

              if (!orderItem.item) {
                alert(`Please select an item for row ${index + 1}`);
                return;
              }

              // Find the corresponding item in `items`
              const selectedItem = this.items.find(item => item.item_name === orderItem.item.item_name);

              if (!selectedItem) {
                alert(`Invalid item selected for row ${index + 1}`);
                return;
              }

              const availableBalance = selectedItem.available_balance;

              if (orderItem.qty > availableBalance) {
                alert(`Quantity for item ${orderItem.item.item_name} cannot exceed the available balance`);
                return;
              }
            }

            // If all checks pass, proceed with the form submission
            this.submitRequest();
          },


          submitRequest(){

                let self = this;

                this.isLoading = true;

                this.salesOrder.customerId = this.salesOrder.customer.id;
                this.salesOrder.warehouseId = this.salesOrder.warehouse.id;
                this.salesOrder.kebs_checked = this.salesOrder.kebs_checked ? 1 : 0;
                this.salesOrder.payment_method = this.salesOrder.payment_method;
                console.log(this.salesOrder.warehouse.id);
                this.salesOrder.items = this.salesOrder.orderItems.map(function (orderItem){
                    return {
                      item_id:orderItem.item.id,
                      unit_price:orderItem.unit_price,
                      unit_cost:orderItem.unit_cost,
                      final_price:orderItem.final_price,
                      qty:orderItem.qty,
                      tax_id:orderItem.taxRate.id
                    }
                })

                console.log(this.salesOrder);

                axios.post('/saveSalesOrder',this.salesOrder)
                    .then(
                        function(response){

                          console.log(response.data);

                            self.isLoading = false;

                            if(response.data.status_code == 200){

                                self.$refs.successlpo.open();

                                location.replace("/inventory");

                            }
                            else{
                                self.error_message = response.data.message;
                                self.$refs.errorlpo.open();
                            }

                        }
                    )
                    .catch(
                        function(error){

                            console.log(error);

                            self.isLoading = false;

                            self.$refs.errorlpo.open();

                        });

            },


            formatPrice(value) {
                let val = (value/1).toFixed(2).replace(',', '.');
                return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")
            },

            deleteRow(index){
                this.salesOrder.orderItems.splice(index, 1);
            },

            getTaxRates(){
                var self = this;

                axios.get('/getJsonTaxRates')
                    .then(
                        function(response){

                            self.taxRates = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            selectAll(){

                if(!this.allSelected){
                    this.selected_items = this.supplier_items;
                    this.allSelected = true;
                }
                else{
                    this.allSelected = false;
                    this.selected_items = [];
                }

            },
            getFixedAmount(){

                var fixed_amount = 0;
                this.po.selected_items.forEach(function(selected_item){
                    fixed_amount = fixed_amount + (selected_item.quantity_requested * selected_item.unit_cost);
                });

                return fixed_amount;


            },
            addNewRow(){
                this.salesOrder.orderItems.push({
                    item :"",
                    unit_price: 0,
                    final_price:0,
                    qty:1,
                    taxRate: ""
                });
            },


        },
        components: {
            Loading,
            SweetModal,
            Multiselect,
            FilePond,
            DatePicker
        },
        watch:{
            'salesOrder.warehouse': function(newWarehouse, oldWarehouse) {
                if (newWarehouse) {
                    this.items = this.allItems.filter(item => item.warehouse_id === newWarehouse.id);
                } else {
                    this.items = this.allItems;
                }
            }

        },
        computed: {
            marginPercentage() {
                if (this.grossAmount !== 0) {
                    return ((this.totalGrossMargin / this.grossAmount) * 100).toFixed(2);
                } else {
                    return 0;
                }
            },
            netMargin() {
                return (this.totalGrossMargin - parseFloat(this.salesOrder.delivery_cost)).toFixed(2);
            },
            totalGrossMargin() {
                let grossMargin = 0;
                for (let i = 0; i < this.salesOrder.orderItems.length; i++) {
                    const orderItem = this.salesOrder.orderItems[i];
                    const item = orderItem.item;
                    const unitPrice = parseFloat(orderItem.unit_price);
                    // const initialCost = parseFloat(item.initial_cost);
                    const unitCost = parseFloat(orderItem.unit_cost);
                    const packSize = parseInt(item.pack_size);
                    const qty = parseInt(orderItem.qty);

                    
                    
                    const margin = ((unitPrice - unitCost) / packSize) * (packSize * qty);
                    
                    grossMargin += margin;
                }
                return grossMargin.toFixed(2);
            },

            grossAmount() {
                let fixed_amount = 0;

                this.salesOrder.orderItems.forEach(function (orderItem) {
                    fixed_amount += orderItem.qty * orderItem.unit_price;
                });

                if (this.salesOrder.kebs_checked) {
                    fixed_amount *= 1.002; // Apply 0.2% levy
                }

                return fixed_amount;
            },
            total_tax_rates() {
                let total = 0;

                this.salesOrder.orderItems.forEach(function (orderItem) {
                    if (!isNaN(orderItem.taxRate.value) && orderItem.taxRate.value > 0) {
                        let total_rate = (orderItem.taxRate.value / 100) * (orderItem.qty * orderItem.unit_price);
                        total += total_rate;
                    }
                });

                return total;
            },

            total() {
                let sum = 0;

                this.salesOrder.orderItems.forEach(function (orderItem) {
                    if (orderItem.unit_price > 0 && orderItem.qty > 0)
                    sum += orderItem.unit_price * orderItem.qty;
                });

                return sum;
            },


        }
    }
</script>
