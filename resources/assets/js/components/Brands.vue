<template>
    <div >


        <v-card>

        <fieldset class="custom-border">
            <legend class="custom-border">
                Brands
            </legend>

            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <a href="#" @click="addBrand" class="btn btn-danger float-right btn-sm">Add New </a>
                </div>
            </div>

            <br/>


                <v-data-table

                        :headers="headers"
                        :items="brands"
                        item-key="id"
                        :rows-per-page-items="rowsPerPageItems"
                >
                    <template slot="items" slot-scope="props">

                        <td>
                            {{ props.item.id }}
                        </td>

                        <td>
                            {{ props.item.brand_name }}
                        </td>


                        <td>
                            {{ props.item.standard }}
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

        <sweet-modal ref="deleteBrand" icon="warning" >

            <div class="row">
                <div class="col-md-12">
                    Deleting brand:  {{ brand.brand_name }}, continue?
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

        <sweet-modal ref="addBrand" title="Add product brand" >
            <form action="#" class="form-horizontal" v-on:submit.prevent="saveBrand" method="post">

                <input type="hidden" name="_token" :value="csrf">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group ">
                            <label class="control-label">Name</label>
                            <div>
                                <input type="text" class="form-control" v-model="brand.brand_name" required name="category_name" placeholder="">
                            </div>
                        </div>
                        <div class="form-group ">
                            <label class="control-label">Standard</label>
                            <div>
                                <select class="form-control" v-model="brand.standard">
                                    <option v-for="tier in tiers">{{ tier }}</option>
                                </select>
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
        name: 'brands',
        data: () => ({
            headers: [
                { text: 'Id', value: 'id' , sortable: false},
                { text: 'Name', value: 'name' , sortable: false},
                { text: 'Standard', value: 'name' , sortable: false},
                { text: 'Options', value: 'options', sortable: false },
            ],
            brands: [],
            tiers:["Tier 1","Tier 2","Tier 3"],
            brand: {
                brand_name:"",
                standard:""
            },
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getBrands();
        },
        methods:{
            saveBrand(){
                let self = this;

                this.isLoading = true;

                this.$refs.addBrand.close();

                axios.post('/createBrand', this.brand).then(function (response){

                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getBrands();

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
            addBrand(){
                this.$refs.addBrand.open();
            },
            confirmDelete(){
                var self = this;

                this.$refs.deleteBrand.close();

                axios.post('/deleteBrand', this.brand).then(function (response){

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getBrands();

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
