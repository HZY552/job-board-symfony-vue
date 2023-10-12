<template>
  <div class="d-flex flex-column justify-content-center w-100 align-items-center h-100 mt-3" id="register-app">
    <div class="d-flex flex-column gap-2 w-50">
      <div class="form-floating">
        <input v-model="email" class="form-control" placeholder="name@example.com" id="floatingInput">
        <label for="floatingInput">Email address</label>
      </div>
      <div class="form-floating">
        <input type="password" class="form-control" v-model="password" placeholder="Password" id="floatingPassword">
        <label for="floatingPassword">Password</label>
      </div>
      <div class="form-floating">
        <input type="password" class="form-control" v-model="password_confirm" placeholder="Password">
        <label for="floatingPassword">Password</label>
      </div>
      <button @click="register" class="btn btn-primary">
        Register
        <span v-if="isLoading">...</span>
      </button>
      <transition name="fade" mode="out-in">
        <p v-if="errorMessage" :class="error_class" ref="errorElement">{{ errorMessage }}</p>
      </transition>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  data(){
    return {
      email: '',
      password: '',
      password_confirm: '',
      errorMessage: '',
      isLoading: false,
      timeout: 4000,
      error_class: "alert alert-danger",
    }

  },
  methods: {
    async register(){
      this.errorMessage = '';
      this.isLoading = true;

      if (!this.email || !this.password || !this.password_confirm){
        this.errorMessage = 'Please fill in both fields.';
        this.isLoading = false;
        setTimeout(()=>{
          this.errorMessage = '';
        },this.timeout)
        return;
      }

      try {
        const response = await axios.post('/api/register',{
          email: this.email,
          password: this.password,
          password_confirm: this.password_confirm,
        })

        this.error_class = "alert alert-success";
        this.isLoading = false;
        let user_email = response.data["user_email"]
        this.errorMessage = "User : " + user_email + " register success ! " + "redirect to login ...";
        document.cookie = "user_email=" + user_email + "; expires=Thu, 01 Jan 2025 00:00:00 UTC; path=/";
        setTimeout(()=>{
          window.location.href = "/login";
        },this.timeout + 1000)

      } catch (error) {
        this.errorMessage = error.response.data.message || 'Register failed';
        this.isLoading = false;
        setTimeout(()=>{
          this.errorMessage = '';
        },this.timeout);
      }
    }
  }
}

</script>