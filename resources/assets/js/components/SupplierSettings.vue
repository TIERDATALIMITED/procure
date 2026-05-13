<template>
    <div >
         <loading :active.sync="isLoading"
          :can-cancel="false"
          :is-full-page="fullPage"></loading>
        <form action="#" v-on:submit.prevent="validateBeforeSubmit" class="form-horizontal" method="post" >
            <input type="hidden" name="_token" :value="csrf" />

            <div class="form-body">


                <div class="row">
                    <div class="col-md-12">
                        <fieldset class="custom-border">
                            <legend class="custom-border">
                                Supplier Pre-qualification
                            </legend>

                            <div class="form-group row">
                                <label class="control-label text-right col-md-3 col-md-offset-3 col-md-offset-3"><strong>Number Format:</strong></label>
                                <div class="col-md-4">
                                    <input type="text" v-model="supplier_details.prq_prefix"  class="form-control" placeholder="" name="prq_prefix" id="prq_prefix" required>
                                    <div>
                                        <br/>
                                        <div>
                                            <strong>Add auto generated number as:</strong>
                                        </div>
                                        <div>
                                            <input v-model="supplier_details.pref_suf" type="radio" name="pref_suf" value="suffix" > &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>Suffix</b> <br/>
                                            <input v-model="supplier_details.pref_suf" type="radio" name="pref_suf" value="prefix" >  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>Prefix</b> <br/>
                                        </div>
                                        <br/>
                                        <div>
                                            <div>
                                                <strong>Add current year</strong>
                                            </div>
                                            <label><input v-model="supplier_details.prq_year" type="radio" name="prq_year" value="yes" >  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  Yes </label> <br/>
                                            <label><input v-model="supplier_details.prq_year" type="radio" name="prq_year" value="no" >  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  No </label>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-md-3">

                                </div>
                            </div>
                            <hr/>
                            <div class="form-actions">
                                <div class="row">
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-success pull-right">Save</button>

                                    </div>
                                </div>
                            </div>
                        </fieldset>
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
        name: 'company-settings-form',
        data: () => ({
            supplier_details:{
                prq_prefix:"",
                pref_suf:"",
                prq_year:""
            },
            isLoading: false,
            fullPage: true,
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted(){
            this.getSupplierSettings();
        },
        methods:{
            getSupplierSettings(){
                let self = this;

                axios.get('/getSupplierSettings')
                    .then(function (response) {
                        self.supplier_details = response.data;
                    })
                    .catch(function (error) {
                        
                    });
            },
            validateBeforeSubmit(){

                let self = this;

                this.isLoading = true;

                axios.post('/saveSupplierSettings',this.supplier_details)
                    .then(
                        function(response){

                            self.isLoading = false;


                            if(response.data.status_code == 200){

                                self.$toastr.s("Supplier settings saved");

                                self.getSupplierSettings();

                            }
                            else{
                                self.$toastr.e(response.data.message);

                            }




                        }
                    )
                    .catch(
                        function(error){

                            console.log(error);

                            self.isLoading = false;

                            self.$toastr.e("An error occurred. Please try again later.");

                        });
            }
        },
        components: {
            Loading
        },
    }
</script>

<style scoped>
    fieldset.custom-border {
        border: 1px groove #ddd !important;
        padding: 0 1.4em 1.4em 1.4em !important;
        margin: 0 0 1.5em 0 !important;
        -webkit-box-shadow: 0px 0px 0px 0px #000;
        box-shadow: 0px 0px 0px 0px #000;
    }

    legend.custom-border {
        width: auto;
        padding: 0 10px;
        border-bottom: none;
    }
</style>