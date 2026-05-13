<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h3 class="text-themecolor">Purchase order preview</h3>
            </div>
            <div class="col-md-7">
                <button style="margin-bottom: 10px;" class="btn btn-danger float-right" type="button" @click="printpurchaseOrder"> Download Purchase Order</button>
            </div>


        </div>
        <div class="row">

            <div class="col-lg-12 col-md-12">
                <div class="card">
                    <div class="card-body">

                        <div class="table-responsive">
                            <div v-html="purchase_order" id="purchaseOrderPrint">

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</template>

<script>

    import Loading from 'vue-loading-overlay';

    import 'vue-loading-overlay/dist/vue-loading.css';
    import VueHtmlToPaper from "vue-html-to-paper";

    // ...
    const options = {
        name: "BE_energy",
        specs: ["fullscreen=yes", "titlebar=yes", "scrollbars=yes"],
        styles: [
            "https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css",
            "css/print.css"
        ]
    };

    Vue.use(VueHtmlToPaper, options);

    require('vue-toastr/src/vue-toastr.scss');



    export default {
        name: 'download-po-form',
        data: () => ({
            can_approve_invoice:false,
            permissions:[],
            purchase_order:"",
            isLoading: false,
            fullPage: true,

            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            var url_arr = location.href.split("/");

            this.generatePOTemplate(url_arr[4]);


        },
        methods:{
            printpurchaseOrder(){
                this.$htmlToPaper("purchaseOrderPrint");
            },

            generatePOTemplate(po_id){
                let self = this;

                this.isLoading = true;

                axios.get('/generatePOTemplate/'+po_id)
                    .then(
                        function(response){


                            self.isLoading = false

                            self.purchase_order = response.data.content;

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false
                            console.log(error);
                        });
            },
        },
        components: {
            Loading

        },
        watch:{



        },
        computed: {
            // a computed getter


        }
    }
</script>
