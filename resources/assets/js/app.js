
/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('./bootstrap');

window.Vue = require('vue');

window.events = new Vue();

import VeeValidate from 'vee-validate';
import Vuetify from 'vuetify';
import Vue2Filters from 'vue2-filters'
import Toastr from 'vue-toastr';
require('vue-toastr/src/vue-toastr.scss');
import VueApexCharts from 'vue-apexcharts'
Vue.component('apexchart', VueApexCharts);



Vue.use(Toastr);


import 'vuetify/dist/vuetify.min.css';

Vue.use(Vuetify);
Vue.use(VeeValidate);
Vue.use(Vue2Filters);



/**
 * Next, we will create a fresh Vue application instance and attach it to
 * the page. Then, you may begin adding components to this application
 * or customize the JavaScript scaffolding to fit your unique needs.
 */

require('./tax');
require('./warehouse');
require('./budget');
require('./employees');
require('./department');
require('./suppliers');
require('./purchase_orders');
require('./companies');
require('./reports');
require('./inventory');
require('./item_requests');
require('./inventory_group');
require('./internal_requests');
require('./currency_settings');
require('./company_settings');
require('./budget_settings');
require('./expenditure');
require('./account');
require('./purchase_order_details');
require('./purchase_order_details_2');
require('./edit_purchase_order');
require('./purchase_order_settings');
require('./notifications');
require('./dashboard');
require('./navigation');
require('./pdf_settings');
require('./admin_companies');
require('./admin_employees');
require('./admin_company_employees');
require('./admin_create_licensed_user');
require('./import_budget.js');
require('./calendar');
require('./desk');
require('./schedules');
require('./create_schedule');
require('./supplier_profile');
require('./rfqs');
require('./supplier_settings');
require('./categories');
require('./brands');
require('./supplier_evaluations');
require('./approval_workflow');
require('./irf_details');
require('./rfq_custom_fields');
require('./quotation_details');
require('./uoms');
require('./purchase_order_custom_fields');
require('./purchase_request_custom_fields');
require('./documents');
require('./supplier_custom_fields');
require('./account_expiry');
require('./customer_statement');
require('./customers');
require('./invoices');
require('./sales_order');
require('./loading_order');
require('./delivery_note');
require('./stations');
require('./inventory_reports');
require('./stock_report');
require('./create_internal_requests');
require('./delivery_report');
require('./edit_request');
require('./audit_logs');
require('./roles');
require('./voided_stock_reports');
require('./view_supplier_documents');
require('./sales_order_approval');
require('./sales_order_download');
require('./stock_transfer');
require('./create_stock_transfer');
require('./stock_transfer_details');
require('./edit_sales_order');
require('./edit_stock_transfers');
require('./loading_order_download');
require('./stock_transfer_download');