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
                            <label class="control-label text-right col-md-3"><strong>Document name:</strong></label>
                            <div class="col-md-9">
                                <input type="text" v-model="document_name" class="form-control" name="document_name"/>
                                <span class="label label-danger">{{ errors.first('document_name') }}</span>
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
                <br/>
                <br/>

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
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    import DecoupledEditor from '@ckeditor/ckeditor5-build-decoupled-document';
    import tinymce from 'vue-tinymce-editor';



    require('vue-toastr/src/vue-toastr.scss');

    Vue.use(Toastr);
    Vue.use(VeeValidate);
    Vue.component('vue-ladda', VueLadda);
    Vue.component('tinymce', tinymce);

    export default {
        name: 'create-template-form',
        data: () => ({
            isLoading: false,
            fullPage: true,
            tiny_mce_data:"",
            include_footer:"",
            include_header:"",
            editorData: '<p>New PO template</p>',

            document_name:"",
            full_names: "",
            email_address:"",
            phone_number:"",
            merchants: [],
            merge_fields:[],
            ewallet_shop_id:"",
            loading:false,

            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {

        },
        methods:{

            onReady( editor )  {
                // Insert the toolbar before the editable area.
                editor.ui.view.editable.element.parentElement.insertBefore(
                    editor.ui.view.toolbar.element,
                    editor.ui.view.editable.element
                );
            },


            createTemplate(){
                let self = this;

                this.isLoading = true;

                axios.post('/createTemplate', {
                    name: self.document_name,
                    document_content: self.editorData

                })
                    .then(function (response) {

                        self.isLoading = false;

                        if(response.data.status_code == 200){

                            self.$toastr.s("Success!");

                            location.replace("/settings");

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
                let self = this;

                this.$validator.validateAll().then((result) => {
                    if (result){
                        self.createTemplate();
                    }

                    //alert('Correct them errors!');
                });
            }
        },

        components:{
            'vue-ladda': VueLadda,
            Loading
        }
    }
</script>
