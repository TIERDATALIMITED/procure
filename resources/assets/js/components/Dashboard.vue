<template>
    <div data-app>
        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

        <br/>

        <div class="row">
            <div class="col-lg-6 col-md-12">
                <h4 style="margin-bottom: 20px;">Spend Summary</h4>
                <div class="card mb-4">
                    <div v-if="overall_budgets.length > 0" class="summary-blocks">

                        <div class="row" >
                            <div class="col-md-6" style="padding-top:30px;">
                                <apexchart width="300" type="donut" :options="options" :series="series"></apexchart>
                            </div>

                            <div class="col-md-6" style="padding-top: 70px;padding-right: 30px;">
                                <div >
                                    <table class="table">
                                        <tr>
                                            <td>
                                                <span style="font-size: 1.4em;"><strong>Total Spent:</strong> </span> <span style="float:right;font-weight: bolder;"> {{  parseFloat(budget_summaries.approved) + parseFloat(budget_summaries.pending) | currency(default_currency+" ", 0)}}</span>
                                            </td>
                                        </tr>
                                    </table>

                                    <table class="table">
                                        <tr>
                                            <td><span style="background:#2E93fA;height: 5px;width: 15px;color:#2E93fA;">oo</span><strong> Approved: </strong> <span style="float:right;font-weight: bolder;">{{ budget_summaries.approved | currency(default_currency+" ", 0)}}</span></td>

                                        </tr>
                                        <tr>
                                            <td>
                                                <span style="background:#E91E63;height: 5px;width: 15px;color:#E91E63;">oo</span><strong> Pending: </strong> <span style="float:right;font-weight: bolder;">{{ budget_summaries.pending | currency(default_currency+" ", 0) }}</span>
                                            </td>

                                        </tr>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div v-else class="summary-blocks">
                        <div class="text-center">
                            <img class="img img-responsive" style="height: 200px;width: 200px;" src="/images/trend_empty.png" />

                            <h3>
                                No data to display
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 col-md-12">
                <!-- CARD ICON-->
                <h4 style="margin-bottom: 20px;">Purchase Order Summary</h4>
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="card card-icon mb-4">
                            <div class="card-body text-center"><i class="i-Checkout-Bag"></i>
                                <p class="text-muted mt-2 mb-2">APPROVED</p>
                                <p class="text-primary text-24 line-height-1 m-0">{{ po_summary.approved }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="card card-icon mb-4">
                            <div class="card-body text-center"><i class="i-Full-Basket"></i>
                                <p class="text-muted mt-2 mb-2">DELIVERED</p>
                                <p class="text-primary text-24 line-height-1 m-0">{{ po_summary.delivered }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="card card-icon mb-4">
                            <div class="card-body text-center"><i class="i-Add"></i>
                                <p class="text-muted mt-2 mb-2">INVOICE RECEIVED</p>
                                <p class="text-primary text-24 line-height-1 m-0">{{ po_summary.invoice_received }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="card card-icon mb-4">
                            <div class="card-body text-center"><i class="i-Bell"></i>
                                <p class="text-muted mt-2 mb-2">READY TO PAY</p>
                                <p class="line-height-1 text-title text-18 mt-2 mb-0">{{ po_summary.ready_to_pay }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="card card-icon mb-4">
                            <div class="card-body text-center"><i class="i-Gear"></i>
                                <p class="text-muted mt-2 mb-2">SENT TO SUPPLIER</p>
                                <p class="line-height-1 text-title text-18 mt-2 mb-0">{{ po_summary.sent_to_supplier}}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="card card-icon mb-4">
                            <div class="card-body text-center"><i class="i-Money-2"></i>
                                <p class="text-muted mt-2 mb-2">PAID</p>
                                <p class="line-height-1 text-title text-18 mt-2 mb-0">{{ po_summary.paid}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <br/>

        <div class="row">
            <div class="col-md-6" >

                <div class="card mb-4">
                    <h4 style="padding-top: 15px;padding-left: 15px;">Budgets</h4>

                    <div v-if="overall_budgets.length > 0" class="summary-blocks" style="padding: 15px;">
                        <table class="table">
                            <tr v-for="budget in overall_budgets">
                                <td>

                                    <div class="row">
                                        <div class="col-md-4" ><b>{{ budget.name }}</b></div>
                                        <div class="col-md-4 text-center"><b>{{ budget.percentage }}% </b></div>
                                        <div class="col-md-4 text-right"><b>{{  budget.spent | currency(default_currency+" ", 0) }} of {{  budget.total | currency(default_currency+" ", 0) }}</b> </div>
                                    </div>

                                    <div class="progress" style="height: 6px;">
                                        <div v-if="budget.percentage >= 100" class="progress-bar bg-danger" role="progressbar" style="width:100%;" :aria-valuenow="budget.percentage" aria-valuemin="0" aria-valuemax="100"></div>
                                        <div v-else class="progress-bar bg-info" role="progressbar" :style="'width:'+ budget.percentage+'%;'" :aria-valuenow="budget.percentage" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>

                                </td>
                            </tr>
                        </table>
                    </div>
                    <div v-else class="summary-blocks">
                        <div class="text-center">
                            <img class="img img-responsive" style="height: 200px;width: 200px;" src="/images/trend_empty.png" />

                            <h3>
                                No data to display
                            </h3>
                        </div>
                    </div>
                </div>

            </div>
            <div class="col-md-6" >
                <div class="card mb-4">
                    <h4 style="padding-top: 15px;padding-left: 15px;">{{ company_details.company_name}} Spent</h4>
                    <div v-if="department_spends.length > 0" class="summary-blocks">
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
                    <div v-else class="summary-blocks">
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
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue';
    import VeeValidate from 'vee-validate';
    import Toastr from 'vue-toastr';
    import Vuetify from 'vuetify';
    import 'vuetify/dist/vuetify.min.css';
    import DatePicker from 'vue2-datepicker';

    require('vue-toastr/src/vue-toastr.scss');
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';
    import 'vue2-datepicker/index.css';

    Vue.use(Toastr);
    Vue.use(VeeValidate);

    Vue.use(Vuetify);

    export default {
        name: 'dashboard',
        data: () => ({
            po_summary:{
                approved:0,
                delivered:0,
                invoice_received:0,
                ready_to_pay:0,
                sent_to_supplier:0,
                paid:0
            },
            default_currency:"",
            department_spends:[],
            budgets:[],
            overall_budgets:[],
            options: {
                labels: []
            },
            budget_summaries:{
                approved:0,
                requested:0
            },
            series: [],
            company_details:{},
            isLoading: false,
            fullPage: true,
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted(){
            //getBudgetSummaryDashboard

            this.getBudgetSummaryDashboard();
            this.getCompanyDetails();
            this.getDepartmentSpends();
            this.getDefaultCurrency();
            this.getPurchaseOrderSummary();
            this.getOverallBudgets();
        },
        methods:{
            getBudgetSummaryDashboard(){
                let self = this;

                axios.get('/getBudgetSummaryDashboard')
                    .then(
                        function(response){
                            self.options = {
                                labels: response.data.labels,
                                colors: ['#2E93fA','#E91E63'],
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
            getPurchaseOrderSummary(){
                let self = this;

                axios.get('/getPurchaseOrderSummary')
                    .then(
                        function(response){
                            self.po_summary = response.data;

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
            getCompanyDetails(){
                let self = this;

                axios.get('/companyDetails')
                    .then(function (response) {
                        self.company_details = response.data;
                    })
                    .catch(function (error) {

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

                        });

            },
            getOverallBudgets(){
                let self = this;

                axios.get('/getOverallBudgets')
                    .then(
                        function(response){

                            self.overall_budgets = response.data;


                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;

                        });
            }

        },
        components:{
            SweetModal,
            Loading,
            DatePicker
        }
    }
</script>
