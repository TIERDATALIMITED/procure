<template>
    <div >



        <v-card>
            <fieldset class="custom-border">
                <legend class="custom-border">
                    RFQ Evaluation Criteria
                </legend>

                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <a href="#" @click="addEvaluation" class="btn btn-danger float-right btn-sm">Add New </a>
                    </div>
                </div>

                <br/>

                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Criteria</th>
                            <th>Marks</th>
                            <th>Options</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="evaluation_criteria in evaluations">
                            <td>{{ evaluation_criteria.id}} </td>
                            <td>{{ evaluation_criteria.criteria}}</td>
                            <td>{{ evaluation_criteria.marks}}</td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Action
                                    </button>
                                    <div class="dropdown-menu">
                                        <a @click="deleteEvaluation(evaluation_criteria)" class="dropdown-item">Delete</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2">Total</td>
                            <td> {{ sumMarks("marks") }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>

            </fieldset>

        </v-card>

        <sweet-modal ref="deleteEvaluation" icon="warning" >

            <div class="row">
                <div class="col-md-12">
                    Deleting evaluation: {{ evaluation.criteria }}, continue?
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

        <sweet-modal ref="addEvaluation" title="Add evaluation" >


            <form action="#" class="form-horizontal" v-on:submit.prevent="saveEvaluation" method="post">

                <input type="hidden" name="_token" :value="csrf">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Criteria</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" v-model="evaluation.criteria" required name="criteria" placeholder="">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Marks:</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" v-model="evaluation.marks" required name="marks" placeholder="">
                            </div>
                        </div>
                    </div>

                </div>
                <hr>
                <div class="form-actions">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-success pull-right">Submit</button>

                        </div>
                    </div>
                </div>
            </form>

        </sweet-modal>

        <sweet-modal ref="successdeletedinventorygroupentry" icon="success">
            Evaluation deleted from system
        </sweet-modal>
    </div>
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue'
    import Toastr from 'vue-toastr';

    Vue.use(Toastr);

    export default {
        name: 'inventory-groupd',
        data: () => ({
            headers: [
                { text: 'Id', value: 'id' , sortable: false},
                { text: 'Criteria', value: 'criteria' , sortable: false},
                { text: 'Marks', value: 'marks' , sortable: false},
                { text: 'Options', value: 'options', sortable: false },
            ],
            evaluations: [],
            evaluation: {
                criteria:"",
                marks:0
            },
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getEvaluations();
        },
        methods:{
            sumMarks(key) {
                // sum data in give key (property)
                return this.evaluations.reduce((a, b) => a + (b[key] || 0), 0)
            },
            saveEvaluation(){
                let self = this;

                this.isLoading = true;

                this.$refs.addEvaluation.close();

                axios.post('/createSupplierEvaluation', this.evaluation).then(function (response){

                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getEvaluations();

                    }
                    else{
                        self.$toastr.e(response.data.message);
                    }

                })
                    .catch(function (error) {

                        self.isLoading = false;

                        console.log(error);
                    });
            },
            addEvaluation(){
                this.$refs.addEvaluation.open();
            },
            confirmDelete(){
                var self = this;

                this.$refs.deleteEvaluation.close();

                axios.post('/deleteEvaluation', this.evaluation ).then(function (response){


                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getEvaluations();

                    }
                    else{
                        self.$toastr.e(response.data.message);
                    }

                    })
                    .catch(function (error) {
                        console.log(error);
                    });

            },
            getEvaluations(){
                var self = this;

                axios.get('/getSupplierEvaluations')
                    .then(
                        function(response){


                            self.evaluations = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            deleteEvaluation(evaluation){
                this.$refs.deleteEvaluation.open();
                this.evaluation = evaluation;
            }
        },
        components:{
            SweetModal
        }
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
