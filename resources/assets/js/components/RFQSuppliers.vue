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
                        <a style="text-decoration: underline;font-weight: bolder;" :href="'/supplierRFQDetails/'+props.item.rfq_id+'/'+props.item.supplier_id"  > {{ props.item.supplier_name }} </a>
                    </td>
                    <td>
                        {{ props.item.marks }}
                    </td>

                    <td>
                        <div class="btn-group">
                            <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Action
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item">View</a>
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
                { text: 'Date submitted', value: 'date' , sortable: false},
                { text: 'Supplier', value: 'name', sortable: false },
                { text: 'Marks', value: 'marks', sortable: false },
                { text: 'Options', value: 'options' , sortable: false}
            ],
        }),
        mounted(){
            let url_arr = location.href.split("/");
            this.getSuppliers(url_arr[4])
        },
        methods:{
            getSuppliers(rfq_id){
                let self = this;

                this.isLoading = true;

                axios.get('/getSuppliersByRFQ/'+rfq_id)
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