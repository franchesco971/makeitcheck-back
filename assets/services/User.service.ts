import axios, { AxiosResponse } from 'axios';
import { API_URL } from '../config';
// import authHeader from './auth-header';
// const authHeader = require('./auth-header')
// import http from './http';
import User from '../models/user'
import utils from './utils';

class UserService {
  public static readonly ITEM_NAME = "users";

  async getUser(id: number): Promise<User>{
    // return axios.get(API_URL + 'users/' + id).then<User>(response => response.data)
    let response = await axios.get<User>(API_URL + UserService.ITEM_NAME + '/' + id)
    return response.data
  }

  async putUser(id: number, userToPost: User) {
    // console.log(userToPost)
    
      let response = await axios.put<User>(API_URL + UserService.ITEM_NAME + '/' + id, userToPost)
      return response.data
  }

  async getUsers(term: string = "", group: string = ""): Promise<User[]>
    {
        let response = await axios.get(API_URL + UserService.ITEM_NAME + utils.addParameters(term, group, "username"))
        return response.data['hydra:member']
    }

  // getCurrentUser() {

  //   return http.get(A)
  // }

  // getPublicContent() {
  //   return axios.get(API_URL + 'all');
  // }

  // getUserBoard() {
  //   return axios.get(API_URL + 'user', { headers: authHeader() });
  // }

  // getModeratorBoard() {
  //   return axios.get(API_URL + 'mod', { headers: authHeader() });
  // }

  // getAdminBoard() {
  //   return axios.get(API_URL + 'admin', { headers: authHeader() });
  // }
}

export default new UserService();