<template>
    <div >
        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>

        <form action="#" v-on:submit.prevent="validateBeforeSubmit" class="form-horizontal" method="post" enctype="multipart/form-data">

            <div class="form-body">

                <div class="row">
                    <div class="col-md-7">
                        <div class="row">
                            <div class="col-md-7">
                                <h5 style="font-weight: 700;">Calculate Budget Remaining Using:</h5>
                            </div>
                            <div class="col-md-5">
                                <label class="control-label">
                                    <input type="radio" name="budget_calculation" class="pull-right" value="gross"  v-model="budget.calculation"  /> &nbsp;&nbsp;&nbsp;&nbsp; Gross
                                </label>
                                <label class="control-label">
                                    <input type="radio" name="budget_calculation" class="pull-right" value="net"  v-model="budget.calculation"  /> &nbsp;&nbsp;&nbsp;&nbsp; Net
                                </label>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <hr/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-7">
                                <h5 style="font-weight: 700;">Display Remaining Amounts in Emails:</h5>
                            </div>
                            <div class="col-md-5">
                                <input type="checkbox" name="display_on_email" true-value="yes" false-value="no" class="form-control pull-right"  v-model="budget.display_on_email"  />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <hr/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-7">
                                <h5 style="font-weight: 700;">Allow Budget Overruns:</h5>
                            </div>
                            <div class="col-md-5">
                                <input type="checkbox" name="budget_overrun" true-value="yes" false-value="no" class="form-control pull-right"  v-model="budget.budget_overrun"  />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <hr/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-7">
                                <h5 style="font-weight: 700;">Team Members can see Budget remaining:</h5>
                            </div>
                            <div class="col-md-5">
                                <input type="checkbox"  true-value="yes" false-value="no" name="view_budget_remaining"  class="form-control pull-right"  v-model="budget.view_budget_remaining"  />
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">


                    </div>
                </div>


            </div>
            <hr>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-success pull-right">Update</button>

                    </div>
                </div>
            </div>
        </form>
    </div>
</template>

<script>

    import Toastr from 'vue-toastr';
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    require('vue-toastr/src/vue-toastr.scss');
    export default {
        name: 'budget-settings-form',
        data: () => ({
            isLoading: false,
            fullPage: true,
            budget:{
                calculation:"",
                display_on_email:"",
                budget_overrun:"",
                view_budget_remaining:""
            },

            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted(){
            this.getBudgetSettings();
        },
        methods:{
            getBudgetSettings(){

                var self = this;

                axios.get('/getBudgetSettings')
                    .then(
                        function(response){

                            if(response.data != null){
                                self.budget = response.data;

                            }




                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            validateBeforeSubmit(){
                var self = this;

                this.$validator.validateAll().then((result) => {
                    if (result){
                        self.saveBudgetSettings();
                    }

                });
            },
            saveBudgetSettings(){
                var self = this;

                self.isLoading = true;

                if(this.budget.display_on_email != "yes"){
                    this.budget.display_on_email = "no";
                }

                if(this.budget.budget_overrun != "yes"){
                    this.budget.budget_overrun = "no";
                }

                if(this.budget.view_budget_remaining != "yes"){
                    this.budget.view_budget_remaining = "no";
                }






                axios.post('/saveBudgetSettings',this.budget).then(function (response){


                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                    }
                    else{
                        self.$toastr.e(response.data.message);
                    }


                }).catch(function (error) {

                    self.isLoading = false;

                    self.$toastr.e("An error occurred. Please try again.");
                })
            }
        },
        components:{
            Loading
        }
    }
</script>
