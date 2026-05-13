<template>
    <div >


        <v-card>

        <fieldset class="custom-border">
            <legend class="custom-border">
                Unit of Measure(s)
            </legend>

            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <a href="#" @click="addUoM" class="btn btn-danger float-right btn-sm">Add New </a>
                </div>
            </div>

            <br/>

                <v-data-table

                        :headers="headers"
                        :items="uoms"
                        item-key="id"
                        :rows-per-page-items="rowsPerPageItems"
                >
                    <template slot="items" slot-scope="props">

                        <td>
                            {{ props.item.id }}
                        </td>

                        <td>
                            {{ props.item.name }}
                        </td>



                        <td>
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Action
                                </button>
                                <div class="dropdown-menu">
                                    <a href="#"  class="dropdown-item">Edit</a>
                                    <a @click="deleteBrand(props.item)" class="dropdown-item">Archive</a>
                                </div>
                            </div>
                        </td>
                    </template>
                </v-data-table>

        </fieldset>
        </v-card>

        <sweet-modal ref="deleteUoM" icon="warning" >

            <div class="row">
                <div class="col-md-12">
                    Deleting UoM:  {{ uom.name }}, continue?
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

        <sweet-modal ref="addUoM" title="Add UoM" >
            <form action="#" class="form-horizontal" v-on:submit.prevent="saveUoM" method="post">
                <input type="hidden" name="_token" :value="csrf">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group ">
                            <label class="control-label">Name</label>
                            <div>
                                <input type="text" class="form-control" v-model="uom.name" required name="uom" placeholder="">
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

    </div>
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue'
    import Toastr from 'vue-toastr';

    Vue.use(Toastr);

    export default {
        name: 'uoms',
        data: () => ({
            headers: [
                { text: 'Id', value: 'id' , sortable: false},
                { text: 'Name', value: 'name' , sortable: false},
                { text: 'Options', value: 'options', sortable: false },
            ],
            uoms: [],
            uom: {
                name:"",
            },
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getUoMs();
        },
        methods:{
            saveUoM(){
                let self = this;

                this.isLoading = true;

                this.$refs.addUoM.close();

                axios.post('/createUoM', this.uom).then(function (response){

                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getUoMs();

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
            addUoM(){
                this.$refs.addUoM.open();
            },
            confirmDelete(){
                var self = this;

                this.$refs.deleteUoM.close();

                axios.post('/deleteUoM', this.uom).then(function (response){

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getUoMs();

                    }
                    else{
                        self.$toastr.e(response.data.message);

                    }

                    })
                    .catch(function (error) {

                        self.$toastr.e("An error occurred. Please try again");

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
            deleteBrand(brand){
                this.$refs.deleteBrand.open();

                this.brand = brand;
            }
        },
        components:{
            SweetModal
        }
    }
</script>

<style scoped>
    fieldset.custom-border {
        border: 1px groove #ddd !important;
        padding: 0 1.4em 1.4em 1.4em !important;
        margin: 0 0 1.5em 0 !important;
        -webkit-box-shadow: 0px 0px 0px 0px #000;
        box-shadow: 0px 0px 0px 0px #000;
    }

    legend.custom-border {
        width: auto;
        padding: 0 10px;
        border-bottom: none;
    }
</style>
