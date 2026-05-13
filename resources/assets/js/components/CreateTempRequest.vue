<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

        <div class="row">
            <div class="col-md-12">
                <h3>Items</h3>
            </div>
        </div>

        <form action="#" v-on:submit.prevent="validateBeforeSubmit"  id="createRequestForm" class="form-horizontal" method="post">

            <input type="hidden" name="_token" :value="csrf" />

            <div class="form-body">

              <div class="form-group row mb-3">
                <label class="control-label text-right col-md-3"><strong>Order Type: </strong></label>
                <div class="col-md-6">
                  <label for="loading_order">
                    <input id="loading_order" type="radio" class="form-check-inline" name="order_type" value="loading order" v-model="loading_order.order_type"/>  <strong>Loading Order</strong>
                  </label> &nbsp;&nbsp;&nbsp;
                  <label for="stock_transfer">
                    <input id="stock_transfer" type="radio" class="form-check-inline" name="order_type" value="stock transfer" v-model="loading_order.order_type"/> <strong>Stock Transfer</strong>
                  </label>
                </div>
                <div class="col-md-3">

                </div>
              </div>

              <div class="form-group row mb-3">
                <label class="control-label text-right col-md-3"><strong>Date: </strong></label>
                <div class="col-md-6">
                  <date-picker  style="width: 100%;" :lang="lang" v-model="loading_order.date" valueType="format" :first-day-of-week="1"></date-picker>

                </div>
                <div class="col-md-3">
                </div>
              </div>

              <div class="form-group row mb-3" v-if="loading_order.order_type == 'loading order'">
                <label class="control-label text-right col-md-3"><strong>Customer: </strong></label>
                <div class="col-md-6">
                  <select class="form-control" v-model="loading_order.customer">
                    <option value="0"> -- Select -- </option>
                    <option :value="customer.id" v-for="customer in customers"> {{ customer.company_name }} </option>
                  </select>
                </div>
                <div class="col-md-3">

                </div>
              </div>

              <div class="form-group row mb-3">
                <label class="control-label text-right col-md-3"><strong>Loading Order No.: </strong></label>
                <div class="col-md-6">
                  <input type="text" class="form-control"  v-model="loading_order.loading_no"/>
                </div>
                <div class="col-md-3">
                </div>
              </div>

              <div class="form-group row mb-3">
                <label class="control-label text-right col-md-3"><strong>Station: </strong></label>
                <div class="col-md-6">
                  <select class="form-control" v-model="loading_order.station">
                    <option value="0"> -- Select -- </option>
                    <option :value="station.id" v-for="station in stations"> {{ station.name }} </option>
                  </select>
                </div>
                <div class="col-md-3">

                </div>
              </div>

              <div class="form-group row mb-3">
                <label class="control-label text-right col-md-3"><strong>Truck No.: </strong></label>
                <div class="col-md-6">
                  <input type="text" class="form-control"  v-model="loading_order.truck_no"/>
                </div>
                <div class="col-md-3">
                </div>
              </div>

              <div class="form-group row mb-3">
                <label class="control-label text-right col-md-3"><strong>Type of Delivery: </strong></label>
                <div class="col-md-6">
                  <label for="own_collection">
                    <input id="own_collection" type="radio" class="form-check-inline" name="type_of_delivery" value="Own collection" v-model="loading_order.delivery_type"/> <strong>Own Collection</strong>
                  </label> &nbsp;&nbsp;&nbsp;
                  <label for="company_delivery">
                    <input id="company_delivery" type="radio" class="form-check-inline" name="type_of_delivery" value="Company Delivery" v-model="loading_order.delivery_type"/> <strong>Company Delivery</strong>
                  </label>&nbsp;&nbsp;&nbsp;
                  <label for="contract_transport">
                    <input id="contract_transport" type="radio" class="form-check-inline" name="type_of_delivery" value="Contract Transporter" v-model="loading_order.delivery_type"/> <strong>Contract Transporter</strong>
                  </label>
                </div>
                <div class="col-md-3">
                </div>
              </div>

              <div class="form-group row mb-3">
                <label class="control-label text-right col-md-3"><strong>Type of sale: </strong></label>
                <div class="col-md-6">
                  <label for="local">
                    <input id="local" type="radio" class="form-check-inline" name="type_of_sale" value="local" v-model="loading_order.type_of_sale"/>  <strong>Local</strong>
                  </label> &nbsp;&nbsp;&nbsp;
                  <label for="export">
                    <input id="export" type="radio" class="form-check-inline" name="type_of_sale" value="export" v-model="loading_order.type_of_sale"/> <strong>Export</strong>
                  </label>
                </div>
                <div class="col-md-3">
                </div>
              </div>

              <div class="row mb-3">

                <div class="col-md-3">

                </div>
                <div class="col-md-6">
                  <div class="row">
                    <div class="col-md-4">
                      <label class="control-label"><strong>Driver Name: </strong></label> <br/>
                      <input type="text" class="form-control"  v-model="loading_order.driver_name"/>
                    </div>
                    <div class="col-md-4">
                      <label class="control-label"><strong>ID Number: </strong></label> <br/>
                      <input type="text" class="form-control"  v-model="loading_order.driver_id_number"/>
                    </div>
                    <div class="col-md-4">
                      <label class="control-label"><strong>Mobile Number: </strong></label> <br/>
                      <input type="text" class="form-control"  v-model="loading_order.driver_phone_number"/>
                    </div>
                  </div>
                </div>
                <div class="col-md-3">

                </div>


              </div>

                <div class="row">

                    <div class="col-md-2">

                    </div>
                    <div class="col-md-8">
                        <table id="irf-table" style="width: 100%;" class="table table-bordered">
                            <thead>
                                <tr>
                                  <th>Warehouse</th>
                                  <th>Product</th>
                                  <th>Quantity</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(inventory_item,index) in loading_order.inventory_items" :id="row_id">
                                  <td>
                                    <!-- <div v-if="inventory_item.value">
                                      {{ inventory_item.value.name }}
                                    </div>-->
                                    <select class="form-control" v-model="inventory_item.warehouse_id">
                                      <option :value="warehouse.id" v-for="warehouse in warehouses">{{ warehouse.name  }}</option>
                                    </select>
                                  </td>

                                    <td>
                                        <div style="width: 100%;" class="form-group">
                                            <multiselect  v-model="inventory_item.value" :options="filterWarehouses(inventory_item.warehouse_id)" :custom-label="nameWithLang" placeholder="Search item" label="item_name" track-by="item_name"></multiselect>

                                             <br/>

                                             <div v-if="inventory_item.value">
                                               <div class="row" v-if="inventory_item.value.has_skus == 'yes'">
                                                 <div class="col-md-12">
                                                   <table class="table table-bordered">
                                                     <tr>
                                                       <th>SKU</th>
                                                       <th>Quantity</th>
                                                     </tr>
                                                     <tr v-for="inventory_item_sku in inventory_item.sku_items">
                                                       <td>
                                                         <select class="form-control" v-model="inventory_item_sku.id">
                                                           <option :value="sku.id" v-for="sku in inventory_item.value.skus">{{ sku.name }}</option>
                                                         </select>
                                                       </td>
                                                       <td>
                                                         <input type="number"  class="form-control input-lg"   v-model="inventory_item_sku.qty"   required />
                                                       </td>
                                                     </tr>
                                                   </table>

                                                   <button class="btn btn-success" type="button" v-on:click="addNewSKU(index)"> Add an Item </button>

                                                 </div>
                                               </div>

                                             </div>
                                        </div>
                                    </td>

                                    <td>
                                            <div v-if="inventory_item.value" class="form-group " style="margin-left: 10px;">
                                                <input v-if="inventory_item.value.has_skus != 'yes'" type="number"   class="form-control input-lg" placeholder="0.0"  v-model="inventory_item.qty"  name="item_qtys[]" required />
                                            </div>
                                    </td>
                                    <td style="padding: 10px;">
                                        <button  v-on:click="deleteRow(index)" type="button" class="btn btn-danger btn-circle btn-lg float-right"><i class="fa fa-times"></i> </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-2">

                    </div>

                    <!--/span-->
                </div>

                <div class="row">
                    <div class="col-md-2">

                    </div>
                    <div class="col-md-6">
                        <button class="btn btn-info" type="button" v-on:click="addNewRow"> Add Product </button>
                    </div>
                    <div class="col-md-2">

                    </div>
                </div>

                <div class="row mt-2">
                  <div class="col-md-4"></div>
                  <div class="col-md-4">
                    <label><strong>Attach LPO / Email</strong></label> <br/>

                    <file-pond
                        @updatefiles="handleFileSelected"
                        v-bind:instantUpload="false"
                        class-name="file-upload"
                        style="cursor: pointer"
                        ref="poFiles"
                        label-idle="Select or drop files."
                        v-bind:allow-multiple="true"
                        v-bind:max-files="20"
                        v-bind:files="myFiles"
                    />
                  </div>
                  <div class="col-md-4"></div>
                </div>


                <div class="row">
                    <div class="col-md-12">
                        <hr/>
                    </div>
                </div>
                <!--/row-->
                <div class="row">
                    <div class="col-md-3">
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label text-right">Comments</label> <br/>
                            <textarea class="form-control" name="reason_for_requisition" v-model="loading_order.comments" style="width: 100%" rows="5"></textarea>
                        </div>
                    </div>
                    <div class="col-md-3">
                    </div>
                </div>
            </div>
            <hr>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-success pull-right">Submit Request</button>

                    </div>
                </div>
            </div>
        </form>


        <sweet-modal  ref="preview_irf"  >

            <div class="row">
                <div class="col-md-12">
                    <h3> Request Preview </h3>
                </div>
            </div>


            <table class="table table-bordered">
                <tr>
                    <th>Item Name</th>
                    <th>Quantity</th>
                </tr>

                <tr v-for="(inventory_item,index) in inventory_items">
                    <td v-if="inventory_item.value">{{ inventory_item.value.item_name}}</td>
                    <td>{{ inventory_item.qty}}</td>
                </tr>
            </table>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <h4>Reason for requisition</h4>
                        {{ reason_for_requisition }}
                    </div>
                </div>

            </div>

            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="submitRequest()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Submit</button>
                    </div>
                </div>
            </div>

        </sweet-modal>
        <sweet-modal ref="errorItems" icon="error">
            {{ error_message }}
        </sweet-modal>

        <sweet-modal ref="errorPostItems" icon="error">
            An error occurred. Please try again
        </sweet-modal>

        <sweet-modal ref="successItems" icon="success">
            Sales Order Created
        </sweet-modal>

    </div>
</template>

<script>

    import VeeValidate from 'vee-validate';
    import {SweetModal} from 'sweet-modal-vue';
    import Multiselect from 'vue-multiselect';
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';


    Vue.use(VeeValidate);

    export default {
        name: 'create-irf-form',
        data: () => ({
            uoms:[],
            warehouses:[],
            lang: {
              days: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
              months: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
              pickers: ['next 7 days', 'next 30 days', 'previous 7 days', 'previous 30 days'],
              placeholder: {
                date: 'Select Date',
                dateRange: 'Select Date Range'
              }
            },
            loading_order:{
              loading_no:"",
              date:"",
              station:"",
              order_type:"loading order",
              delivery_type:"",
              driver_name:"",
              driver_id_number:"",
              driver_phone_number:"",
              type_of_sale:"",
              truck_no:"",
              lpo_url:"",
              customer:"",
              inventory_items:[],
              comments:"",
              files:[]
            },
            stations:[],
            items:[],
            error_message:"Quantity not available in warehouse",
            selected_items:[],
            test_items:[],
            test_qty:[],
            isLoading: false,
            fullPage: true,
            form_submitted:false,
            reason_for_requisition:"",
            row_id:"irf-row-0",
            post_items:[],
            customers:[],
            myFiles:[],
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getInventoryItems();
            this.getUoMs();
            this.getCustomers();
            this.getStations();
            this.getWarehouses();
        },
        methods:{
          filterWarehouses(warehouseId){
            return this.items.filter(function (inventory_item){
                  return warehouseId == inventory_item.warehouse_id
            });
          },
          getWarehouses(){
            var self = this;

            axios.get('/getWarehouses')
                .then(
                    function(response){

                      self.warehouses = response.data;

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

          handleFileSelected(files){

            let file_exists = [];

            this.myFiles = [];

            let self = this;

            files.forEach(function (file) {

              if(!file_exists.includes(file.file.name)){
                self.myFiles.push(file.file);
                file_exists.push(file.file.name)
              }

            })

          },

          saveAttachments(){

            let self = this;

            if(this.myFiles.length > 0){

              this.fileNames = [];

              this.isLoading = true;


              this.myFiles.forEach(function (myFile) {
                let formData = new FormData();
                formData.append('po_file', myFile);


                axios.post("/uploadFile", formData, {
                  headers: {
                    'Content-Type': 'multipart/form-data'
                  }
                }).then((response) => {


                  if(response.data.statusCode == 200){
                    self.loading_order.files.push(
                        {
                          fileUrl:response.data.fileUrl,
                          fileName:response.data.fileName,
                          fileSize:response.data.fileSize
                        }

                    );

                    if(self.myFiles.length == self.loading_order.files.length){
                      self.isLoading = false;
                      self.submitRequest();
                    }
                  }
                  else{
                    self.isLoading = false;
                    self.$toastr.e("An error occurred. Please try again");
                  }
                })
                    .catch(error => {
                      self.isLoading = false;
                      self.$toastr.e("An error occurred. Please try again");
                    })
                //self.$vs.loading.close()
              });

            }
            else{
              this.submitRequest()
            }





          },

          addNewSKU(index){
              this.loading_order.inventory_items[index].sku_items.push({
                id:"",
                qty:""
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
          getUoMs(){
            var self = this;

            axios.get('/getUoMs')
                .then(
                    function(response){


                      self.uoms = response.data;

                    }
                )
                .catch(
                    function(error){
                      console.log(error);
                    });
          },

            nameWithLang ({ id, item_name }) {
                return `${item_name}`
            },

            checkQuantity(inventory_item, index){

               console.log(inventory_item);

                var self = this;

                if(inventory_item.qty > 0){

                    self.isLoading = true;

                    axios.post('/checkInventoryItemExistence',{
                        item_id: inventory_item.value.id,
                        quantity: inventory_item.qty
                    })
                        .then(
                            function(response){

                                self.isLoading = false;

                                if(response.data.status_code != 200){

                                  self.loading_order.inventory_items[index].qty = response.data.available_balance;

                                  self.$forceUpdate();

                                  self.error_message = "Quantity not available";

                                  self.$refs.errorItems.open();


                                }

                            }
                        )
                        .catch(
                            function(error){
                                self.isLoading = false;
                            });

                    //console.log(item_id);
                }
            },
            checkItem(item){
                //console.log(item);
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

            submitRequest(){
                //this.form_submitted = true;

                var self = this;



                this.isLoading = true;

                axios.post('/saveRequestTemp',this.loading_order)
                    .then(
                        function(response){

                          console.log(response.data);

                            self.isLoading = false;

                            if(response.data.status_code == 200){


                                self.$refs.successItems.open();

                                location.replace("/inventory");
                            }
                            else{
                                self.$refs.errorPostItems.open();


                            }

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            console.log(error);
                        });

                //this.validateBeforeSubmit();

            },
            validateBeforeSubmit(){

                var self = this;


                this.$validator.validateAll().then((result) => {


                    if (self.form_submitted){
                        return;
                    }
                    else{
                        self.saveAttachments()
                    }

                    //alert('Correct them errors!');
                });
            },
            deleteRow(index){

                this.loading_order.inventory_items.splice(index, 1);

               /* console.log(item);

                this.inventory_items = this.inventory_items.filter(function(inventory_item){

                    let invetory_item_exists = false;

                    inventory_item.items.forEach(function (arrayItem) {

                        console.log(arrayItem);
                        if(arrayItem.id == item.id){
                            alert(item.id);
                            invetory_item_exists = true;
                        }
                        else{
                            invetory_item_exists = false;
                        }
                    });


                    return invetory_item_exists;


                });*/

                var self = this;


                self.selected_items = [];

                for(var i =0; i < self.test_items.length; i++){
                    self.selected_items.push({
                        item_name: self.test_items[i],
                        item_qty: self.test_qty[i]
                    });
                }


               //this.$forceUpdate();
                //this.addSelectedItem();
            },

            itemNameChanged(item){
                console.log(item);
            },


            addNewRow(){

                this.loading_order.inventory_items.push({
                    warehouse_id:"",
                    value: null,
                    qty:0,
                    sku_items:[]

                });

                //this.addSelectedItem();

            },

            getItemName(selected_item){
                var item = this.items.filter(item => {
                        return selected_item.id == item.id;
                });

                return item[0];
            }
        },
        components:{
            SweetModal,
            Multiselect,
            Loading
        }
    }
</script>
