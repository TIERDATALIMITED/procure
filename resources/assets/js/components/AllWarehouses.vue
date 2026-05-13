<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

        <div class="row">
            <div class="col-lg-12 col-md-12">
                <a href="#" @click="addNewWarehouse" class="btn btn-danger float-right btn-lg">Add New </a>
            </div>
        </div>

        <br/>


        <v-card>
            <v-data-table

                    :headers="headers"
                    :items="warehouses"
                    item-key="id"

                    :rows-per-page-items="rowsPerPageItems"
            >
                <template slot="items" slot-scope="props">

                    <td>
                        {{props.item.id  }}
                    </td>
                    <td>
                        <a style="text-decoration: underline;" :href="'/editWarehouse/'+props.item.id">{{ props.item.name }}</a>
                    </td>
                    <td>
                        {{ props.item.warehouse_type  }}
                    </td>

                    <td>
                        <div class="btn-group">
                            <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Action
                            </button>
                            <div class="dropdown-menu">
                                <a :href="'/editWarehouse/'+props.item.id"  class="dropdown-item">Edit</a>
                                <a @click="deleteWarehouse(props.item.id)" class="dropdown-item">De-archive</a>
                            </div>
                        </div>
                    </td>
                </template>
            </v-data-table>
        </v-card>

        <sweet-modal ref="addwarehouse" title="Add warehouse" >


            <form action="#" class="form-horizontal" v-on:submit.prevent="saveWarehouse" method="post">

                <input type="hidden" name="_token" :value="csrf">

                <div class="form-body">

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group row">
                                <label class="control-label text-right col-md-3">Name</label>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" v-model="warehouse.warehouse_name" required name="warehouse_name" placeholder="">

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <hr>
                <div class="form-body">

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group row">
                                <label class="control-label text-right col-md-3">Warehouse Type</label>
                                <div class="col-md-9">
                                    <select class="form-control" v-model="warehouse.warehouse_type" name="warehouse_type" id="warehouse_type">
                                        <option value=""> -- Select -- </option>
                                        <option value="main"> Main</option>
                                        <option value="mini"> Mini</option>
                                    </select>
                                </div>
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

        </sweet-modal>

        <sweet-modal ref="deletewarehouseentry" icon="warning" >


            <div class="row">
                <div class="col-md-12">
                    Deleting a warehouse will affect other records, continue?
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
                        <button v-on:click="confirmDelete" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Delete Warehouse </button>
                    </div>
                </div>
            </div>

        </sweet-modal>

        <sweet-modal ref="successdeletedwarehouseentry" icon="success">
            Warehouse deleted from system
        </sweet-modal>
        <sweet-modal ref="errorlpo" icon="error">
            {{ error_message }}
        </sweet-modal>
    </div>
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue';
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    export default {
        name: 'warehouse',
        data: () => ({
            error_message:"",
            isLoading: false,
            fullPage: true,
            warehouse:{
                warehouse_name:"",
                warehouse_type:""
            },
            rowsPerPageItems: [50, 100, 150, 200],
            headers: [
                { text: 'Id', value: 'id' , sortable: false},
                { text: 'Name', value: 'name' , sortable: false},
                { text: 'Warehouse type', value: 'type', sortable: false },
                { text: 'Options', value: 'options', sortable: false },
            ],
            warehouses: [],
            warehouse_id: 0,
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getWarehouses();
        },
        methods:{
            addNewWarehouse(){
                this.$refs.addwarehouse.open();
            },
            saveWarehouse(){
                let self = this;

                this.isLoading = true;

                this.$refs.addwarehouse.close();

                axios.post('/saveWarehouse', this.warehouse).then(function (response){

                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getWarehouses();

                    }
                    else{
                        self.error_message = response.data.message;
                        self.$refs.errorlpo.open();
                    }

                })
                    .catch(function (error) {

                        self.isLoading = false;

                        console.log(error);
                    });
            },
            confirmDelete(){
                var self = this;

                this.$refs.deletewarehouseentry.close();

                axios.post('/deleteWarehouse', {
                    warehouse_id: this.warehouse_id
                }).then(function (response){


                        self.$refs.successdeletedwarehouseentry.open();

                        location.replace("/allWarehouses");

                    })
                    .catch(function (error) {
                        console.log(error);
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
            deleteWarehouse(warehouse_id){
                this.$refs.deletewarehouseentry.open();

                this.warehouse_id = warehouse_id;
            }
        },
        components:{
            Loading,
            SweetModal
        }
    }
</script>
