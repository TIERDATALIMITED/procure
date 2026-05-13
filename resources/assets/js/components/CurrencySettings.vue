<template>
    <div >
        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

        <form action="#" class="form-horizontal" method="post" v-on:submit.prevent="validateBeforeSubmit">

            <input type="hidden" name="_token" :value="csrf" />

            <div class="form-body">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3"><strong>Default Currency :</strong></label>
                            <div class="col-md-9">
                                {{ default_currency }}
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row">
                    <div class="col-md-12" >
                        <div class="form-group  row">
                            <label class="control-label text-right col-md-3"><strong>Select Additional Currency:</strong></label>
                            <div class="col-md-9" >

                                <div style="overflow-y: scroll;max-height: 220px;border:2px solid #ccc;padding:10px;">
                                    <ul style="list-style:none;margin-left: 0px;">
                                        <li v-for="currency in currencies">
                                            <input style="width: 5% ;" type="checkbox" v-model="selected_currencies" :value="currency" class="form-control" />  {{ currency.name }} - {{ currency.code }}
                                        </li>
                                    </ul>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <hr/>

                <div class="row">
                    <div class="col-md-8 col-md-offset-2" >
                        <table class="table table-borderless">
                            <tr>
                                <th>From</th>
                                <th>To</th>
                                <th>Rate</th>
                            </tr>
                            <tr v-for="selected_currency in selected_currencies">
                                <td>{{ default_currency }}</td>
                                <td>
                                    {{ selected_currency.name }}
                                </td>
                                <td>
                                    <input type="number"  v-model="selected_currency.exchange_rate" class="form-control" />
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-2">

                    </div>
                </div>




            </div>
            <hr>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-success pull-right">Save</button>

                    </div>
                </div>
            </div>
        </form>

    </div>
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue';
    import VeeValidate from 'vee-validate';


    import Toastr from 'vue-toastr';

    require('vue-toastr/src/vue-toastr.scss');
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';
    import Multiselect from 'vue-multiselect';

    Vue.use(Toastr);
    Vue.use(VeeValidate);


    export default {
        name: 'currency-settings',
        data: () => ({
            isLoading: false,
            fullPage: true,
            currencies:[
                     {
                        "symbol": "$",
                        "name": "US Dollar",
                        "code": "USD",
                        "exchange_rate" : 0
                    },
                     {
                        "symbol": "CA$",
                        "name": "Canadian Dollar",
                        "code": "CAD",
                         "exchange_rate" : 0

                    },
                     {
                        "symbol": "€",
                        "name": "Euro",
                        "code": "EUR",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "AED",
                        "name": "United Arab Emirates Dirham",
                        "code": "AED",
                         "exchange_rate" : 0
                    },
                    {
                        "symbol": "Af",
                        "name": "Afghan Afghani",
                        "code": "AFN",
                        "exchange_rate" : 0
                    },
                     {
                        "symbol": "ALL",
                        "name": "Albanian Lek",
                        "code": "ALL",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "AMD",
                        "name": "Armenian Dram",
                        "code": "AMD",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "AR$",
                        "name": "Argentine Peso",
                        "code": "ARS",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "AU$",
                        "name": "Australian Dollar",
                        "code": "AUD",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "man.",
                        "name": "Azerbaijani Manat",
                        "code": "AZN",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "KM",
                        "name": "Bosnia-Herzegovina Convertible Mark",
                        "code": "BAM",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "Tk",
                        "name": "Bangladeshi Taka",
                        "code": "BDT",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "BGN",
                        "name": "Bulgarian Lev",
                        "code": "BGN",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "BD",
                        "name": "Bahraini Dinar",
                        "code": "BHD",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "FBu",
                        "name": "Burundian Franc",
                        "code": "BIF",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "BN$",
                        "name": "Brunei Dollar",
                        "code": "BND",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "Bs",
                        "name": "Bolivian Boliviano",
                        "code": "BOB",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "R$",
                        "name": "Brazilian Real",
                        "code": "BRL",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "BWP",
                        "name": "Botswanan Pula",
                        "code": "BWP",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "BYR",
                        "name": "Belarusian Ruble",
                        "code": "BYR",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "BZ$",
                        "name": "Belize Dollar",
                        "code": "BZD",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "CDF",
                        "name": "Congolese Franc",
                        "code": "CDF",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "CHF",
                        "name": "Swiss Franc",
                        "code": "CHF",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "CL$",
                        "name": "Chilean Peso",
                        "code": "CLP",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "CN¥",
                        "name": "Chinese Yuan",
                        "code": "CNY",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "CO$",
                        "name": "Colombian Peso",
                        "code": "COP",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "₡",
                        "name": "Costa Rican Colón",
                        "code": "CRC",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "CV$",
                        "name": "Cape Verdean Escudo",
                        "code": "CVE",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "Kč",
                        "name": "Czech Republic Koruna",
                        "code": "CZK",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "Fdj",
                        "name": "Djiboutian Franc",
                        "code": "DJF",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "Dkr",
                        "name": "Danish Krone",
                        "code": "DKK",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "RD$",
                        "name": "Dominican Peso",
                        "code": "DOP",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "DA",
                        "name": "Algerian Dinar",
                        "code": "DZD",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "Ekr",
                        "name": "Estonian Kroon",
                        "code": "EEK",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "EGP",
                        "name": "Egyptian Pound",
                        "code": "EGP",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "Nfk",
                        "name": "Eritrean Nakfa",
                        "code": "ERN",
                         "exchange_rate" : 0
                    },
                    {
                        "symbol": "Br",
                        "name": "Ethiopian Birr",
                        "code": "ETB",
                        "exchange_rate" : 0
                    },
                     {
                        "symbol": "£",
                        "name": "British Pound Sterling",
                        "code": "GBP",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "GEL",
                        "name": "Georgian Lari",
                        "code": "GEL",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "GH₵",
                        "name": "Ghanaian Cedi",
                        "code": "GHS",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "FG",
                        "name": "Guinean Franc",
                        "code": "GNF",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "GTQ",
                        "name": "Guatemalan Quetzal",
                        "code": "GTQ",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "HK$",
                        "name": "Hong Kong Dollar",
                        "code": "HKD",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "HNL",
                        "name": "Honduran Lempira",
                        "code": "HNL",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "kn",
                        "name": "Croatian Kuna",
                        "code": "HRK",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "Ft",
                        "name": "Hungarian Forint",
                        "code": "HUF",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "Rp",
                        "name": "Indonesian Rupiah",
                        "code": "IDR",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "₪",
                        "name": "Israeli New Sheqel",
                        "code": "ILS",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "Rs",
                        "name": "Indian Rupee",
                        "code": "INR",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "IQD",
                        "name": "Iraqi Dinar",
                        "code": "IQD",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "IRR",
                        "name": "Iranian Rial",
                        "code": "IRR",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "Ikr",
                        "name": "Icelandic Króna",
                        "code": "ISK",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "J$",
                        "name": "Jamaican Dollar",
                        "code": "JMD",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "JD",
                        "name": "Jordanian Dinar",
                        "code": "JOD",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "¥",
                        "name": "Japanese Yen",
                        "code": "JPY",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "Ksh",
                        "name": "Kenyan Shilling",
                        "code": "KES",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "KHR",
                        "name": "Cambodian Riel",
                        "code": "KHR",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "CF",
                        "name": "Comorian Franc",
                        "code": "KMF",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "₩",
                        "name": "South Korean Won",
                        "code": "KRW",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "KD",
                        "name": "Kuwaiti Dinar",
                        "code": "KWD",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "KZT",
                        "name": "Kazakhstani Tenge",
                        "code": "KZT",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "LB£",
                        "name": "Lebanese Pound",
                        "code": "LBP",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "SLRs",
                        "name": "Sri Lankan Rupee",
                        "code": "LKR",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "Lt",
                        "name": "Lithuanian Litas",
                        "code": "LTL",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "Ls",
                        "name": "Latvian Lats",
                        "code": "LVL",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "LD",
                        "name": "Libyan Dinar",
                        "code": "LYD",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "MAD",
                        "name": "Moroccan Dirham",
                        "code": "MAD",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "MDL",
                        "name": "Moldovan Leu",
                        "code": "MDL",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "MGA",
                        "name": "Malagasy Ariary",
                        "code": "MGA",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "MKD",
                        "name": "Macedonian Denar",
                        "code": "MKD",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "MMK",
                        "name": "Myanma Kyat",
                        "code": "MMK",
                         "exchange_rate" : 0
                    },
                    {
                        "symbol": "MOP$",
                        "name": "Macanese Pataca",
                        "code": "MOP",
                        "exchange_rate" : 0
                    },
                     {
                        "symbol": "MURs",
                        "name": "Mauritian Rupee",
                        "code": "MUR",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "MX$",
                        "name": "Mexican Peso",
                        "code": "MXN",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "RM",
                        "name": "Malaysian Ringgit",
                        "code": "MYR",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "MTn",
                        "name": "Mozambican Metical",
                        "code": "MZN",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "N$",
                        "name": "Namibian Dollar",
                        "code": "NAD",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "₦",
                        "name": "Nigerian Naira",
                        "code": "NGN",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "C$",
                        "name": "Nicaraguan Córdoba",
                        "code": "NIO",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "Nkr",
                        "name": "Norwegian Krone",
                        "code": "NOK",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "NPRs",
                        "name": "Nepalese Rupee",
                        "code": "NPR",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "NZ$",
                        "name": "New Zealand Dollar",
                        "code": "NZD",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "OMR",
                        "name": "Omani Rial",
                        "code": "OMR",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "B/.",
                        "name": "Panamanian Balboa",
                        "code": "PAB",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "S/.",
                        "name": "Peruvian Nuevo Sol",
                        "code": "PEN",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "₱",
                        "name": "Philippine Peso",
                        "code": "PHP",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "PKRs",
                        "name": "Pakistani Rupee",
                        "code": "PKR",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "zł",
                        "name": "Polish Zloty",
                        "code": "PLN",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "₲",
                        "name": "Paraguayan Guarani",
                        "code": "PYG",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "QR",
                        "name": "Qatari Rial",
                        "code": "QAR",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "RON",
                        "name": "Romanian Leu",
                        "code": "RON",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "din.",
                        "name": "Serbian Dinar",
                        "code": "RSD",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "RUB",
                        "name": "Russian Ruble",
                        "code": "RUB",
                         "exchange_rate" : 0
                    },
                    {
                        "symbol": "RWF",
                        "name": "Rwandan Franc",
                        "code": "RWF",
                        "exchange_rate" : 0
                    },
                     {
                        "symbol": "SR",
                        "name": "Saudi Riyal",
                        "code": "SAR",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "SDG",
                        "name": "Sudanese Pound",
                        "code": "SDG",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "Skr",
                        "name": "Swedish Krona",
                        "code": "SEK",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "S$",
                        "name": "Singapore Dollar",
                        "code": "SGD",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "Ssh",
                        "name": "Somali Shilling",
                        "code": "SOS",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "SY£",
                        "name": "Syrian Pound",
                        "code": "SYP",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "฿",
                        "name": "Thai Baht",
                        "code": "THB",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "DT",
                        "name": "Tunisian Dinar",
                        "code": "TND",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "T$",
                        "name": "Tongan Paʻanga",
                        "code": "TOP",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "TL",
                        "name": "Turkish Lira",
                        "code": "TRY",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "TT$",
                        "name": "Trinidad and Tobago Dollar",
                        "code": "TTD",
                         "exchange_rate" : 0
                    },
                    {
                        "symbol": "NT$",
                        "name": "New Taiwan Dollar",
                        "code": "TWD",
                        "exchange_rate" : 0
                    },
                     {
                        "symbol": "TSh",
                        "name": "Tanzanian Shilling",
                        "code": "TZS",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "₴",
                        "name": "Ukrainian Hryvnia",
                        "code": "UAH",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "USh",
                        "name": "Ugandan Shilling",
                        "code": "UGX",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "$U",
                        "name": "Uruguayan Peso",
                        "code": "UYU",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "UZS",
                        "name": "Uzbekistan Som",
                        "code": "UZS",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "Bs.F.",
                        "name": "Venezuelan Bolívar",
                        "code": "VEF",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "₫",
                        "name": "Vietnamese Dong",
                        "code": "VND",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "FCFA",
                        "name": "CFA Franc BEAC",
                        "code": "XAF",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "CFA",
                        "name": "CFA Franc BCEAO",
                        "code": "XOF",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "YR",
                        "name": "Yemeni Rial",
                        "code": "YER",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "R",
                        "name": "South African Rand",
                        "code": "ZAR",
                         "exchange_rate" : 0
                    },
                     {
                        "symbol": "ZK",
                        "name": "Zambian Kwacha",
                        "code": "ZMK",
                         "exchange_rate" : 0
                    }

            ],
            default_currency:"",
            selected_currencies:[],
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getDefaultCurrency();
        },
        methods:{


            updateCurrency(){
                var self = this;

                this.isLoading = true;

                axios.post('/saveCurrency', {currencies:this.selected_currencies})
                    .then(function (response) {

                        self.isLoading = false;

                        if(response.data.status_code == 200){
                            self.$toastr.s("Currency rates updated.");

                            self.getDefaultCurrency();
                        }

                    })
                    .catch(function (error) {
                        self.isLoading = false;

                        self.$toastr.e("An error occurred. Please try again.");

                        console.log(error);
                    });

            },
            getDefaultCurrency(){
                var self = this;

                self.isLoading = true;

                axios.get('/defaultCurrency')
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.default_currency = response.data.default_currency;

                            self.selected_currencies = response.data.currencies;

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;

                            console.log(error);
                        });
            },

            validateBeforeSubmit(){

                this.updateCurrency();
            }
        },

        watch:{
            selected_currencies: function (new_val) {

                var self = this;


                if(self.selected_currencies.length > 0){
                    self.currencies = this.currencies.map(function (currency) {

                        let temp_currency = {};

                        self.selected_currencies.forEach(function (selected_currency){

                            if(currency.name == selected_currency.name){

                                temp_currency = {
                                    "symbol": selected_currency.symbol,
                                    "name": selected_currency.name,
                                    "code": selected_currency.code,
                                    "exchange_rate" : selected_currency.exchange_rate
                                };

                            }
                        });

                        if(_.has(temp_currency, 'symbol')){

                            return temp_currency;
                        }
                        else{
                            return currency;
                        }

                    });
                }
            }
        },
        components:{
            SweetModal,
            Loading,
            Multiselect
        }
    }
</script>
