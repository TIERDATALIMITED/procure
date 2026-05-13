<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

      <!-- <div class="row" style="margin-top: 10px;">
        <div class="col-md-12">
          <a style="margin-right:20px;" href="/addInventoryItem" class="btn waves-effect waves-light  btn-danger pull-right"><i class="fa fa-plus-circle"></i> Add New Product</a> &nbsp;&nbsp;
          <a style="margin-right:20px;" href="/importDataInventory" class="btn waves-effect waves-light  btn-info pull-right"><i class="fa fa-download"></i> Import Data</a> &nbsp;&nbsp;

          </div>
      </div> -->

      <div class="row" style="margin-top: 10px;">
        <div class="col-md-12">
          <a style="margin-right:20px;" v-if="permissions.includes('Inventory')" href="/addInventoryItem" class="btn waves-effect waves-light  btn-danger pull-right"><i class="fa fa-plus-circle"></i> Add New Product</a> &nbsp;&nbsp;
          <a style="margin-right:20px;"  v-if="permissions.includes('Inventory')" href="/importDataInventory" class="btn waves-effect waves-light  btn-info pull-right"><i class="fa fa-download"></i> Import Data</a> &nbsp;&nbsp;

        </div>
      </div>

      <div class="row" >
        <div class="col-md-12" >
          <hr style="width: 100%;"/>
        </div>
      </div>

      <div class="row">
        <div class="col-md-4">
          <select class="form-control" v-model="inventory_group_id" style="margin-bottom: 20px; margin-top: 30px;" @change="filterInventoryGroup()">
            <option value="">Filter By Inventory Group</option>
            <option  v-for="inventory_group in inventory_groups" :value="inventory_group.id" > {{ inventory_group.name }} </option>
          </select>
        </div>

        <div class="col-md-4"></div>

        <div class="col-md-4">

          <br/>

          <div class="input-group mb-3">
            <input @keyup.enter="searchItem" type="text" autocomplete="off" class="form-control" placeholder="Search by name" v-model="search_item" name="search"  />
            <div class="input-group-append">
              <button style="background-color: #3e59b0;" @click="searchItem" class="btn btn-info" type="button"> <i style="font-size: 15px;" class="fa fa-search fa-2x"></i> </button>
            </div>
          </div>

        </div>
      </div>

      <v-data-table
          :headers="headers"
          :items="inventory_items"
          item-key="id"
          :rows-per-page-items="rowsPerPageItems"
      >
        <template slot="items" slot-scope="props">
          <td>
            {{ props.item.product_code }}
          </td>
          <td>
            {{ props.item.created_at }}
          </td>

          <td>
            <a :href="'editInventoryItem/'+props.item.id" style="text-decoration: underline;" >{{ props.item.item_name }}</a>
          </td>
          <td>
            {{ props.item.initial_cost }}
          </td>

          <td>
            {{ props.item.available_balance }}
          </td>
          <td>
            {{ props.item.warehouse }}
          </td>
          <td>
            {{ props.item.pack_size }}
          </td>
          <!-- <td>
            {{ props.item.stock_holding_days }}
          </td> -->

          <!--                          <td>
                                      <button v-if="props.item.has_skus == 'yes'"   type="button" class="btn btn-sm btn-outline-info">&#45;&#45;</button>
                                      <button v-else   type="button" class="btn btn-sm btn-outline-info">{{ props.item.available_balance }}</button>
                                    </td>-->
          <td class="center">
            <a :href="'editInventoryItem/'+props.item.id" data-original-title="Edit Details"  data-toggle="tooltip" data-placement="top" class="btn btn-success btn-sm"> <i class="fa fa-edit"></i> </a>
            <button type="button" @click="addStock(props.item)" data-original-title="Update Stock"  data-toggle="tooltip" data-placement="top" class="btn btn-primary btn-sm"> <i class="fa fa-refresh"></i> </button>
            <button type="button" @click="deleteItem(props.item)" data-original-title="Edit Details"  data-toggle="tooltip" data-placement="top" class="btn btn-danger btn-sm"> <i class="fa fa-trash"></i> </button>

          </td>

        </template>
      </v-data-table>

      <div class="row" style="margin-bottom: 50px;">
        <div class="col-md-12 pull-right">
          <nav aria-label="Page navigation example">
            <ul class="pagination">
              <li v-if="pagination.current_page > 1" class="page-item"><a @click.prevent="changePage(pagination.current_page - 1)" class="page-link" href="#">Previous</a></li>
              <li v-for="page in pagesNumber"
                  v-bind:class="[ page == isActived ? 'active' : '']" class="page-item"><a @click.prevent="changePage(page)" class="page-link" href="#">{{ page }}</a></li>
              <li v-if="pagination.current_page < pagination.last_page"  class="page-item"><a  @click.prevent="changePage(pagination.current_page + 1)"class="page-link" href="#">Next</a></li>
            </ul>
          </nav>
        </div>
      </div>


        <sweet-modal ref="addStock"  title="Receive Inventory" >
            <form method="post" action="#" v-on:submit.prevent="saveAttachments" >
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                          <label class="control-label text-right col-md-3"><strong>Item Name:</strong></label>
                            <div class="col-md-9">
                                <input v-model="inventory_item.item_name" v-validate="'required'" type="text" class="form-control" placeholder="" name="item_name" id="item_name"  readonly  />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3"><strong>Available Stock:</strong></label>
                            <div class="col-md-9">
                                <input v-model="inventory_item.available_balance"  type="text" class="form-control" placeholder=""  readonly  />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3"><strong>Quantity:</strong></label>
                            <div class="col-md-9">
                                <input v-model="new_stock.quantity" required type="number" class="form-control" placeholder="" style="width: 100%;"   />

                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3"><strong>Cost:</strong></label>
                            <div class="col-md-9">
                                <input v-model="new_stock.cost" required type="number" class="form-control" placeholder="" style="width: 100%;"   />

                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3"><strong>Currency:</strong></label>
                            <div class="col-md-9">
                              <select name="currency" v-validate="'required'" v-model="new_stock.currency" class="form-control">
                                  <option value="" disabled selected>Select Currency</option>
                                  <option v-for="currency in currencies" :value="currency.code">{{ customLabel(currency) }}</option>
                              </select>
                                <br/>
                                <span class="label label-danger">{{ errors.first('currency') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
              <div class="row">
                <div class="col-md-12">
                  <div class="form-group row">
                    <label class="control-label text-right col-md-3"><strong>Attach import documents (LPO, Supplier Invoice, GRN):</strong></label>
                    <div class="col-md-9">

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

        <sweet-modal ref="deleteinventoryentry" icon="warning" >


            <div class="row">
                <div class="col-md-12">
                    Delete <strong> {{ inventory_item.item_name}} </strong> from the system, confirm?
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <hr/>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button v-on:click="confirmDelete" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Confirm </button>
                    </div>
                </div>
            </div>
        </sweet-modal>
        <sweet-modal ref="successinventoryentry" icon="success">
            Success
        </sweet-modal>
        <sweet-modal ref="errorinventoryentry" icon="error">
            {{ error_message }}
        </sweet-modal>


    </div>
</template>

<script>

    import VueLadda from 'vue-ladda';

    import Toastr from 'vue-toastr';

    import {SweetModal} from 'sweet-modal-vue';

    require('vue-toastr/src/vue-toastr.scss');

    Vue.use(Toastr);

    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    Vue.component('vue-ladda', VueLadda);

    export default {
        name: 'inventory-items',
        data: () => ({
          headers: [
            { text: 'Product Code', value: 'credit_limit' , sortable: false},
            { text: 'Date Added', value: 'credit_limit' , sortable: false},
            { text: 'Product', value: 'name' , sortable: false},
            {text: 'Initial Cost (USD)', value: 'email', sortable: false},
            { text: 'Available Stock', value: 'email' , sortable: false},
            { text: 'Warehouse', value: 'email' , sortable: false},
            { text: 'Pack Size', value: 'email' , sortable: false},
            // { text: 'Stock Holding days', value: 'email' , sortable: false},
            { text: 'Update', value: 'options' , sortable: false}
          ],
          rowsPerPageItems: [50, 100, 150, 200],
            inventory_group_id:"",
            inventory_groups:[],
            new_stock:{
               item_id:"",
               quantity:"",
               cost: "",
               currency:"",
               attached_files:[],
              current_stock:""
            },
            currencies: [],
            isLoading: false,
            fullPage: true,
            inventory_items: [],
            inventory_item: {
                item_name:"",
                available_balance:"",
            },
            loading:false,
            search_item:"",
            from_date:"",
            to_date:"",
            pagination: {
                total: 0,
                per_page: 2,
                from: 1,
                to: 0,
                current_page: 1
            },
            offset: 4,
            myFiles:[],
            error_message:"",
            // role: "",	
            permissions: [],
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getInventoryItems();
            this.getInventoryGroups();
            this.getCurrencies();
            this.role = localStorage.getItem("permissions");
        },
        created() {
            // this.role = localStorage.getItem("permissions");

            // console.log(this.role);

            const storedPermissions = localStorage.getItem("permissions");
            if (storedPermissions) {
                this.permissions = storedPermissions.split(',');
            }
            console.log(this.permissions);
          },
        methods:{
          customLabel(option) {
              return `${option.name} (${option.code})`;
          },
          
          getCurrencies(){
            var self = this;

            axios.get('/defaultCurrency')
              .then(
                function(response){
                  self.currencies = response.data.currencies
                  console.log('currencies', self.currencies)
                }
              ).catch(function(error) {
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
            filterInventoryGroup(){

                if(this.inventory_group_id != ""){

                    let self = this;

                    this.isLoading = true;

                    axios.get("/filterInventoryGroup/"+this.inventory_group_id)
                        .then(function (response) {
                            self.isLoading = false;
                            self.inventory_items = response.data;
                        })
                        .catch(function (error) {
                            self.isLoading = false;
                        });
                }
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
                            console.log(error);
                        });
            },

          saveAttachments(){

            this.$refs.addStock.close();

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
                    self.new_stock.attached_files.push(
                        {
                          fileUrl:response.data.fileUrl,
                          fileName:response.data.fileName,
                          fileSize:response.data.fileSize
                        }
                    );

                    if(self.myFiles.length == self.new_stock.attached_files.length){
                      self.isLoading = false;
                      self.updateStock();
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
              this.updateStock()
            }

          },

            updateStock(){


                this.isLoading = true;

                let self = this;

                console.log(this.new_stock);


                axios.post('/addStock', this.new_stock).then(function (response){

                    self.isLoading = false;

                    if(response.data.status_code == 200){
                      self.$toastr.s("Success! Stock updated.");

                      self.getInventoryItems();
                    }
                    else{
                        self.error_message = response.data.message;

                        self.$refs.errorinventoryentry.open();
                    }

                })
                    .catch(function (error) {

                        console.log(error);

                        self.isLoading = false;

                        self.$refs.errordeleteduserentry.open();
                    });

            },
            addStock(inventory_item){
                this.new_stock.item_id = inventory_item.id;
                this.new_stock.current_stock = inventory_item.available_balance
                this.inventory_item = inventory_item;
                this.$refs.addStock.open();
            },
            confirmDelete(){
                var self = this;

                this.$refs.deleteinventoryentry.close();

                axios.post('/deleteInventoryItem', {
                    item_id: self.inventory_item.id
                }).then(function (response){

                    if(response.data.statusCode == 200){
                        self.$refs.successinventoryentry.open();
                        location.replace("/inventory");
                    }
                    else{
                        self.$refs.errorinventoryentry.open();
                    }

                })
                    .catch(function (error) {
                        self.$refs.errordeleteduserentry.open();
                    });

            },
            deleteItem(inventory_item){
                this.inventory_item = inventory_item;

                this.$refs.deleteinventoryentry.open();
            },

            setFromDate(){
                var self = this;

                this.from_date = $(self.$refs.from_date).val();
            },


            setToDate(){
                var self = this;

                this.to_date = $(self.$refs.to_date).val();
            },

            getInventoryItems(){
                var self = this;

                axios.get('/getInventoryItems?page='+this.pagination.current_page)
                    .then(
                        function(response){

                            self.inventory_items = response.data.data;
                            self.pagination =  response.data.pagination;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },

            searchItem(){
                var self = this;


                self.isLoading = true;

                if(self.search_item != 'search_item' || (self.to_date != "" && self.from_date != "")){

                    let from_date = "";
                    let to_date = "";
                    let search_item = "";


                    if(self.from_date.trim() == ""){
                         from_date = "no_date";
                    }
                    else{
                        from_date = self.from_date;
                    }

                    if(self.to_date.trim() == ""){
                         to_date = "no_date";
                    }
                    else{
                        to_date = self.to_date;
                    }

                    if(self.search_item.trim() == ""){
                         search_item = "no_term";
                    }
                    else{
                        search_item = self.search_item.trim();
                    }

                    axios.get('/searchInventoryItem/'+search_item+"?page="+this.pagination.current_page)
                        .then(
                            function(response){

                                console.log(response.data);

                                self.isLoading = false;

                                self.inventory_items = response.data.data;
                                self.pagination =  response.data.pagination;

                            }
                        )
                        .catch(
                            function(error){

                                self.loading = false;

                            });
                }
                else{
                    self.$toastr.e("Select dates or enter search items");
                }
            },
            changePage: function (page) {
                this.pagination.current_page = page;
                this.getInventoryItems(this.pagination.current_page);
            }
        },
        components:{
            'vue-ladda': VueLadda,
            SweetModal,
            Loading
        },

        computed: {
            isActived: function () {
                return this.pagination.current_page;
            },
            pagesNumber: function () {
                if (!this.pagination.to) {
                    return [];
                }
                var from = this.pagination.current_page - this.offset;
                if (from < 1) {
                    from = 1;
                }
                var to = from + (this.offset * 2);
                if (to >= this.pagination.last_page) {
                    to = this.pagination.last_page;
                }
                var pagesArray = [];
                while (from <= to) {
                    pagesArray.push(from);
                    from++;
                }
                return pagesArray;
            }
        },
    }
</script>
