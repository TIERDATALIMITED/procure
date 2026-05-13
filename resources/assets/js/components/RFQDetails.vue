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
                                <h4 class="card-title">Products/Services</h4>

                                <table class="table table-bordered" v-if="rfq.products.length > 0">
                                    <tr>
                                        <th>Product Name</th>
                                        <th>QTY</th>
                                        <th>Cost</th>

                                    </tr>
                                    <tr v-for="product  in rfq.products">
                                        <td>{{ product.product_name }}</td>
                                        <td>{{ product.qty}} </td>
                                        <td>{{ product.cost}} </td>
                                    </tr>
                                </table>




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
                                            <li v-for="(item, index) in rfq.additional_fields">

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
                                            <li v-for="document in rfq.documents">
                                                <a style="text-decoration: underline" target="_blank" :href="document.document_url">{{ document.file_name }}</a>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <button type="button" @click="openAwardMarksModal" class="btn btn-danger float-right">Award marks</button>
                            </div>
                        </div>


                       <!-- <br/>
                        <br/>

                        -->
                    </div>

                </div>
            </div>
        </form>

        <sweet-modal ref="awardMarks" title="Award marks" >

            <form action="#" class="form-horizontal" v-on:submit.prevent="evaluateCustomer" method="post">

                <input type="hidden" name="_token" :value="csrf">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row" v-for="evaluation in evaluations">
                            <label class="control-label text-right col-md-3"><strong>{{ evaluation.criteria}}</strong></label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" v-model="evaluation.awarded_marks" placeholder=""> <strong> / {{ evaluation.marks}} </strong>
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

            rfq:{
                rfq_name:"",
                start_date:"",
                closing_date:"",
                currency:"",
                rfq_type:"",
                notes:"",
                fee:0,
                document_fees:0,
                documents:[],
                products:[]

            },
            isLoading: false,
            fullPage: true,
            rfq_id:"",
            supplier_id:"",
            evaluations:[],
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {


            let url_arr = location.href.split("/");
            this.rfq_id = url_arr[4];
            this.supplier_id = url_arr[5];
            this.getRFQDetails();
            this.getEvaluations();
        },
        methods:{
            sumEvaluationTotal(key) {
                // sum data in give key (property)
                return this.evaluations.reduce((a, b) => a + (parseInt(b[key]) || 0), 0)
            },
            openAwardMarksModal(){
                this.$refs.awardMarks.open();
            },
            evaluateCustomer(){
                let self = this;

                this.$refs.awardMarks.close();

                this.isLoading = true;

                let awarded_marks = this.sumEvaluationTotal("awarded_marks");

                console.log(awarded_marks);


                axios.post('/awardRFQMarks', {marks: awarded_marks, rfq_id:this.rfq_id, supplier_id: this.supplier_id, evaluations: this.evaluations}  ).then(function (response){


                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getRFQDetails();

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
            getEvaluations(){
                var self = this;

                axios.get('/getSupplierEvaluations')
                    .then(
                        function(response){

                            self.evaluations = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            getRFQDetails(){
                let self = this;

                axios.get('/rfqDetails/'+this.rfq_id+"/"+this.supplier_id)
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