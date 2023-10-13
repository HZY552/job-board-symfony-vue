<template>
  <section class="py-5 text-center container h-100 d-flex flex-column justify-content-center">
    <div class="row py-lg-5" style="margin-top: -150px;">
      <div class="col-md-8 mx-auto">
        <h1 class="fw-light"></h1>
        <p class="display-5 mb-4 text-white font-weight-bold">Trouvez le job qui vous convient vraiment.</p>
      </div>
      <div class="input-group mb-3 row">
        <div class="col-lg-6 mt-3">
          <input v-model="key" @input="find" type="text" class="form-control" placeholder="Rechercher emplois, mots clés, entreprises" aria-label="Large" aria-describedby="inputGroup-sizing-sm">
        </div>
        <div class="col-lg-4 mt-3">
          <input type="text" class="form-control" placeholder="Saisir un lieu ou “télétravail" aria-label="Large" aria-describedby="inputGroup-sizing-sm">
        </div>
        <div class="input-group-append col-lg-2 mt-3">
          <button class="btn btn-primary" type="button">Rechercher</button>
        </div>
      </div>
      <div v-if="key" class="col-md-8 mx-auto">
        <ul class="list-group">
          <li class="list-group-item cursor-pointer" v-for="res in uni_res" :key="res" @click="set_input(res)">{{ res }}</li>
        </ul>
      </div>
      <div class="blur d-flex flex-column justify-content-center" v-if="!key">
        <p class="lead text-white">Recherches fréquentes</p>
        <ul class="d-flex flex-row flex-wrap gap-4">
          <li class="w-20 hotkey" v-for="res in top_job" :key="res" @click="set_input(res)">{{ res }}</li>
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
        top_job: '',
      }
    },
    mounted() {
      this.get_TopJob();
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

          }
        }
      },
      set_input(res){
        this.key = res;
        this.uni_res = '';
      },
      async get_TopJob(){
        this.top_job = '';
        let res = [];
        try {
          const response = await axios.get('/api/job_categories');
          for (let i = 0;i < response.data.length;i++){
            res.push(response.data[i]["name"]);
          }
          this.top_job = this.shuffleArray([...new Set(res)].slice(0, 8));
        }catch (error){

        }
      },
      shuffleArray(array) {
        for (let i = array.length - 1; i > 0; i--) {
          const j = Math.floor(Math.random() * (i + 1));
          [array[i], array[j]] = [array[j], array[i]];
        }
        return array;
export default {
  data(){
    return {
      key: '',
      data: '',
      uni_res: '',
      top_job: '',
    }
  },
  mounted() {
    this.get_TopJob();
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

        }
      }
    },
    set_input(res){
      this.key = res;
      this.uni_res = '';
    },
    async get_TopJob(){
      this.top_job = '';
      let res = [];
      try {
        const response = await axios.get('/api/job_categories');
        for (let i = 0;i < response.data.length;i++){
          res.push(response.data[i]["name"]);
        }
        this.top_job = this.shuffleArray([...new Set(res)].slice(0, 8));
      }catch (error){
      }
    },
    shuffleArray(array) {
      for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [array[i], array[j]] = [array[j], array[i]];
      }
      return array;
    }
  }
}
</script>