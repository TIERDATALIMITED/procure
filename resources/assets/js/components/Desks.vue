<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>

        <div class="row">
            <div class="col-md-12">
                <a class="btn btn-danger float-right" href="#" @click="addDeskModal"> <i class="fa fa-plus"></i> Add new </a>
            </div>
        </div>



        <v-card>
            <v-data-table
                    v-model="selected"
                    :headers="headers"
                    :items="desks"
                    item-key="id"
                    :rows-per-page-items="rowsPerPageItems"
            >
                <template slot="items" slot-scope="props">

                    <td>
                        {{ props.item.desk_name }}
                    </td>



                    <td class="center">
                        <a data-original-title="Edit Details"  data-toggle="tooltip" data-placement="top" class="btn btn-success"> <i class="fa fa-edit"></i> </a>
                        <button style="margin-top: 5px;" v-on:click="deleteDesk(props.item)"  data-toggle="tooltip" data-placement="top"  class="btn btn-info"> <i class="fa fa-trash"></i> </button>
                    </td>
                </template>
            </v-data-table>
        </v-card>


        <sweet-modal ref="addDesk" title="Add Desk" >

            <form action="#"  v-on:submit.prevent="saveDesk" class="form-horizontal" method="post">

                <input type="hidden" name="_token" :value="csrf">

                <div class="form-body">

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group row">
                                <label class="control-label text-right col-md-3">Name</label>
                                <div class="col-md-9">
                                    <input type="text" v-model="desk.desk_name" class="form-control" required placeholder=""  />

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

        <sweet-modal ref="deleteDesk" icon="warning" >


            <div class="row">
                <div class="col-md-12">
                    Remove "{{ desk.desk_name }}" from the system?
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
                        <button v-on:click="confirmDelete" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue </button>
                    </div>
                </div>
            </div>


        </sweet-modal>

        <sweet-modal ref="successdeletedtaxentry" icon="success">
            Tax rate added to archive.
        </sweet-modal>
    </div>
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue'
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';
    import Toastr from 'vue-toastr';


    require('vue-toastr/src/vue-toastr.scss');

    Vue.use(Toastr);

    export default {
        name: 'desks',
        data: () => ({
            desk:{
                desk_name:""
            },
            isLoading: false,
            fullPage: true,

            selected:[],
            rowsPerPageItems: [50, 100, 150, 200],
            headers: [
                { text: 'Name', value: 'name' , sortable: false},
                { text: 'Options', value: 'options' , sortable: false}
            ],

            desks:[],
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getDesks();
        },

        methods:{
            confirmDelete(){
                let self = this;

                this.$refs.deleteDesk.close();

                this.isLoading = true;

                axios.post('/deleteDesk', this.desk)
                    .then(function (response) {

                        self.isLoading = false;

                        self.$refs.successdeletedtaxentry.open();


                    })
                    .catch(function (error) {
                        self.isLoading = false;
                        console.log(error);
                    });

            },

            getDesks(){
                let self = this;

                this.isLoading = true;

                axios.get('/desks')
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.desks = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            console.log(error);
                        });
            },
            deleteDesk(desk){
                this.$refs.deleteDesk.open();

                this.desk = desk;
            },

            addDeskModal(){
                this.$refs.addDesk.open();

            },

            saveDesk(){
                let self = this;

                this.$refs.addDesk.close();

                this.isLoading = true;

                axios.post('/addDesk', this.desk)
                    .then(function (response) {

                        self.isLoading = false;

                        if(response.data.status_code == 200){

                            self.$toastr.s("Success");

                            self.getDesks();
                        }
                        else{
                            self.$toastr.e(response.data.message);

                        }


                    })
                    .catch(function (error) {
                        self.isLoading = false;
                        console.log(error);
                    });
            }
        },
        components:{
            Loading,
            SweetModal
        }
    }
</script>
<style type="text/css">
    .v-datatable__actions{
        display:none;
    }
    .v-datatable thead{
        background-color: #663399;
    }

    table.v-table thead th{
        color:#fff;
        font-weight: 700;
        font-size: 1em;
    }

    .nav-pills .nav-link.active, .nav-pills .show>.nav-link{
        background-color:#663399;
        color:#fff;
    }

    .nav-pills .nav-link{
        border-radius: 0px;
    }

    .nav-pills ul li a{
        color:#fff;
    }

    .theme--light.v-table thead th{
        color:#fff;
    }

</style>

