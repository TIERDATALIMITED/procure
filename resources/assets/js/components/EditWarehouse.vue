<template>
    <div >

        <form action="/updateWarehouse" v-on:submit.prevent="validateBeforeSubmit" class="form-horizontal" method="post">

            <input type="hidden" name="_token" :value="csrf">

            <div class="form-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Name</label>
                            <div class="col-md-9">
                                <input v-validate="'required'" v-model="warehouse.name" type="text" class="form-control" name="warehouse_name" placeholder="">

                                <span class="label label-danger">{{ errors.first( 'warehouse_name') }}</span>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="form-body">

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Warehouse Type</label>
                            <div class="col-md-9">
                                <select v-validate="'required'" v-model="warehouse.warehouse_type" class="form-control" name="warehouse_type" id="warehouse_type">
                                    <option value=""> -- Select -- </option>
                                    <option value="main"> Main</option>
                                    <option value="mini"> Mini</option>
                                </select>

                                <span class="label label-danger">{{ errors.first( 'warehouse_type') }}</span>
                            </div>
                        </div>
                    </div>

                </div>


            </div>
            <hr>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-12">
                        <vue-ladda :loading="loading"  data-style="slide-left" button-class="btn pull-right btn-sm  btn-info">Update</vue-ladda>
                    </div>
                </div>
            </div>
        </form>

        <sweet-modal ref="successwarehouseupdated" icon="success">
            Warehouse updated
        </sweet-modal>
        <sweet-modal ref="errorwarehouse" icon="error">
            An error occurred. Please try again
        </sweet-modal>
    </div>
</template>

<script>

    import {SweetModal} from 'sweet-modal-vue';
    import VueLadda from 'vue-ladda';
    import VeeValidate from 'vee-validate';

    Vue.use(VeeValidate);

    export default {
        name: 'edit-warehouse-form',
        data: () => ({
            warehouse:{},
            loading:false,
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            var url_arr = location.href.split("/");
            this.getWarehouseDetails(url_arr[4]);
        },
        methods:{
            getWarehouseDetails(warehouse_id){
                var self = this;

                axios.get('/getWarehouseDetails/'+warehouse_id)
                    .then(
                        function(response){
                            if(parseInt(response.data.status_code) == 200){

                                self.warehouse = response.data.details;


                            }


                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            updateWarehouseDetails(){
                var self = this;

                this.loading = true;

                axios.post('/updateWarehouse',{
                    warehouse_name: self.warehouse.name,
                    warehouse_type: self.warehouse.warehouse_type,
                    id: self.warehouse.id
                })
                    .then(
                        function(response){

                            console.log(response);

                            self.loading = false;

                            if(parseInt(response.data.status_code) == 200){

                                self.$refs.successwarehouseupdated.open();

                                location.replace("/editWarehouse/"+self.warehouse.id);

                            }
                            else{

                                self.$refs.errorwarehouse.open();
                            }


                        }
                    )
                    .catch(
                        function(error){

                            console.log(error);

                            self.loading = false;

                            self.$refs.errorwarehouse.open();

                        });
            },
            validateBeforeSubmit(){
                var self = this;

                this.$validator.validateAll().then((result) => {
                    if (result){
                        self.updateWarehouseDetails();
                    }

                    //alert('Correct them errors!');
                });
            }
        },
        components:{
            SweetModal,
            'vue-ladda': VueLadda
        }
    }
</script>
