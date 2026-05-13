<template>
    <div >
        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

        <form action="#" class="form-horizontal" v-on:submit.prevent="validateBeforeSubmit" method="post">

            <input type="hidden" name="_token" :value="csrf" />

            <div class="form-body" style="padding: 20px;">

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Document name:</label>
                            <div class="col-md-9">
                                <input type="text" v-model="document_name" class="form-control" name="document_name"/>

                                <span class="label label-danger">{{ errors.first('document_name') }}</span>


                                <br/>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">

                        <div style="height:100vh;">
                            <tinymce id="d1" v-model="editorData"></tinymce>
                        </div>

                    </div>
                </div>

            </div>
            <hr>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-12">
                        <button class="btn btn-success float-right" type="submit">Save</button>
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
    import CKEditor from '@ckeditor/ckeditor5-vue';
    import DecoupledEditor from '@ckeditor/ckeditor5-build-decoupled-document';
    import tinymce from 'vue-tinymce-editor';
    import Multiselect from 'vue-multiselect';
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    require('vue-toastr/src/vue-toastr.scss');

    Vue.use(Toastr);
    Vue.use(VeeValidate);
    Vue.component('vue-ladda', VueLadda);
    Vue.component('tinymce', tinymce);

    export default {
        name: 'edit-template-form',
        data: () => ({
            isLoading: false,
            fullPage: true,
            include_footer:"",
            include_header:"",
            editor: DecoupledEditor,
            editorData: "",
            editorConfig: {

            },
            selected_payment_plans:[],
            payment_plan_id:"",
            document_name:"",
            document_id : "",
            full_names: "",
            email_address:"",
            phone_number:"",
            payment_plans:[],
            template_id:"",
            loading:false,
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {

        },
        created(){
            let url_arr = location.href.split("/");

            this.template_id = url_arr[4];

            this.getTemplateDetails();




        },
        methods:{
            getTemplateDetails(){
                let self = this;

                console.log(this.template_id);

                axios.get('/getEditTemplateId/'+this.template_id)
                    .then(
                        function(response){

                            let template = response.data;

                            self.document_name = template.name;
                            self.editorData = template.document_content;
                            self.document_id = template.id;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            onReady( editor )  {
                // Insert the toolbar before the editable area.
                editor.ui.view.editable.element.parentElement.insertBefore(
                    editor.ui.view.toolbar.element,
                    editor.ui.view.editable.element
                );
            },
            updateTemplate(){
                let self = this;

                this.isLoading = true;


                axios.post('/updateTemplate', {
                    name: self.document_name,
                    document_content: self.editorData,
                    document_id: self.document_id,
                })
                    .then(function (response) {

                        self.isLoading = false;

                        if(response.data.status_code == 200){

                            self.$toastr.s("Template updated");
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
                        self.updateTemplate();
                    }

                    //alert('Correct them errors!');
                });
            }
        },

        components:{
            'vue-ladda': VueLadda,
            ckeditor: CKEditor.component,
            Loading
        }
    }
</script>


