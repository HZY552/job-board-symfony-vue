<template>
  <div class="needs-validation">
    <div class="row g-3">
      <div class="col-12">
        <label for="username" class="form-label">Username</label>
        <div class="input-group has-validation">
          <span class="input-group-text">@</span>
          <input v-model="user_name" type="text" class="form-control" id="username" placeholder="Username" required="">
          <div class="invalid-feedback">
            Your username is required.
          </div>
        </div>
      </div>

      <div class="col-12">
        <label for="email" class="form-label">Email</label>
        <input v-model="email" type="email" class="form-control" id="email" placeholder="you@example.com" disabled>
        <div class="invalid-feedback">
          Please enter a valid email address.
        </div>
      </div>

      <div class="col-12">
        <label for="address" class="form-label">Address</label>
        <input v-model="location" type="text" class="form-control" id="address" placeholder="1234 Main St" required="">
        <div class="invalid-feedback">
          Please enter your address.
        </div>
      </div>

      <div class="col-12 d-flex flex-column justify-content-center align-content-center">
        <label for="Cv" class="form-label">C.V</label>
        <iframe v-bind:src="cv_path" style="width:80%;height: 700px;margin: 0 auto"></iframe>
        <div class="input-group mb-3 mt-4">
          <label class="input-group-text" for="inputGroupFile01">Upload</label>
          <input @change="chage_cv" type="file" class="form-control" id="inputGroupFile01">
        </div>
      </div>

      <div class="col-12">
        <label for="Cv" class="form-label">Information</label>
        <textarea v-model="info_user" class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
      </div>
    </div>
    <hr class="my-4">

    <button class="w-100 btn btn-primary btn-lg" type="submit" @click="update_userProfile">Save</button>
  </div>
  <div class="loading-blur" v-if="isLoading">
    <div class="spinner-border" role="status">

    </div>
  </div>
</template>
<script>
  import axios from "axios";

  export default {
    data(){
      return {
        email:'',
        user_name:'',
        location:'',
        user_email:'',
        cv_path:'',
        info_user:'',
        isLoading:false,
      }
    },
    mounted() {
      this.get_user();
      this.get_user_pofile();setInterval(()=>{
        if (this.isLoading){
          document.body.style.overflowY = "hidden";
        }else{
          document.body.style.overflowY = "auto";
        }
      },100)

    },
    methods:{
      async get_user(){
        this.isLoading = true;
        try {
          const response = await axios.get('/api/get_user');

          this.email = response.data.user_email;
          this.isLoading = false;
        }catch (error){
          this.isLoading = false;
        }
      },
      async get_user_pofile(){
        try {
          this.isLoading = true;
          const response = await axios.get('/api/get_user_profile');

          this.user_name = response.data.username;
          this.info_user = response.data.info_user;
          this.cv_path = "cv/" + response.data.cv_path;
          this.location = response.data.location;
          setTimeout(()=>{
            this.isLoading = false;
          },1000)

        }catch (error){
          this.isLoading = false;
        }
      },
      chage_cv(event){
        const selectedFile = event.target.files[0];
        this.cv_path = URL.createObjectURL(selectedFile);
      },
      async update_userProfile(){
        this.isLoading = true;
        try {
          const response = await axios.post('/api/update_user_profile',{
            user_name: this.user_name,
            location: this.location,
            info_user: this.info_user,
            cv_path: this.cv_path,
          })

          this.user_name = response.data.user_name;
          this.info_user = response.data.info_user;
          this.cv_path = "cv/" + response.data.cv_path;
          this.location = response.data.location;
          this.isLoading = false;
        }catch (error){
          this.isLoading = false;
        }
      }
    }
  }
</script>