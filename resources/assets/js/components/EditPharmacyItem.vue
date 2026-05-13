<template>
    <div >
        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>

        <form action="/updateInventoryItem" v-on:submit.prevent="validateBeforeSubmit"   class="form-horizontal" method="post">

            <input type="hidden" name="_token" :value="csrf" />

            <div class="form-body">

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Item Name:</label>
                            <div class="col-md-9">
                                <input v-model="item_details.item_name" v-validate="'required'" type="text" class="form-control" placeholder="" name="inventory_item" id="inventory_item">

                                <span class="label label-danger">{{ errors.first('inventory_item') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Inventory group:</label>
                            <div class="col-md-9">
                                <select v-validate="'required'" v-model="item_details.inventory_group_id"  class="form-control custom-select" name="inventory_group" id="inventory_group">
                                    <option value="">-- Select Inventory group --</option>
                                    <option :selected="item_details.inventory_group_id == inventory_group.id"  v-for="inventory_group in inventory_groups" :value="inventory_group.id"> {{ inventory_group.name }}</option>
                                </select>
                                <span class="label label-danger">{{ errors.first('inventory_group') }}</span>
                            </div>
                        </div>
                    </div>

                </div>
                <!--/row-->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Opening Stock:</label>
                            <div class="col-md-9">
                                <input v-validate="'required'" v-model="item_details.opening_stock"  type="text" class="form-control" placeholder="" name="opening_stock" id="opening_stock">

                                <span class="label label-danger">{{ errors.first('opening_stock') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Reorder Level:</label>
                            <div class="col-md-9">
                                <input v-validate="'required'"  v-model="item_details.reorder_level" type="text" class="form-control" placeholder="" name="reorder_level" id="reorder_level">

                                <span class="label label-danger">{{ errors.first('opening_stock') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Warehouse:</label>
                            <div class="col-md-9">
                                <select v-validate="'required'" v-model="item_details.warehouse_id"  class="form-control custom-select" name="warehouse" id="warehouse">
                                    <option value="">-- Select Warehouse --</option>
                                    <option :selected="item_details.warehouse_id == warehouse.id" v-for="warehouse in warehouses" :value="warehouse.id"> {{ warehouse.name }}</option>
                                </select>

                                <span class="label label-danger">{{ errors.first('warehouse') }}</span>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Item SKU:</label>
                            <div class="col-md-9">
                                <input v-validate="'required'"  v-model="item_details.product_code" type="text" class="form-control" placeholder="" name="sku" id="sku">

                                <span class="label label-danger">{{ errors.first('sku') }}</span>
                            </div>
                        </div>
                        <!--<div class="form-group row">
                            <label class="control-label text-right col-md-3">Expiry Date:</label>
                            <div class="col-md-9">
                                <input autocomplete="off" v-validate="'required'" v-model="item_details.expiration_date" type="text" class="form-control mydatepicker" placeholder="" name="expiration_date" id="expiration_date" />

                                <span class="label label-danger">{{ errors.first('expiration_date') }}</span>
                            </div>
                        </div>-->
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Description:</label>
                            <div class="col-md-9">
                                <textarea v-model="item_details.description" class="form-control" rows="5" name="description" id="description"></textarea>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
            <hr>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-success pull-right">Update</button>

                    </div>
                </div>
            </div>
        </form>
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
            inventory_groups:[],
            item_details:{},
            isLoading: false,
            fullPage: true,
            error_message: "",
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {

            var url_arr = location.href.split("/");

            this.getInventoryGroups();

            this.getWarehouses();

            this.getItemDetails(url_arr[4]);

            var self = this;

        },
        methods:{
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

            getItemDetails(item_id){
                var self = this;

                axios.get('/getPharmacyDetails/'+item_id)
                    .then(
                        function(response){
                            if(parseInt(response.data.status_code) == 200){
                                self.item_details = response.data.data;
                            }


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

                axios.post('/updatePharmacyItem/',self.item_details)
                    .then(
                        function(response){

                            console.log(response);
                            self.isLoading = false;

                            if(parseInt(response.data.status_code) == 200){


                                self.$refs.successitemsEdited.open();

                                location.replace('/editPharmacyItem/'+self.item_details.id);
                            }
                            else{
                                self.error_message =  response.data.message;

                                self.$refs.erroritemsEdited.open();
                            }


                        }
                    )
                    .catch(
                        function(error){

                            console.log(error);
                            self.isLoading = false;

                            self.error_message =  "An error occurred. please try again.";

                            self.$refs.erroritemsEdited.open();


                        });
            }

        },
        components:{
            Loading,
            SweetModal
        },


        watch:{

        }
    }
</script>


