<template>
    <div >


        <v-card>

        <fieldset class="custom-border">
            <legend class="custom-border">
                Categories
            </legend>

            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <a href="#" @click="addCategory" class="btn btn-danger float-right btn-sm">Add New </a>
                </div>
            </div>

            <br/>


                <v-data-table

                        :headers="headers"
                        :items="categories"
                        item-key="id"
                        :rows-per-page-items="rowsPerPageItems"
                >
                    <template slot="items" slot-scope="props">

                        <td>
                            {{ props.item.id }}
                        </td>

                        <td>
                            {{ props.item.category_name }}
                        </td>


                        <td>
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Action
                                </button>
                                <div class="dropdown-menu">
                                    <a href="#"  class="dropdown-item">Edit</a>
                                    <a @click="deleteCategory(props.item)" class="dropdown-item">Archive</a>
                                </div>
                            </div>
                        </td>
                    </template>
                </v-data-table>

        </fieldset>
        </v-card>

        <sweet-modal ref="deleteCategory" icon="warning" >

            <div class="row">
                <div class="col-md-12">
                    Deleting category:  {{ category.category_name }}, continue?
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

        <sweet-modal ref="addCategory" title="Add product category" >
            <form action="#" class="form-horizontal" v-on:submit.prevent="saveCategory" method="post">

                <input type="hidden" name="_token" :value="csrf">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="control-label">Name</label>
                            <div >
                                <input type="text" class="form-control" v-model="category.category_name" required name="category_name" placeholder="">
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

        <sweet-modal ref="successdeletedinventorygroupentry" icon="success">
            Inventory group deleted from system
        </sweet-modal>
    </div>
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue'
    import Toastr from 'vue-toastr';

    Vue.use(Toastr);

    export default {
        name: 'category-groupd',
        data: () => ({
            headers: [
                { text: 'Id', value: 'id' , sortable: false},
                { text: 'Name', value: 'name' , sortable: false},
                { text: 'Options', value: 'options', sortable: false },
            ],
            categories: [],
            category: {
                category_name:""
            },
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getCategories();
        },
        methods:{
            saveCategory(){
                let self = this;

                this.isLoading = true;

                this.$refs.addCategory.close();

                axios.post('/createProductCategory', this.category).then(function (response){

                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getCategories();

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
            addCategory(){
                this.$refs.addCategory.open();
            },
            confirmDelete(){
                var self = this;

                this.$refs.deleteCategory.close();

                axios.post('/deleteCategory', this.category).then(function (response){

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getCategories();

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
            deleteCategory(category){
                this.$refs.deleteCategory.open();

                this.category = category;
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
