<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

        <div class="row" style="margin-top: 10px;margin-left: 10px;margin-right: 10px;">
            <div class="col-md-2">
                <label>Start Date:</label> <br/>
                <date-picker  style="width: 100%;" :lang="lang" v-model="start_date" valueType="format" :first-day-of-week="1"></date-picker>

            </div>
            <div class="col-md-2">
                <label>End Date:</label> <br/>
                <date-picker  style="width: 100%;" :lang="lang" v-model="end_date" valueType="format" @input="getAuditLogs" :first-day-of-week="1"></date-picker>
            </div>
            <div class="col-md-6" >

               <!--<a @click="openCustomerModal()" href="#" class="btn waves-effect waves-light btn-danger pull-right"><i class="fa fa-plus-circle"></i> Add New </a>-->
                <!-- <a style="margin-right:20px;"  href="/admin/importCustomers" class="btn btn-warning pull-right" v-show="can_import_data" ><i class="fa fa-download"></i> Import Customers </a>-->
                <div style="margin-right:20px;" class="btn-group pull-right" role="group" >
                    <button id="btnGroupVerticalDrop1" type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-copy"></i> Export
                    </button>
                    <div class="dropdown-menu" aria-labelledby="btnGroupVerticalDrop1" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 40px, 0px); top: 0px; left: 0px; will-change: transform;">
                        <a class="dropdown-item" href="#">Excel</a>
                    </div>
                </div>
            </div>
        </div>

        <br/>

        <v-card>

            <v-data-table
                    :rows-per-page-items="rowsPerPageItems"
                    v-model="selected"
                    :headers="headers"
                    :items="audits"
                    item-key="id"
            >
                <template slot="items" slot-scope="props">
                    <td>
                        {{ props.item.created_at }}
                    </td>

                    <td>
                        {{ props.item.name }}
                    </td>
                    <td>
                        {{ props.item.event }}
                    </td>
                    <td>
                        {{ props.item.auditable_type }}
                    </td>
                    <td>
                        {{ props.item.old_values }}
                    </td>
                    <td>
                        {{ props.item.new_values }}
                    </td>
                    <td>
                        {{ props.item.ip_address }}
                    </td>

                    <td>
                        {{ props.item.user_agent }}
                    </td>
                </template>
            </v-data-table>
        </v-card>

        <div class="row">
            <div class="col-md-12">
                <nav aria-label="Page navigation pull-right" style="margin-top: 20px;">
                    <ul class="pagination justify-content-center">
                        <li v-if="pagination.current_page > 1" class="page-item"><a @click.prevent="changePage(pagination.current_page - 1)" class="page-link" href="#">Previous</a></li>
                        <li v-for="page in pagesNumber"
                            v-bind:class="[ page == isActived ? 'active' : '']" class="page-item"><a @click.prevent="changePage(page)" class="page-link" href="#">{{ page }}</a></li>
                        <li v-if="pagination.current_page < pagination.last_page"  class="page-item"><a  @click.prevent="changePage(pagination.current_page + 1)"class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
        </div>


    </div>
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue';
    import Loading from 'vue-loading-overlay';
    import Toastr from 'vue-toastr';
    import 'vue-loading-overlay/dist/vue-loading.css';
    import DatePicker from 'vue2-datepicker';
    import Vuetify from 'vuetify';
    import 'vuetify/dist/vuetify.min.css';

    Vue.use(Vuetify);

    require('vue-toastr/src/vue-toastr.scss');

    Vue.use(Toastr);

    export default {
        name: 'audit-logs',
        data: () => ({
            isLoading: false,
            fullPage: true,
            loading:false,
            lang: {
                days: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                months: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                pickers: ['next 7 days', 'next 30 days', 'previous 7 days', 'previous 30 days'],
                placeholder: {
                    date: 'Select Date',
                    dateRange: 'Select Date Range'
                }
            },
            pagination: {
                total: 0,
                per_page: 2,
                from: 1,
                to: 0,
                current_page: 1
            },
            offset: 4,

            rowsPerPageItems: [50,100, 150, 200],


            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            headers: [
                {
                    text: 'Date',
                    align: 'left',
                    sortable: true,
                    value: 'date'
                },
                {
                    text: 'Name',
                    align: 'left',
                    sortable: true,
                    value: 'name'
                },
                { text: 'Event', value: 'event', sortable: false },
                { text: 'Entity', value: 'entity', sortable: false },
                { text: 'Old Values', value: 'old_values', sortable: false },
                { text: 'New Values', value: 'new_values' , sortable: false},
                { text: 'IP Address', value: 'ip_address' , sortable: true},
                { text: 'User Agent', value: 'enrolled' , sortable: true},
            ],
            audits:[],
            start_date:"all",
            end_date:"all"
        }),
        mounted() {
            this.getAuditLogs();
        },
        methods:{

            changePage: function (page) {
                this.pagination.current_page = page;
                this.getAuditLogs();
            },


            getAuditLogs(){
                var self = this;

                this.isLoading = true;

                axios.get('/auditLogs/'+this.start_date+'/'+this.end_date+'?page='+this.pagination.current_page)
                    .then(
                        function(response){

                            console.log(response.data);

                            self.isLoading = false;

                            self.audits = response.data.data;
                            self.pagination = response.data.pagination;
                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            //console.log(error);
                        });
            }
        },

        computed: {
            isActived: function () {
                return this.pagination.current_page;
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
            }
        },
        components:{
            SweetModal,
            DatePicker,
            Loading
        }
    }
</script>
