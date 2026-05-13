<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h3 class="text-themecolor">Customer Statement preview</h3>
            </div>
            <div class="col-md-7">
                <button style="margin-bottom: 10px;" class="btn btn-danger float-right" type="button" @click="printpurchaseOrder"> Download </button>
            </div>


        </div>
        <div class="row">

            <div class="col-lg-12 col-md-12">
                <div class="card">
                    <div class="card-body">

                        <div class="table-responsive">
                            <div  id="purchaseOrderPrint">
                              <div class="row mb-2">
                                  <div class="col-md-2">
                                      <img src="https://beenergy.co.ke/wp-content/uploads/2018/08/be-energy-logo.png" class="img img-responsive" />
                                  </div>
                                  <div class="col-md-6 text-center">
                                    <h2 style="color:#016DB7;font-size: 2em;">Customer Statement</h2>
                                  </div>
                                  <div class="col-md-4">

                                      <strong>4th Floor, Africa Re Center</strong> <br/>
                                      <strong>Hospital Rd, Upperhill,</strong> <br/>
                                      <strong>Phone Number: +254 20 2730003/8/9</strong> <br/>
                                      <strong>Email: info@bakrienergy-ke.com </strong>
                                  </div>
                                
                              </div>

                              <div class="row mb-2">
                                <div class="col-md-12">
                                  <table class="table table-bordered">
                                    <tr>
                                      <td>
                                        <strong>Customer: </strong>
                                        Clean Shelf, Two Rivers

                                      </td>
                                      <td>
                                        <strong>Date:</strong> 18th January 2022
                                      </td>
                                    </tr>
                                  </table>
                                </div>
                              </div>

                              <div class="row mb-3">
                                <div class="col-md-12">
                                  <table class="table table-bordered">
                                      <tr>
                                        <th colspan="2">LPO-ATL</th>
                                        <th>Invoice No.</th>
                                        <th>Litres</th>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Order Value</th>
                                        <th>Payment Kshs</th>
                                        <th>Outstanding</th>
                                        <th>Date Due</th>
                                        <th>Aging</th>
                                      </tr>
                                      <tr v-for="item in items">
                                        <td>{{ item.date }}</td>
                                        <td>{{ item.lpo }}</td>
                                        <td>{{ item.invoice }}</td>
                                        <td>{{ item.litres }}</td>
                                        <td>{{ item.product }}</td>
                                        <td>{{ item.price | number('0,0') }}</td>
                                        <td>{{ item.order_value | number('0,0') }}</td>
                                        <td>{{ item.payment | number('0,0') }}</td>
                                        <td>{{ item.outstanding }}</td>
                                        <td>{{ item.date_due }}</td>
                                        <td>
                                          <span v-if="item.aging >= 0 && item.aging <= 30"> <strong> {{ item.aging }} days </strong> </span>
                                          <span v-if="item.aging >= 31 && item.aging <= 60" class="text-info"> <strong> {{ item.aging }} days </strong> </span>
                                          <span v-if="item.aging >= 61 && item.aging <= 90" class="text-warning"> <strong> {{ item.aging }} days </strong> </span>
                                          <span v-if="item.aging > 90" class="text-danger"> <strong> {{ item.aging }} days </strong> </span>
                                        </td>
                                      </tr>
                                      <tr>
                                        <td colspan="6">
                                          <strong>Total</strong>
                                        </td>
                                        <td>
                                          10,340,000
                                        </td>
                                        <td>
                                          10,340,000
                                        </td>
                                        <td colspan="2">
                                          -
                                        </td>
                                      </tr>
                                  </table>
                                </div>
                              </div>

                              <div class="row mb-3">
                                <div class="col-md-12">
                                  <h3>Aging</h3>
                                  <table class="table table-bordered">
                                      <tr>
                                        <th>Current</th>
                                        <th>0 - 30 days</th>
                                        <th>31 - 60 days</th>
                                        <th>61 - 90 days</th>
                                        <th>Over 90 days</th>
                                        <th>Balance</th>
                                      </tr>
                                      <tr>
                                        <td>
                                          -
                                        </td>
                                        <td>
                                          -
                                        </td>
                                        <td>
                                          -
                                        </td>
                                        <td>
                                          -
                                        </td>
                                        <td>
                                          -
                                        </td>
                                        <td>
                                          -
                                        </td>
                                      </tr>
                                  </table>
                                </div>
                              </div>


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</template>

<script>

import Vue2Filters from 'vue2-filters'


    import Loading from 'vue-loading-overlay';

    import 'vue-loading-overlay/dist/vue-loading.css';
    import VueHtmlToPaper from "vue-html-to-paper";

Vue.use(Vue2Filters);

    // ...
    const options = {
        name: "BE_energy",
        specs: ["fullscreen=yes", "titlebar=yes", "scrollbars=yes"],
        styles: [
            "https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css",
            "css/print.css"
        ]
    };

    Vue.use(VueHtmlToPaper, options);

    require('vue-toastr/src/vue-toastr.scss');



    export default {
        name: 'download-po-form',
        data: () => ({
            can_approve_invoice:false,
            permissions:[],
            purchase_order:"",
            isLoading: false,
            fullPage: true,
            items:[
              {
                date:"19-Apr-2020",
                lpo:"PO-001",
                invoice:"N-001",
                litres:"10,000",
                product:"AGO",
                price:129.25,
                order_value:"1,292,500",
                payment:"1,292,500",
                outstanding:"-",
                date_due:"25-Apr-2020",
                aging:10
              },
              {
                date:"19-May-2020",
                lpo:"PO-002",
                invoice:"N-002",
                litres:"10,000",
                product:"AGO",
                price:129.25,
                order_value:"1,292,500",
                payment:"1,292,500",
                outstanding:"-",
                date_due:"26-May-2020",
                aging:30
              },
              {
                date:"19-Jun-2020",
                lpo:"PO-003",
                invoice:"N-003",
                litres:"10,000",
                product:"AGO",
                price:129.25,
                order_value:"1,292,500",
                payment:"1,292,500",
                outstanding:"-",
                date_due:"25-Jun-2020",
                aging:120
              },
              {
                date:"19-Jul-2020",
                lpo:"PO-004",
                invoice:"N-004",
                litres:"10,000",
                product:"AGO",
                price:129.25,
                order_value:"1,292,500",
                payment:"1,292,500",
                outstanding:"-",
                date_due:"25-Jul-2020",
                aging:50
              },
              {
                date:"19-Aug-2020",
                lpo:"PO-005",
                invoice:"N-005",
                litres:"10,000",
                product:"AGO",
                price:129.25,
                order_value:"1,292,500",
                payment:"1,292,500",
                outstanding:"-",
                date_due:"25-Aug-2020",
                aging:40
              },
              {
                date:"19-Sep-2020",
                lpo:"PO-006",
                invoice:"N-006",
                litres:"10,000",
                product:"AGO",
                price:129.25,
                order_value:"1,292,500",
                payment:"1,292,500",
                outstanding:"-",
                date_due:"25-Sep-2020",
                aging:60
              },
              {
                date:"19-Oct-2020",
                lpo:"PO-007",
                invoice:"N-007",
                litres:"10,000",
                product:"AGO",
                price:129.25,
                order_value:"1,292,500",
                payment:"1,292,500",
                outstanding:"-",
                date_due:"25-Oct-2020",
                aging:70
              },
              {
                date:"19-Nov-2020",
                lpo:"PO-008",
                invoice:"N-008",
                litres:"10,000",
                product:"AGO",
                price:129.25,
                order_value:"1,292,500",
                payment:"1,292,500",
                outstanding:"-",
                date_due:"25-Nov-2020",
                aging:100
              }

            ],
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            var url_arr = location.href.split("/");

            //this.generatePOTemplate(url_arr[4]);


        },
        methods:{
            printpurchaseOrder(){
                this.$htmlToPaper("purchaseOrderPrint");
            },

            generatePOTemplate(po_id){
                let self = this;

                this.isLoading = true;

                axios.get('/generatePOTemplate/'+po_id)
                    .then(
                        function(response){


                            self.isLoading = false

                            self.purchase_order = response.data.content;

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false
                            console.log(error);
                        });
            },
        },
        components: {
            Loading

        },
        watch:{



        },
        computed: {
            // a computed getter


        }
    }
</script>

