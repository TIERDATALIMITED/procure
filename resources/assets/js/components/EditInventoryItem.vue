<template>
    <div >
        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

      <ul class="nav nav-tabs customtab" role="tablist">
        <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#product_details" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Product Details</span></a> </li>
        <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#stock_update_history" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Stock Update History </span></a> </li>
      </ul>
      <div class="tab-content">
        <div class="tab-pane active" id="product_details" role="tabpanel">
          <div class="row mb-5">
            <div class="col-md-12">
              <button v-if="inventory.has_skus == 'yes'" @click="addStock" class="btn btn-primary float-right">Update Stock</button>
            </div>
          </div>
          <form action="#" v-on:submit.prevent="validateBeforeSubmit" class="form-horizontal" method="post">
            <div class="card mb-5">
              <div class="card-header bg-info">
                <h4 class="m-b-0 text-white">Product Details</h4>
              </div>
              <div class="card-body">
                <div class="form-body">

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group row">
                        <label class="control-label text-right col-md-3">Product Name:</label>
                        <div class="col-md-9">
                          <input required type="text" class="form-control" placeholder="" v-model="inventory.item_name" id="inventory_item">

                        </div>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group row">
                        <label class="control-label text-right col-md-3">Inventory group:</label>
                        <div class="col-md-9">
                          <select class="form-control" v-model="inventory.inventory_group_id" >
                            <option value="">-- Select Inventory group --</option>
                            <option v-for="inventory_group in inventory_groups" :value="inventory_group.id"> {{ inventory_group.name }}</option>
                          </select>
                        </div>
                      </div>
                    </div>

                  </div>
                  <!--/row-->
                  <div class="row">
                    <!--                <div class="col-md-6">
                                      <div class="form-group row">
                                        <label class="control-label text-right col-md-3">Has SKUs:</label>
                                        <div class="col-md-9">
                                          <label for="has_skus_yes">
                                            <input name="has_skus" type="radio" class="form-check-inline" value="yes"  v-model="inventory.has_skus" id="has_skus_yes" /> Yes
                                          </label>
                                          <label for="has_skus_no">
                                            <input name="has_skus" type="radio" class="form-check-inline" value="no"  v-model="inventory.has_skus" id="has_skus_no" /> No
                                          </label>
                                        </div>
                                      </div>
                                    </div>-->
                    <div class="col-md-6">
                      <div class="form-group row">
                        <label class="control-label text-right col-md-3">Warehouse:</label>
                        <div class="col-md-9">
                          <select  class="form-control custom-select" v-model="inventory.warehouse_id" id="warehouse">
                            <option value="">-- Select Warehouse --</option>
                            <option v-for="warehouse in warehouses" :value="warehouse.id"> {{ warehouse.name }}</option>
                          </select>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group row">
                        <label class="control-label text-right col-md-3">Pack Size:</label>
                        <div class="col-md-9">
                          <input required type="text" class="form-control" placeholder="" v-model="inventory.pack_size" id="pack_size">
                        </div>
                      </div>
                    </div>


                  </div>
                  <div class="row" v-if="inventory.has_skus == 'no'">

                    <div class="col-md-6" >
                      <div class="form-group row">
                        <label class="control-label text-right col-md-3">Reorder Level:</label>
                        <div class="col-md-9">
                          <input required type="text" class="form-control" placeholder="" v-model="inventory.reorder_level" id="reorder_level">

                        </div>
                      </div>
                    </div>

                    <div class="col-md-6" >
                      <div class="form-group row">
                        <label class="control-label text-right col-md-3">Available Quantity:</label>
                        <div class="col-md-9">
                          <input required type="text" class="form-control" placeholder="" v-model="inventory.available_balance" id="opening_stock" >
                        </div>
                      </div>
                    </div>

                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group row">
                        <label class="control-label text-right col-md-3">Unit of Measure:</label>
                        <div class="col-md-9">
                          <select class="form-control" v-model="inventory.uom">
                            <option :value="uom.id" v-for="uom in uoms">{{ uom.name }}</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group row" v-if="inventory.has_skus == 'no'">
                        <label class="control-label text-right col-md-3">Product Code:</label>
                        <div class="col-md-9">
                          <input class="form-control" v-model="inventory.product_code" />
                        </div>
                      </div>
                      <div class="form-group row" v-if="inventory.has_skus == 'no'">
                        <label class="control-label text-right col-md-3">Average Cost(KES):</label>
                        <div class="col-md-9">
                          <input class="form-control" v-model="inventory.average_cost_base_currency.toFixed(2)" />
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group row">
                        <label class="control-label text-right col-md-3">Description:</label>
                        <div class="col-md-9">
                          <textarea class="form-control" rows="5" v-model="inventory.description" id="description"></textarea>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="card " v-if="inventory.has_skus == 'yes'">
              <div class="card-header bg-info">
                <h4 class="m-b-0 text-white">SKUs</h4>
              </div>
              <div class="card-body">
                <table class="table table-bordered">
                  <thead>
                  <tr>
                    <th>Material Code</th>
                    <th>Product Name</th>
                    <th>Qty</th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr v-for="(sku,index) in inventory.skus" >
                    <td>
                      <div style="width: 100%;" class="form-group">
                        <input v-model="sku.product_code" type="text" class="form-control" />
                      </div>
                    </td>
                    <td>
                      <div style="width: 100%;" class="form-group">
                        <input v-model="sku.name" type="text" class="form-control" />
                      </div>
                    </td>
                    <td>
                      <div style="width: 100%;" class="form-group">
                        <input v-model="sku.qty" type="text" class="form-control" />
                      </div>
                    </td>


                    <td style="padding: 10px;">
                      <button  v-on:click="deleteRow(index)" type="button" class="btn btn-danger btn-circle btn-lg"><i class="fa fa-times"></i> </button>
                    </td>
                  </tr>
                  </tbody>
                </table>

                <div class="row" >
                  <div class="col-md-12">
                    <button class="btn btn-info float-right" type="button" v-on:click="addNewRow"> Add an Item </button>
                  </div>
                </div>

              </div>
            </div>
            <hr>
            <div class="form-actions">
              <div class="row">
                <div class="col-md-12">
                  <button type="submit" class="btn btn-success pull-right">Submit</button>

                </div>
              </div>
            </div>

          </form>
        </div>
        <div class="tab-pane" id="stock_update_history" role="tabpanel">
          <div class="mt-4">
            <v-data-table
                :headers="stock_history_headers"
                :items="stock_histories"
                item-key="id"
                :rows-per-page-items="rowsPerPageItems"
            >
              <template slot="items" slot-scope="props">
                <td>
                  {{ props.item.created_at }}
                </td>

                <td>
                  {{ props.item.previous_stock }}
                </td>

                <td>
                  {{ props.item.quantity_added }}
                </td>

                <td>
                  {{ props.item.cost }}
                </td>

                <td>
                  {{ props.item.currency }}
                </td>

                <td>
                  {{ props.item.addedBy }}
                </td>
                <td>
                    <ul>
                      <li v-for="file_attachment in props.item.files">
                        <a style="text-decoration: underline;font-weight: bolder;" target="_blank" :href="file_attachment.file_url">{{ file_attachment.file_name }}</a>
                      </li>
                    </ul>
                </td>

              </template>
            </v-data-table>
          </div>
        </div>
      </div>

      <sweet-modal ref="addStock"  title="Update Stock" >

        <form method="post" action="#" v-on:submit.prevent="validateStockUpdate" >

          <div class="row">
            <div class="col-md-12">
              <div class="form-group row">
                <label class="control-label text-right col-md-3">Supplier:</label>
                <div class="col-md-9">
                  <select class="form-control" v-model="new_stock.supplier">
                      <option value=""> -- Select Supplier -- </option>
                      <option v-for="supplier in suppliers">{{ supplier.supplier_name}}</option>
                  </select>
                </div>
              </div>
            </div>
          </div>

          <table class="table table-bordered">
            <thead>
            <tr>

              <th>Product Name</th>
              <th>Qty</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="(new_inventory,index) in new_stock.new_inventories" >
              <td>
                <div style="width: 100%;" class="form-group">
                  <select class="form-control" v-model="new_inventory.sku_id">
                     <option :value="sku.id" v-for="sku in inventory.skus"> {{ sku.name }}</option>
                  </select>
                </div>
              </td>
              <td>
                <div style="width: 100%;" class="form-group">
                  <input v-model="new_inventory.qty" type="text" class="form-control" />
                </div>
              </td>

              <td style="padding: 10px;">
                <button  v-on:click="deleteStockRow(index)" type="button" class="btn btn-danger btn-circle btn-lg"><i class="fa fa-times"></i> </button>
              </td>
            </tr>
            </tbody>
          </table>

          <div class="row mb-5">
            <div class="col-md-12">
              <button class="btn btn-info float-right" type="button" v-on:click="addNewStockRow"> Add an Item </button>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12">
              <div class="form-group row">
                <label class="control-label text-right col-md-3">LPO Number:</label>
                <div class="col-md-9">
                  <input v-model="new_stock.lpo_number"  type="text" class="form-control"    />
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="form-group row">
                <label class="control-label text-right col-md-3">Attach LPO:</label>
                <div class="col-md-9">
                  <input type="file" class="form-control" ref="lpo"  @change="handleLPOUpload"  />

                </div>
              </div>
            </div>
          </div>
          <hr/>
          <div class="row">
            <div class="col-md-12">
              <div style="text-align: center;">
                <button type="submit" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Confirm </button>
              </div>
            </div>
          </div>
        </form>
      </sweet-modal>

        <sweet-modal ref="successitemsEdited" icon="success">
            Success
        </sweet-modal>

        <sweet-modal ref="erroritemsEdited" icon="error">
            {{ error_message }}
        </sweet-modal>
    </div>
</template>

<script>

    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';
    import {SweetModal} from 'sweet-modal-vue';
    import VeeValidate from 'vee-validate';

    Vue.use(VeeValidate);

    export default {
        name: 'create-department-form',
        data: () => ({
            warehouses:[],
            stock_history_headers: [
              { text: 'Date Added', value: 'credit_limit' , sortable: false},
              { text: 'Previous Stock', value: 'name' , sortable: false},
              { text: 'Added Stock', value: 'email' , sortable: false},
              { text: 'New Stock Price', value: 'name' , sortable: false},              
              { text: 'Currency', value: 'email', sortable:false},
              { text: 'Added By', value: 'email' , sortable: false},
              { text: 'Attachments', value: 'email' , sortable: false},
            ],
          rowsPerPageItems: [50, 100, 150, 200],
            stock_histories:[],
            inventory_groups:[],
            isLoading: false,
            selected_currency:"KES",
            inventory:{
              available_balance: "",
              description: "",
              has_skus: "",
              inventory_group_id: "",
              item_name: "",
              name: "",
              opening_stock: "",
              product_code: "",
              initial_cost:"",
              reorder_level: "",
              skus: [],
              uom: "",
              warehouse_id:"",
              pack_size:""
            },
            uoms:[],
            fullPage: true,
            error_message: "",
            suppliers:[],
            new_stock:{
              supplier:"",
              lpo_number:"",
              lpo_url:"",
              new_inventories:[],
            },
            myFile:"",
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {

            var url_arr = location.href.split("/");

            this.getInventoryGroups();
            this.getWarehouses();
            this.getItemDetails(url_arr[4]);
            this.getUoMs();
            this.getSuppliersJson();

            var self = this;

        },
        methods:{

          validateStockUpdate(){
             this.uploadPurchaseOrder();
          },

          handleLPOUpload(){
            this.myFile = this.$refs.lpo.files[0];
          },

          uploadPurchaseOrder(){

            this.$refs.addStock.close();
            if(this.myFile){
              let self = this;

              let formData = new FormData();
              formData.append('po_file', this.myFile);

              axios.post("/uploadFile", formData, {
                headers: {
                  'Content-Type': 'multipart/form-data'
                }
              }).then((response) => {
                self.isLoading = false;

                if(response.data.statusCode == 200){
                    self.new_stock.lpo_url = response.data.fileUrl;
                    self.updateStock();
                }
                else{
                  self.$toastr.e("An error occurred. Please try again");
                }
              })
                  .catch(error => {
                    self.isLoading = false;
                    self.$toastr.e("An error occurred. Please try again");
                  });
            }
            else{
                this.updateStock();
            }

          },
          updateStock(){
            let self = this;

            this.isLoading = true;

            this.new_stock.inventory_id = this.inventory.id;

            axios.post('/updateInventorySKU', this.new_stock).then(function (response){

              self.isLoading = false;

              if(response.data.status_code == 200){

                self.$toastr.s("Success");

                self.getItemDetails(self.inventory.id);

              }
              else{
                self.$toastr.e(response.data.message);

              }

            })
                .catch(function (error) {

                  self.isLoading = false;

                  self.$toastr.e("An error occurred. Please try again");
                });
          },
          getSuppliersJson(){
            var self = this;

            axios.get('/getAllSuppliers')
                .then(
                    function(response){

                      self.suppliers = response.data;

                    }
                )
                .catch(
                    function(error){
                      console.log(error);
                    });
          },
          addStock(){
            this.$refs.addStock.open();
          },

          deleteRow(index) {
            this.inventory.skus.splice(index, 1);
          },

          deleteStockRow(index){
            this.new_stock.new_inventories.splice(index, 1);
          },

          addNewStockRow(){
            this.new_stock.new_inventories.push({
              sku_id:0,
              qty:0,
            });
          },

          addNewRow(){
            this.inventory.skus.push({
              id:0,
              name: null,
              qty:0,
            });
          },

          updateInventoryItem(){
            let self = this;

            this.isLoading = true;

            axios.post('/updateInventoryItem', this.inventory).then(function (response){

              self.isLoading = false;

              if(response.data.status_code == 200){

                self.$toastr.s("Success");
                self.getItemDetails(self.inventory.id);

              }
              else{
                self.$toastr.e(response.data.message);

              }

            })
                .catch(function (error) {

                  self.isLoading = false;

                  self.$toastr.e("An error occurred. Please try again");
                });
          },
            validateBeforeSubmit(){
                var self = this;

                this.$validator.validateAll().then((result) => {
                    if (result){
                        self.updateItem();
                    }

                    //alert('Correct them errors!');
                });
            },
            getInventoryGroups(){
                var self = this;

                axios.get('/getInventoryGroups')
                    .then(
                        function(response){

                            self.inventory_groups = response.data;

                        }
                    )
                    .catch(
                        function(error){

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

            getItemDetails(item_id){
                var self = this;

                axios.get('/getInventoryDetails/'+item_id)
                    .then(
                        function(response){
                          self.inventory = response.data;

                          self.inventory.skus = response.data.skus.map(function (sku){
                            let temp_sku = sku;
                             temp_sku.exists = true;
                            return temp_sku;
                          })

                          self.stock_histories = response.data.stock_histories;
                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },

            updateItem(){
                var self = this;

                this.isLoading = true;

                console.log(self.inventory);

                axios.post('/updateInventoryItem/',self.inventory)
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(parseInt(response.data.status_code) == 200){

                                self.$refs.successitemsEdited.open();
                                location.replace('/editInventoryItem/'+self.inventory.id);
                            }
                            else{
                                self.error_message =  response.data.message;

                                self.$refs.erroritemsEdited.open();
                            }
                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;

                            self.error_message =  "An error occurred. please try again.";

                            self.$refs.erroritemsEdited.open();

                            console.log(error);

                        });
            },
            getCategories(){
                var self = this;

                axios.get('/getCategories')
                    .then(
                        function(response){


                            self.categories = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            getBrands(){
                var self = this;

                axios.get('/getBrands')
                    .then(
                        function(response){


                            self.brands = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },

        },
        components:{
            Loading,
            SweetModal
        },


        watch:{

        }
    }
</script>


