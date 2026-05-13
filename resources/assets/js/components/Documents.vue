<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

        <div class="row" style="margin-top: 10px;margin-left: 10px;margin-right: 10px;">

            <div class="col-md-12" >
                <a  href="/newTemplate" class="btn waves-effect waves-light btn-danger pull-right"><i class="fa fa-plus-circle"></i> Add New </a>
            </div>
        </div>

        <br/>
        <table  class="table color-table primary-table">
            <thead>
                <tr>
                    <th >Document Name</th>
                    <th >Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="document in documents"  >
                    <td>
                        {{ document.name }}
                    </td>


                    <td class="center">
                        <a :href="'/editTemplate/'+document.id"  data-original-title="Edit Details"  data-toggle="tooltip" data-placement="top" class="btn btn-sm btn-success"> <i class="fa fa-edit"></i> </a>
                        <button @click="deleteDocument(document)" style="margin-top: 5px;"   data-toggle="tooltip" data-placement="top"  class="btn btn-sm btn-danger"> <i class="fa fa-trash"></i> </button>
                    </td>
                </tr>
            </tbody>
        </table>

        <sweet-modal ref="deleteDocument" icon="warning" >
            <div class="row">
                <div class="col-md-12">
                    Delete "{{ document.name }}" from system?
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

        <sweet-modal ref="successdeleteduser" icon="success">
            Document deleted from system.
        </sweet-modal>

        <sweet-modal ref="errordeleteddocument" icon="error">
            {{ error_message }}
        </sweet-modal>
    </div>
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue';
    import Loading from 'vue-loading-overlay';
    import Toastr from 'vue-toastr';
    import 'vue-loading-overlay/dist/vue-loading.css';

    require('vue-toastr/src/vue-toastr.scss');

    Vue.use(Toastr);

    export default {
        name: 'documents',
        data: () => ({
            isLoading: false,
            fullPage: true,
            documents: [],
            error_message:"",
            document:{
                name:"",
            },
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getDocuments();
        },
        methods:{
            confirmDelete(){
                var self = this;

                this.$refs.deleteDocument.close();

                self.isLoading = true;

                axios.post('/deleteTemplate', this.document).then(function (response){


                    self.isLoading = false;

                        if(response.data.status_code == 200){

                            self.$toastr.s("Document deleted");

                            self.getDocuments();
                        }
                        else{
                            self.error_message = response.data.message;

                            self.$refs.errordeleteduser.open();
                        }

                    })
                    .catch(function (error) {

                        self.isLoading = false;

                        self.error_message = "An error occurred. Please try again";

                        self.$refs.errordeleteduser.open();
                    });

            },
            getDocuments(){
                var self = this;

                axios.get('/getTemplates')
                    .then(
                        function(response){

                            self.documents = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            deleteDocument(document){
                this.$refs.deleteDocument.open();

                this.document = document;

            }
        },
        components:{
            SweetModal,
            Loading
        }
    }
</script>
