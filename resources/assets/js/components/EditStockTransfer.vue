<template>
    <div>
        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

        <form action="#"  v-on:submit.prevent="validateBeforeSubmit" class="form-horizontal" method="post" id="lpo_form" enctype="multipart/form-data">

            <input type="hidden" name="_token" :value="csrf" />

            <div class="form-body">

                <div class="row">
                    <!-- <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3"><strong>Customer: </strong></label>
                            <div class="col-md-6">

                                <multiselect name="company_name" v-validate="'required'"  v-model="stockTransfer.customer" :options="customers" :custom-label="nameWithLang2" placeholder="Search customer" label="company_name" track-by="company_name"></multiselect> <br/>

                                <span class="label label-danger">{{ errors.first('company_name') }}</span>

                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div> -->
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3"><strong>Station: </strong></label>
                            <div class="col-md-6">

                                <multiselect name="company_name" v-validate="'required'"  v-model="stockTransfer.station" :options="stations" :custom-label="nameWithLang2" placeholder="Search station" label="station_name" track-by="station_name"></multiselect> <br/>

                                <span class="label label-danger">{{ errors.first('name') }}</span>

                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3"><strong>Warehouse: </strong></label>
                            <div class="col-md-6">

                                <multiselect name="name" v-validate="'required'"  v-model="stockTransfer.warehouse" :options="warehouses" :custom-label="nameWithLang" placeholder="Search warehouse" label="name" track-by="name"></multiselect> <br/>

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
                                    <th style="font-weight: 700;">UoM GP</th>
                                    <th style="font-weight: 700;">Number of Pieces</th>
                                    <th style="font-weight: 700;">Volume <br/>Sold (L/KG)</th>
                                    <th style="font-weight: 700;">Net <br/> Price</th>
                                    <!-- <th style="font-weight: 700;">Unit <br/> Cost</th> -->
                                    <!-- <th style="font-weight: 700;"> Gross <br/> Price</th> -->
                                    <th style="font-weight: 700;">Tax <br/>Rate</th>
                                    <th style="font-weight: 700;">Total Price  <br/>Per Pack</th>
                                    <th style="font-weight: 700;">Total <br/>Net Price</th>
                                    <th style="font-weight: 700;">Total <br/>Tax</th>
                                    <th style="font-weight: 700;">Total <br/>Sales</th>
                                    <th style="font-weight: 700;">Cost <br/>/Piece</th>
                                    <th style="font-weight: 700;">Total / <br/> Cost(Kes)</th>
                                    <th style="font-weight: 700;">Margin <br/>(Kes)</th>
                                    <th style="font-weight: 700;">Total <br/>Margin (Kshs)</th>
                                    
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>

                                <tr v-for="(orderItem,index) in stockTransfer.orderItems" >

                                        <td style="padding: 10px;">
                                          <multiselect name="company_name" v-validate="'required'"  v-model="orderItem.item" :options="items" :custom-label="nameWithLang" placeholder="Search item" label="item_name" track-by="item_name"></multiselect> <br/>

                                        </td>

                                        <td>
                                          <span v-if="orderItem.item">{{ orderItem.item.pack_size}}</span>
                                        </td>

                                        <td style="padding: 10px;">
                                          <input step=".01" v-validate="'required'" :name="'qty'+index" type="number" class="form-control" v-model="orderItem.qty"  />
                                        </td>

                                        <td>
                                          <span v-if="orderItem.item">{{ orderItem.item.uom_name}} {{orderItem.item.pieces}}</span>
                                        </td>

                                        <td>
                                            <span v-if="orderItem.item && orderItem.qty">{{ getNumberOfItems(orderItem) }}</span>
                                        </td>

                                        <td>
                                            <span v-if="orderItem.item && orderItem.qty">{{ orderItem.item.pack_size * orderItem.qty }}</span>
                                        </td>

                                        <td>
                                          <input step=".00001" :name="'price'+index" v-validate="'required'" type="number" class="form-control" v-model="orderItem.unit_price" />
                                        </td>

                                        <!-- <td>
                                          <input step=".00001" :name="'price'+index" v-validate="'required'" type="number" class="form-control" v-model="orderItem.unit_cost" />
                                        </td> -->

                                        <!-- <td>
                                          <input step=".00001" :name="'price'+index" v-validate="'required'" type="number" class="form-control" v-model="orderItem.unit_cost" />
                                        </td> -->


                                        <td>
                                          <select v-validate="'required'" class="form-control" v-model="orderItem.taxRate"  >
                                            <option :value="tax" v-for="tax in taxRates">{{ tax.name }} - {{ tax.value }}%</option>
                                          </select>
                                          <br/>
                                          <span v-if="orderItem.taxRate && orderItem.unit_price">{{  parseFloat(calculateLineItemTax(orderItem)).toFixed(2) }}</span>
                                        </td>

                                          <td>
                                              {{ parseFloat(getPriceInclusive(orderItem)).toFixed(2)}}
                                          </td>
                                          <td>
                                            <span v-if="orderItem.qty && orderItem.unit_price"> {{ parseFloat(parseFloat(orderItem.unit_price) * parseInt(orderItem.qty * orderItem.item.pieces)).toFixed(2)}}</span>
                                          </td>
                                          <td>
                                            <span v-if="orderItem.taxRate && orderItem.unit_price && orderItem.qty">{{ (calculateLineItemTax(orderItem) * parseInt(orderItem.qty * orderItem.item.pieces)).toFixed(2) }}</span>
                                          </td>
                                          <td>
                                            <span v-if="orderItem.taxRate && orderItem.unit_price && orderItem.qty">{{ parseFloat(getFinalPrice(orderItem)).toFixed(2)}}</span>
                                          </td>
                                          <td>
                                            <input step=".00001" :name="'price'+index" v-validate="'required'" type="number" class="form-control" v-model="orderItem.unit_cost" />
                                          </td>
                                          <td>
                                            <span v-if="orderItem.unit_cost && orderItem.unit_price"> {{ (parseFloat(orderItem.unit_cost * (orderItem.qty * orderItem.item.pieces)))}}</span>
                                          </td>

                                          <td>
                                            <span v-if="orderItem.unit_cost && orderItem.unit_price"> {{ (parseFloat(orderItem.unit_price) - parseFloat( orderItem.unit_cost)).toFixed(2)}}</span>
                                          </td>                                          
                                          <td>
                                            <span v-if="orderItem.unit_cost && orderItem.unit_price"> {{((parseFloat(orderItem.unit_price) - parseFloat( orderItem.unit_cost)) * getNumberOfItems(orderItem)) .toFixed(2)}}</span>
                                          </td>

                                        <td>
                                            <button style="margin-top: 10px;"  v-on:click="deleteRow(index)" type="button" class="btn btn-danger btn-circle btn-sm"><i class="fa fa-times"></i> </button>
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
                                        <input step=".01" :name="delivery_cost" v-validate="'required'" type="number" class="form-control" v-model="stockTransfer.delivery_cost" />
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Total Volume:</b>
                                    </td>
                                    <td>
                                        <b>{{ totalVolume }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Total VAT/Unit:</b>
                                    </td>
                                    <td>
                                        <b>{{ formatPrice(totalVATPerUnit) }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Total Price/Per Piece:</b>
                                    </td>
                                    <td>
                                        <b>{{ formatPrice(totalNetPrice) }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Total Net Price:</b>
                                    </td>
                                    <td>
                                        <b>{{ formatPrice(totalPricePerPiece) }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Total VAT:</b>
                                    </td>
                                    <td>
                                        <b>{{ formatPrice(totalVAT) }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Total Sales:</b>
                                    </td>
                                    <td>
                                        <b>{{ formatPrice(totalSales) }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Total Cost/Piece:</b>
                                    </td>
                                    <td>
                                        <b>{{ formatPrice(totalCostPerPiece) }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Total Cost:</b>
                                    </td>
                                    <td>
                                        <b>{{ formatPrice(totalCost) }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Total Margin/Piece:</b>
                                    </td>
                                    <td>
                                        <b>{{ formatPrice(totalMarginPerPiece) }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Total Margin:</b>
                                    </td>
                                    <td>
                                        <b>{{ formatPrice(totalMargin) }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Margin Percentage:</b>
                                    </td>
                                    <td>
                                        <b>{{ marginPercentage }}%</b>
                                    </td>
                                </tr>

                                <!-- <tr>
                                    <td>
                                        <b>Total Net Price:</b>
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
                                </tr> -->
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
            Stock Transfer generated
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
            stations:[],
            warehouses: [],
            items:[],
            custom_fields:[],
            defaultCurrency:{},
            error_message:"",
            myFiles: [],
            stockTransfer:{
            //   customer:"",
              id: "",
              station:"",
              warehouse:"",
              delivery_cost:"",
              orderItems:[
                {
                  item:"",
                  qty:1,
                  unit_price:"",
                  number_of_pieces:"",
                  uom_name:"",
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
            this.getStations();
            var url_arr = location.href.split("/");
            console.log('url', url_arr);
            var stockTransferId = url_arr[url_arr.length - 1];
            this.getStockTransferDetails(stockTransferId);
        },
        methods:{

            getStockTransferDetails(stockTransferId) {
                console.log('stockTransferId', stockTransferId);
                let self = this;
                this.isLoading = true;

                axios.get('/getStockTransferDetails/' + stockTransferId)
                    .then(
                        function(response){
                            self.isLoading = false;
                            console.log('response', response.data);
                            const data = response.data;
                            self.stockTransfer = {
                                id: data.id,
                                station:{station_name: data.station_name},
                                warehouse: { id: data.warehouse_id, name: data.warehouse_name },
                                delivery_cost: data.delivery_cost,
                                orderItems: data.items.map(item => {
  return {
    item: {
      id: item.item_id,
      item_name: item.item_name,
      pack_size: item.pack_size,
      uom_name: item.uom_name, // Store uom_name in the item object
      pieces: item.pieces // Store pieces in the item object
    },
    qty: item.qty,
    unit_price: item.unit_price,
    unit_cost: item.unit_cost,
    final_price: item.gross,
    taxRate: { id: item.tax_name, value: item.tax_rate }
  }
})
                            
                            }
                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                            self.isLoading = false;
                        });
            },



            getNumberOfItems(orderItem){
                if(orderItem.item){
                    let numberOfItems = orderItem.qty * orderItem.item.pieces
                    orderItem.number_of_pieces = numberOfItems;
                    console.log('numberofpieces', numberOfItems);
                    return numberOfItems;
                } else {
                    return 0;
                }

            },
          getPriceInclusive(orderItem){
            if(orderItem.taxRate && orderItem.unit_price){
              let tax = this.calculateLineItemTax(orderItem);
              return tax + parseFloat(orderItem.unit_price);
            }
            else{
              return 0;
            }

          },

          getFinalPrice(orderItem) {
                if (orderItem.taxRate && orderItem.unit_price) {
                    let inclusivePrice = this.getPriceInclusive(orderItem);
                    let finalPrice = inclusivePrice * (orderItem.qty * orderItem.item.pieces);
                    orderItem.final_price = finalPrice;
                    console.log('final_price', finalPrice);
                    return finalPrice;
                } else {
                    orderItem.final_price = 0;
                    return 0;
                }
            },

          calculateLineItemTax(orderItem){
            if(orderItem.taxRate && orderItem.unit_price){
                return (parseFloat(orderItem.taxRate.value) / 100) * parseFloat(orderItem.unit_price);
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

          getStations(){
            var self = this;

            axios.get('/getStations')
                .then(
                    function(response){
                      self.stations = response.data;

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
            // nameWithLang2({company_name}){
            //     return `${company_name}`
            // },
            // nameWithLang(name) {
            //     return `${name}`;
            // },

            nameWithLang2({station_name}){
                return `${station_name}`
            },

            validateBeforeSubmit() {
                // if (!this.stockTransfer.customer) {
                //     alert("Please select a customer.");
                //     return;
                // }

                if (!this.stockTransfer.station) {
                    alert("Please select a station.");
                    return;
                }

                if (!this.stockTransfer.warehouse) {
                    alert("Please select a warehouse.");
                    return;
                }

                this.submitRequest();
            },
            submitRequest(){

                let self = this;

                this.isLoading = true;

                // this.stockTransfer.customerId = this.stockTransfer.customer.id;
                this.stockTransfer.id = this.stockTransfer.id;
                this.stockTransfer.stationId = this.stockTransfer.station.id;
                this.stockTransfer.warehouseId = this.stockTransfer.warehouse.id;
                console.log(this.stockTransfer.warehouse.id);
                this.stockTransfer.items = this.stockTransfer.orderItems.map(function (orderItem){
                    return {
                      item_id:orderItem.item.id,
                      unit_price:orderItem.unit_price,
                      unit_cost:orderItem.unit_cost,
                      number_of_pieces: orderItem.number_of_pieces,
                      final_price:orderItem.final_price,
                      qty:orderItem.qty,
                      tax_id:orderItem.taxRate.id
                    }
                })

                console.log(this.stockTransfer);

                axios.post('/stockTransferEdit',this.stockTransfer)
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
                this.stockTransfer.orderItems.splice(index, 1);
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
                this.stockTransfer.orderItems.push({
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
                return this.totalGrossMargin - parseFloat(this.stockTransfer.delivery_cost);
            },
            totalGrossMargin() {
                let grossMargin = 0;
                for (let i = 0; i < this.stockTransfer.orderItems.length; i++) {
                    const orderItem = this.stockTransfer.orderItems[i];
                    const item = orderItem.item;
                    const unitPrice = parseFloat(orderItem.unit_price);
                    // const initialCost = parseFloat(item.initial_cost);
                    const unitCost = parseFloat(orderItem.unit_cost);
                    const packSize = parseInt(item.pack_size);
                    const qty = parseInt(orderItem.qty);

                    
                    
                    const margin = ((unitPrice - unitCost) / packSize) * (packSize * qty);
                    
                    grossMargin += margin;
                }
                return grossMargin;
            },
            totalVolume(){
                let totalVolume = 0;
                this.stockTransfer.orderItems.forEach((orderItem) => {
                    if (orderItem.item && orderItem.qty) {
                        // Calculate the volume for the current order item
                        const volume = orderItem.item.pack_size * orderItem.qty;
                        // Add the volume to the totalVolume
                        totalVolume += volume;
                    }
                });
                return totalVolume;
            },
            totalNetPrice() {
                let sum = 0;
                this.stockTransfer.orderItems.forEach(orderItem => {
                    // Calculate the net price for each order item
                    if (orderItem.item && orderItem.unit_price && orderItem.qty) {
                        // const tax = this.calculateLineItemTax(orderItem);
                        const netPrice = (parseFloat(orderItem.unit_price));
                        sum += netPrice;
                    }
                });
                return sum;
            },

            grossAmount() {
                let fixed_amount = 0;

                this.stockTransfer.orderItems.forEach(function (orderItem) {
                    fixed_amount += orderItem.qty * orderItem.unit_price;
                });

                return fixed_amount;
            },
            total_tax_rates() {
                let total = 0;

                this.stockTransfer.orderItems.forEach(function (orderItem) {
                    if (!isNaN(orderItem.taxRate.value) && orderItem.taxRate.value > 0) {
                        let total_rate = (orderItem.taxRate.value / 100) * (orderItem.qty * orderItem.unit_price);
                        total += total_rate;
                    }
                });

                return total;
            },

            total() {
                let sum = 0;

                this.stockTransfer.orderItems.forEach(function (orderItem) {
                    if (orderItem.unit_price > 0 && orderItem.qty > 0)
                    sum += orderItem.unit_price * orderItem.qty;
                });

                return sum;
            },
            totalVATPerUnit() {
                let sum = 0;
                this.stockTransfer.orderItems.forEach(orderItem => {
                    if (orderItem.taxRate && orderItem.unit_price) {
                        const tax = this.calculateLineItemTax(orderItem);
                        // const vatPerUnit = tax / parseInt(orderItem.qty * orderItem.item.pieces);
                        sum += tax;
                    }
                });
                return sum;
            },
            totalPricePerPiece() {
                let sum = 0;
                this.stockTransfer.orderItems.forEach(orderItem => {
                    if (orderItem.item && orderItem.unit_price && orderItem.qty) {
                        const totalPricePerPiece = parseFloat(orderItem.unit_price) * parseInt(orderItem.qty * orderItem.item.pieces);
                        sum += totalPricePerPiece;
                    }
                });
                return sum;
            },
            // totalNetPrice() {
            //     let sum = 0;
            //     this.stockTransfer.orderItems.forEach(orderItem => {
            //         if (orderItem.item && orderItem.unit_price && orderItem.qty) {
            //             const tax = this.calculateLineItemTax(orderItem);
            //             const netPrice = (parseFloat(orderItem.unit_price) + tax) * parseInt(orderItem.qty * orderItem.item.pieces);
            //             sum += netPrice;
            //         }
            //     });
            //     return sum;
            // },
            totalVAT() {
                let sum = 0;
                this.stockTransfer.orderItems.forEach(orderItem => {
                    if (orderItem.taxRate && orderItem.unit_price && orderItem.qty) {
                        const tax = this.calculateLineItemTax(orderItem);
                        const vat = tax * parseInt(orderItem.qty * orderItem.item.pieces);
                        sum += vat;
                    }
                });
                return sum;
            },
            totalSales() {
                let totalSales = 0;
                this.stockTransfer.orderItems.forEach(orderItem => {
                    if (orderItem.taxRate && orderItem.unit_price) {
                    let inclusivePrice = this.getPriceInclusive(orderItem);
                    let finalPrice = inclusivePrice * (orderItem.qty * orderItem.item.pieces);

                    totalSales += finalPrice;
                    }
                })
                return totalSales;
                // return this.totalNetPrice + this.totalVAT;
            },
            totalCostPerPiece() {
                let sum = 0;
                this.stockTransfer.orderItems.forEach(orderItem => {
                    if (orderItem.unit_cost && orderItem.qty) {
                        const totalCostPerPiece = parseFloat(orderItem.unit_cost);
                        sum += totalCostPerPiece;
                    }
                });
                return sum;
            },
            totalCost() {
                let totalCost = 0;
                this.stockTransfer.orderItems.forEach(orderItem => {
                    let cost = (parseFloat(orderItem.unit_cost * (orderItem.qty * orderItem.item.pieces)))
                    totalCost += cost
                })
                return totalCost;
            },
            totalMarginPerPiece() {
                let sum = 0;
                this.stockTransfer.orderItems.forEach(orderItem => {
                    if (orderItem.unit_price && orderItem.unit_cost) {
                        const marginPerPiece = parseFloat(orderItem.unit_price) - parseFloat(orderItem.unit_cost);
                        sum += marginPerPiece;
                    }
                });
                return sum.toFixed(2);
            },

            totalMargin() {
                let totalMargin = 0;
                this.stockTransfer.orderItems.forEach(orderItem => {
                    let margin = ((parseFloat(orderItem.unit_price) - parseFloat( orderItem.unit_cost)) * this.getNumberOfItems(orderItem));
                    totalMargin += margin
                })
                return totalMargin .toFixed(2);
            },


        }
    }
</script>
