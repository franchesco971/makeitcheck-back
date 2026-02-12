import http from './http'
import { API_URL, backEndUrl } from '../config'
import axios from 'axios'
import jwt_decode from "jwt-decode";
import User from '../models/user'
// const User = require('../models/user')

// const API_URL = "http://localhost:8080/";

class AuthService {

  isOnline: boolean;

  constructor() {
    this.isOnline = false
  }
  
  login(credentials: object) {

    // return http.post(apiUrl + "authentication_token", {
    //   email,
    //   password
    // })

    // return 
    return http.post(backEndUrl + "authentication_token", credentials).then(
      (response: any) => {
        // console.log("then",response)
        if (response['token']) {
          // console.log("then",JSON.stringify(response.data))
          
          // console.log(this.isOnline)
          localStorage.setItem("user", JSON.stringify(response));
          // console.log(this.isOnline)
          this.handleStatusChange(true)
          // console.log(this.isOnline)
        }

        return response
      },
      (error: any) => {
        // console.log("c une erreur dans login")
        // let { code, message } = error.response.data
        // if (code == "401") {
          // Alert.warning(message)
          // AuthService.logout()
          // console.log(error)
          // console.warn(error.messages)
        // }
        return Promise.reject(error)
      })
  }

  logout() {
    this.handleStatusChange(false)
    // console.log(this.isOnline)
    localStorage.removeItem("user");
  }

  register(user: User) {
    // console.log(user)
    return http.post(API_URL + "users", {
      firstName: user.firstName,
      lastName: user.lastName,
      email: user.email,
      password: user.password,
      job: user.job
    });
  }
  
  getParsedUser() {
    let storedUser = localStorage.getItem('user')
    if (storedUser) {
      return JSON.parse(storedUser)  
    }
    return null
  }

  getCurrentUser(): User| null {
    
    const parsed = this.getParsedUser()
    // console.log(jwt_decode(parsed.token))
    return parsed ? jwt_decode(parsed.token) as User : null
  }

  getIsOnline(handleStatusChange: Function) {
    // console.log("getIsOnline")
    // console.log(handleStatusChange)
    // this.handleStatusChange = handleStatusChange


    // console.log(this.handleStatusChange)
    this.isOnline = this.getCurrentUser() ? true : false
    // console.log(this.isOnline)
    // handleStatusChange(this.isOnline)
    // this.handleStatusChange(this.isOnline)
    return this.isOnline
  }

  handleStatusChange(status: boolean) {
    // console.log("auth service handleStatusChange")
    this.isOnline = status
  }

  getToken() {
    const user = this.getParsedUser()
  
    if (user && user.token) {
      return 'Bearer ' + user.token
    }
    
    return false
  }

  getId(): number | boolean {
    const user = this.getCurrentUser()
    // console.log(user)
    
    return (user && user.id)? user.id : false;
  }
}

export default new AuthService();