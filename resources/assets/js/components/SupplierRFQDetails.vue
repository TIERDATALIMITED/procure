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
                                            <label><strong> Name:</strong> </label> <br/> {{ rfq.rfq_name }}

                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> Start date:</strong> </label> <br/> {{ rfq.start_date }}

                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> Closing date:</strong> </label> <br/> {{ rfq.closing_date }}

                                        </div>
                                    </div>
                                </div>
                                <br/>

                                <div class="row">

                                    <div class="col-md-4">
                                        <label><strong> Payment status:</strong> </label> <br/>
                                        <span class="badge badge-success" v-if="rfq.payment_status == 'paid'">Paid</span>
                                        <span v-else class="badge badge-warning">Not paid</span>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> RFQ Type:</strong> </label> <br/> {{ rfq.rfq_type }}

                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> RFQ Fee:</strong> </label> <br/> {{ rfq.currency }} {{ rfq.fee }}

                                        </div>
                                    </div>
                                </div>
                                <br/>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label><strong> Notes:</strong> </label> <br/> {{ rfq.notes }}

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <br/>
                        <br/>
                        <div class="card">
                            <div class="card-body">

                                <fieldset  class="custom-border" v-for="(products, category, index) in rfq.products">
                                    <legend class="custom-border">
                                        {{ category }}
                                    </legend>

                                    <table class="table table-bordered" v-if="products.length > 0">
                                        <tr>
                                            <th>Product Name</th>
                                            <th>QTY</th>

                                        </tr>
                                        <tr v-for="product  in products">
                                            <td>{{ product.product_name }}</td>
                                            <td>{{ product.qty}} </td>
                                        </tr>
                                    </table>
                                </fieldset>


                            </div>
                        </div>
                        <br/>
                        <br/>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Tender Document</h4>
                                <div class="row">
                                    <div class="col-md-12">
                                        <a class="btn btn-success"  :href="rfq.tender_document">Download</a>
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
                                            <li v-for="document in rfq.documents">
                                                <a style="text-decoration: underline" target="_blank" :href="document.document_url">{{ document.document_name }}</a>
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
                                <a :href="'/submitRFQ/'+rfq_id" class="btn btn-danger float-right">Respond</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>


        <sweet-modal ref="viewTenderDocument" title="Tender document" >

            <VueDocPreview :value="rfq.tender_document" :type="office" />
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
    import VueDocPreview from 'vue-doc-preview';

    import 'vue2-datepicker/index.css';

    const FilePond = vueFilePond(FilePondPluginFileValidateType, FilePondPluginImagePreview);

    require('vue-toastr/src/vue-toastr.scss');


    Vue.use(Toastr);

    Vue.use(Vue2Filters);


    export default {
        name: "CreateRFQ",
        data: () => ({

            rfq:{
                rfq_name:"",
                start_date:"",
                closing_date:"",
                currency:"",
                rfq_type:"",
                notes:"",
                fee:0,
                document_fees:0,
                tender_document:"",
                documents:[],
                products:[]

            },
            isLoading: false,
            fullPage: true,
            rfq_id:"",
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {


            let url_arr = location.href.split("/");
            this.rfq_id = url_arr[4];
            this.getRFQDetails();
        },
        methods:{

            openViewTenderDocument(){
                this.$refs.viewTenderDocument.open();
            },
            getRFQDetails(){
                let self = this;

                axios.get('/getRFQDetails/'+this.rfq_id)
                    .then(
                        function(response){
                            self.rfq = response.data

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            }


        },
        components: {
            Loading,
            SweetModal,
            Multiselect,
            FilePond,
            DatePicker,
            VueDocPreview
        },
        watch:{

        },
        computed: {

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