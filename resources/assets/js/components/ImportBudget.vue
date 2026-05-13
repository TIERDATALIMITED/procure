<template>
    <div >
        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>
        <form method="post" enctype="multipart/form-data" v-on:submit.prevent="validateBeforeSubmit"  >
            <input type="hidden" name="_token" :value="csrf" />
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <input required type="file" id="input-file-now" name="budget_file" ref="budget" v-on:change="handleDocumentUpload()" />
                        </div>
                    </div>
                    <div class="col-md-8">

                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <hr/>
                    </div>
                </div>

                <div class="row" style="margin-bottom: 20px;">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-success"> <i class="fa fa-upload"></i> Submit</button>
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
        name: 'import-contacts-form',
        data: () => ({
            priority_name:"",
            time: 1,
            time_units:"",
            loading:false,
            isLoading: false,
            fullPage: true,
            budget_file:"",
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {

        },
        methods:{
            handleDocumentUpload(){
                this.budget_file = this.$refs.budget.files[0];
            },

            importBudget(){
                var self = this;

                this.isLoading = true;

                let formData = new FormData();

                formData.append('budget_file', this.budget_file);

                axios.post('/importBudget', formData,{
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                })
                    .then(function (response) {

                        self.isLoading = false;

                        if(response.data.status_code == 200){
                            location.replace("/budgets");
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
                this.importBudget();
            }
        },

        components:{
            'vue-ladda': VueLadda,
            Loading
        }
    }
</script>
