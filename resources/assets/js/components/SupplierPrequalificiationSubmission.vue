<template>
    <div>
        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

        <div v-if="error_messages.products_selected.length > 0 || error_messages.payments.length > 0 || error_messages.attachments.length > 0" class="alert alert-danger">
          <ul>
            <li v-for="message in error_messages.products_selected">
              {{ message }}
            </li>
            <li v-for="message in error_messages.payments">
              {{ message }}
            </li>
            <li v-for="message in error_messages.attachments">
              {{ message }}
            </li>
          </ul>
        </div>

        <form-wizard action="#" @onComplete="validateRequiredFields" @onNextStep="nextStep" @onPreviousStep="previousStep">

            <input type="hidden" name="_token" :value="csrf" />

            <div class="form-body">
              <tab-content title="Details and Documents" :selected="true">
                <div class="card">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-4">
                        <div class="form-group">
                          <label><strong> Name:</strong> </label> <br/> {{ rfq.name }}
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label><strong> Start date:</strong> </label> <br/> {{ rfq.start_date }}
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label><strong> Closing date:</strong> </label> <br/> {{ rfq.closing_date }}
                        </div>
                      </div>
                    </div>
                    <br/>
                    <div class="row">

                      <div class="col-md-4">
                        <label><strong> Payment status:</strong> </label> <br/>

                        <div v-if="rfq.fee > 0">
                          <span class="badge badge-success" v-if="payment_status == 'paid'">Paid</span>
                          <span v-else class="badge badge-warning">Not paid</span>
                        </div>
                        <div v-else>
                          <span class="badge badge-success" >Free</span>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group">
                          <label>
                            <strong> Pre-qualification fee per category: </strong> </label> <br/> KES. {{ rfq.fee  }}
                        </div>
                      </div>
                    </div>
                    <br/>

                    <div class="row">
                      <div class="col-md-12">
                        <div class="form-group">
                          <label><strong> Description:</strong> </label> <br/> {{ rfq.notes }}
                        </div>
                      </div>
                    </div>
                    <br/>

                    <!--                                <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label><strong> Name:</strong> </label> <br/>
                                                                <input  type="text" class="form-control" placeholder="" name="supplier_name" id="supplier_name" v-model="supplier_name">

                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label><strong> Email:</strong> </label> <br/>
                                                                <input type="email" class="form-control " placeholder="" name="email_address" id="email_address" v-model="email_address">

                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label><strong> Phone number:</strong> </label> <br/>
                                                                <input type="text" class="form-control" placeholder="" name="phone_number" id="phone_number" v-model="phone_number">

                                                            </div>
                                                        </div>
                                                    </div>-->
                  </div>
                  <div class="card mt-5">
                    <div class="card-body">
                      <h4 class="card-title">Documents</h4>
                      <div class="row">
                        <div class="col-md-12">
                          <ul>
                            <li v-for="document in rfq.documents">
                              <a style="text-decoration: underline" target="_blank" :href="document.document_url">{{ document.document_name }}</a>
                            </li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="card mt-5">
                    <div class="card-body">
                      <h4 class="card-title"><strong>Required Attachments</strong></h4>
                      <div class="row">
                        <div class="col-md-12">
                          <div class="alert alert-warning">
                            <strong>Please ensure you have the following documentation ready in PDF for the last step.</strong>
                          </div>
                          <ol>
                            <li v-show="attachment.is_mandatory == 'yes'" v-for="attachment in rfq.attachments">
                              <strong>{{ attachment.attachment_name }}</strong>
                            </li>
                          </ol>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </tab-content>

              <tab-content title="Select Categories">

                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Additional Information</h4>
                    <div class="form-group row" v-for="field in rfq.custom_fields">
                      <label class="col-md-3 float-right" ><strong>{{ field.label}}</strong></label>
                      <div class="col-md-4">
                        <select class="form-control" v-if="field.type == 'select'" v-model="custom_field_values[''+field.model]">
                          <option value=""> -- Select -- </option>
                          <option :value="field_value" v-for="field_value in field.values"> {{ field_value }}</option>
                        </select>
                        <input v-else-if="field.type == 'input'" type="text" class="form-control" v-model="custom_field_values[''+field.model]"  />

                        <textarea style="width: 100%;" rows="6" v-else-if="field.type == 'textarea'" class="form-control" v-model="custom_field_values[''+field.model]" ></textarea>

                      </div>
                      <div class="col-md-5">

                      </div>

                      <div class="col-md-12">
                        <hr/>
                      </div>
                    </div>
                  </div>
                </div>
                <br/>
                <br/>
                <div class="card">
                  <div class="card-body">

                    <fieldset  class="custom-border" v-for="(products, category, index) in rfq.products">
                      <legend class="custom-border">
                        {{ category }}
                      </legend>

                      <v-data-table
                          select-all
                          v-model="products_selected"
                          :headers="headers"
                          :items="products"
                          item-key="id"
                          :rows-per-page-items="rowsPerPageItems"
                      >
                        <template slot="items" slot-scope="props">
                          <td>
                            <v-checkbox
                                v-model="props.selected"
                                primary
                            ></v-checkbox>
                          </td>
                          <td>
                            {{ props.item.product_code }}
                          </td>

                          <td>
                            {{ props.item.product_name }}
                          </td>

                        </template>
                      </v-data-table>
                    </fieldset>
                  </div>
                </div>



              </tab-content>
              <tab-content title="Make payments">
                <div class="row mb-3">
                  <div class="col-md-2">

                  </div>
                  <div class="col-md-8">
                      <div class="card mb-3 mt-5">
                        <div class="card-body">
                          <h4 class="card-title">Payment Summary</h4>
                          <table class="table table-bordered">
                            <tr>
                              <th>Mode of Payment</th>
                              <td><img style="max-width: 100px" src="/images/mpesa_logo.png" class="img img-responsive float-right" /></td>
                            </tr>
                            <tr>
                              <th>Categories Selected</th>
                              <td><span class="float-right">{{ products_selected.length }}</span></td>
                            </tr>
                            <tr>
                              <th>Fee per category</th>
                              <td><span class="float-right">KES. {{ rfq.fee  }}</span></td>
                            </tr>
                            <tr v-if="amount_paid > 0">
                              <th>Amount paid</th>
                              <td><span class="float-right">KES. {{ amount_paid }}</span></td>
                            </tr>
                            <tr v-if="totalFees > amount_paid">
                              <th>Balance</th>
                              <td><span class="float-right">KES. {{ totalFees - amount_paid }}</span></td>
                            </tr>
                            <tr v-if="amount_paid > 0">
                              <th>Amount to pay</th>
                              <td><span class="float-right">KES. {{ totalFees - amount_paid }}</span></td>
                            </tr>
                            <tr v-else>
                              <th>Amount to pay</th>
                              <td><span class="float-right">KES. {{ totalFees - amount_paid }}</span></td>
                            </tr>
                          </table>
                          </div>
                      </div>
                      <div class="card">
                        <div class="card-body">
                          
                          <div v-if="payment_status == 'not paid' || totalFees > amount_paid">
                            <h4 class="card-title">How to pay</h4>

                            <div class="alert alert-success">
                              <ol>
                                <li><strong>Enter your M-pesa phone number &amp; click on Make Payment. </strong> </li>
                                <li><strong>You'll receive a prompt from M-pesa (STK Push) instructing you to enter pin.</strong>  </li>
                                <li><strong>After receiving a confirmation message from M-pesa, click on next to upload documents. </strong></li>
                              </ol>
                            </div>

                            <div class="row">
                              <div class="col-md-6">
                                <div class="form-group mb-2">
                                  <label ><strong>M-pesa Phone Number: </strong> </label> <br/>
                                  <input type="text" class="form-control" v-model="mpesa_phone_number" />
                                </div>
                              </div>
                              <div class="col-md-6">
                                <div class="form-group mt-3">
                                  <button type="button" class="btn btn-danger btn-block" @click="makePayments" ><strong>Make Payment</strong></button>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div v-else class="text-center mt-4">

                             <img src="/marker_checked.png" style="width: 130px;height: 130px;" /> <br/>

                               <br/>
                               <br/>
                              <h2 class="text text-success">Paid</h2>
                          </div>
                          
                        </div>
                      </div>
                  </div>
                  <div class="col-md-2">

                  </div>
                </div>
              </tab-content>
              <tab-content title="Upload Documents & Submit">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Please include the following attachments as specified below</h4>

                    <div class="row">
                      <div class="col-md-4">
                        <ul style="list-style-type: none;">
                          <li v-for="(attachment,index ) in rfq.attachments">
                            <div class="form-group">
                              <label>{{ attachment.attachment_name }}</label> <span style="color:red;font-weight: bolder;font-size:1.2em;" v-if="attachment.is_mandatory == 'yes'"><sup>*</sup></span> <br/>

                              <input type="file" :required="attachment.is_mandatory == 'yes'" class="form-control" :ref="'attachment_'+index" :name="'attachment_'+index" @change="handleFileSelected(index)" />


                              <!--<file-pond
                                      @updatefiles="handleFileSelected"
                                      v-bind:instantUpload="false"
                                      class-name="file-upload"
                                      style="cursor: pointer"
                                      ref="poFiles"
                                      label-idle="Please select to add documents"
                                      v-bind:allow-multiple="false"
                                      v-bind:max-files="20"
                                      v-bind:files="myFiles[index]"
                              />-->
                            </div>
                          </li>
                        </ul>
                      </div>

                    </div>
                  </div>
                </div>
              </tab-content>

<!--              <tab-content title="Review and Submit">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Please include the following attachments as specified below</h4>

                    <div class="row">
                      <div class="col-md-4">
                        <ul style="list-style-type: none;">
                          <li v-for="(attachment,index ) in rfq.attachments">
                            <div class="form-group">
                              <label>{{ attachment.attachment_name }}</label> <br/>

                              <input type="file" class="form-control" :ref="'attachment_'+index" :name="'attachment_'+index" @change="handleFileSelected(index)" />


                              &lt;!&ndash;<file-pond
                                      @updatefiles="handleFileSelected"
                                      v-bind:instantUpload="false"
                                      class-name="file-upload"
                                      style="cursor: pointer"
                                      ref="poFiles"
                                      label-idle="Please select to add documents"
                                      v-bind:allow-multiple="false"
                                      v-bind:max-files="20"
                                      v-bind:files="myFiles[index]"
                              />&ndash;&gt;
                            </div>
                          </li>
                        </ul>
                      </div>

                    </div>
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-12">
                    <button type="submit" class="btn btn-danger float-right">Submit</button>
                  </div>
                </div>
              </tab-content>-->
            </div>
        </form-wizard>

<!--        <sweet-modal ref="makePayments" title="Make Payment" width="35%" >
            <form method="post" v-on:submit.prevent="makePayments" >
              <div class="row mb-2" >
                <div class="col-md-12">
                  <label><strong>Payment Mode: </strong></label> &nbsp;&nbsp; M-pesa
                </div>
              </div>
              <div class="row mb-2">
                 <div class="col-md-12">
                   <label><strong>Amount: </strong></label> &nbsp;&nbsp; KES. {{ totalFees }}
                 </div>
              </div>

              <hr/>

            </form>
      </sweet-modal>-->

      <sweet-modal ref="paymentProgress" title="Payment Progress">
          <div class="row">
              <div class="col-md-12">

                  <div class="text-center mb-4">
                    <img src="/wall-clock.png" />
                  </div>

                    <table class="table table-bordered">
                      <tr>
                        <th>Payment Status</th>
                        <td><span class="badge badge-warning"><strong>Pending</strong></span></td>
                      </tr>
                      <tr>
                        <th>Amount</th>
                        <th>KES. {{ totalFees }}</th>
                      </tr>
                    </table>

                    <div class="text-center">
                        <button type="button" @click="checkIfPaymentHasBeenDone" class="btn btn-warning btn-lg"><strong>Refresh</strong></button>
                    </div>

              </div>
          </div>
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
    import VueDocPreview from 'vue-doc-preview';
    import 'vue2-datepicker/index.css';

    const FilePond = vueFilePond(FilePondPluginFileValidateType, FilePondPluginImagePreview);

    require('vue-toastr/src/vue-toastr.scss');

    Vue.use(Toastr);

    Vue.use(Vue2Filters);

    import VueStepWizard from 'vue-step-wizard'
    import 'vue-step-wizard/dist/vue-step-wizard.css'
    Vue.use(VueStepWizard);


    export default {
        name: "supplier-prequalification",
        data: () => ({
            error_messages:{
                products_selected:[],
                payments:[],
                attachments:[]
            },
            payment_status:"not paid",
            amount_paid:0,
            mpesa_phone_number:"",
            supplier_name:"",
            email_address:"",
            phone_number:"",
            custom_field_values:{},
            headers:[
                { text: 'Category No.', value: 'name' , sortable: false},
                { text: 'Category Description', value: 'qty' , sortable: false}
            ],
            rowsPerPageItems: [50, 100, 150, 200],
            rfq:{
                name:"",
                start_date:"",
                closing_date:"",
                notes:"",
                fee:0,
                documents:[],
                products:[],
                attachments:[],
                custom_fields:[]
            },

            products_selected:[],
            isLoading: false,
            fullPage: true,
            rfq_id:"",
            company_id:"",
            pre_qualification_id:"",
            myFiles:[],
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            let url_arr = location.href.split("/");
            this.pre_qualification_id = url_arr[4];
            this.getRFQDetails();
        },
        methods:{
          nextStep(e){
            console.log("Next step");
            console.log(e);
          },
          previousStep(e){
            console.log("Previous step");
            console.log(e);
          },
          async makePayments() {
            // Validate input before sending request
            if (
                !this.mpesa_phone_number ||
                !/^(?:07\d{8}|2547\d{8})$/.test(this.mpesa_phone_number)
            ) {
              this.$toastr.e("Invalid phone number. Use a valid Safaricom number (07xxxxxxxx or 2547xxxxxxxx).");
              return;
            }


            if (!this.totalFees || this.totalFees <= 0) {
              this.$toastr.e("Invalid payment amount.");
              return;
            }

            this.isLoading = true;

            let rfq_submission = {
              phone_number: this.mpesa_phone_number,
              amount: this.totalFees,
              prq_id: this.pre_qualification_id,
            };

            try {
              let response = await axios.post('/makePQPayments', rfq_submission);

              this.isLoading = false;

              if (response.data.status_code === 200) {
                this.$refs.paymentProgress.open();
                this.$toastr.s("Please enter your M-Pesa PIN on the prompt.");
              } else {
                this.$toastr.e(response.data.message || "Payment request failed.");
              }
            } catch (error) {
              console.error("Payment error:", error);

              this.isLoading = false;

              if (error.response) {
                this.$toastr.e(error.response.data.message || "Server error occurred.");
              } else if (error.request) {
                this.$toastr.e("Network error. Please check your internet connection.");
              } else {
                this.$toastr.e("An unknown error occurred.");
              }
            }
          },


          checkIfPaymentHasBeenDone(){
            let self = this;

            self.$refs.paymentProgress.close();

            this.isLoading = true;

            axios.post('/checkIfPQHasBeenPaid',{
              prq_id:this.pre_qualification_id
            })

                .then(
                    function(response){

                      self.isLoading = false;

                      if(response.data.status_code == 200){
                        self.payment_status = "paid";
                        self.amount_paid = response.data.message;
                        self.$toastr.s("Payment done");
                      }
                      else{
                        self.$refs.paymentProgress.open();
                        self.$toastr.s("Payment still pending");
                      }
                    }
                )
                .catch(
                    function(error){

                      self.isLoading = false;

                      self.$toastr.e("An error occurred. Please try again later.");

                    });
          },

          validateRequiredFields(){
            if(this.products_selected.length < 1){
              this.error_messages.products_selected = [];
              this.error_messages.products_selected.push("Please select at least one category.");
            }
            else{
              this.error_messages.products_selected.splice(0,this.error_messages.products_selected.length);
            }

            if(this.payment_status != 'paid' || this.totalFees > this.amount_paid){
              this.error_messages.payments = [];
              this.error_messages.payments.push("Please make payment to proceed");
            }
            else{
              this.error_messages.payments.splice(0,this.error_messages.payments.length);
            }

            let fileCount = this.myFiles.filter(myFile => {

              if(myFile.attachment_file){
                return true;
              }
              else{
                return false;
              }
            });

            if(this.mandatory_attachment_count > fileCount.length){
              this.error_messages.attachments = [];
              this.error_messages.attachments.push("Please upload all the required attachments");
            }
            else{
              this.error_messages.attachments.splice(0,this.error_messages.attachments.length);
            }

            if(this.error_messages.products_selected.length == 0 && this.error_messages.payments.length == 0 && this.error_messages.attachments.length == 0){
              this.saveAttachments();
            }
            else{
              window.scrollTo(0,0);
            }
          },

          checkIfPQHasBeenPaid(){

            let self = this;

            this.isLoading = true;

            axios.post('/checkIfPQHasBeenPaid',{
              prq_id:this.pre_qualification_id
            })

                .then(
                    function(response){

                      self.isLoading = false;

                       if(response.data.status_code == 200){

                           self.saveAttachments();

                       }
                       else{
                           self.$refs.makePayments.open();

                       }

                    }
                )
                .catch(
                    function(error){

                      console.log(error);

                      self.isLoading = false;

                      self.$toastr.e("An error occurred. Please try again later.");

                    });
          },

          saveAttachments(){

                let self = this;

                let filesWithAttachments = this.myFiles.filter(myFile => {

                  if(myFile.attachment_file){
                    return true;
                  }
                  else{
                    return false;
                  }
                });


                if(filesWithAttachments.length > 0){

                    this.fileNames = [];

                    this.isLoading = true;

                    self.rfq.attachments = [];


                  let fileCounter = 0;

                  filesWithAttachments.forEach(function (myFile) {
                        let formData = new FormData();
                        formData.append('po_file', myFile.attachment_file);

                        axios.post("/uploadFile", formData, {
                          headers: {
                            'Content-Type': 'multipart/form-data'
                          }
                        }).then((response) => {

                          console.log("File Attachment Length: "+filesWithAttachments.length);
                          console.log("File counter: "+fileCounter);



                          if(response.data.statusCode == 200){
                            self.rfq.attachments.push(
                                {
                                  document_url:response.data.fileUrl,
                                  document_name:response.data.fileName,
                                  attachment_name:myFile.attachment_file
                                }
                            );

                            if(filesWithAttachments.length -1 == fileCounter){

                              console.log("number of submissions");

                              self.isLoading = false;
                              self.validateBeforeSubmit();
                            }



                          }
                          else{
                            self.isLoading = false;
                            self.$toastr.e("An error occurred. Please try again 1");
                          }

                          fileCounter++;

                        })
                            .catch(error => {
                              console.log(error);
                              self.isLoading = false;
                              self.$toastr.e("An error occurred. Please try again 2");
                            });



                    });

                }
                else{
                    this.validateBeforeSubmit()
                }

            },

            validateBeforeSubmit(){

                let self = this;

                let products = [];

                this.products_selected.forEach(function (product) {
                    products.push({
                        id:product.id,
                    });
                });

                let rfq_submission = {
                    products: products,
                    supplier_name:this.supplier_name,
                    email_address:this.email_address,
                    phone_number:this.phone_number,
                    company_id:this.company_id,
                    prq_id: this.pre_qualification_id,
                    attachments: this.rfq.attachments,
                    additional_fields: this.custom_field_values
                };

                this.isLoading = true;

                axios.post('/submitSupplierPrequalification',rfq_submission)
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){
                                self.$toastr.s("Data submitted successfully");

                                location.replace("/supplierPqs");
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

            },

            handleFileSelected(index){

                //console.log(this.$refs["attachment_"+index][0].files[0]);


                this.myFiles[index]["attachment_file"] = this.$refs["attachment_"+index][0].files[0];



                /*let file_exists = [];

                this.myFiles = [];

                let self = this;

                files.forEach(function (file) {
                    if(!file_exists.includes(file.file.name)){
                        self.myFiles.push(file.file);
                        file_exists.push(file.file.name)
                    }

                })*/

            },

            openViewTenderDocument(){
                this.$refs.viewTenderDocument.open();
            },



            getRFQDetails(){
                let self = this;

                axios.get('/getSupplierPrequalificationDetails/'+this.pre_qualification_id)
                    .then(
                        function(response){

                            response.data.custom_fields.forEach(function (customField) {
                                self.custom_field_values[customField.model] = ""
                            });

                            self.rfq = response.data;

                            self.payment_status = response.data.payment_status;
                            self.amount_paid = response.data.amount_paid;



                            let i = 0;
                            self.rfq.attachments.forEach(function (attachment) {

                                self.myFiles[i] = {};

                                self.myFiles[i]["attachment_name"] = attachment.attachment_name;
                                self.myFiles[i]["attachment_file"] = '';



                                i++;
                            })
                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            }
        },
        components: {
            Loading,
            SweetModal,
            Multiselect,
            FilePond,
            DatePicker,
            VueDocPreview
        },
        watch:{

        },
        computed: {
            mandatory_attachment_count(){
                return  this.rfq.attachments.filter(attachment => {
                  return  attachment.is_mandatory == 'yes'
                }).length;
            },

            totalFees(){
              if(this.products_selected.length > 0){
                return this.rfq.fee * this.products_selected.length;
              }
              else {
                return 0;
              }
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
    .vue-step-wizard{
      width: 100% !important;
    }
    .tabStatus{
      background-color: #002563 !important;
    }
    .tabLabel{
      font-weight: bolder;
    }
</style>