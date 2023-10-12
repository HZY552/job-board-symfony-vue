<template>
  <section class="py-5 text-center container font-image-index">
    <div class="row py-lg-5">
      <div class="col-md-8 mx-auto">
        <h1 class="fw-light"></h1>
        <p class="display-5 mb-4 text-white font-weight-bold">Trouvez le job qui vous convient vraiment.</p>
        <div class="input-group mb-3">
          <input v-model="key" @input="find" type="text" class="form-control" placeholder="Rechercher emplois, mots clés, entreprises" aria-label="Rechercher emplois, mots clés, entreprises" aria-describedby="basic-addon2">
          <input type="text" class="form-control" placeholder="Saisir un lieu ou “télétravail" aria-label="Saisir un lieu ou “télétravail" aria-describedby="basic-addon2">
          <div class="input-group-append">
            <button class="btn btn-outline-secondary" type="button">Rechercher</button>
          </div>
        </div>
      </div>
      <div v-if="key" class="col-md-8 mx-auto">
        <ul class="list-group">
          <li class="list-group-item cursor-pointer" v-for="res in uni_res" :key="res" @click="set_input(res)">{{ res }}</li>
        </ul>
      </div>
    </div>
  </section>
</template>

<script>
  import axios from "axios";

  export default {
    data(){
      return {
        key: '',
        data: '',
        uni_res: '',
      }
    },
    methods:{
      async find(){
        this.uni_res = '';
        let res = [];
        if (this.key){
          try {
            const response = await axios.get('/api/job_categories?key=' + this.key);
            for (let i = 0;i < response.data.length;i++){
              res.push(response.data[i]["name"]);
            }
            this.uni_res = [...new Set(res)];
          }catch (error){
            console.log(error);
          }
        }
      },
      set_input(res){
        this.key = res;
        this.uni_res = '';
      }
    }
  }
</script>