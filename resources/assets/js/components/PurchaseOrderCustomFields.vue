<template>
    <div >
        <v-card>
            <fieldset class="custom-border">
                <legend class="custom-border">
                    Purchase Order Custom Fields
                </legend>

                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        <a href="#" @click="addCustomField" class="btn btn-danger float-right btn-sm">Add New </a>
                    </div>
                </div>
                <br/>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Field Type</th>
                            <th>Options</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="field_type in custom_fields">
                            <td>{{ field_type.name}}</td>
                            <td>{{ field_type.type}}</td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Action
                                    </button>
                                    <div class="dropdown-menu">
                                        <a @click="editCustomField(field_type)" class="dropdown-item">Edit</a>
                                        <a @click="deleteCustomField(field_type)" class="dropdown-item">Delete</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </fieldset>
        </v-card>

        <sweet-modal ref="deleteFieldType" icon="warning" >

            <div class="row">
                <div class="col-md-12">
                    Deleting custom field type: {{ custom_field.name }}, continue?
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

        <sweet-modal ref="addFieldType" title="Add custom field" >

            <form action="#" class="form-horizontal" v-on:submit.prevent="generateCustomField" method="post">

                <input type="hidden" name="_token" :value="csrf">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Label</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" v-model="custom_field.label" required name="criteria" placeholder="">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Type:</label>
                            <div class="col-md-9">
                                <select class="form-control" v-model="custom_field.field_type">
                                    <option v-for="field_type in field_types"> {{ field_type }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12" v-if="custom_field.field_type == 'dropdown list'">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Add dropdown values:</label>
                            <div class="col-md-9">
                                <multiselect v-model="custom_field.dropdown_values" tag-placeholder="Add this as new value" placeholder="Type to add value" label="name" track-by="value" :options="options" :multiple="true" :taggable="true" @tag="addTag"></multiselect>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Is required ?</label>
                            <div class="col-md-9">
                                <label for="field-required-yes">
                                    <input type="radio" value="yes" name="is_required" v-model="custom_field.is_required" id="field-required-yes"> Yes
                                </label>
                                <br/>
                                <label for="field-required-yes">
                                    <input type="radio" value="yes" name="is_required" v-model="custom_field.is_required" id="field-required-no"> No
                                </label>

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

        <sweet-modal ref="editFieldType" title="Edit custom field" >

            <form action="#" class="form-horizontal" v-on:submit.prevent="generateCustomField" method="post">

                <input type="hidden" name="_token" :value="csrf">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Label</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" v-model="custom_field.label" required name="criteria" placeholder="">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Type:</label>
                            <div class="col-md-9">
                                <select class="form-control" v-model="custom_field.field_type">
                                    <option v-for="field_type in field_types"> {{ field_type }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12" v-if="custom_field.field_type == 'dropdown list'">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Add dropdown values:</label>
                            <div class="col-md-9">
                                <multiselect v-model="custom_field.dropdown_values" tag-placeholder="Add this as new value" placeholder="Type to add value" label="name" track-by="value" :options="options" :multiple="true" :taggable="true" @tag="addTag"></multiselect>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Is required ?</label>
                            <div class="col-md-9">
                                <label for="field-required-yes-edit">
                                    <input type="radio" value="yes" name="is_required" v-model="custom_field.is_required" id="field-required-yes-edit"> Yes
                                </label>
                                <br/>
                                <label for="field-required-no-edit">
                                    <input type="radio" value="no" name="is_required" v-model="custom_field.is_required" id="field-required-no-edit"> No
                                </label>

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

    </div>
</template>

<script>
    import Multiselect from 'vue-multiselect'
    import {SweetModal} from 'sweet-modal-vue'
    import Toastr from 'vue-toastr';

    Vue.use(Toastr);

    export default {
        name: 'rfq-custom-fields',
        data: () => ({
            options: [

            ],
            custom_fields:[],
            custom_field:{
                id:0,
                name:"",
                label:"",
                field_type:"",
                dropdown_values:[],
                is_required:""
            },
            schema:{

            },
            field_types: [
                "text","dropdown list","textarea","date"
            ],
            evaluation: {
                criteria:"",
                marks:0
            },
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getPurchaseOrderSchemaFields();
        },
        methods:{

            addTag (newTag) {
                const tag = {
                    name: newTag,
                    value: newTag
                };
                this.options.push(tag);
                this.custom_field.dropdown_values.push(tag);
            },

            generateCustomField(){
                if(this.custom_field.field_type == "text"){
                    this.schema = {
                        type: 'input',
                        inputType: 'text',
                        label: this.custom_field.label,
                        model: this.custom_field.label.replace(" ","_"),
                        placeholder: '',
                        featured: false,
                        required: this.custom_field.is_required == "yes" ? true : false
                    };
                }
                else if(this.custom_field.field_type == "date"){
                    this.schema = {
                        type: 'date',
                        inputType: 'date',
                        label: this.custom_field.label,
                        model: this.custom_field.label.replace(" ","_"),
                        placeholder: '',
                        featured: false,
                        required: this.custom_field.is_required == "yes" ? true : false
                    };
                }
                else if(this.custom_field.field_type == "textarea"){
                    this.schema = {
                        type: 'textarea',
                        inputType: 'text',
                        label: this.custom_field.label,
                        model: this.custom_field.label.replace(" ","_"),
                        placeholder: '',
                        featured: false,
                        required: this.custom_field.is_required == "yes" ? true : false
                    };
                }
                else{

                    let drop_down_values = [];

                    this.custom_field.dropdown_values.forEach(function (dropdown_value) {
                        drop_down_values.push(dropdown_value.name)
                    });

                    this.schema = {
                        type: 'select',
                        label:  this.custom_field.label,
                        model: this.custom_field.label.replace(" ","_"),
                        values: drop_down_values,
                        required: this.custom_field.is_required == "yes" ? true : false
                    }
                }

                if(this.custom_field.id > 0){
                    this.updateCustomFields();
                }
                else{
                    this.saveCustomFields();
                }



            },

            saveCustomFields(){
                let self = this;

                this.isLoading = true;

                this.$refs.addFieldType.close();

                this.custom_field.schema = this.schema;



                axios.post('/createPurchaseOrderCustomField',this.custom_field).then(function (response){

                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getPurchaseOrderSchemaFields();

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

            updateCustomFields(){
                let self = this;

                this.isLoading = true;

                this.$refs.editFieldType.close();

                this.custom_field.schema = this.schema;


                axios.post('/updatePurchaseOrderCustomField',this.custom_field).then(function (response){

                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getPurchaseOrderSchemaFields();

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
            addCustomField(){
                this.$refs.addFieldType.open();
            },
            confirmDelete(){
                let self = this;

                this.isLoading = true;

                this.$refs.deleteFieldType.close();

                axios.post('/deletePurchaseOrderCustomField', this.custom_field ).then(function (response){

                    self.isLoading = false;


                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getPurchaseOrderSchemaFields();

                    }
                    else{
                        self.$toastr.e(response.data.message);
                    }

                    })
                    .catch(function (error) {

                        self.isLoading = false;

                    });

            },
            getPurchaseOrderSchemaFields(){
                var self = this;

                axios.get('/getPurchaseOrderCustomFields')
                    .then(
                        function(response){


                            self.custom_fields = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            deleteCustomField(custom_field){
                this.$refs.deleteFieldType.open();
                this.custom_field = custom_field;
            },
            editCustomField(custom_field){
                this.$refs.editFieldType.open();

                let self = this;

                let schema = JSON.parse(custom_field.schema);

                this.custom_field.id = custom_field.id;

                this.custom_field.label = custom_field.name;
                this.custom_field.field_type = custom_field.type;
                this.custom_field.required = schema.required;

                self.custom_field.dropdown_values = [];

                let drop_down_values = schema.values;

                drop_down_values.forEach(function (drop_down_value) {
                    const tag = {
                        name: drop_down_value,
                        value: drop_down_value
                    };
                    self.options.push(tag);
                    self.custom_field.dropdown_values.push(tag);
                });


            }
        },
        components:{
            SweetModal,
            Multiselect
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
