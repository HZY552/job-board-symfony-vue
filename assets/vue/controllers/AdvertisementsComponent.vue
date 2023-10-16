<template>
  <div class="d-flex flex-row">
    <div class="d-flex flex-column align-items-stretch flex-shrink-0 bg-body-tertiary" style="width: 380px;height: 100vh;overflow-y: auto;">
      <a href="/" class="d-flex flex-column align-items-center flex-shrink-0 p-3 link-body-emphasis text-decoration-none border-bottom">
        <span class="fs-5 fw-semibold">Advertisements</span>
      </a>
      <div class="list-group list-group-flush border-bottom scrollarea">
        <a href="#" class="list-group-item list-group-item-action py-3 lh-sm" aria-current="true" v-for="ad in this.ads" @click="get_adById(ad.id)" :class="{ 'active': this.ad_show_id === ad.id }">
          <div class="d-flex w-100 align-items-center justify-content-between">
            <strong class="mb-1">{{ ad.name_job }}</strong>
            <small>{{ ad.type_contrat }}</small>
          </div>
          <div class="col-10 mb-1 small">{{ ad.description }}</div>
        </a>

      </div>
    </div>
    <div class="w-100" style="max-height: 100vh;">
      <div class="w-100 position-relative d-flex justify-content-end">
        <button class="btn btn-primary mt-4 mb-4" @click="show_from_add">Add Advertisements</button>
      </div>

      <div style="background: white;height:88%;width: 100%;overflow-y: auto;" class="p-4" v-if="show_formAdd">
        <FormAdComponent></FormAdComponent>
      </div>

      <div style="background: white;height:88%;width: 100%;overflow-y: auto;" class="p-4" v-if="ad_show">
        <div class="mb-3">
          <label for="basic-url" class="form-label">Companie Name : </label>
          <div class="input-group">
            <input type="text" class="form-control" id="basic-url" aria-describedby="basic-addon3 basic-addon4" value="Companie Name" disabled>
          </div>
        </div>
        <div class="mb-3">
          <label for="basic-url" class="form-label">Companie Email : </label>
          <div class="input-group">
            <input type="text" class="form-control" id="basic-url" aria-describedby="basic-addon3 basic-addon4" value="Email" disabled>
          </div>
        </div>
        <div class="mb-3">
          <label for="basic-url" class="form-label">Job Name : </label>
          <div class="input-group">
            <input v-model="job_name" type="text" class="form-control" id="basic-url" aria-describedby="basic-addon3 basic-addon4">
          </div>
        </div>
        <div class="mb-3 d-flex flex-row gap-4 justify-start">
          <div class="d-flex flex-column">
            <label for="basic-url" class="form-label">Start Date : </label>
            <div class="input-group">
              <input v-model="start_date" type="text" class="form-control" id="basic-url" aria-describedby="basic-addon3 basic-addon4">
            </div>
          </div>
          <div class="d-flex flex-column">
            <label for="basic-url" class="form-label">End Date : </label>
            <div class="input-group">
              <input v-model="end_date" type="text" class="form-control" id="basic-url" aria-describedby="basic-addon3 basic-addon4">
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <label class="input-group-text" for="inputGroupSelect01">Type Contrat : </label>
          <select class="form-select" id="inputGroupSelect01" v-model="type_contrat">
            <option value="CDI">CDI</option>
          </select>
        </div>
        <div class="input-group mb-3">
          <label class="input-group-text" for="inputGroupSelect01">Type Job : </label>
          <select class="form-select" id="inputGroupSelect01" v-model="type_job">
            <option value="Office">Office</option>
          </select>
        </div>
        <div class="mb-3">
          <label for="basic-url" class="form-label">Salary : </label>
          <div class="input-group">
            <input type="text" class="form-control" id="basic-url" aria-describedby="basic-addon3 basic-addon4" v-model="salary">
          </div>
        </div>
        <div class="mb-3">
          <label for="basic-url" class="form-label">Work Time : </label>
          <div class="input-group">
            <input type="text" class="form-control" id="basic-url" aria-describedby="basic-addon3 basic-addon4" v-model="work_time">
          </div>
        </div>
        <div class="mb-3">
          <label for="basic-url" class="form-label">Description : </label>
          <textarea class="form-control" aria-label="With textarea" style="min-height: 240px;" v-model="description"></textarea>
        </div>
        <button class="btn btn-primary w-100" @click="send_ad">Update</button>
        <button class="btn btn-danger w-100 mt-2" @click="send_ad">Delete</button>
      </div>
    </div>
  </div>
  <div class="loading-blur" v-if="isLoading">
    <div class="spinner-border" role="status">

    </div>
  </div>
</template>
<script setup>
  import FormAdComponent from "./FormAdComponent.vue";
</script>
<script>
  import axios from "axios";

  export default {
    data(){
      return {
        show_formAdd:false,
        ads:'',
        ad_show:'',
        start_date:'',
        end_date:'',
        type_contrat:'',
        type_job:'',
        salary:'',
        work_time:'',
        description:'',
        isLoading:false,
        job_name:'',
        ad_show_id:''
      }
    },
    mounted() {
      this.get_ads();
    },
    methods:{
      show_from_add(){
        this.show_formAdd = !this.show_formAdd;
        this.ad_show = false;
      },
      async get_ads(){
        this.isLoading = true;
        try {
          const response = await axios.get('/api/get_ad');
          this.ads = response.data;
          await this.get_adById(response.data[0].id);
          this.isLoading = false;
        }catch (error){
          console.log(error)
          this.isLoading = false;
        }
      },
      async get_adById(id){
        this.show_formAdd = false;
        this.isLoading = true;
        try{
          const response = await axios.get('/api/get_ad_byid?id=' + id);
          this.ad_show = response.data;
          this.ad_show_id = response.data.id
          this.job_name = response.data.name_job
          this.start_date = response.data.start_date
          this.end_date = response.data.end_date
          this.type_contrat = response.data.type_contrat
          this.type_job = response.data.type_job
          this.description = response.data.description
          this.work_time = response.data.work_time
          this.salary = response.data.salary
          this.isLoading = false;
        }catch (error){
          console.log(error);
          this.isLoading = false;
        }
      }
    }
  }
</script>