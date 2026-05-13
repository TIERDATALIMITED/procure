<template>
    <div>
        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>


        <form action="#"  v-on:submit.prevent="validateBeforeSubmit" class="form-horizontal" method="post"  enctype="multipart/form-data">

            <input type="hidden" name="_token" :value="csrf" />

            <div class="form-body">

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><strong> Name:</strong> </label> <br/>
                                            <input type="text" class="form-control" v-model="rfq.name"  />
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><strong> Start date:</strong> </label> <br/>
                                            <date-picker  style="width: 100%;" :lang="lang" v-model="rfq.start_date" valueType="format" :first-day-of-week="1"></date-picker>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><strong> Closing date:</strong> </label> <br/>
                                            <date-picker  style="width: 100%;" :lang="lang" v-model="rfq.closing_date"  valueType="format" :first-day-of-week="1"></date-picker>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label><strong> Pre-qualification fee per category:</strong> </label> <br/>
                                            <input type="text" class="form-control" v-model="rfq.fee" name="fee"  />
                                        </div>
                                    </div>
                                </div>

                                <br/>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label><strong> Notes:</strong> </label> <br/>
                                            <textarea style="width: 100%;" rows="7" class="form-control" v-model="rfq.notes"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <br/>
                        <br/>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Products/Services Categories</h4>

                                <fieldset class="custom-border" v-for="(category, category_index) in rfq.categories">
                                    <legend class="custom-border">
                                        {{ category.category_name }}
                                    </legend>
                                    <table class="table table-bordered" v-if="category.categories.length > 0">
                                        <tr>
                                            <th>Category No.</th>
                                            <th>Product / Service name</th>

                                            <th>Options</th>
                                        </tr>
                                        <tr v-for="(product,index)  in category.categories">
                                            <td>{{ product.product_code }}</td>
                                            <td>{{ product.product_name }}</td>
                                            <td>
                                                <button type="button" class="btn btn-danger" @click="deleteProduct(index, category_index)">Delete</button>
                                            </td>
                                        </tr>
                                    </table>

                                    <a @click="addServices(category_index)" href="#" class="btn btn-warning float-right ml-5 mr-5">Add Category Description</a>

                                </fieldset>

                                <a @click="addCategory" class="btn btn-primary float-right" href="#">Add Category</a>
                            </div>
                        </div>

                        <br/>
                        <br/>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Documents</h4>

                                 <table v-show="rfq.documents.length > 0" class="table-bordered table">
                                      <tr>
                                        <th>File</th>
                                        <th>Options</th>
                                      </tr>
                                      <tr v-for="(document,index) in rfq.documents">
                                        <td><a target="_blank" :href="document.document_url">{{ document.document_name}}</a></td>
                                        <td><button class="btn btn-danger" @click="deleteDocument(index)">Delete</button></td>
                                      </tr>
                                 </table>

                                <div class="row">
                                    <div class="col-md-4">
                                    </div>
                                    <div class="col-md-4">
                                        <file-pond
                                                @updatefiles="handleFileSelected"
                                                v-bind:instantUpload="false"
                                                class-name="file-upload"
                                                style="cursor: pointer"
                                                ref="poFiles"
                                                label-idle="Please select to add documents"
                                                v-bind:allow-multiple="true"
                                                v-bind:max-files="20"
                                                v-bind:files="myFiles"
                                        />
                                    </div>
                                    <div class="col-md-4">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <br/>
                        <br/>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Custom Fields</h4>

                                <table class="table table-bordered" v-if="rfq.custom_fields.length > 0">
                                    <tr>
                                        <th>Name</th>
                                        <th>Field Type</th>
                                        <th>Values</th>
                                        <th>Options</th>
                                    </tr>
                                    <tr v-for="(schema,index) in rfq.custom_fields">
                                        <td>{{ schema.label }}</td>
                                        <td>{{ schema.type }}</td>
                                        <td>
                                          <span v-if="schema.values">{{ schema.values }}</span>
                                        </td>
                                        <td>
                                            <button @click="deleteCustomField(index)" type="button" class="btn btn-danger">Delete</button>
                                        </td>
                                    </tr>
                                </table>

                                <button @click="openAddCustomFieldModal" type="button" class="btn btn-info float-right ml-5 mr-5">Add Field</button>
                            </div>
                        </div>

                        <br/>
                        <br/>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Supplier attachments</h4>

                                <table class="table table-bordered" v-if="rfq.attachments.length > 0">
                                    <tr>
                                         <th>Name</th>
                                         <th>Is Mandatory</th>
                                         <th>Dependency</th>
                                         <th>Options</th>
                                    </tr>
                                    <tr v-for="(supplier_attachment,index)  in rfq.attachments">
                                        <td>{{ supplier_attachment.attachment_name }}</td>
                                        <td>{{ supplier_attachment.is_required}}</td>
                                         <td>
                                           <ul>
                                             <li v-for="conditional_attachment in supplier_attachment.attachments">
                                               {{ conditional_attachment.product_name }}
                                             </li>
                                           </ul>
                                         </td>
                                        <td>
                                            <button type="button"  class="btn btn-success" @click="openEditSupplierAttachmentModal(index, supplier_attachment)">Edit</button>
                                            <button type="button"  class="btn btn-danger" @click="deleteSupplierAttachment(index)">Delete</button>
                                        </td>
                                    </tr>
                                </table>

                                <button @click="addSupplierAttachment" type="button" class="btn btn-info float-right ml-5 mr-5">Add supplier attachment</button>
                            </div>
                        </div>
                        <br/>
                        <br/>

                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-danger float-right">Submit</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>

        <sweet-modal ref="suppliers" title="Add suppliers" width="60%" >
            <v-data-table
                    class="purple"
                    :hide-default-footer="true"
                    :rows-per-page-items="rowsPerPageItems"
                    v-model="selected_suppliers"
                    :headers="header_suppliers"
                    :items="suppliers"
                    item-key="id"
                    select-all>

                <template slot="items" slot-scope="props">
                    <td>
                        <v-checkbox
                                v-model="props.selected"
                                primary
                        ></v-checkbox>
                    </td>
                    <td>
                        {{ props.item.supplier_name }}
                    </td>
                    <td>
                        {{ props.item.email_address }}
                    </td>
                </template>

            </v-data-table>

            <nav style="margin-top: 20px;">
                <ul class="pagination justify-content-center">
                    <li v-if="pagination_suppliers.current_page > 1" class="page-item"><a @click.prevent="changePageSuppliers(pagination_suppliers.current_page - 1)" class="page-link" href="#">Previous</a></li>
                    <li v-for="page in pagesNumberSuppliers"
                        v-bind:class="[ page == isActivedSuppliets ? 'active' : '']" class="page-item"><a @click.prevent="changePageSuppliers(page)" class="page-link" href="#">{{ page }}</a></li>
                    <li v-if="pagination_suppliers.current_page < pagination_suppliers.last_page"  class="page-item"><a  @click.prevent="changePageSuppliers(pagination_suppliers.current_page + 1)"class="page-link" href="#">Next</a></li>
                </ul>
            </nav>

            <div class="text-center">
                <a @click="closeSuppliersModal" class="btn btn-danger btn-lg" > Close </a>
            </div>


        </sweet-modal>
        <sweet-modal ref="products" title="Add products" width="60%" >
            <v-data-table
                    class="purple"
                    :hide-default-footer="true"
                    :rows-per-page-items="rowsPerPageItems"
                    v-model="selected_products"
                    :headers="header_products"
                    :items="products"
                    item-key="id"
                    select-all>

                <template slot="items" slot-scope="props">
                    <td>
                        <v-checkbox
                                v-model="props.selected"
                                primary
                        ></v-checkbox>
                    </td>
                    <td>
                        {{ props.item.item_name }}
                    </td>
                    <td>
                        {{ props.item.product_code }}
                    </td>
                    <td>
                        <input class="form-control" v-model="props.item.qty_to_supply" />
                    </td>
                </template>
            </v-data-table>

            <nav style="margin-top: 20px;">
                <ul class="pagination justify-content-center">
                    <li v-if="pagination_products.current_page > 1" class="page-item"><a @click.prevent="changePageSuppliers(pagination_products.current_page - 1)" class="page-link" href="#">Previous</a></li>
                    <li v-for="page in pagesNumberProducts"
                        v-bind:class="[ page == isActivedProducts ? 'active' : '']" class="page-item"><a @click.prevent="changePageProducts(page)" class="page-link" href="#">{{ page }}</a></li>
                    <li v-if="pagination_products.current_page < pagination_products.last_page"  class="page-item"><a  @click.prevent="changePageProducts(pagination_products.current_page + 1)"class="page-link" href="#">Next</a></li>
                </ul>
            </nav>

            <div class="text-center">
                <a @click="closeProductsModal" class="btn btn-danger btn-lg" > Close </a>
            </div>
        </sweet-modal>
        <sweet-modal ref="addSupplierAttachment" width="80%" title="Add supplier attachment" >

            <form method="post"  v-on:submit.prevent="validateBeforeSubmitSupplierAttachment">


                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Name</label> <br/>
                            <input type="text" class="form-control"  v-model="supplier_attachment_name" />
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                  <div class="form-group row">
                    <label class="control-label text-right col-md-3">Is Mandatory ?</label>
                    <div class="col-md-9">
                      <label for="supplier_attachment_is_required-field-required-yes">
                        <input type="radio" value="yes" name="is_required" v-model="supplier_attachment_is_required" id="supplier_attachment_is_required-field-required-yes"> Yes
                      </label>
                      <br/>
                      <label for="supplier_attachment_is_required-field-required-yes">
                        <input type="radio" value="no" name="is_required" v-model="supplier_attachment_is_required" id="supplier_attachment_is_required-field-required-no"> No
                      </label>

                    </div>
                  </div>
                </div>

              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label><strong>Conditional</strong></label> <br/>
                    <multiselect name="supplier"   v-model="supplier_attachment_conditionals"  :multiple="true" :taggable="true" :options="categories"  placeholder="Search " label="product_name" track-by="product_name"></multiselect> <br/>
                  </div>
                </div>
              </div>

                <button type="submit"  class="btn btn-danger btn-lg" > Save </button>
            </form>

            <div class="text-center">

            </div>
        </sweet-modal>
        <sweet-modal ref="editSupplierAttachment" title="Edit supplier attachment" width="80%" >

        <form method="post"  v-on:submit.prevent="validateBeforeSubmitEditSupplierAttachment">

          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label>Name</label> <br/>
                <input type="text" class="form-control"  v-model="supplier_attachment.attachment_name" />
              </div>
            </div>
          </div>

          <div class="col-md-12">
            <div class="form-group ">
              <label class="control-label text-right"><strong>Is Mandatory ?</strong></label>
              <div >
                <label for="edit-supplier_attachment_is_required-field-required-yes">
                  <input type="radio" value="yes" name="is_required" v-model="supplier_attachment.is_required" id="edit-supplier_attachment_is_required-field-required-yes"> Yes
                </label>
                <br/>
                <label for="edit-supplier_attachment_is_required-field-required-yes">
                  <input type="radio" value="no" name="is_required" v-model="supplier_attachment.is_required" id="edit-supplier_attachment_is_required-field-required-no"> No
                </label>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label><strong>Conditional</strong></label> <br/>
                <multiselect name="supplier"   v-model="supplier_attachment.attachments"  :multiple="true" :taggable="true" :options="categories"  placeholder="Search " label="product_name" track-by="product_name"></multiselect> <br/>
              </div>
            </div>
          </div>

          <button type="submit"  class="btn btn-danger btn-lg" > Save </button>
        </form>

        <div class="text-center">

        </div>
      </sweet-modal>
        <sweet-modal ref="addServices" title="Add category description" >

            <form method="post"  v-on:submit.prevent="validateBeforeSubmitServices">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label><strong>Category Ref No.:</strong></label> <br/>
                            <input type="text" class="form-control" v-model="category_ref" />
                        </div>
                    </div>
                    <br/>
                    <br/>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label><strong>Category Description:</strong></label> <br/>
                            <textarea style="width: 100%;" rows="4" class="form-control" v-model="services_name"></textarea>
                        </div>
                    </div>
                </div>

                <button type="submit"  class="btn btn-danger btn-lg float-right" > Save </button>
            </form>

            <div class="text-center">

            </div>
        </sweet-modal>
        <sweet-modal ref="addCategory" title="Add Category" >

            <form method="post"  v-on:submit.prevent="validateBeforeSubmitCategory">

                <div class="row">

                    <div class="col-md-12">
                        <div class="form-group">
                            <label><strong>Category Name:</strong></label> <br/>
                            <input type="text" class="form-control" v-model="category_title" />
                        </div>
                    </div>
                </div>

                <button type="submit"  class="btn btn-danger btn-lg float-right" > Save </button>
            </form>

            <div class="text-center">

            </div>
        </sweet-modal>
        <sweet-modal ref="addCustomField" title="Add Custom Field" >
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
                                    <option v-for="field_type in custom_field_types"> {{ field_type }}</option>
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
    </div>
</template>

<script>

    import Vue2Filters from 'vue2-filters';
    import Loading from 'vue-loading-overlay';
    import {SweetModal} from 'sweet-modal-vue';
    import Multiselect from 'vue-multiselect';
    import 'vue-loading-overlay/dist/vue-loading.css';
    import Toastr from 'vue-toastr';
    import vueFilePond from 'vue-filepond';
    import 'filepond/dist/filepond.min.css';
    import 'filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.css';
    import FilePondPluginFileValidateType from 'filepond-plugin-file-validate-type';
    import FilePondPluginImagePreview from 'filepond-plugin-image-preview';
    import DatePicker from 'vue2-datepicker';


    import 'vue2-datepicker/index.css';

    const FilePond = vueFilePond(FilePondPluginFileValidateType, FilePondPluginImagePreview);

    require('vue-toastr/src/vue-toastr.scss');


    Vue.use(Toastr);

    Vue.use(Vue2Filters);


    export default {
        name: "CreateRFQ",
        data: () => ({
            supplier_attachment_is_required:"",
            supplier_attachment_conditionals:[],
            category_ref:"",
            value: [

            ],
            options: [

            ],
            custom_fields:[],
            custom_field:{
                name:"",
                label:"",
                field_type:"",
                dropdown_values:[],
                is_required:""
            },
            custom_field_types:["text","dropdown list","textarea","date"],
            services_name:"",
            service_pieces:"",
            supplier_attachment_name:"",
            products:[],
            selected_suppliers:[],
            selected_products:[],
            supplier_attachments:[],
            rowsPerPageItems: [50, 100, 150, 200],
            suppliers:[],
            header_suppliers: [
                { text: 'Supplier Name', value: 'name' , sortable: false},
                { text: 'Email', value: 'email' , sortable: false},
            ],
            header_products:[
                { text: 'Product Name', value: 'name' , sortable: false},
                { text: 'SKU', value: 'name' , sortable: false},
                { text: 'Quantity', value: 'name' , sortable: false}
            ],
            pagination_products: {
                total: 0,
                per_page: 2,
                from: 1,
                to: 0,
                current_page: 1
            },
            pagination_suppliers: {
                total: 0,
                per_page: 2,
                from: 1,
                to: 0,
                current_page: 1
            },
            offset_suppliers: 4,
            offset_products: 4,
            lang: {
                days: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                months: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                pickers: ['next 7 days', 'next 30 days', 'previous 7 days', 'previous 30 days'],
                placeholder: {
                    date: 'Select Date',
                    dateRange: 'Select Date Range'
                }
            },
            rfq_types:["Open","Closed"],
            rfq:{
                name:"",
                start_date:"",
                closing_date:"",
                rfq_type:"",
                notes:"",
                fee:0,
                documents:[],
                categories:[]
            },
            category_title:"",
            category_index:"",
            currencies:[],
            isLoading: false,
            fullPage: true,
            myFiles:[],
            supplier_details:{
                prq_prefix:"",
                pref_suf:"",
                prq_year:""
            },
            supplier_attachment:{
              attachment_name:"",
              is_required:"",
              attachments:[]
            },
            pre_qualification_id:"",
            supplier_attachment_index:"",
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            let url_arr = location.href.split("/");
            this.pre_qualification_id = url_arr[4];
            this.getPQDetails();

            this.getSupportedCurrencies();
            this.getDefaultCurrency();
            this.getSuppliers(this.pagination_suppliers.current_page);
            this.getInventoryItems(this.pagination_products.current_page);
        },
        methods:{

            getPQDetails(){
            let self = this;

            axios.get('/getEditableSupplierPrequalificationDetails/'+this.pre_qualification_id)
                .then(
                    function(response){

                      self.rfq = response.data;
                      self.rfq.categories = response.data.products;

                      delete self.rfq.products;

                      console.log(self.rfq);

                      /*response.data.custom_fields.forEach(function (customField) {
                        self.custom_field_values[customField.model] = ""
                      });

                      self.rfq = response.data;

                      let i = 0;
                      self.rfq.attachments.forEach(function (attachment) {

                        self.myFiles[i] = {};

                        self.myFiles[i]["attachment_name"] = attachment.attachment_name;
                        self.myFiles[i]["attachment_file"] = "";


                        i++;
                      })*/
                    }
                )
                .catch(
                    function(error){
                      console.log(error);
                    });
          },

            deleteCustomField(index){
               this.rfq.custom_fields.splice(index, 1);
            },
            deleteDocument(index){
              this.rfq.documents.splice(index, 1)
            },
            generateCustomField(){

                this.$refs.addCustomField.close();
                let schema = {};

                if(this.custom_field.field_type == "text"){
                    schema = {
                        type: 'input',
                        inputType: 'text',
                        label: this.custom_field.label,
                        model: this.custom_field.label.replace(" ","_"),
                        placeholder: '',
                        featured: false,
                        required: this.custom_field.is_required == "yes" ? true : false
                    };
                }
                else if(this.custom_field.field_type == "textarea"){
                    schema = {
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

                    schema = {
                        type: 'select',
                        label:  this.custom_field.label,
                        model: this.custom_field.label.replace(" ","_"),
                        values: drop_down_values,
                        required: this.custom_field.is_required == "yes" ? true : false
                    }
                }


                this.rfq.custom_fields.push(schema);

            },

            addTag (newTag) {
                const tag = {
                    name: newTag,
                    value: newTag
                };
                this.options.push(tag);
                this.custom_field.dropdown_values.push(tag);
            },

            openAddCustomFieldModal(){
                this.$refs.addCustomField.open();
            },
            openEditSupplierAttachmentModal(supplier_attachment_index, supplier_attachment){

                this.supplier_attachment = supplier_attachment;
                this.supplier_attachment_index = supplier_attachment_index;

                this.$refs.editSupplierAttachment.open();

            },
            getSupplierSettings(){
                let self = this;

                axios.get('/getSupplierSettings')
                    .then(function (response) {
                        self.supplier_details = response.data;
                    })
                    .catch(function (error) {

                    });
            },
            addServices(category_index){
                this.category_index = category_index;
                this.$refs.addServices.open();
            },
            addCategory(){
                this.$refs.addCategory.open();
            },

            validateBeforeSubmitCategory(){
                this.$refs.addCategory.close();

                this.rfq.categories.push({
                    category_title:this.category_title,
                    products:[]
                });


                this.category_title = "";
            },

            validateBeforeSubmitServices(){
                this.$refs.addServices.close();

                this.rfq.categories[this.category_index].categories.push({
                    id:0,
                    product_name:this.services_name,
                    product_code:this.category_ref
                });

                this.category_ref = "";
                this.services_name = "";

               /* this.selected_products.push({
                    id:0,
                    item_name:this.services_name,
                    product_code:"",
                    qty_to_supply:this.service_pieces
                })*/
            },
          validateBeforeSubmitEditSupplierAttachment(){

            this.rfq.attachments[this.supplier_attachment_index] = this.supplier_attachment;
            this.$refs.editSupplierAttachment.close();

          },
            validateBeforeSubmitSupplierAttachment(){

                this.rfq.attachments.push(
                    {
                      id:0,
                      attachment_name: this.supplier_attachment_name,
                      is_required: this.supplier_attachment_is_required,
                      attachments:this.supplier_attachment_conditionals
                    });

                this.$refs.addSupplierAttachment.close();


            },
            handleFileSelected(files){

                let file_exists = [];

                this.myFiles = [];

                let self = this;

                files.forEach(function (file) {
                    if(!file_exists.includes(file.file.name)){
                        self.myFiles.push(file.file);
                        file_exists.push(file.file.name)
                    }

                })

            },
            addProducts(){
                this.$refs.products.open();
            },
            addSupplierAttachment(){
                this.$refs.addSupplierAttachment.open();
            },
            addDocument(){

            },
            addSuppliers(){
                this.$refs.suppliers.open();
            },
            deleteSupplier(index){
                this.selected_suppliers.splice(index, 1);
            },
            deleteProduct(index, category_index){
              this.rfq.categories[category_index].categories.splice(index, 1);
            },
            deleteSupplierAttachment(index){
                this.rfq.attachments.splice(index, 1);
            },
            closeSuppliersModal(){
                this.$refs.suppliers.close();
            },
            closeProductsModal(){
                this.$refs.products.close();
            },
            getInventoryItems(page){
                var self = this;

                axios.get('/getInventoryItems?page='+page)
                    .then(
                        function(response){

                            self.products = response.data.data.map(function (product) {
                                return {id: product.id, item_name: product.item_name, product_code: product.product_code, qty_to_supply: "" }
                            });
                            self.pagination_products =  response.data.pagination;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            getSuppliers(page){
                let self = this;

                this.isLoading = true;

                axios.get('/getSuppliersJson?page='+page)
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.suppliers = response.data.data;
                            self.pagination_suppliers =  response.data.pagination;


                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            validateBeforeSubmit(){
                this.saveAttachments();
            },
            getSupportedCurrencies(){
                let self = this;

                axios.get('/supportedCurrencies')
                    .then(
                        function(response){

                            self.currencies  = response.data;


                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            getDefaultCurrency(){
                let self = this;

                axios.get('/defaultCurrency')
                    .then(function (response){

                        console.log(response.data);

                        let default_currency = response.data.currencies.filter(function (currency) {
                            return currency.name == response.data.default_currency
                        });

                        if(default_currency.length > 0){
                            self.currency = default_currency[0].code;
                        }


                    })
                    .catch(function (error) {

                    });
            },
            changePageSuppliers: function (page) {
                this.pagination_suppliers.current_page = page;
                this.getSuppliers(this.pagination_suppliers.current_page);
            },
            changePageProducts: function (page) {
                this.pagination_products.current_page = page;
                this.getSuppliers(this.pagination_products.current_page);
            },
            saveAttachments(){

                let self = this;

                if(this.myFiles.length > 0){

                    this.fileNames = [];

                    this.isLoading = true;


                    let fileCounter = 0;

                    this.myFiles.forEach(function (myFile) {

                        let formData = new FormData();
                        formData.append('po_file', myFile);


                        axios.post("/uploadFile", formData, {
                            headers: {
                                'Content-Type': 'multipart/form-data'
                            }
                        }).then((response) => {



                            if(response.data.statusCode == 200){
                                self.rfq.documents.push(
                                    {
                                        document_url:response.data.fileUrl,
                                        document_name:response.data.fileName
                                    }
                                );

                                if(self.myFiles.length === fileCounter){
                                    self.isLoading = false;
                                    self.saveRFQ();
                                }
                            }
                            else{
                                self.isLoading = false;
                                self.$toastr.e("An error occurred. Please try again");
                            }
                        })
                            .catch(error => {
                                console.log(error);
                                self.isLoading = false;
                                self.$toastr.e("An error occurred. Please try again");
                            })

                        fileCounter++;
                        //self.$vs.loading.close()
                    });

                }
                else{
                    this.saveRFQ()
                }

            },

            saveRFQ(){

                let self = this;
                this.rfq.supplier_attachments = this.supplier_attachments;


                this.isLoading = true;


                axios.post('/editSupplierPrequalification',this.rfq)
                    .then(
                        function(response){

                            self.isLoading = false;


                            if(response.data.status_code == 200){

                                self.$toastr.s("Success");

                                self.getPQDetails();

                                //location.replace("/allSuppliers");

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
            Loading,
            SweetModal,
            Multiselect,
            FilePond,
            DatePicker
        },
        watch:{

        },
        computed: {
            categories(){
              let categories = [];

               this.rfq.categories.forEach(function (category){
                 categories.push(category.categories);
              });

              return [].concat(...categories);
            },

            getCategoryNo(){
                let category_no = this.supplier_details.prq_prefix;

                if(this.supplier_details.pref_suf == "yes"){
                    category_no = this.supplier_details.pref_suf+"/"+category_no;
                }
                else{
                    category_no = category_no+"/"+ this.supplier_details.pref_suf;
                }

                


            },
            isActivedSuppliets: function () {
                return this.pagination_suppliers.current_page;
            },

            pagesNumberSuppliers: function () {
                if (!this.pagination_suppliers.to) {
                    return [];
                }
                var from = this.pagination_suppliers.current_page - this.offset_suppliers;
                if (from < 1) {
                    from = 1;
                }
                var to = from + (this.offset * 2);
                if (to >= this.pagination_suppliers.last_page) {
                    to = this.pagination_suppliers.last_page;
                }
                var pagesArray = [];
                while (from <= to) {
                    pagesArray.push(from);
                    from++;
                }
                return pagesArray;
            },
            isActivedProducts: function () {
                return this.pagination_suppliers.current_page;
            },

            pagesNumberProducts: function () {
                if (!this.pagination_suppliers.to) {
                    return [];
                }
                var from = this.pagination_suppliers.current_page - this.offset_suppliers;
                if (from < 1) {
                    from = 1;
                }
                var to = from + (this.offset * 2);
                if (to >= this.pagination_suppliers.last_page) {
                    to = this.pagination_suppliers.last_page;
                }
                var pagesArray = [];
                while (from <= to) {
                    pagesArray.push(from);
                    from++;
                }
                return pagesArray;
            }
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