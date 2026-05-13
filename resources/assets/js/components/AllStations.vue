<template>
    <div >
        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>


          <div class="row">

            <div class="col-md-12" style="margin-top: 10px;">
              <a href="#" class="btn waves-effect waves-light float-right btn-danger" @click="openStationModal"><i class="fa fa-plus-circle"></i> Add New </a>
            </div>
          </div>
          <br/>
          <v-card>
            <v-data-table
                :headers="headers"
                :items="stations"
                item-key="id"
                :rows-per-page-items="rowsPerPageItems"
            >
              <template slot="items" slot-scope="props">
                <td>
                  {{ props.item.name }}
                </td>

                <td>
                  {{ props.item.accNumber }}
                </td>

                <td>
                  <div class="btn-group">
                    <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      Action
                    </button>
                    <div class="dropdown-menu">
                      <a href="#" @click="openEditStationModal(props.item)"  class="dropdown-item">Edit</a>
                      <a href="#" @click="openDeleteStationModal(props.item)"  class="dropdown-item">Delete</a>

                    </div>
                  </div>
                </td>
              </template>
            </v-data-table>
          </v-card>

      <sweet-modal ref="deleteStation" icon="warning">
        You are about to delete {{ station.name }}, Confirm?

        <hr/>
        <div class="row">
          <div class="col-md-12">
            <div style="text-align: center;">
              <button @click="deleteStation()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
            </div>
          </div>
        </div>
      </sweet-modal>

        <sweet-modal ref="station" title="Add station" >
          <form action="#" class="form-horizontal" method="post" v-on:submit.prevent="addStation" >
            <div class="row">
                <div class="col-md-12">
                   <div class="form-group mb-2">
                     <label>Name of station:</label> <br/>
                     <input  type="text" class="form-control" v-model="station.name"  />
                   </div>
                </div>
            </div>

            <div class="row">
              <div class="col-md-12">
                <div class="form-group mb-2">
                  <label>Account Number:</label> <br/>
                  <input  type="text" class="form-control" v-model="station.accNumber"  />
                </div>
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
                        <button style="border: none;background-color: #00c4f6;" class="btn btn-success" >Submit </button>
                    </div>
                </div>
            </div>
          </form>


        </sweet-modal>

        <sweet-modal ref="editStation" title="Edit station" >
        <form action="#" class="form-horizontal" method="post" v-on:submit.prevent="editStation" >
          <div class="row">
            <div class="col-md-12">
              <div class="form-group mb-2">
                <label>Name of station:</label> <br/>
                <input  type="text" class="form-control" v-model="station.name"  />
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12">
              <div class="form-group mb-2">
                <label>Account Number:</label> <br/>
                <input  type="text" class="form-control" v-model="station.accNumber"  />
              </div>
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
                <button style="border: none;background-color: #00c4f6;" class="btn btn-success" >Submit </button>
              </div>
            </div>
          </div>
        </form>


      </sweet-modal>

    </div>
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue';
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    export default {
        name: 'stations',
        data: () => ({
          stations: [],
            station:{
              id:0,
              name:"",
              accNumber:""
            },

            headers: [
                { text: 'Name', value: 'name' , sortable: false},
                { text: 'Account Number', value: 'name' , sortable: false},
                { text: 'Options', value: 'options' , sortable: false}
            ],
            selected:[],
            isLoading: false,
            fullPage: true,
            rowsPerPageItems: [50, 100, 150, 200],

            search_item:"",
            loading:false,

            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getStations();

        },
        methods:{

          deleteStation(){
            let self = this;

            this.$refs.deleteStation.close();

            this.isLoading = true;

            axios.get("/deleteStation/"+this.station.id).then(function (response){

              self.isLoading = false;

              if(response.data.status_code == 200){
                self.$toastr.s("Success");
                self.getStations();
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

          openDeleteStationModal(station){
            this.station = station;
            this.$refs.deleteStation.open();
          },

          openEditStationModal(station){
            this.station = station;
            this.$refs.editStation.open();
          },
            openStationModal(){
                this.$refs.station.open();
            },

          getStations(){
                var self = this;

                axios.get('/getStations')
                    .then(
                        function(response){
                            self.stations = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },

          editStation(){
            let self = this;


            this.$refs.editStation.close();

            this.isLoading = true;

            axios.post("/editStation",this.station).then(function (response){

              self.isLoading = false;

              if(response.data.status_code == 200){
                self.$toastr.s("Success");
                self.getStations();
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


          addStation(){
            let self = this;

            this.$refs.station.close();

            this.isLoading = true;

            axios.post("/createStation",this.station).then(function (response){

              self.isLoading = false;

              if(response.data.status_code == 200){
                self.$toastr.s("Success");
                self.getStations();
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

        },
        computed: {

        },
        components:{
            SweetModal,
            Loading
        }
    }
</script>
<style type="text/css">
    .v-datatable__actions{
        display:none;
    }
    .v-datatable thead{
        background-color: #3e59b0;
    }

    table.v-table thead th{
        color:#fff;
        font-weight: 700;
        font-size: 1em;
    }

    .nav-pills .nav-link.active, .nav-pills .show>.nav-link{
        background-color:#3e59b0;
        color:#fff;
    }

    .nav-pills .nav-link{
        border-radius: 0px;
    }

    .nav-pills ul li a{
        color:#fff;
    }

    .theme--light.v-table thead th{
        color:#fff;
    }

</style>
