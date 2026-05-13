<template>
  <div>
    <loading
      :active.sync="isLoading"
      :can-cancel="false"
      :is-full-page="fullPage"
    ></loading>

    <div class="col-lg-12">
      <div class="card" style="margin-top: 70px">
        <div class="card-header bg-info">
          <h4 class="m-b-0 text-white" style="font-weight: 700">
            <span v-if="action_type == 'edit'"> Edit </span>
            <span v-else> Copy </span> Purchase Request..
          </h4>
        </div>
        <div class="card-body">
          <form
            action="#"
            v-on:submit.prevent="validateBeforeSubmit"
            class="form-horizontal"
            method="post"
            id="lpo_form"
            enctype="multipart/form-data"
          >
            <div class="form-body">
              <div class="row">
                <div class="col-md-12">
                  <div class="form-group row">
                    <label class="control-label text-right col-md-3"
                      ><strong>Currency: </strong></label
                    >
                    <div class="col-md-6">
                      <select
                        class="form-control custom-select"
                        v-model="po.po_details.currency"
                        name="currency"
                        v-validate="'required'"
                      >
                        <option value="">-- Select Currency --</option>
                        <option
                          v-for="currency in currencies"
                          :value="currency.code"
                        >
                          {{ currency.code }}
                        </option>
                      </select>
                      <span class="label label-danger">{{
                        errors.first("currency")
                      }}</span>
                    </div>
                    <div class="col-md-3"></div>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="form-group row">
                    <label class="control-label text-right col-md-3"
                      ><strong>IRF:</strong></label
                    >
                    <div class="col-md-6">
                      {{ po.po_details.irf_no }}
                    </div>
                    <div class="col-md-3"></div>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="form-group row">
                    <label class="control-label text-right col-md-3"
                      ><strong>Supplier: </strong></label
                    >
                    <div class="col-md-6">
                      <multiselect
                        name="supplier"
                        v-validate="'required'"
                        v-model="po.po_details.supplier"
                        :options="suppliers"
                        :custom-label="nameWithLang2"
                        placeholder="Search Supplier"
                        label="supplier_name"
                        track-by="supplier_name"
                      ></multiselect>
                      <br />

                      <span class="label label-danger">{{
                        errors.first("supplier")
                      }}</span>
                    </div>
                    <div class="col-md-3"></div>
                  </div>
                </div>

                <div class="col-md-12" v-if="departments.length > 0">
                  <div class="form-group row">
                    <label class="control-label text-right col-md-3"
                      ><strong>Department:</strong></label
                    >
                    <div class="col-md-6">
                      <select
                        class="form-control custom-select"
                        v-model="po.po_details.department_id"
                        name="department_id"
                        v-validate="'required'"
                      >
                        <option
                          v-for="department in departments"
                          :value="department.department_id"
                        >
                          {{ department.department_name }}
                        </option>
                      </select>
                      <span class="label label-danger">{{
                        errors.first("department_id")
                      }}</span>
                    </div>
                    <div class="col-md-3"></div>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="form-group row">
                    <label class="control-label text-right col-md-3"
                      ><strong>Internal notes: </strong></label
                    >
                    <div class="col-md-6">
                      <textarea
                        v-model="po.po_details.notes"
                        class="form-control"
                        cols="10"
                        rows="3"
                        name="internal_notes"
                        id="internal_notes"
                      ></textarea>
                    </div>
                    <div class="col-md-3"></div>
                  </div>
                </div>
              </div>

              <br />
              <br />

              <div class="row">
                <div
                  class="col-md-3"
                  style="margin-bottom: 10px"
                  v-for="custom_field in custom_fields"
                >
                  <label
                    ><strong>{{ custom_field.label }}</strong></label
                  >
                  <br />
                  <div>
                    <select
                      class="form-control"
                      v-if="custom_field.type == 'select'"
                      v-model="custom_field_values[custom_field.model]"
                    >
                      <option value="">-- Select --</option>
                      <option
                        :value="field_value"
                        v-for="field_value in custom_field.values"
                      >
                        {{ field_value }}
                      </option>
                    </select>
                    <input
                      v-else-if="custom_field.type == 'input'"
                      class="form-control"
                      v-model="custom_field_values[custom_field.model]"
                    />

                    <textarea
                      style="width: 100%"
                      rows="6"
                      v-else-if="custom_field.type == 'textarea'"
                      v-model="custom_field_values[custom_field.model]"
                      class="form-control"
                    ></textarea>

                    <date-picker
                      v-else-if="custom_field.type == 'date'"
                      style="width: 100%"
                      :lang="lang"
                      v-model="custom_field_values[custom_field.model]"
                      valueType="format"
                      :first-day-of-week="1"
                    ></date-picker>
                  </div>
                </div>
              </div>

              <br />
              <br />

              <div class="row">
                <div class="col-md-12">
                  <h3 style="font-weight: 700">ITEM(S)</h3>
                </div>
              </div>

              <div class="row">
                <div class="col-md-12">
                  <table class="table color-table muted-table">
                    <thead>
                      <tr>
                        <th style="font-weight: 700">Item Description</th>
                        <th style="font-weight: 700">Budget</th>
                        <th style="font-weight: 700">Unit Price</th>
                        <th style="font-weight: 700">Qty</th>
                        <th style="font-weight: 700">Tax Rate</th>
                        <th style="font-weight: 700">Total</th>
                        <th></th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(po_item, index) in po.items">
                        <td style="padding: 10px">
                          <textarea
                            class="form-control"
                            v-model="po_item.item_description"
                            :name="'description' + index"
                            v-validate="'required'"
                          >
                          </textarea>
                          <br />
                          <span class="label label-danger">{{
                            errors.first("description" + index)
                          }}</span>
                        </td>

                        <td>
                          <select
                            v-validate="'required'"
                            class="form-control"
                            v-model="po_item.budget"
                            :name="'budget_' + index"
                          >
                            <option value="">-- Select Budget --</option>
                            <option :value="budget" v-for="budget in budgets">
                              {{ budget.budget_name }} : {{ budget.cost_code }}
                            </option>
                          </select>
                          <span
                            style="margin-top: 20px"
                            class="label label-warning"
                            v-if="!isNaN(po_item.budget.balance)"
                          >
                            Remaining
                            {{
                              po_item.budget.balance
                                | currency(po.po_details.currency + " ", 0)
                            }}
                          </span>
                          <br />
                          <span class="label label-danger">{{
                            errors.first("budget_" + index)
                          }}</span>
                        </td>

                        <td>
                          <input
                            step=".01"
                            :name="'price' + index"
                            v-validate="'required'"
                            type="number"
                            class="form-control"
                            v-model="po_item.unit_price"
                          />
                          <br />
                          <span class="label label-danger">{{
                            errors.first("price" + index)
                          }}</span>
                        </td>
                        <td style="padding: 10px">
                          <input
                            step=".01"
                            v-validate="'required'"
                            :name="'qty' + index"
                            type="number"
                            class="form-control"
                            v-model="po_item.qty"
                          />
                          <br />
                          <span class="label label-danger">{{
                            errors.first("qty" + index)
                          }}</span>
                        </td>

                        <td>
                          <select
                            v-validate="'required'"
                            class="form-control"
                            v-model="po_item.taxRate"
                            :name="'tax' + index"
                            v-on:change="calculateTotalAfterTax()"
                          >
                            <option :value="tax" v-for="tax in taxRates">
                              {{ tax.name }} - {{ tax.value }}%
                            </option>
                          </select>
                          <br />
                          <span class="label label-danger">{{
                            errors.first("tax" + index)
                          }}</span>
                        </td>

                        <td style="padding: 10px">
                          <b
                            >{{
                              !isNaN(po_item.taxRate.value)
                                ? parseFloat(
                                    (100 + parseFloat(po_item.taxRate.value)) /
                                      100
                                  ) *
                                  parseFloat(po_item.qty * po_item.unit_price)
                                : parseFloat(po_item.qty * po_item.unit_price)
                                  | currency(po.po_details.currency + " ", 0)
                            }}
                          </b>
                        </td>
                        <td>
                          <button
                            style="margin-top: 10px"
                            v-on:click="deleteRow(index)"
                            type="button"
                            class="btn btn-danger btn-circle btn-sm"
                          >
                            <i class="fa fa-times"></i>
                          </button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <div class="col-md-12" style="margin-top: 50px">
                  <a @click="addNewRow" href="#" class="btn btn-info pull-right"
                    ><i class="fa fa-plus"></i> ADD ITEM</a
                  >
                </div>

                <div class="col-md-12">
                  <hr />
                </div>

                <div class="col-md-12">
                  <div class="pull-right m-t-30">
                    <table class="table">
                      <tr>
                        <td>
                          <b>Gross Total:</b>
                        </td>
                        <td>
                          <b>{{
                            grossAmount
                              | currency(po.po_details.currency + " ", 0)
                          }}</b>
                        </td>
                      </tr>

                      <tr>
                        <td>Total Tax</td>
                        <td>
                          <b>{{
                            total_tax_rates
                              | currency(po.po_details.currency + " ", 0)
                          }}</b>
                        </td>
                      </tr>
                      <tr>
                        <td>Net total</td>
                        <td>
                          <b>{{
                            (grossAmount + total_tax_rates)
                              | currency(po.po_details.currency + " ", 0)
                          }}</b>
                        </td>
                      </tr>
                    </table>
                  </div>
                  <div class="clearfix"></div>
                </div>
              </div>

              <div class="row" style="margin-top: 10px">
                <div class="col-md-6">
                  <div class="card">
                    <div class="card-header bg-default">
                      <h4 class="m-b-0 text-black">SUPPLIER NOTES</h4>
                    </div>
                    <div class="card-body">
                      <div>
                        <textarea
                          v-model="po.po_details.notes"
                          class="form-control"
                          cols="10"
                          rows="3"
                          name="notes"
                          id="notes"
                        ></textarea>
                      </div>

                      <div>
                        <file-pond
                          @updatefiles="handleFileSelected"
                          v-bind:instantUpload="false"
                          class-name="file-upload"
                          style="cursor: pointer"
                          ref="poFiles"
                          label-idle="Select or drop files."
                          v-bind:allow-multiple="true"
                          v-bind:max-files="20"
                          v-bind:files="myFiles"
                        />

                        <ul
                          style="list-style: none; width: 100%"
                          v-if="po.po_files.length > 0 && action_type == 'edit'"
                        >
                          <li v-for="(po_file, index) in po.po_files">
                            <a
                              style="
                                text-decoration: underline;
                                font-weight: bolder;
                              "
                              :href="po_file.po_file_type"
                              >{{ po_file.file_name }}</a
                            >
                            &nbsp;&nbsp;&nbsp;&nbsp;
                            <a
                              @click="deleteFile(index)"
                              class="btn btn-danger btn-rounded btn-sm"
                              style="color: #fff"
                            >
                              <i class="fa fa-remove"></i
                            ></a>
                            <br />
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
                <!--<div class="col-md-6" v-if="purchase_order_settings.budget_approvers == 'no'">
                                    <div class="card ">
                                        <div class="card-header bg-default">
                                            <h4 class="m-b-0 text-black">APPROVERS</h4>
                                        </div>
                                        <div class="card-body">
                                            <ul  class="list-group" style="margin-top: 20px;">

                                                <li style="margin-bottom: 0px;padding-bottom: 0px;"  v-for="approver in approvers"  class="list-group-item list-group-item-action flex-column align-items-start">
                                                    <div class="d-flex w-100 justify-content-between">
                                                        <v-checkbox
                                                                :disabled="approver.budget_approver"
                                                                class="ma-0 pa-0"
                                                                :value="approver"
                                                                v-model="po.approvers"
                                                                :label="approver.name"
                                                        ></v-checkbox>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>-->
              </div>

              <div class="col-md-12">
                <hr />
                <div class="text-right">
                  <button
                    v-if="grossAmount > 0"
                    class="btn btn-danger"
                    type="submit"
                  >
                    <span v-if="action_type == 'edit'"> Update PO </span>
                    <span v-else> Raise PO</span>
                  </button>
                </div>
              </div>
            </div>
          </form>

          <sweet-modal ref="successlpo" icon="success">
            LPO generated
          </sweet-modal>

          <sweet-modal ref="errorlpo" icon="error">
            {{ error_message }}
          </sweet-modal>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Vue2Filters from "vue2-filters";
import Loading from "vue-loading-overlay";
import { SweetModal } from "sweet-modal-vue";
import Multiselect from "vue-multiselect";
import "vue-loading-overlay/dist/vue-loading.css";
import Toastr from "vue-toastr";
import vueFilePond from "vue-filepond";
import "filepond/dist/filepond.min.css";
import "filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.css";
import FilePondPluginFileValidateType from "filepond-plugin-file-validate-type";
import FilePondPluginImagePreview from "filepond-plugin-image-preview";

const FilePond = vueFilePond(
  FilePondPluginFileValidateType,
  FilePondPluginImagePreview
);

require("vue-toastr/src/vue-toastr.scss");

Vue.use(Toastr);

Vue.use(Vue2Filters);

export default {
  name: "create-po-form",
  data: () => ({
    error_message: "",
    myFiles: [],
    po: {
      po_details: {
        department_id: "",
        notes: null,
        submitted_on: "",
        full_filled_on: null,
        name: "",
        supplier_name: "",
        id: 70,
        currency: "",
        user_id: 58,
        supplier_email: "",
        payment_status: "",
        delivery_status: "",
        supplier_id: 0,
      },
      items: [],
      taxes: [],
      approvers: [],
      po_files: [],
      file_names: [],
    },
    supplier_files: [],
    selected_approvers: [],

    selected_budgets: [],

    isLoading: false,
    fullPage: true,
    departments: [],
    selected_currency: "KES",
    currencies: [],
    selected_items: [],

    items_selected: "",
    internal_notes: "",
    suppliers: [],
    supplier_id: "",

    mandatory_approvers: [],
    tax: 0,
    total: 0,
    budgets: [],
    approvers: [],
    taxRates: [],
    checked_taxRates: [],
    notes: "",
    row_count: 0,
    row_bind_action: "",
    allSelected: false,
    showTaxRates: false,
    row_id: "purchase-order-row-0",
    purchase_order_settings: {
      budget_approvers: "no",
    },
    action_type: "",
    custom_fields: [],
    custom_field_values: [],
    csrf: document
      .querySelector('meta[name="csrf-token"]')
      .getAttribute("content"),
  }),
  mounted() {
    var url_arr = location.href.split("/");

    this.getTaxRates();
    this.getSupportedCurrencies();
    this.getSuppliersJson();
    this.getApprovers();
    this.getBudgets();
    this.getPurchaseOrderSettings();
    this.getDepartments();

    this.getPurchaseOrderDetails(url_arr[5]);

    this.action_type = url_arr[4];

    this.getPurchaseOrderSchemaFields();
  },
  methods: {
    getPurchaseOrderSchemaFields() {
      let self = this;

      //console.log(this.custom_field_values);

      axios
        .get("/getPurchaseOrderSchemaFields")
        .then(function (response) {
          self.custom_fields = response.data;

          /*self.custom_fields.forEach(function (customField) {

                                let custom_field_value = {};
                                custom_field_value[customField.model] = "";

                                self.custom_field_values.push(custom_field_value)
                            })*/
        })
        .catch(function (error) {
          console.log(error);
        });
    },

    deleteFile(index) {
      this.po.po_files.splice(index, 1);
    },

    getDepartments() {
      let self = this;

      axios
        .get("/getAllDepartmentsJson")
        .then(function (response) {
          self.departments = response.data;
        })
        .catch(function (error) {});
    },

    getPurchaseOrderDetails(po_id) {
      let self = this;

      this.isLoading = true;

      this.custom_field_values = [];

      axios
        .get("/getPoDetails/" + po_id)
        .then(function (response) {
          self.isLoading = false;

          if (response.data.status_code == 200) {
            self.po = response.data;

            let po_approvers = response.data.approvers;

            delete self.po.approvers;

            self.po.approvers = [];

            po_approvers.forEach(function (po_approver) {
              self.po.approvers.push({
                id: po_approver.id,
                name: po_approver.name,
                email: po_approver.email,
                phone_number: po_approver.phone_number,
                budget_approver: false,
              });
            });

            let additional_fields = self.po.po_details.additional_fields;

            //console.log(additional_fields);

            //self.custom_field_values = self.po.po_details.additional_fields;

            for (var key in additional_fields) {
              if (additional_fields.hasOwnProperty(key)) {
                console.log(
                  "Key: " + key + " value: " + additional_fields[key]
                );

                self.$set(
                  self.custom_field_values,
                  key,
                  additional_fields[key]
                );
              }
            }

            //Object.assign({}, self.custom_field_values, additional_fields);

            console.log(self.custom_field_values);
          } else {
            self.poExists = false;
          }
        })
        .catch(function (error) {
          self.isLoading = false;
          console.log(error);
        });
    },

    getPurchaseOrderSettings() {
      var self = this;

      axios
        .get("/getPurchaseOrderSettings")
        .then(function (response) {
          if (response.data != null) {
            self.purchase_order_settings = response.data;
          } else {
            self.purchase_order_settings.budget_approvers = "no";
          }
        })
        .catch(function (error) {
          console.log(error);
        });
    },

    savePOAttachments() {
      let self = this;

      let initialFileCount = this.po.po_files.length;

      if (this.myFiles.length > 0) {
        this.fileNames = [];

        this.isLoading = true;

        this.myFiles.forEach(function (myFile) {
          let formData = new FormData();
          formData.append("po_file", myFile);

          axios
            .post("/uploadFile", formData, {
              headers: {
                "Content-Type": "multipart/form-data",
              },
            })
            .then((response) => {
              if (response.data.statusCode == 200) {
                //file_names

                if (self.action_type == "edit") {
                  self.po.po_files.push({
                    po_file_type: response.data.fileUrl,
                    file_name: response.data.fileName,
                    file_size: response.data.fileSize,
                  });

                  if (
                    self.myFiles.length ==
                    self.po.po_files.length - initialFileCount
                  ) {
                    self.isLoading = false;
                    self.updatePurchaseRequest();
                  }
                } else if (self.action_type == "copy") {
                  self.po.file_names.push({
                    fileUrl: response.data.fileUrl,
                    fileName: response.data.fileName,
                    fileSize: response.data.fileSize,
                  });

                  if (self.myFiles.length == self.po.file_names.length) {
                    self.isLoading = false;
                    self.submitRequest();
                  }
                }
              } else {
                self.isLoading = false;
                self.$toastr.e("An error occurred. Please try again");
              }
            })
            .catch((error) => {
              self.isLoading = false;
              self.$toastr.e("An error occurred. Please try again");
            });
        });
      } else {
        if (this.action_type == "edit") {
          this.updatePurchaseRequest();
        } else if (this.action_type == "copy") {
          this.submitRequest();
        }
      }
    },
    handleFileSelected(files) {
      let file_exists = [];

      this.myFiles = [];

      let self = this;

      files.forEach(function (file) {
        if (!file_exists.includes(file.file.name)) {
          self.myFiles.push(file.file);
          file_exists.push(file.file.name);
        }
      });
    },

    handleFileUpload() {
      let self = this;

      this.supplier_files = this.$refs.po_files.files;
    },

    checkBudgetApprovers(budget_id) {
      var self = this;

      this.isLoading = true;

      axios
        .get("/checkBudgetApprovers/" + budget_id)
        .then(function (response) {
          self.isLoading = false;

          self.mandatory_approvers = response.data;

          self.approvers.forEach(function (approver) {
            if (self.mandatory_approvers.includes(approver.id)) {
              approver.budget_approver = true;
              self.po.selected_approvers.push(approver.id);
            } else {
              approver.budget_approver = false;
            }
          });

          //self.budgets = response.data;
        })
        .catch(function (error) {
          self.isLoading = true;
          console.log(error);
        });
    },
    getBudgets() {
      var self = this;

      axios
        .get("/getUnpaginatedBudgets")
        .then(function (response) {
          self.budgets = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
    },
    calculateTotalAfterTax() {},
    adjustBudget() {
      let self = this;

      this.mandatory_approvers = [];

      this.po.po_items.forEach(function (po_item) {
        self.checkBudgetApprovers(po_item.budget.budget_id);
      });

      //check budget approvers

      /*let selected_budgets_and_cost = [];


                this.irf_items.forEach(function (irf){

                    if(irf.selected_budget != ""){


                        selected_budgets_and_cost.push({
                            budget: irf.selected_budget,
                            total_cost: irf.quantity_requested * irf.unit_cost
                        });
                    }

                });


                this.budgets.forEach(function (current_budget){

                    let total_current_budget = 0;

                    selected_budgets_and_cost.forEach(function (selected_budget){

                        if(current_budget.id == selected_budget.budget.id){
                            total_current_budget += selected_budget.total_cost
                        }

                    });

                    current_budget.allocation = current_budget.original_allocation  - total_current_budget;

                });*/
    },
    nameWithLang({ department_name, id, irf_no }) {
      return `${irf_no} - ${department_name}`;
    },
    nameWithLang2({ supplier_name }) {
      return `${supplier_name}`;
    },

    validateBeforeSubmit() {
      let self = this;

      this.$validator.validateAll().then((result) => {
        if (result) {
          self.savePOAttachments();
        }
      });
    },

    submitRequest() {
      let self = this;

      this.isLoading = true;

      this.po.selected_approvers = [];
      this.po.approvers.forEach(function (approver) {
        self.po.selected_approvers.push(approver.id);
      });

      this.po.notes = this.po.po_details.notes;

      this.po.selected_currency = this.po.po_details.currency;
      this.po.supplier_id = this.po.po_details.supplier;
      this.po.department_id = this.po.po_details.department_id;
      this.po.po_items = this.po.items;

      axios
        .post("/createPurchaseOrder", this.po)
        .then(function (response) {
          self.isLoading = false;

          if (response.data.status_code == 200) {
            self.$refs.successlpo.open();

            location.replace("/allPurchaseOrders");
          } else {
            self.error_message = response.data.message;
            self.$refs.errorlpo.open();
          }
        })
        .catch(function (error) {
          self.isLoading = false;

          self.$refs.errorlpo.open();
        });
    },

    updatePurchaseRequest() {
      var self = this;

      this.po.additional_fields = {};

      this.isLoading = true;
      this.po.po_id = this.po.po_details.id;
      this.po.notes = this.po.po_details.notes;
      this.po.selected_approvers = this.po.approvers;
      this.po.selected_currency = this.po.po_details.currency;
      this.po.supplier = this.po.po_details.supplier;
      this.po.po_items = this.po.items;
      //this.po.additional_fields = this.custom_field_values;

      //console.log(Object.entries(this.custom_field_values));

      for (const [key, value] of Object.entries(this.custom_field_values)) {
        self.po.additional_fields[key] = value;
        //console.log(`${key}: ${value}`);
      }

      console.log(self.po.additional_fields);

      axios
        .post("/updatePurchaseOrder", this.po)
        .then(function (response) {
          console.log(response.data);

          self.isLoading = false;

          if (response.data.status_code == 200) {
            self.$refs.successlpo.open();
            location.replace("/allPurchaseOrders");
          } else {
            self.error_message = response.data.message;
            self.$refs.errorlpo.open();
          }
        })
        .catch(function (error) {
          self.isLoading = false;

          self.$refs.errorlpo.open();
        });
    },

    formatPrice(value) {
      let val = (value / 1).toFixed(2).replace(",", ".");
      return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    },

    deleteRow(index) {
      this.po.items.splice(index, 1);
    },
    getSuppliersJson() {
      var self = this;

      axios
        .get("/getAllSuppliers")
        .then(function (response) {
          self.suppliers = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
    },

    getApprovers() {
      var self = this;

      axios
        .get("/getApprovers")
        .then(function (response) {
          if (response.data.length > 0) {
            let po_approvers = response.data;

            po_approvers.forEach(function (po_approver) {
              self.approvers.push({
                id: po_approver.id,
                name: po_approver.name,
                email: po_approver.email,
                phone_number: po_approver.phone_number,
                budget_approver: false,
              });
            });
          }
        })
        .catch(function (error) {
          console.log(error);
        });
    },

    getSupportedCurrencies() {
      var self = this;

      axios
        .get("/supportedCurrencies")
        .then(function (response) {
          self.currencies = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
    },

    getTaxRates() {
      var self = this;

      axios
        .get("/getJsonTaxRates")
        .then(function (response) {
          self.taxRates = response.data;
        })
        .catch(function (error) {
          console.log(error);
        });
    },
    selectAll() {
      if (!this.allSelected) {
        this.selected_items = this.supplier_items;
        this.allSelected = true;
      } else {
        this.allSelected = false;
        this.selected_items = [];
      }
    },
    getFixedAmount() {
      var fixed_amount = 0;
      this.po.selected_items.forEach(function (selected_item) {
        fixed_amount =
          fixed_amount +
          selected_item.quantity_requested * selected_item.unit_cost;
      });

      return fixed_amount;
    },
    addNewRow() {
      this.po.items.push({
        item_description: "",
        budget: "",
        unit_price: 0,
        qty: 1,
        taxRate: "",
        uom: "",
        inventory_item_id: 0,
      });
    },
  },
  components: {
    Loading,
    SweetModal,
    Multiselect,
    FilePond,
  },
  watch: {},
  computed: {
    // a computed getter

    grossAmount() {
      let fixed_amount = 0;

      this.po.items.forEach(function (po_item) {
        fixed_amount = fixed_amount + po_item.qty * po_item.unit_price;
      });

      return fixed_amount;
    },

    total_tax_rates() {
      var self = this;

      let total = 0;

      //self.total_tax_rates = 0;

      this.po.items.forEach(function (po_item) {
        if (!isNaN(po_item.taxRate.value) && po_item.taxRate.value > 0) {
          var total_rate =
            (po_item.taxRate.value / 100) * (po_item.qty * po_item.unit_price);

          total = total + total_rate;
        }
      });

      return total;
    },
    total() {
      let sum = 0;

      this.items.forEach(function (po_item) {
        if (po_item.unit_price > 0 && po_item.qty > 0)
          sum += po_item.unit_price * po_item.qty;
      });

      return sum;
    },
  },
};
</script>
