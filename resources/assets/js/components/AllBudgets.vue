<template>
    <div >
        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>

        <div class="row" style="margin-bottom: 10px;">
            <div class="col-md-4">
                <select class="form-control" v-model="department" v-if="departments.length > 0">
                    <option value=""> -- Filter by department </option>
                    <option :value="department.department_id" v-for="department in departments">{{ department.department_name }}</option>
                </select>
            </div>

            <div class="col-md-8">
                <div class="btn-group float-right" style="margin-left:20px;margin-right:20px;">
                    <button type="button" class="btn btn-info dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Actions
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="/importBudget">Import Budget</a>
                        <a class="dropdown-item" href="/exportBudgets">Export Budget</a>
                    </div>
                </div>
                <a href="/createBudget" class="btn waves-effect waves-light btn-danger float-right"> <i class="fa fa-plus-circle"></i> New Budget</a>
            </div>
        </div>


        <div class="row ">

            <div class="col-md-7" >
                <div class="card">
                    <div class="row">
                        <div class="col-md-4">
                            <apexchart width="280" type="donut" :options="options" :series="series"></apexchart>
                        </div>
                        <div class="col-md-8">
                            <h3 style="padding-top:15px;">Budget Distribution</h3>

                            <div v-if="budgets.length > 0">
                                <table class="table">
                                    <tr>
                                        <td>
                                            <span style="font-size: 1.4em;"><strong>Total:</strong> </span> <span style="float:right;font-weight: bolder;">{{ budget_summaries.allocation | currency(default_currency+" ", 0) }}</span>
                                        </td>
                                        <td>
                                            <span style="font-size: 1.4em;"><strong>Spent: </strong> </span> <span style="float:right;font-weight: bolder;">{{ budget_summaries.allocation - budget_summaries.balance | currency(default_currency+" ", 0)}}</span>
                                        </td>
                                    </tr>
                                </table>

                                <table class="table">
                                    <tr>
                                        <td><span style="background:#66DA26;height: 5px;width: 15px;color:#66DA26;">oo</span><strong> Approved: </strong> <span style="float:right;font-weight: bolder;">{{ budget_summaries.approved | currency(default_currency+" ", 0) }}</span></td>
                                        <td>
                                            <span style="background:#546E7A;height: 5px;width: 15px;color:#546E7A;">oo</span><strong> Requested: </strong> <span style="float:right;font-weight: bolder;">{{ budget_summaries.requested | currency(default_currency+" ", 0) }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <span style="background:#2E93fA;height: 5px;width: 15px;color:#2E93fA;">oo</span><strong> Paid: </strong> <span style="float:right;font-weight: bolder;">{{ budget_summaries.paid | currency(default_currency+" ", 0) }}</span>
                                        </td>
                                        <td>
                                            <span style="background:#E91E63;height: 5px;width: 15px;color:#E91E63;">oo</span><strong> Remaining: </strong> <span style="float:right;font-weight: bolder;">{{ budget_summaries.balance | currency(default_currency+" ", 0) }}</span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div v-else>
                                <div class="text-center">
                                    <img class="img img-responsive" style="height: 200px;width: 200px;" src="/images/trend_empty.png" />

                                    <h3>
                                        No data to display
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
            <div class="col-md-5">
                <div class="card">
                    <h3 style="padding-left: 15px;padding-top: 15px;">Departments spend</h3>

                    <div v-if="department_spends.length > 0">
                        <table class="table">
                            <tr v-for="department_spend in department_spends">
                                <td>

                                    <div class="row">
                                        <div class="col-md-4" ><b>{{ department_spend.Department }}</b></div>
                                        <div class="col-md-4 text-center"><b>{{ department_spend.percentage }}% </b></div>
                                        <div class="col-md-4 text-right"><b>{{  department_spend.allocation | currency(default_currency+" ", 0) }}</b> </div>
                                    </div>

                                    <div class="progress" style="height: 6px;">
                                        <div v-if="department_spend.percentage >= 100" class="progress-bar bg-danger" role="progressbar" style="width:100%;" :aria-valuenow="department_spend.percentage" aria-valuemin="0" aria-valuemax="100"></div>
                                        <div v-else class="progress-bar bg-success" role="progressbar" :style="'width:'+ department_spend.percentage+'%;'" :aria-valuenow="department_spend.percentage" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>

                                </td>
                            </tr>
                        </table>
                    </div>
                    <div v-else>
                        <div class="text-center">
                            <img class="img img-responsive" style="height: 200px;width: 200px;" src="/images/trend_empty.png" />

                            <h3>
                                No data to display
                            </h3>
                        </div>
                    </div>


                    <div v-if="department_spends.length > 2" class="text-center">
                        <a href="/allDepartments">View more</a>
                    </div>
                </div>

            </div>
        </div>
        <br/>





        <div class="row">
            <div class="col-md-8">
                <div class="col-md-4">
                    <div class="input-group mb-3">
                        <input @keyup.enter="searchBudget" type="text" autocomplete="off" class="form-control" placeholder="Search by name" v-model="search_term" name="search"  />
                        <div class="input-group-append">
                            <button style="background-color: #3e59b0;" @click="searchBudget" class="btn btn-info" type="button"> <i style="font-size: 15px;" class="fa fa-search fa-2x"></i> </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div v-if="budgets_selected.length > 0" class="btn-group pull-right" style="margin-bottom: 20px; margin-top: 30px;">
                    <button type="button" class="btn btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Bulk actions
                    </button>
                    <div class="dropdown-menu">
                        <a style="cursor: pointer;" @click="openArchiveModalBulk()"  class="dropdown-item" >Archive</a>
                        <a style="cursor: pointer;" @click="openBudgetOverrunModal('active')"  class="dropdown-item" >Allow budget overrun</a>
                        <a style="cursor: pointer;" @click="openBudgetOverrunModal('not active')"  class="dropdown-item" >Disable  budget overrun</a>

                    </div>
                </div>
            </div>
        </div>
        <ul class="nav nav-pills" role="tablist">
            <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#active" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Active</span></a> </li>
            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#archived" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Archived</span></a> </li>
        </ul>
        <!-- Tab panes -->
        <div class="tab-content">
            <div class="tab-pane active p-20" id="active" role="tabpanel">

                    <v-card>
                        <v-data-table
                                v-model="budgets_selected"
                                :headers="headers"
                                :items="budgets"
                                item-key="budget_id"
                                select-all
                                :rows-per-page-items="rowsPerPageItems"
                        >
                            <template slot="items" slot-scope="props">
                                <td>
                                    <v-checkbox
                                            v-model="props.selected"
                                            primary
                                    ></v-checkbox>
                                </td>
                                <td>
                                    <a style="text-decoration: underline;" :href="'/editBudget/'+props.item.budget_id">{{ props.item.budget_name }}</a>
                                </td>
                                <td>
                                    {{ props.item.allocation | currency(default_currency+" ", 0)  }}
                                </td>
                                <td>
                                    <div class="text-center">
                                        {{ props.item.used_percentage }} % <br/>
                                        <div class="progress" style="height: 10px;">
                                            <div v-if="props.item.balance < 0" class="progress-bar bg-danger" role="progressbar" :style="'width:'+ props.item.used_percentage+'%;'" :aria-valuenow="props.item.used_percentage" aria-valuemin="0" aria-valuemax="100"></div>
                                            <div v-else class="progress-bar bg-success" role="progressbar" :style="'width:'+ props.item.used_percentage+'%;'" :aria-valuenow="props.item.used_percentage" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    {{ props.item.requested | currency(default_currency+" ", 0)  }}
                                </td>
                                <td>
                                    {{ props.item.approved | currency(default_currency+" ", 0)}}
                                </td>
                                <td>
                                    {{ props.item.paid | currency(default_currency+" ", 0)}}
                                </td>
                                <td>
                        <span v-if="props.item.balance < 0" class="text text-danger">
                            {{ props.item.balance | currency(default_currency+" ", 0) }}
                        </span>
                                    <span v-else>
                            {{ props.item.balance | currency(default_currency+" ", 0) }}
                        </span>
                                </td>

                                <!--<td>
                                    <ul v-if="props.item.departments.length > 0">
                                        <li v-for="department in props.item.departments">{{ department.department_name}}</li>
                                    </ul>
                                    <h5 v-else>All</h5>
                                </td>-->

                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Action
                                        </button>
                                        <div class="dropdown-menu">
                                            <a :href="'/editBudget/'+props.item.budget_id"  class="dropdown-item">Edit</a>
                                            <a @click="deleteBudget(props.item)" class="dropdown-item">Archive</a>
                                        </div>
                                    </div>
                                </td>
                            </template>
                        </v-data-table>
                    </v-card>

                <nav  style="margin-top: 20px;">
                    <ul class="pagination justify-content-center">
                        <li v-if="pagination.current_page > 1" class="page-item"><a @click.prevent="changePage(pagination.current_page - 1)" class="page-link" href="#">Previous</a></li>
                        <li v-for="page in pagesNumber"
                            v-bind:class="[ page == isActived ? 'active' : '']" class="page-item"><a @click.prevent="changePage(page)" class="page-link" href="#">{{ page }}</a></li>
                        <li v-if="pagination.current_page < pagination.last_page"  class="page-item"><a  @click.prevent="changePage(pagination.current_page + 1)"class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>

            </div>
            <div class="tab-pane  p-20" id="archived" role="tabpanel">
                <v-card>
                    <v-data-table
                            v-model="selected"
                            :headers="headers"
                            :items="archived_budgets"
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
                                <a style="text-decoration: underline;" :href="'/editBudget/'+props.item.budget_id">{{ props.item.budget_name }}</a>
                            </td>
                            <td>
                                {{ props.item.allocation | currency(default_currency+" ", 0)  }}
                            </td>
                            <td>

                                <div class="text-center">
                                    {{ props.item.used_percentage }} % <br/>
                                    <div class="progress" style="height: 10px;">
                                        <div v-if="props.item.balance < 0" class="progress-bar bg-danger" role="progressbar" :style="'width:'+ props.item.used_percentage+'%;'" :aria-valuenow="props.item.used_percentage" aria-valuemin="0" aria-valuemax="100"></div>
                                        <div v-else class="progress-bar bg-success" role="progressbar" :style="'width:'+ props.item.used_percentage+'%;'" :aria-valuenow="props.item.used_percentage" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>




                            </td>

                            <td>
                                {{ props.item.requested | currency(default_currency+" ", 0)  }}
                            </td>
                            <td>
                                {{ props.item.approved | currency(default_currency+" ", 0)}}
                            </td>
                            <td>
                                {{ props.item.paid | currency(default_currency+" ", 0)}}
                            </td>
                            <td>
                        <span v-if="props.item.balance < 0" class="text text-danger">
                            {{ props.item.balance | currency(default_currency+" ", 0) }}
                        </span>
                                <span v-else>
                            {{ props.item.balance | currency(default_currency+" ", 0) }}
                        </span>
                            </td>

                            <!--<td>
                                <ul v-if="props.item.departments.length > 0">
                                    <li v-for="department in props.item.departments">{{ department.department_name}}</li>
                                </ul>
                                <h5 v-else>All</h5>
                            </td>-->

                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Action
                                    </button>
                                    <div class="dropdown-menu">
                                        <a :href="'/editBudget/'+props.item.budget_id"  class="dropdown-item">Edit</a>
                                        <a @click="openRestoreBudgetModal(props.item)" class="dropdown-item">De-archive</a>
                                    </div>
                                </div>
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

        <sweet-modal ref="successRestoreBudget" icon="success">
            Budget restored successfully.
        </sweet-modal>


        <sweet-modal ref="budgetOverrun" icon="warning" >

            <div class="row">
                <div class="col-md-12">
                    {{ budget_overrun_message }}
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
                        <button v-on:click="confirmBudgetOverrunAction()" style="border: none;background-color: #00c4f6;" class="btn btn-success" > Confirm </button>
                    </div>
                </div>
            </div>

        </sweet-modal>


        <sweet-modal ref="restoreBudget" icon="warning" >

            <div class="row">
                <div class="col-md-12">
                    Restore back "<strong> {{ budget.budget_name}}" </strong>?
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
                        <button v-on:click="confirmRestoreBudget()" style="border: none;background-color: #00c4f6;" class="btn btn-success" > Confirm </button>
                    </div>
                </div>
            </div>

        </sweet-modal>


        <sweet-modal ref="deletebudgetentry" icon="warning" >


            <div class="row">
                <div class="col-md-12">
                    Archive "{{ budget.budget_name }}" budget?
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

        <sweet-modal ref="successdeletedbudgetentry" icon="success">
            Budget archived
        </sweet-modal>

        <sweet-modal ref="error" icon="error">
            {{ errorMessage }}
        </sweet-modal>

        <sweet-modal ref="archiveBudgetBulk" icon="warning">
            Do you really want to archive the budgets ?
            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="archiveBudgetBulk()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>
    </div>
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue';
    import Multiselect from 'vue-multiselect';
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    export default {
        name: 'budgets',
        data: () => ({
            budgets_selected:[],
            errorMessage:"",
            options: {
                labels: []
            },
            budget_overrun_message:"",
            series: [],
            selected:[],
            rowsPerPageItems: [50, 100, 150, 200],
            headers: [
                { text: 'Budget Name', value: 'name' , sortable: false},
                { text: 'Allocation', value: 'allocation', sortable: false },
                { text: 'Budget Use', value: 'phone_number', sortable: false },
                { text: 'Requested', value: 'requested', sortable: false },
                { text: 'Approved', value: 'approved', sortable: false },
                { text: 'Paid', value: 'paid' , sortable: false},
                { text: 'Balance', value: 'status' , sortable: false},
                { text: 'Options', value: 'options' , sortable: false}
            ],
            search_term:"",
            department_spends:[],
            department: "",
            budgets: [],
            archived_budgets:[],
            isLoading: false,
            fullPage: true,
            departments:[],
            budget: 0,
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
            budget_summaries:{
                paid:0,
                approved:0,
                requested:0,
                balance:0
            },
            offset: 4,
            offsetArchived: 4,
            default_currency:"",
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getBudgets(this.pagination.current_page);
            this.getAllDepartments();
            this.getDefaultCurrency();
            this.getBudgetSummaries();
            this.getDepartmentSpends();
            this.getArchivedBudgets(this.paginationArchived.current_page);
        },
        methods:{

            openBudgetOverrunModal(action_type){

                this.action_type = action_type;

                if(action_type == "active"){
                    this.budget_overrun_message = "Activate budget overrun for the selected budgets ?"
                }
                else{
                    this.budget_overrun_message = "Disable budget overrun for the selected budgets ?"
                }

                this.$refs.budgetOverrun.open();

            },
            searchBudget(){
                let self = this;

                this.isLoading = true;

                axios.get('/searchBudget/'+this.search_term+"?page=1")
                    .then(function (response){

                        self.isLoading = false;

                        self.budgets = response.data.data;
                        self.pagination =  response.data.pagination;


                    })
                    .catch(function (error) {
                        self.$refs.errordeleteduserentry.open();
                    });
            },
            confirmBudgetOverrunAction(){
                let self = this;

                self.isLoading = false;

                this.$refs.budgetOverrun.close();

                axios.post('/adjustBudgetOverrunBulk',{action_type: this.action_type, budgets : this.budgets_selected })
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){

                                self.$toastr.s("Success");

                                location.replace("/budgets");
                            }
                            else{
                                self.errorMessage = response.data.message;

                                self.$refs.error.open();

                            }

                        }
                    )
                    .catch(
                        function(error){

                            self.errorMessage = "An error occurred. Please try again later.";

                            self.$refs.error.open();

                            self.isLoading = false;
                        });
            },

            archiveBudgetBulk(){
                let self = this;

                self.isLoading = false;

                this.$refs.archiveBudgetBulk.close();

                axios.post('/archiveBudgetBulk',this.budgets_selected)
                    .then(
                        function(response){


                            self.isLoading = false;

                            if(response.data.status_code == 200){

                                self.$toastr.s("Success");

                                location.replace("/budgets");
                            }
                            else{
                                self.errorMessage = response.data.message;

                                self.$refs.error.open();

                            }



                        }
                    )
                    .catch(
                        function(error){

                            self.errorMessage = "An error occurred. Please try again later.";

                            self.$refs.error.open();

                            self.isLoading = false;
                        });
            },

            openArchiveModalBulk(){
                this.$refs.archiveBudgetBulk.open();
            },

            openRestoreBudgetModal(budget){
                this.budget = budget;
                this.$refs.restoreBudget.open();
            },

            changePageArchived: function (page) {
                this.paginationArchived.current_page = page;
                this.getArchivedBudgets(this.paginationArchived.current_page);
            },

            getArchivedBudgets(page){
                var self = this;

                axios.get('/getArchivedBudgets?page='+page)
                    .then(
                        function(response){

                            self.archived_budgets = response.data.data;
                            self.paginationArchived =  response.data.pagination;


                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },

            getDepartmentSpends(){
                //department_spends

                let self = this;

                axios.get('/getDepartmentalBudgets')
                    .then(
                        function(response){

                            self.department_spends = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;

                            console.log(error);
                        });

            },

            getBudgetSummaries(){
                let self = this;

                axios.get('/budgetSummary')
                    .then(
                        function(response){

                           self.options = {
                               labels: response.data.labels,
                               colors: ['#2E93fA', '#66DA26', '#546E7A', '#E91E63'],
                               legend: {
                                   show: false
                               },
                           };
                            self.series = response.data.series;

                            self.budget_summaries = response.data.summaries;


                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;

                            console.log(error);
                        });
            },

            getDefaultCurrency(){
                let self = this;



                axios.get('/defaultCurrency')
                    .then(
                        function(response){

                            let filtered_currency = response.data.currencies.filter(function(currency) {
                                return currency.name == response.data.default_currency;
                            });


                            if(filtered_currency.length > 0){

                                self.default_currency = filtered_currency[0].code;
                            }





                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;

                            console.log(error);
                        });
            },

            changePage: function (page) {
                this.pagination.current_page = page;
                this.getBudgets(this.pagination.current_page);
            },

            filterByDepartment(page){

                let self = this;

                this.isLoading = true;

                if(this.department != ""){

                    axios.get('/filterBudgetByDepartment/'+this.department+"?page="+page)
                        .then(function (response){
                            self.isLoading = false;

                            self.budgets = response.data.data;
                            self.pagination =  response.data.pagination;
                        })
                        .catch(function (error){
                            self.isLoading = false;
                        });
                }
            },
            nameWithLang ({ department_name }) {
                return `${department_name}`
            },
            confirmDelete(){
                let self = this;

                this.$refs.deletebudgetentry.close();

                this.isLoading = true;

                axios.post('/deleteBudget', {
                    budget_id: this.budget.budget_id
                })
                    .then(function (response) {

                        self.isLoading = false;

                        if(response.data.status_code == 200){
                            self.$refs.successdeletedbudgetentry.open();

                            location.replace("/budgets");
                        }
                        else{
                            self.$refs.error.open();
                            self.errorMessage = response.data.message;

                        }

                    })
                    .catch(function (error) {

                        self.isLoading = false;

                        console.log(error);
                    });

            },

            confirmRestoreBudget(){
                let self = this;

                this.$refs.restoreBudget.close();

                this.isLoading = true;

                axios.post('/restoreBudget', {
                    id: this.budget.budget_id
                })
                    .then(function (response) {

                        self.isLoading = false;

                        if(response.data.status_code == 200){
                            self.$refs.successRestoreBudget.open();

                            location.replace("/budgets");

                        }
                        else{
                            self.$refs.error.open();
                            self.errorMessage = response.data.message;

                        }


                    })
                    .catch(function (error) {

                        self.isLoading = false;
                        console.log(error);
                    });

            },
            getBudgets(page){
                var self = this;

                axios.get('/getBudgets?page='+page)
                    .then(
                        function(response){

                            self.budgets = response.data.data;
                            self.pagination =  response.data.pagination;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            deleteBudget(budget){
                this.$refs.deletebudgetentry.open();

                this.budget = budget;
            },
            getAllDepartments(){
                var self = this;

                axios.get('/getAllDepartmentsJson')
                    .then(
                        function(response){

                            self.departments = response.data ;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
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
        components:{
            SweetModal,
            Loading,
            Multiselect
        },
        watch:{
            department(){
                this.filterByDepartment();
            }
        }
    }
</script>
<style type="text/css">
    .v-datatable__actions{
        display:none;
    }
    .v-datatable thead{
        background-color: #3e59b0;
    }

    table.v-table thead th{
        color:#fff;
        font-weight: 700;
        font-size: 1em;
    }

    .nav-pills .nav-link.active, .nav-pills .show>.nav-link{
        background-color:#3e59b0;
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

