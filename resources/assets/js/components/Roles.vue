<template>
    <div >



        <v-card>
          <div class="row">
            <div class="col-lg-12 col-md-12">
              <a href="/createRole"  class="btn btn-danger float-right btn-sm">Add New </a>
            </div>
          </div>

          <br/>

          <v-data-table

              :headers="headers"
              :items="roles"
              item-key="id"
              :rows-per-page-items="rowsPerPageItems"
          >
            <template slot="items" slot-scope="props">

              <td>
                {{props.item.id  }}
              </td>
              <td>
                {{ props.item.name }}
              </td>


              <td>
                <div class="btn-group">
                  <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Action
                  </button>
                  <div class="dropdown-menu">
                    <a :href="'/role/'+props.item.id"  class="dropdown-item">Edit</a>
                  </div>
                </div>
              </td>
            </template>
          </v-data-table>

        </v-card>


    </div>
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue'

    export default {
        name: 'inventory-groupd',
        data: () => ({
            headers: [
                { text: 'Id', value: 'id' , sortable: false},
                { text: 'Name', value: 'name' , sortable: false},
                { text: 'Options', value: 'options', sortable: false },
            ],
            roles: [],

            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getRoles();
        },
        methods:{

            getRoles(){
                var self = this;

                axios.get('/roles')
                    .then(
                        function(response){


                            self.roles = response.data;
                            

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },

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
