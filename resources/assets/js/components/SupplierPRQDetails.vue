<template>
    <div>
        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>


        <form action="#"   class="form-horizontal" method="post"  enctype="multipart/form-data">

            <input type="hidden" name="_token" :value="csrf" />

            <div class="form-body">

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> Name:</strong> </label> <br/> {{ prq.prq_name }}

                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> Start date:</strong> </label> <br/> {{ prq.start_date }}

                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> Closing date:</strong> </label> <br/> {{ prq.closing_date }}

                                        </div>
                                    </div>
                                </div>
                                <br/>

                                <div class="row">

                                    <div class="col-md-4">
                                        <label><strong> Payment status:</strong> </label> <br/>
                                        <span class="badge badge-success">{{ prq.payment_status }}</span>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong>Fee:</strong> </label> <br/> {{ prq.fee }}

                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> Notes:</strong> </label> <br/> {{ prq.notes }}

                                        </div>
                                    </div>
                                </div>
                                <br/>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> Name:</strong> </label> <br/> {{ prq.supplier_name }}

                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> Email:</strong> </label> <br/> {{ prq.email }}

                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> Phone number:</strong> </label> <br/> {{ prq.phone_number }}

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <br/>
                        <br/>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Products/Services</h4>

                                <fieldset class="custom-border" v-for="category in prq.categories">
                                    <legend class="custom-border">
                                        {{ category.category_name}}
                                    </legend>

                                    <table class="table table-bordered" v-if="prq.products.length > 0">
                                        <tr>
                                            <th>Product Name</th>
                                        </tr>
                                        <tr v-for="product  in products(category.id)">
                                            <td>{{ product.product_name }}</td>
                                        </tr>
                                    </table>
                                </fieldset>
                            </div>
                        </div>

                        <br/>
                        <br/>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Additional Fields</h4>

                                <div class="row">
                                    <div class="col-md-12">
                                        <ul>
                                            <li v-for="(item, index) in prq.additional_fields">

                                                <label>
                                                    <strong>{{ index }}</strong>
                                                </label>

                                                <br/>

                                                <span>{{ item }}</span>

                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <br/>
                        <br/>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Documents</h4>

                                <div class="row">
                                    <div class="col-md-12">
                                        <ul>
                                            <li v-for="document in prq.documents">
                                                <a style="text-decoration: underline" target="_blank" :href="document.document_url">{{ document.file_name }}</a>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <br/>
                        <br/>

                        <div class="row">
                            <div class="col-md-12">
                                <button type="button" @click="openApproveSupplier" class="btn btn-success float-right">Approve</button>
                                <button type="button" @click="openRejectSupplier" class="btn btn-danger float-right" style="margin-right: 10px;">Reject</button>


                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </form>

        <sweet-modal ref="approveSupplier" icon="warning">
            Are you sure you want to add this supplier to the list of pre-qualified suppliers ?
            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="approveSupplier()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>

        <sweet-modal ref="rejectSupplier" icon="warning">
            Are you sure you want to reject this supplier ?
            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="rejectSupplier()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>



    </div>
</template>

<script>

    import Vue2Filters from 'vue2-filters';
    import Loading from 'vue-loading-overlay';
    import {SweetModal} from 'sweet-modal-vue';
    import Multiselect from 'vue-multiselect';
    import 'vue-loading-overlay/dist/vue-loading.css';
    import Toastr from 'vue-toastr';
    import vueFilePond from 'vue-filepond';
    import 'filepond/dist/filepond.min.css';
    import 'filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.css';
    import FilePondPluginFileValidateType from 'filepond-plugin-file-validate-type';
    import FilePondPluginImagePreview from 'filepond-plugin-image-preview';
    import DatePicker from 'vue2-datepicker';

    import 'vue2-datepicker/index.css';

    const FilePond = vueFilePond(FilePondPluginFileValidateType, FilePondPluginImagePreview);

    require('vue-toastr/src/vue-toastr.scss');


    Vue.use(Toastr);

    Vue.use(Vue2Filters);


    export default {
        name: "CreateRFQ",
        data: () => ({

            prq:{
                prq_name: "Supplier Pre-qualification 2021/2022",
                payment_status: "Free",
                start_date: "2021-06-29",
                closing_date: "2021-06-30",
                notes: "Test",
                fee: 0,
                supplier_name: "Supplier E",
                phone_number: "0712345678",
                email: "suppliere@gmail.com",
                documents:[],
                products:[],
                categories:[]

            },
            isLoading: false,
            fullPage: true,
            prq_id:"",
            evaluations:[],
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {


            let url_arr = location.href.split("/");
            this.prq_id = url_arr[4];
            this.getRFQDetails();
        },
        methods:{

            openApproveSupplier(){
                this.$refs.approveSupplier.open();
            },
            openRejectSupplier(){
                this.$refs.rejectSupplier.open();
            },
            approveSupplier(){
                let self = this;

                this.$refs.approveSupplier.close();

                this.isLoading = true;

                axios.post('/approvePrequalifiedSupplier', this.prq  ).then(function (response){


                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        location.replace("/allSuppliers");

                    }
                    else{
                        self.$toastr.e(response.data.message);
                    }

                })
                    .catch(function (error) {
                        self.isLoading = false;
                        console.log(error);
                    });


            },
            rejectSupplier(){
                let self = this;

                this.$refs.approveSupplier.close();

                this.isLoading = true;

                axios.post('/rejectPrequalifiedSupplier', this.prq  ).then(function (response){


                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        //self.$toastr.s("Success");

                        self.enrollSupplier();



                    }
                    else{
                        self.$toastr.e(response.data.message);
                    }

                })
                    .catch(function (error) {
                        self.isLoading = false;
                        console.log(error);
                    });


            },


            getRFQDetails(){
                let self = this;

                axios.get('/getSupplierPRQDetails/'+this.prq_id)
                    .then(
                        function(response){
                            self.prq = response.data

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },

            products(category_id){

                let products =  this.prq.products.filter(function (prq) {

                     return prq.supplier_pre_category_id == category_id;
                });

                return products;

            },

            enrollSupplier(){
                let self = this;

                this.isLoading = true;



                let user = {
                    phone_number:this.prq.phone_number,
                    landing_page:"Purchase Requests",
                    first_name:this.prq.supplier_name,
                    last_name:"N/A",
                    email_address:this.prq.email,
                    password:"password",
                    roles:["Supplier"],
                    approval_limit:0,
                    departments:[],
                    department_type:"all"
                };

                axios.post('/createEmployee', user).then(function (response) {

                    self.isLoading = false;

                    if(response.data.status_code == 200){
                        self.$toastr.s("Success! ");

                        location.replace("/allSuppliers");
                    }
                    else{
                        self.$toastr.e(response.data.message);
                    }

                })
                    .catch(function (error) {

                        self.isLoading = false;

                        self.$toastr.e("An error occurred. Please try again later");

                        console.log(error);
                    });
            },


        },
        components: {
            Loading,
            SweetModal,
            Multiselect,
            FilePond,
            DatePicker
        },
        watch:{

        },
        computed: {

        }
    }
</script>

<style scoped>

</style>