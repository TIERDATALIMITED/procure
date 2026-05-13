<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>

        <ul class="nav nav-pills" role="tablist">
            <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#active" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Active</span></a> </li>
            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#archived" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Archived</span></a> </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane active p-20" id="active" role="tabpanel">

                <v-card>
                    <v-data-table
                            v-model="selected"
                            :headers="headers"
                            :items="tax_rates"
                            item-key="id"
                            select-all
                            :rows-per-page-items="rowsPerPageItems"
                    >
                        <template slot="items" slot-scope="props">
                            <td>
                                <v-checkbox
                                        v-model="props.selected"
                                        primary
                                        hide-details
                                ></v-checkbox>
                            </td>
                            <td>
                                {{ props.item.name }}
                            </td>
                            <td>
                                {{ props.item.value }}
                            </td>


                            <td class="center">
                                <a data-original-title="Edit Details"  data-toggle="tooltip" data-placement="top" class="btn btn-success"> <i class="fa fa-edit"></i> </a>
                                <button style="margin-top: 5px;" v-on:click="deleteTax(props.item)"  data-toggle="tooltip" data-placement="top"  class="btn btn-info"> <i class="fa fa-trash"></i> </button>
                            </td>
                        </template>
                    </v-data-table>
                </v-card>

                <nav  style="margin-top: 20px;">
                    <ul class="pagination justify-content-center">
                        <li v-if="pagination.current_page > 1" class="page-item"><a @click.prevent="changePage(pagination.current_page - 1)" class="page-link" href="#">Previous</a></li>
                        <li v-for="page in pagesNumber" v-bind:class="[ page == isActived ? 'active' : '']" class="page-item"><a @click.prevent="changePage(page)" class="page-link" href="#">{{ page }}</a></li>
                        <li v-if="pagination.current_page < pagination.last_page"  class="page-item"><a  @click.prevent="changePage(pagination.current_page + 1)"class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>

            </div>
            <div class="tab-pane  p-20" id="archived" role="tabpanel">
                <v-card>
                    <v-data-table
                            v-model="selected"
                            :headers="headers"
                            :items="archived_tax_rates"
                            item-key="id"
                            select-all
                            :rows-per-page-items="rowsPerPageItems"
                    >
                        <template slot="items" slot-scope="props">
                            <td>
                                <v-checkbox
                                        v-model="props.selected"
                                        primary
                                        hide-details
                                ></v-checkbox>
                            </td>
                            <td>
                                {{ props.item.name }}
                            </td>
                            <td>
                                {{ props.item.value }}
                            </td>


                            <td class="center">
                                <a data-original-title="Edit Details"  data-toggle="tooltip" data-placement="top" class="btn btn-success"> <i class="fa fa-edit"></i> </a>
                                <button style="margin-top: 5px;" v-on:click="deleteTax(props.item.id)"  data-toggle="tooltip" data-placement="top"  class="btn btn-info"> <i class="fa fa-trash"></i> </button>
                            </td>
                        </template>
                    </v-data-table>
                </v-card>

                <nav style="margin-top: 20px;">
                    <ul class="pagination justify-content-center">
                        <li v-if="paginationArchived.current_page > 1" class="page-item"><a @click.prevent="changePageArchived(paginationArchived.current_page - 1)" class="page-link" href="#">Previous</a></li>
                        <li v-for="page in pagesNumberArchived" v-bind:class="[ page == isActivedArchived ? 'active' : '']" class="page-item"><a @click.prevent="changePageArchived(page)" class="page-link" href="#">{{ page }}</a></li>
                        <li v-if="paginationArchived.current_page < paginationArchived.last_page"  class="page-item"><a  @click.prevent="changePageArchived(paginationArchived.current_page + 1)"class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>

        </div>



        <sweet-modal ref="deletetaxentry" icon="warning" >


            <div class="row">
                <div class="col-md-12">
                    Add "{{ tax.name }}" to archive?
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

    export default {
        name: 'tax-rate',
        data: () => ({
            tax:{
                name:""
            },
            isLoading: false,
            fullPage: true,
            archived_tax_rates:[],
            selected:[],
            rowsPerPageItems: [50, 100, 150, 200],
            headers: [
                { text: 'Name', value: 'name' , sortable: false},
                { text: 'Percentage', value: 'allocation', sortable: false },
                { text: 'Options', value: 'options' , sortable: false}
            ],
            pagination: {
                total: 0,
                per_page: 2,
                from: 1,
                to: 0,
                current_page: 1
            },
            paginationArchived:{
                total: 0,
                per_page: 2,
                from: 1,
                to: 0,
                current_page: 1
            },
            tax_rates: [],
            tax_id: 0,
            offset: 4,
            offsetArchived: 4,
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getTaxRates(this.pagination.current_page);
            this.getArchivedTaxRates(this.paginationArchived.current_page);
        },
        computed: {
            isActived: function () {
                return this.pagination.current_page;
            },
            isActivedArchived: function () {
                return this.paginationArchived.current_page;
            },
            pagesNumber: function () {
                if (!this.pagination.to) {
                    return [];
                }
                var from = this.pagination.current_page - this.offset;
                if (from < 1) {
                    from = 1;
                }
                var to = from + (this.offset * 2);
                if (to >= this.pagination.last_page) {
                    to = this.pagination.last_page;
                }
                var pagesArray = [];
                while (from <= to) {
                    pagesArray.push(from);
                    from++;
                }
                return pagesArray;
            },
            pagesNumberArchived: function () {
                if (!this.paginationArchived.to) {
                    return [];
                }
                var from = this.paginationArchived.current_page - this.offsetArchived;
                if (from < 1) {
                    from = 1;
                }
                var to = from + (this.offset * 2);
                if (to >= this.paginationArchived.last_page) {
                    to = this.paginationArchived.last_page;
                }
                var pagesArray = [];
                while (from <= to) {
                    pagesArray.push(from);
                    from++;
                }
                return pagesArray;
            }
        },
        methods:{
            changePage: function (page) {
                this.pagination.current_page = page;
                this.getTaxRates(this.pagination.current_page);
            },
            changePageArchived: function (page) {
                this.paginationArchived.current_page = page;
                this.getArchivedTaxRates(this.paginationArchived.current_page);
            },
            confirmDelete(){
                var self = this;

                this.$refs.deletetaxentry.close();

                this.isLoading = true;

                axios.post('/deleteTaxRate', {
                    tax_id: this.tax.id
                })
                    .then(function (response) {

                        self.isLoading = false;

                        self.$refs.successdeletedtaxentry.open();

                        location.replace("/taxes");

                    })
                    .catch(function (error) {
                        self.isLoading = false;
                        console.log(error);
                    });

            },
            getArchivedTaxRates(page){
                let self = this;

                this.isLoading = true;

                axios.get('/getArchivedTaxRates?page='+page)
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.archived_tax_rates = response.data.data.data;

                            self.paginationArchived = response.data.pagination;

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            console.log(error);
                        });
            },
            getTaxRates(page){
                let self = this;

                this.isLoading = true;

                axios.get('/getTaxRates?page='+page)
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.tax_rates = response.data.data.data;

                            self.pagination = response.data.pagination;

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            console.log(error);
                        });
            },
            deleteTax(tax){
                this.$refs.deletetaxentry.open();

                this.tax = tax;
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

