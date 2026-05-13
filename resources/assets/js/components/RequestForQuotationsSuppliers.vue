<template>
    <div>
        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>


        <v-card>
            <v-data-table
                    class="purple"
                    :hide-default-footer="true"
                    :rows-per-page-items="rowsPerPageItems"
                    :headers="headers"
                    :items="rfqs"
                    item-key="id"
            >
                <template slot="items" slot-scope="props">
                    <td>
                        {{ props.item.created_at }}
                    </td>
                    <td>
                        <a style="text-decoration: underline;font-weight: bolder;" :href="'/supplierRfqDetails/'+props.item.id" > {{ props.item.rfq_name }} </a>
                    </td>
                    <td>
                        {{ props.item.rfq_type }}
                    </td>
                    <td>
                        {{ props.item.start_date }} - {{ props.item.closing_date }}
                    </td>



                    <td>
                        <span class="badge badge-success" v-if="props.item.payment_status == 'paid'">Paid</span>
                        <span v-else class="badge badge-warning">Not paid</span>
                        {{ props.item.currency }} {{ props.item.rfq_fees }}
                    </td>
                    <td>
                        <div class="btn-group">
                            <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Action
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item">Edit</a>
                                <a  class="dropdown-item">Archive</a>
                            </div>
                        </div>
                    </td>

                </template>
            </v-data-table>
        </v-card>


    </div>
</template>

<script>

    import Toastr from 'vue-toastr';
    import VueLadda from 'vue-ladda';
    import {SweetModal} from 'sweet-modal-vue';

    import 'vuetify/dist/vuetify.min.css';
    import Multiselect from 'vue-multiselect';

    require('vue-toastr/src/vue-toastr.scss');
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    Vue.use(Toastr);
    Vue.component('vue-ladda', VueLadda);

    export default {
        name: "RequestForQuotations",
        data: () => ({
            rfqs:[],
            rowsPerPageItems: [50, 100, 150, 200],
            loading:false,
            isLoading: false,
            fullPage: true,
            headers: [
                { text: 'Created', value: 'date' , sortable: false},
                { text: 'Name', value: 'name', sortable: false },
                { text: 'RFQ Type', value: 'status' , sortable: false},
                { text: 'Period', value: 'due_date' , sortable: false},
                { text: 'Fees', value: 'due_date' , sortable: false},
                { text: 'Options', value: 'options' , sortable: false}
            ],
        }),
        mounted(){
            this.getRFQs()
        },
        methods:{
            getRFQs(){
                let self = this;

                this.isLoading = true;

                axios.get('/getSupplierRFQs')
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.rfqs = response.data;




                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            console.log(error);
                        });
            }
        },
        watch:{

        },
        components:{
            'vue-ladda': VueLadda,
            Loading,
            SweetModal,
            Multiselect
        },
        computed:{

        }
    }
</script>

<style scoped>

</style>