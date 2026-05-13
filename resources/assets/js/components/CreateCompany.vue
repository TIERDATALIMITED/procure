<template>
    <div >
        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

        <form action="/createCompany" class="form-horizontal" v-on:submit.prevent="validateBeforeSubmit" method="post">

            <input type="hidden" name="_token" :value="csrf" />

            <div class="form-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="ribbon-wrapper card" style="background-color: #f2f2f2;">
                            <div class="ribbon ribbon-danger"><strong>Company details</strong></div>
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label class="control-label text-right col-md-3">Company Name</label>
                                    <div class="col-md-4">
                                        <input autocomplete="off" v-model="company_details.company_name" v-validate="'required'" type="text" class="form-control" placeholder="" name="company_name" id="company_name"  />

                                        <span class="label label-danger">{{ errors.first('company_name') }}</span>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group row">
                                    <label class="control-label text-right col-md-3">Domain</label>
                                    <div class="col-md-4">
                                        <input autocomplete="off" v-model="company_details.domain" v-validate="'required'" type="text" class="form-control" placeholder="" name="domain" id="domain"  />

                                        <span class="label label-danger">{{ errors.first('domain') }}</span>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="ribbon-wrapper card" style="background-color: #f2f2f2;">
                            <div class="ribbon ribbon-primary"><strong>SMTP Settings</strong></div>

                                <div class="form-body">

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group row">
                                                <label class="control-label text-right col-md-3"><strong>Email Encryption:</strong></label>
                                                <div class="col-md-4">
                                                    <input type="text" v-model="company_details.email_encryption"  class="form-control" placeholder="" name="email_encryption" >

                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group  row">
                                                <label class="control-label text-right col-md-3"><strong>SMTP Host:</strong></label>
                                                <div class="col-md-4">
                                                    <input type="text" v-model="company_details.smtp_host" class="form-control " placeholder="" name="smtp_host" >
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <!--/row-->
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group  row">
                                                <label class="control-label text-right col-md-3"><strong> SMTP Port:</strong></label>
                                                <div class="col-md-4">
                                                    <input  type="text" v-model="company_details.smtp_port" class="form-control " placeholder="" name="smtp_port" >
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group  row">
                                                <label class="control-label text-right col-md-3"><strong>Email Address:</strong></label>
                                                <div class="col-md-4">
                                                    <input type="email" v-model="company_details.email_address" class="form-control " placeholder="" name="email_address" >
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group  row">
                                                <label class="control-label text-right col-md-3"><strong>SMTP Password:</strong></label>
                                                <div class="col-md-4">
                                                    <input type="password" v-model="company_details.smtp_password" class="form-control " placeholder="" name="smtp_password"  >
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                        </div>
                        <div class="ribbon-wrapper card" style="background-color: #f2f2f2;">
                            <div class="ribbon ribbon-info"><strong>SMS Settings</strong></div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group  row">
                                        <label class="control-label text-right col-md-3"><strong>Email Address:</strong></label>
                                        <div class="col-md-4">
                                            <input type="email" v-model="company_details.sms_username" class="form-control " placeholder="" name="email_address" >
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group  row">
                                        <label class="control-label text-right col-md-3"><strong>SMTP Password:</strong></label>
                                        <div class="col-md-4">
                                            <input type="password" v-model="company_details.sms_password" class="form-control " placeholder="" name="smtp_password"  >
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-12">

                        <button type="submit"   class="btn btn-success pull-right">Save</button>

                    </div>
                </div>
            </div>
        </form>
    </div>
</template>

<script>

    import VeeValidate from 'vee-validate';
    import VueLadda from 'vue-ladda';
    import Toastr from 'vue-toastr';
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    require('vue-toastr/src/vue-toastr.scss');

    Vue.use(Toastr);
    Vue.use(VeeValidate);
    Vue.component('vue-ladda', VueLadda);

    export default {
        name: 'create-company-form',
        data: () => ({
            company_details: {
                company_name:"",
                email_encryption:"",
                smtp_host:"",
                smtp_port:"",
                email_address:"",
                smtp_password:"",
                domain:"",
                sms_username:"",
                sms_password:""
            },
            loading:false,
            isLoading: false,
            fullPage: true,
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {

        },
        methods:{
            createCompany(){
                var self = this;

                this.isLoading = true;

                axios.post('/super/saveCompany', this.company_details)
                    .then(function (response) {

                        console.log(response.data);

                        self.isLoading = false;

                        if(response.data.status_code == 200){
                            location.replace("/super");
                            self.$toastr.s("Success");
                        }
                        else{
                            self.$toastr.e(response.data.message);
                        }

                    })
                    .catch(function (error) {
                        self.isLoading = false;

                        self.$toastr.e("An error occurred. please try again");
                    });
            },
            validateBeforeSubmit(){
                var self = this;

                this.$validator.validateAll().then((result) => {
                    if (result){
                        self.createCompany();
                    }

                    //alert('Correct them errors!');
                });
            },
            validateBeforeSubmitSMTPSettings(){

            }
        },

        components:{
            'vue-ladda': VueLadda,
            Loading
        }
    }
</script>
